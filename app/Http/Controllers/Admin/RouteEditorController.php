<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttachEnclosureRouteNodeRequest;
use App\Http\Requests\StoreRouteNodeRequest;
use App\Http\Requests\StoreRouteSegmentRequest;
use App\Models\Enclosure;
use App\Models\RouteNode;
use App\Models\RouteSegment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class RouteEditorController extends Controller
{
    public function index(): View
    {
        abort_unless(request()->user()?->role === 'admin', 403);

        $routeNodes = RouteNode::query()->orderBy('type')->orderBy('name')->get();
        $routeSegments = RouteSegment::query()->with(['fromNode', 'toNode'])->latest()->get();

        return view('admin.routes.index', [
            'routeNodes' => $routeNodes,
            'routeSegments' => $routeSegments,
            'enclosures' => Enclosure::query()->with('routeNode')->orderBy('name')->get(),
            'mapNodes' => $routeNodes->map(fn (RouteNode $node): array => [
                'id' => $node->id,
                'name' => $node->name,
                'type' => $node->type,
                'latitude' => $node->latitude,
                'longitude' => $node->longitude,
            ])->values(),
            'mapSegments' => $routeSegments->map(fn (RouteSegment $segment): array => [
                'id' => $segment->id,
                'name' => $segment->name,
                'isOpen' => $segment->is_open,
                'fromNodeId' => $segment->from_node_id,
                'toNodeId' => $segment->to_node_id,
                'geometry' => $segment->geometry,
            ])->values(),
        ]);
    }

    public function storeNode(StoreRouteNodeRequest $request): RedirectResponse
    {
        RouteNode::query()->create($request->validated());

        return back()->with('status', 'Route point saved. You can now connect it to another point.');
    }

    public function storeSegment(StoreRouteSegmentRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        RouteSegment::query()->create([
            'from_node_id' => $validated['from_node_id'],
            'to_node_id' => $validated['to_node_id'],
            'name' => $validated['name'] ?? null,
            'geometry' => filled($validated['geometry'] ?? null) ? json_decode($validated['geometry'], true) : null,
            'is_bidirectional' => $request->boolean('is_bidirectional'),
        ]);

        return back()->with('status', 'Walkway saved. Directions will use this path and avoid unconnected areas.');
    }

    public function attachEnclosure(AttachEnclosureRouteNodeRequest $request, Enclosure $enclosure): RedirectResponse
    {
        $enclosure->update($request->safe()->only('route_node_id'));

        return back()->with('status', "{$enclosure->name} is linked to its visitor entrance point.");
    }
}
