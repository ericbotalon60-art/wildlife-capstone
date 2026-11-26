<?php

namespace App\Services\Gis;

use App\Models\Enclosure;
use App\Models\RouteNode;
use App\Models\RouteSegment;

class ParkRoutePlanner
{
    /** @var array<string, array{latitude: float, longitude: float, label: string}> */
    private array $nodes = [
        'entrance' => ['latitude' => 13.156181, 'longitude' => 123.730482, 'label' => 'Zoo Entrance'],
        'ticket' => ['latitude' => 13.156848, 'longitude' => 123.730423, 'label' => 'Ticketing Booth'],
        'south_path' => ['latitude' => 13.157060, 'longitude' => 123.730470, 'label' => 'South walkway'],
        'canteen' => ['latitude' => 13.157077, 'longitude' => 123.730785, 'label' => 'Canteen'],
        'central' => ['latitude' => 13.157490, 'longitude' => 123.730650, 'label' => 'Central walkway'],
        'west_path' => ['latitude' => 13.157550, 'longitude' => 123.730170, 'label' => 'West walkway'],
        'north_path' => ['latitude' => 13.158180, 'longitude' => 123.730470, 'label' => 'North walkway'],
        'sheep_path' => ['latitude' => 13.158660, 'longitude' => 123.730570, 'label' => 'Sheep path'],
    ];

    /** @var array<string, list<string>> */
    private array $edges = [
        'entrance' => ['ticket'],
        'ticket' => ['entrance', 'south_path'],
        'south_path' => ['ticket', 'canteen', 'central', 'west_path'],
        'canteen' => ['south_path', 'central'],
        'central' => ['south_path', 'canteen', 'west_path', 'north_path'],
        'west_path' => ['south_path', 'central', 'north_path'],
        'north_path' => ['central', 'west_path', 'sheep_path'],
        'sheep_path' => ['north_path'],
    ];

    /**
     * @return array{coordinates: list<array{0: float, 1: float}>, distance: int, minutes: int, steps: list<string>, approximate: bool}
     */
    public function routeTo(Enclosure $enclosure, string $destinationName, ?array $origin = null): array
    {
        return $this->savedRouteTo($enclosure, $destinationName, $origin)
            ?? $this->fallbackRouteTo((float) $enclosure->latitude, (float) $enclosure->longitude, $destinationName, $origin);
    }

    /**
     * @return array{coordinates: list<array{0: float, 1: float}>, distance: int, minutes: int, steps: list<string>, approximate: bool}|null
     */
    private function savedRouteTo(Enclosure $enclosure, string $destinationName, ?array $origin): ?array
    {
        if ($enclosure->route_node_id === null) {
            return null;
        }

        $nodes = RouteNode::query()->where('is_active', true)->orderBy('id')->get()->keyBy('id');
        $entrance = $nodes->firstWhere('type', 'entrance');

        if ($entrance === null || ! $nodes->has($enclosure->route_node_id)) {
            return null;
        }

        $segments = RouteSegment::query()
            ->where('is_open', true)
            ->whereIn('from_node_id', $nodes->keys())
            ->whereIn('to_node_id', $nodes->keys())
            ->get();

        $adjacency = [];
        foreach ($segments as $segment) {
            $geometry = $this->segmentGeometry($segment, $nodes->get($segment->from_node_id), $nodes->get($segment->to_node_id));
            $this->addEdge($adjacency, $segment->from_node_id, $segment->to_node_id, $geometry, $segment->name);

            if ($segment->is_bidirectional) {
                $this->addEdge($adjacency, $segment->to_node_id, $segment->from_node_id, array_reverse($geometry), $segment->name);
            }
        }

        $originNode = $origin === null ? $entrance : $this->closestSavedNode($nodes->all(), $origin);
        if ($originNode === null) {
            return null;
        }

        $destinationId = $enclosure->route_node_id;
        $ticketing = $nodes->firstWhere('type', 'ticketing');
        $route = $origin === null && $ticketing !== null
            ? $this->routeThroughTicketing($adjacency, $nodes->keys()->all(), $entrance->id, $ticketing->id, $destinationId)
            : $this->shortestRoute($adjacency, $nodes->keys()->all(), $originNode->id, $destinationId);

        if ($route === null) {
            return null;
        }

        $edges = $route['edges'];

        $coordinates = [];
        foreach ($edges as $edge) {
            $edgeCoordinates = $edge['geometry'];
            if ($coordinates !== []) {
                array_shift($edgeCoordinates);
            }
            array_push($coordinates, ...$edgeCoordinates);
        }

        if ($coordinates === []) {
            $coordinates = [[$originNode->latitude, $originNode->longitude]];
        }

        $steps = [$origin === null ? "Start at {$entrance->name}." : "Start from your current location near {$originNode->name}."];
        foreach ($edges as $edge) {
            $walkwayName = $edge['name'] ?: 'the marked walkway';
            $steps[] = "Follow {$walkwayName} to {$nodes->get($edge['to'])->name}.";
        }
        $steps[] = "Arrive at the {$destinationName} visitor entrance.";

        return [
            'coordinates' => $coordinates,
            'distance' => (int) round($route['distance']),
            'minutes' => max(1, (int) ceil($route['distance'] / 72)),
            'steps' => array_values(array_unique($steps)),
            'approximate' => false,
        ];
    }

