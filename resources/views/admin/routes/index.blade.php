<x-layouts.app title="Route editor · Albay Park & Wildlife">
    <section class="shell py-8">
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-[#318066]">← Staff dashboard</a>

        <div class="mt-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold tracking-[.18em] text-[#318066]">PARK ROUTES</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight">Route editor</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-[#648177]">
                    Add only walkable paths. Do not draw through animal enclosures, fences, buildings, or restricted areas.
                </p>
            </div>
            <a class="ghost-button" href="{{ route('visit.map') }}">Preview visitor map ↗</a>
        </div>

        @if (session('status'))
            <div class="mt-5 rounded-2xl bg-[#e7f6e9] px-4 py-3 text-sm font-bold text-[#20713c]">
                ✓ {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-5 rounded-2xl bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mt-6 grid gap-6 xl:grid-cols-[.85fr_1.15fr]">
            <div class="space-y-6">
                <section class="card p-6">
                    <div class="flex items-start gap-3">
                        <span class="grid size-9 place-items-center rounded-xl bg-[#edf6ef] text-lg">1</span>
                        <div>
                            <h2 class="font-black">Add a route point</h2>
                            <p class="mt-1 text-sm text-[#648177]">Click the map for a junction, gate, or visitor entrance.</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.routes.nodes.store') }}" class="mt-5 space-y-4">
                        @csrf
                        <label class="block text-sm font-bold">
                            Point name
                            <input name="name" value="{{ old('name') }}" required placeholder="Example: Tiger viewing gate"
                                class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal outline-none focus:ring-2 focus:ring-[#156f55]">
                        </label>
                        <label class="block text-sm font-bold">
                            Point type
                            <select name="type" class="mt-2 w-full rounded-xl border border-[#cbded0] bg-white px-3 py-2.5 font-normal">
                                <option value="junction">Walkway junction</option>
                                <option value="entrance">Park entrance</option>
                                <option value="enclosure_entrance">Enclosure visitor entrance</option>
                                <option value="landmark">Landmark</option>
                            </select>
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="block text-sm font-bold">
                                Latitude
                                <input id="route-node-latitude" name="latitude" value="{{ old('latitude') }}" required readonly
                                    class="mt-2 w-full rounded-xl border border-[#cbded0] bg-[#f5faf6] px-3 py-2.5 font-normal">
                            </label>
                            <label class="block text-sm font-bold">
                                Longitude
                                <input id="route-node-longitude" name="longitude" value="{{ old('longitude') }}" required readonly
                                    class="mt-2 w-full rounded-xl border border-[#cbded0] bg-[#f5faf6] px-3 py-2.5 font-normal">
                            </label>
                        </div>
                        <button class="primary-button w-full" type="submit">Save route point</button>
                    </form>
                </section>

                <section class="card p-6">
                    <div class="flex items-start gap-3">
                        <span class="grid size-9 place-items-center rounded-xl bg-[#edf6ef] text-lg">2</span>
                        <div>
                            <h2 class="font-black">Draw a walkable segment</h2>
                            <p class="mt-1 text-sm text-[#648177]">Choose two points, then trace only the real pathway on the map.</p>
                        </div>
                    </div>

                    <form id="route-segment-form" method="POST" action="{{ route('admin.routes.segments.store') }}" class="mt-5 space-y-4">
                        @csrf
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="block text-sm font-bold">
                                From
                                <select id="route-from-node" name="from_node_id" required
                                    class="mt-2 w-full rounded-xl border border-[#cbded0] bg-white px-3 py-2.5 font-normal">
                                    <option value="">Choose point</option>
                                    @foreach ($routeNodes as $node)
                                        <option value="{{ $node->id }}">{{ $node->name }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="block text-sm font-bold">
                                To
                                <select id="route-to-node" name="to_node_id" required
                                    class="mt-2 w-full rounded-xl border border-[#cbded0] bg-white px-3 py-2.5 font-normal">
                                    <option value="">Choose point</option>
                                    @foreach ($routeNodes as $node)
                                        <option value="{{ $node->id }}">{{ $node->name }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                        <label class="block text-sm font-bold">
                            Path name
                            <input name="name" placeholder="Example: Main walkway" class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal">
                        </label>
                        <input id="route-geometry" name="geometry" type="hidden">
                        <div class="flex gap-3">
                            <button id="route-draw-start" class="ghost-button flex-1" type="button">Draw on map</button>
                            <button id="route-draw-finish" class="ghost-button flex-1" type="button" disabled>Finish path</button>
                        </div>
                        <p id="route-draw-status" class="text-xs leading-5 text-[#648177]">Choose two route points, then draw the path.</p>
                        <label class="flex items-center gap-2 text-sm font-bold">
                            <input name="is_bidirectional" value="1" type="checkbox" checked class="size-4 accent-[#156f55]">
                            Walk both directions
                        </label>
                        <button class="primary-button w-full" type="submit">Save walkway</button>
                    </form>
                </section>

                <section class="card p-6">
                    <div class="flex items-start gap-3">
                        <span class="grid size-9 place-items-center rounded-xl bg-[#edf6ef] text-lg">3</span>
                        <div>
                            <h2 class="font-black">Set an enclosure entrance</h2>
                            <p class="mt-1 text-sm text-[#648177]">Directions end at this route point, not in the middle of an enclosure.</p>
                        </div>
                    </div>

                    <div class="mt-5 space-y-3">
                        @foreach ($enclosures as $enclosure)
                            <form method="POST" action="{{ route('admin.routes.enclosures.update', $enclosure) }}" class="grid gap-2 rounded-2xl bg-[#f7faf7] p-3 sm:grid-cols-[1fr_1.25fr_auto] sm:items-center">
                                @csrf
                                @method('PUT')
                                <span class="text-sm font-bold">{{ $enclosure->name }}</span>
                                <select name="route_node_id" class="rounded-xl border border-[#cbded0] bg-white px-3 py-2 text-sm">
                                    <option value="">Not set</option>
                                    @foreach ($routeNodes as $node)
                                        <option value="{{ $node->id }}" @selected($enclosure->route_node_id === $node->id)>
                                            {{ $node->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button class="rounded-xl bg-[#156f55] px-3 py-2 text-sm font-bold text-white" type="submit">Save</button>
                            </form>
                        @endforeach
                    </div>
                </section>
            </div>

            <section class="card overflow-hidden">
                <div class="flex flex-col justify-between gap-2 border-b border-[#e3eee5] px-6 py-5 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="font-black">Walkway network</h2>
                        <p class="mt-1 text-sm text-[#648177]">Green lines are saved routes. Click the map to set a new route point.</p>
                    </div>
                    <span class="pill bg-[#e7f6e9] text-[#20713c]">{{ $routeNodes->count() }} points · {{ $routeSegments->count() }} paths</span>
                </div>
                <div id="route-editor-map" class="h-150"></div>
                <div class="border-t border-[#e3eee5] bg-[#f7faf7] px-5 py-4">
                    <h3 class="text-sm font-black">Saved paths</h3>
                    <div class="mt-3 max-h-32 space-y-2 overflow-y-auto">
                        @forelse ($routeSegments as $segment)
                            <p class="rounded-xl bg-white px-3 py-2 text-xs text-[#49685d]">
                                <strong>{{ $segment->name ?: 'Unnamed walkway' }}</strong>
                                · {{ $segment->fromNode->name }} → {{ $segment->toNode->name }}
                                · {{ $segment->is_bidirectional ? 'Two-way' : 'One-way' }}
                            </p>
                        @empty
                            <p class="text-sm text-[#648177]">No paths saved yet. Start by adding the entrance and the first walkway junction.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const nodes = {{ Illuminate\Support\Js::from($mapNodes) }};
                const segments = {{ Illuminate\Support\Js::from($mapSegments) }};
                const map = L.map('route-editor-map').setView([13.1575, 123.7304], 18);
                const nodeById = new Map(nodes.map((node) => [String(node.id), node]));
                const latitudeInput = document.getElementById('route-node-latitude');
                const longitudeInput = document.getElementById('route-node-longitude');
                const fromInput = document.getElementById('route-from-node');
                const toInput = document.getElementById('route-to-node');
                const geometryInput = document.getElementById('route-geometry');
                const drawStart = document.getElementById('route-draw-start');
                const drawFinish = document.getElementById('route-draw-finish');
                const drawStatus = document.getElementById('route-draw-status');
                let draftPoints = [];
                let draftLine = null;
                let isDrawing = false;

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 20,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                const coordinatesFor = (nodeId) => {
                    const node = nodeById.get(String(nodeId));

                    return node ? [node.latitude, node.longitude] : null;
                };

                const displayGeometry = (segment) => {
                    if (Array.isArray(segment.geometry) && segment.geometry.length >= 2) {
                        return segment.geometry;
                    }

                    return [coordinatesFor(segment.fromNodeId), coordinatesFor(segment.toNodeId)];
                };

                segments.forEach((segment) => {
                    const coordinates = displayGeometry(segment).filter(Boolean);
                    L.polyline(coordinates, {
                        color: segment.isOpen ? '#156f55' : '#d97706',
                        weight: 5,
                        opacity: 0.85
                    }).addTo(map).bindPopup(`<strong>${segment.name ?? 'Walkway'}</strong>`);
                });

                const icons = {
                    entrance: '⌖',
                    ticketing: '🎟️',
                    junction: '•',
                    enclosure_entrance: '🐾',
                    landmark: '★'
                };

                nodes.forEach((node) => {
                    const icon = L.divIcon({
                        className: '',
                        html: `<span style="display:grid;place-items:center;width:30px;height:30px;border-radius:50%;background:#15352f;color:white;border:2px solid white;box-shadow:0 2px 7px #173d3166;font-size:15px">${icons[node.type] ?? '•'}</span>`,
                        iconSize: [30, 30],
                        iconAnchor: [15, 15]
                    });

                    L.marker([node.latitude, node.longitude], {
                        icon
                    }).addTo(map).bindPopup(`<strong>${node.name}</strong><br>${node.type.replace('_', ' ')}`);
                });

                const updateDraftLine = () => {
                    if (draftLine) {
                        draftLine.setLatLngs(draftPoints);
                    } else {
                        draftLine = L.polyline(draftPoints, {
                            color: '#f6b928',
                            weight: 6,
                            dashArray: '8 8'
                        }).addTo(map);
                    }
                };

                drawStart.addEventListener('click', () => {
                    const start = coordinatesFor(fromInput.value);
                    const end = coordinatesFor(toInput.value);

                    if (!start || !end || fromInput.value === toInput.value) {
                        drawStatus.textContent = 'Choose two different route points first.';
                        return;
                    }

                    isDrawing = true;
                    draftPoints = [start];
                    geometryInput.value = '';
                    draftLine?.remove();
                    draftLine = null;
                    updateDraftLine();
                    drawFinish.disabled = false;
                    drawStatus.textContent = 'Click each turn along the real walkway, then select Finish path.';
                });

                drawFinish.addEventListener('click', () => {
                    if (!isDrawing) {
                        return;
                    }

                    const end = coordinatesFor(toInput.value);
                    if (end) {
                        draftPoints.push(end);
                    }

                    updateDraftLine();
                    geometryInput.value = JSON.stringify(draftPoints);
                    isDrawing = false;
                    drawFinish.disabled = true;
                    drawStatus.textContent = 'Path is ready. Save the walkway when it follows only permitted paths.';
                });

                map.on('click', (event) => {
                    if (isDrawing) {
                        draftPoints.push([event.latlng.lat, event.latlng.lng]);
                        updateDraftLine();
                        return;
                    }

                    latitudeInput.value = event.latlng.lat.toFixed(6);
                    longitudeInput.value = event.latlng.lng.toFixed(6);
                });
            });
        </script>
    @endpush
</x-layouts.app>
