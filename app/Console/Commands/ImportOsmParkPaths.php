<?php

namespace App\Console\Commands;

use App\Models\RouteNode;
use App\Models\RouteSegment;
use DOMDocument;
use DOMElement;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportOsmParkPaths extends Command
{
    protected $signature = 'park:import-osm-paths {file : Absolute path to an .osm XML export}';

    protected $description = 'Import in-park pedestrian paths from an OpenStreetMap XML export';

    public function handle(): int
    {
        $file = (string) $this->argument('file');
        if (! is_file($file)) {
            $this->error('The OSM file could not be found.');

            return self::FAILURE;
        }

        $document = new DOMDocument;
        if (! @$document->load($file)) {
            $this->error('The file is not valid OSM XML.');

            return self::FAILURE;
        }

        $nodes = $this->nodes($document);
        $walkways = $this->walkways($document, $nodes);
        if ($walkways === []) {
            $this->warn('No in-park paths or footways were found.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($document, $nodes, $walkways): void {
            $routeNodes = [];
            foreach ($walkways as $walkway) {
                foreach ($walkway['nodeIds'] as $nodeId) {
                    $routeNodes[$nodeId] = $this->routeNode($nodes[$nodeId]);
                }

                for ($index = 0; $index < count($walkway['nodeIds']) - 1; $index++) {
                    $from = $routeNodes[$walkway['nodeIds'][$index]];
                    $to = $routeNodes[$walkway['nodeIds'][$index + 1]];
                    RouteSegment::query()->updateOrCreate(
                        ['osm_way_id' => $walkway['id'], 'osm_segment_index' => $index],
                        [
                            'from_node_id' => $from->id,
                            'to_node_id' => $to->id,
                            'name' => $walkway['name'],
                            'geometry' => [[$from->latitude, $from->longitude], [$to->latitude, $to->longitude]],
                            'is_bidirectional' => true,
                            'is_open' => true,
                        ],
                    );
                }
            }

            $this->connectEntranceThroughTicketing($document, $nodes, $routeNodes, $walkways);
        });

        $this->info('Imported '.count($walkways).' mapped visitor path(s).');
        $this->line('Ticketing Booth remains the required checkpoint for routes starting at Zoo Entrance.');

        return self::SUCCESS;
    }

    /** @return array<string, array{id: string, latitude: float, longitude: float, tags: array<string, string>}> */
    private function nodes(DOMDocument $document): array
    {
        $nodes = [];
        foreach ($document->getElementsByTagName('node') as $node) {
            $nodes[$node->getAttribute('id')] = [
                'id' => $node->getAttribute('id'),
                'latitude' => (float) $node->getAttribute('lat'),
                'longitude' => (float) $node->getAttribute('lon'),
                'tags' => $this->tags($node),
            ];
        }

        return $nodes;
    }

    /**
     * @param  array<string, array{id: string, latitude: float, longitude: float, tags: array<string, string>}>  $nodes
     * @return list<array{id: string, name: string, nodeIds: list<string>}>
     */
    private function walkways(DOMDocument $document, array $nodes): array
    {
        $walkways = [];
        foreach ($document->getElementsByTagName('way') as $way) {
            $tags = $this->tags($way);
            if (! in_array($tags['highway'] ?? null, ['footway', 'path', 'pedestrian'], true)) {
                continue;
            }

            $nodeIds = [];
            foreach ($way->getElementsByTagName('nd') as $reference) {
                $nodeId = $reference->getAttribute('ref');
                if (isset($nodes[$nodeId])) {
                    $nodeIds[] = $nodeId;
                }
            }

            if (count($nodeIds) < 2 || ! $this->isInsidePark($nodes[$nodeIds[0]]) || ! $this->isInsidePark($nodes[$nodeIds[array_key_last($nodeIds)]])) {
                continue;
            }

            $walkways[] = [
                'id' => $way->getAttribute('id'),
                'name' => $tags['name'] ?? 'Park walkway',
                'nodeIds' => $nodeIds,
            ];
        }

        return $walkways;
    }

    /**
     * @param  array{id: string, latitude: float, longitude: float, tags: array<string, string>}  $node
     */
    private function routeNode(array $node): RouteNode
    {
        return RouteNode::query()->updateOrCreate(
            ['osm_node_id' => $node['id']],
            [
                'name' => $node['tags']['name'] ?? 'OSM walkway point',
                'type' => 'junction',
                'latitude' => $node['latitude'],
                'longitude' => $node['longitude'],
                'is_active' => true,
            ],
        );
    }

    /**
     * @param  array<string, array{id: string, latitude: float, longitude: float, tags: array<string, string>}>  $nodes
     * @param  array<string, RouteNode>  $routeNodes
     * @param  list<array{id: string, name: string, nodeIds: list<string>}>  $walkways
     */
    private function connectEntranceThroughTicketing(DOMDocument $document, array $nodes, array $routeNodes, array $walkways): void
    {
        $entrance = collect($nodes)->first(fn (array $node): bool => ($node['tags']['name'] ?? null) === 'Zoo Entrance');
        if ($entrance === null) {
            return;
        }

        $entranceNode = RouteNode::query()->updateOrCreate(
            ['osm_node_id' => $entrance['id']],
            ['name' => 'Zoo Entrance', 'type' => 'entrance', 'latitude' => $entrance['latitude'], 'longitude' => $entrance['longitude'], 'is_active' => true],
        );
        $ticketNodeId = $this->ticketingWalkwayNodeId($document, $walkways);
        if ($ticketNodeId === null || ! isset($routeNodes[$ticketNodeId])) {
            return;
        }

        $ticketNode = $routeNodes[$ticketNodeId];
        $ticketNode->update(['name' => 'Ticketing Booth', 'type' => 'ticketing']);
        $accessNodeId = collect($walkways)
            ->first(fn (array $walkway): bool => in_array($ticketNodeId, $walkway['nodeIds'], true))['nodeIds'][0] ?? null;

        if ($accessNodeId === null || ! isset($routeNodes[$accessNodeId])) {
            return;
        }

        $accessNode = $routeNodes[$accessNodeId];
        RouteSegment::query()->updateOrCreate(
            ['from_node_id' => $entranceNode->id, 'to_node_id' => $accessNode->id, 'name' => 'Entrance approach'],
            [
                'geometry' => [[$entranceNode->latitude, $entranceNode->longitude], [$accessNode->latitude, $accessNode->longitude]],
                'is_bidirectional' => true,
                'is_open' => true,
            ],
        );
    }

    /**
     * @param  list<array{id: string, name: string, nodeIds: list<string>}>  $walkways
     */
    private function ticketingWalkwayNodeId(DOMDocument $document, array $walkways): ?string
    {
        $walkwayNodeIds = array_flip(array_merge(...array_map(fn (array $walkway): array => $walkway['nodeIds'], $walkways)));
        foreach ($document->getElementsByTagName('way') as $way) {
            $tags = $this->tags($way);
            if (($tags['name'] ?? null) !== 'Ticketing Booth') {
                continue;
            }

            foreach ($way->getElementsByTagName('nd') as $reference) {
                $nodeId = $reference->getAttribute('ref');
                if (isset($walkwayNodeIds[$nodeId])) {
                    return $nodeId;
                }
            }
        }

        return null;
    }

    /** @return array<string, string> */
    private function tags(DOMElement $element): array
    {
        $tags = [];
        foreach ($element->getElementsByTagName('tag') as $tag) {
            $tags[$tag->getAttribute('k')] = $tag->getAttribute('v');
        }

        return $tags;
    }

    /** @param array{id: string, latitude: float, longitude: float, tags: array<string, string>} $node */
    private function isInsidePark(array $node): bool
    {
        return $node['latitude'] >= 13.156 && $node['latitude'] <= 13.160
            && $node['longitude'] >= 123.729 && $node['longitude'] <= 123.732;
    }
}