    /**
     * @param  array<int, RouteNode>  $nodes
     * @param  array{0: float, 1: float}  $origin
     */
    private function closestSavedNode(array $nodes, array $origin): ?RouteNode
    {
        $closestNode = null;
        $shortestDistance = INF;

        foreach ($nodes as $node) {
            $distance = $this->distanceBetween($origin, [$node->latitude, $node->longitude]);
            if ($distance < $shortestDistance) {
                $shortestDistance = $distance;
                $closestNode = $node;
            }
        }

        return $closestNode;
    }

    /**
     * @param  array<int, list<array{to: int, geometry: list<array{0: float, 1: float}>, distance: float, name: ?string}>>  $adjacency
     * @param  list<array{0: float, 1: float}>  $geometry
     */
    private function addEdge(array &$adjacency, int $from, int $to, array $geometry, ?string $name): void
    {
        $adjacency[$from][] = [
            'to' => $to,
            'geometry' => $geometry,
            'distance' => $this->pathDistance($geometry),
            'name' => $name,
        ];
    }

    /**
     * @param  array<int, list<array{to: int, geometry: list<array{0: float, 1: float}>, distance: float, name: ?string}>>  $adjacency
     * @param  list<int>  $nodeIds
     * @return array{distance: float, edges: list<array{to: int, geometry: list<array{0: float, 1: float}>, distance: float, name: ?string}>}|null
     */
    private function shortestRoute(array $adjacency, array $nodeIds, int $start, int $destination): ?array
    {
        $distances = array_fill_keys($nodeIds, INF);
        $previous = [];
        $unvisited = $nodeIds;
        $distances[$start] = 0.0;

        while ($unvisited !== []) {
            usort($unvisited, fn (int $left, int $right): int => $distances[$left] <=> $distances[$right]);
            $current = array_shift($unvisited);

            if ($current === $destination || $current === null || $distances[$current] === INF) {
                break;
            }

            foreach ($adjacency[$current] ?? [] as $edge) {
                $candidateDistance = $distances[$current] + $edge['distance'];
                if ($candidateDistance < $distances[$edge['to']]) {
                    $distances[$edge['to']] = $candidateDistance;
                    $previous[$edge['to']] = ['from' => $current, 'edge' => $edge];
                }
            }
        }

        if ($distances[$destination] === INF) {
            return null;
        }

        $edges = [];
        $current = $destination;
        while (isset($previous[$current])) {
            array_unshift($edges, $previous[$current]['edge']);
            $current = $previous[$current]['from'];
        }

        return ['distance' => $distances[$destination], 'edges' => $edges];
    }

    /**
     * @param  array<int, list<array{to: int, geometry: list<array{0: float, 1: float}>, distance: float, name: ?string}>>  $adjacency
     * @param  list<int>  $nodeIds
     * @return array{distance: float, edges: list<array{to: int, geometry: list<array{0: float, 1: float}>, distance: float, name: ?string}>}|null
     */
    private function routeThroughTicketing(array $adjacency, array $nodeIds, int $entranceId, int $ticketingId, int $destinationId): ?array
    {
        $toTicketing = $this->shortestRoute($adjacency, $nodeIds, $entranceId, $ticketingId);
        $fromTicketing = $this->shortestRoute($adjacency, $nodeIds, $ticketingId, $destinationId);

        if ($toTicketing === null || $fromTicketing === null) {
            return null;
        }

        return [
            'distance' => $toTicketing['distance'] + $fromTicketing['distance'],
            'edges' => [...$toTicketing['edges'], ...$fromTicketing['edges']],
        ];
    }

    /**
     * @return list<array{0: float, 1: float}>
     */
    private function segmentGeometry(RouteSegment $segment, RouteNode $from, RouteNode $to): array
    {
        if (is_array($segment->geometry) && count($segment->geometry) >= 2) {
            return array_map(fn (array $point): array => [(float) $point[0], (float) $point[1]], $segment->geometry);
        }

        return [[$from->latitude, $from->longitude], [$to->latitude, $to->longitude]];
    }

    /**
     * @param  list<array{0: float, 1: float}>  $coordinates
     */
    private function pathDistance(array $coordinates): float
    {
        $distance = 0.0;
        for ($index = 1; $index < count($coordinates); $index++) {
            $distance += $this->distanceBetween($coordinates[$index - 1], $coordinates[$index]);
        }

        return $distance;
    }

    /**
     * @return array{coordinates: list<array{0: float, 1: float}>, distance: int, minutes: int, steps: list<string>, approximate: bool}
     */
    private function fallbackRouteTo(float $latitude, float $longitude, string $destinationName, ?array $origin): array
    {
        $destinationNode = $this->nearestNode($latitude, $longitude);
        $startNode = $origin === null ? 'entrance' : $this->nearestNode($origin[0], $origin[1]);
        $nodePath = $this->shortestPath($startNode, $destinationNode);
        $coordinates = array_map(fn (string $node): array => [$this->nodes[$node]['latitude'], $this->nodes[$node]['longitude']], $nodePath);
        $coordinates[] = [$latitude, $longitude];

        $distance = 0.0;
        for ($index = 1; $index < count($coordinates); $index++) {
            $distance += $this->distanceBetween($coordinates[$index - 1], $coordinates[$index]);
        }

        $steps = [$origin === null ? 'Start at the Zoo Entrance.' : "Start from your current location near {$this->nodes[$startNode]['label']}."];
        foreach (array_slice($nodePath, 1) as $node) {
            $steps[] = "Follow the main walkway toward {$this->nodes[$node]['label']}.";
        }
        $steps[] = "Follow the marked connector to the {$destinationName} enclosure.";

        return [
            'coordinates' => $coordinates,
            'distance' => (int) round($distance),
            'minutes' => max(1, (int) ceil($distance / 72)),
            'steps' => array_values(array_unique($steps)),
            'approximate' => true,
        ];
    }

    private function nearestNode(float $latitude, float $longitude): string
    {
        $closestNode = 'entrance';
        $shortestDistance = INF;

        foreach ($this->nodes as $key => $node) {
            $distance = $this->distanceBetween([$latitude, $longitude], [$node['latitude'], $node['longitude']]);
            if ($distance < $shortestDistance) {
                $shortestDistance = $distance;
                $closestNode = $key;
            }
        }

        return $closestNode;
    }

    /** @return list<string> */
    private function shortestPath(string $start, string $end): array
    {
        $distances = array_fill_keys(array_keys($this->nodes), INF);
        $previous = [];
        $distances[$start] = 0;
        $unvisited = array_keys($this->nodes);

        while ($unvisited !== []) {
            usort($unvisited, fn (string $left, string $right): int => $distances[$left] <=> $distances[$right]);
            $current = array_shift($unvisited);

            if ($current === $end || $distances[$current] === INF) {
                break;
            }

            foreach ($this->edges[$current] as $neighbor) {
                $candidateDistance = $distances[$current] + $this->distanceBetween(
                    [$this->nodes[$current]['latitude'], $this->nodes[$current]['longitude']],
                    [$this->nodes[$neighbor]['latitude'], $this->nodes[$neighbor]['longitude']],
                );

                if ($candidateDistance < $distances[$neighbor]) {
                    $distances[$neighbor] = $candidateDistance;
                    $previous[$neighbor] = $current;
                }
            }
        }

        $path = [$end];
        while (isset($previous[$path[0]])) {
            array_unshift($path, $previous[$path[0]]);
        }

        return $path;
    }

    /** @param array{0: float, 1: float} $first @param array{0: float, 1: float} $second */
    private function distanceBetween(array $first, array $second): float
    {
        $earthRadius = 6371000;
        $latitudeDelta = deg2rad($second[0] - $first[0]);
        $longitudeDelta = deg2rad($second[1] - $first[1]);
        $a = sin($latitudeDelta / 2) ** 2 + cos(deg2rad($first[0])) * cos(deg2rad($second[0])) * sin($longitudeDelta / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
