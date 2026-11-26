<x-layouts.app title="Park map · Albay Park & Wildlife">
    <section class="shell py-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div><span class="text-xs font-bold tracking-[.18em] text-[#318066]">PARK MAP</span>
                <h1 class="mt-2 text-4xl font-black tracking-tight">Your way around the wild.</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <button data-locate class="ghost-button">◎ Use my location</button>
                <button data-map-fullscreen class="ghost-button" type="button" aria-pressed="false">⛶ Full screen</button>
            </div>
        </div>
        <p data-location-status class="mt-3 text-sm text-[#648177]">Start at Zoo Entrance or use your live location.</p>
        <div class="mt-6 grid gap-5 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <div id="map-shell" class="relative h-[70vh] min-h-[42rem] overflow-hidden rounded-[2rem] border border-[#c5dbcb]">
                <div id="visitor-map" class="absolute inset-0"></div>
                <div class="absolute right-4 top-4 z-[500] rounded-xl bg-white/90 px-3 py-2 text-xs font-bold shadow">ⓘ
                    Tap an animal pin</div>
            </div>
            <aside class="card max-h-[70vh] overflow-y-auto p-5">
                @if ($selectedAnimal)
                    <span class="text-4xl">{{ $selectedAnimal->cover_emoji }}</span>
                    <p class="mt-3 text-xs font-bold tracking-wider text-[#648177]">DESTINATION</p>
                    <h2 class="mt-1 text-2xl font-black">{{ $selectedAnimal->species->common_name }}</h2>
                    <div class="mt-5 border-y border-[#e3eee5] py-4">
                        <div class="flex justify-between text-sm"><span class="text-[#648177]">Walking distance</span><strong>{{ $route['distance'] }} m</strong></div>
                        <div class="mt-3 flex justify-between text-sm"><span class="text-[#648177]">Estimated time</span><strong>{{ $route['minutes'] }} min</strong></div>
                    </div>
                    <ol class="mt-5 space-y-3 text-sm leading-5 text-[#49685d]">
                        @foreach ($route['steps'] as $index => $step)
                            <li><b class="mr-2 text-[#156f55]">{{ $index + 1 }}.</b>{{ $step }}</li>
                        @endforeach
                    </ol>
                    @if ($route['approximate'])
                        <p class="mt-5 rounded-xl bg-[#fff8e8] p-3 text-xs leading-5 text-[#77551b]">Route follows the current approximate walking-junction map.</p>
                    @endif
                @else
                    <span class="text-4xl">🗺️</span>
                    <h2 class="mt-3 text-2xl font-black">Choose a destination</h2>
                    <p class="mt-3 text-sm leading-6 text-[#648177]">Tap any animal pin to see its walking route, distance, and estimated time.</p>
                    <a class="primary-button mt-6 w-full" href="{{ route('animals.index') }}">Browse animals</a>
                @endif
            </aside>
        </div>
    </section>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const enclosures = {{ Illuminate\Support\Js::from($mapEnclosures) }};
                const pois = {{ Illuminate\Support\Js::from($mapPois) }};
                const entrance = [13.156181, 123.730482];
                const selected = {{ Illuminate\Support\Js::from($mapSelectedAnimal) }};
                const route = {{ Illuminate\Support\Js::from($route) }};
                const mapShell = document.getElementById('map-shell');
                const fullScreenButton = document.querySelector('[data-map-fullscreen]');
                const map = L.map('visitor-map', {
                    zoomControl: false
                }).setView([13.1575, 123.7304], 18);
                L.control.zoom({
                    position: 'bottomright'
                }).addTo(map);

                const updateFullScreenButton = () => {
                    const isFullScreen = document.fullscreenElement === mapShell;
                    fullScreenButton?.setAttribute('aria-pressed', String(isFullScreen));
                    if (fullScreenButton) {
                        fullScreenButton.textContent = isFullScreen ? '⛶ Exit full screen' : '⛶ Full screen';
                    }
                    window.setTimeout(() => map.invalidateSize(), 100);
                };

                fullScreenButton?.addEventListener('click', async () => {
                    if (!document.fullscreenEnabled || !mapShell) {
                        return;
                    }

                    if (document.fullscreenElement === mapShell) {
                        await document.exitFullscreen();
                    } else {
                        await mapShell.requestFullscreen();
                    }
                });
                document.addEventListener('fullscreenchange', updateFullScreenButton);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 20,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);
                L.marker(entrance, {
                    icon: L.divIcon({
                        className: '',
                        html: '<span style="display:grid;place-items:center;width:34px;height:34px;border-radius:50%;background:#15352f;color:white;border:3px solid white;box-shadow:0 2px 7px #173d3166">⌖</span>',
                        iconSize: [34, 34],
                        iconAnchor: [17, 17]
                    })
                }).addTo(map).bindPopup('<strong>Zoo Entrance</strong><br>Start your visit here.');
                const poiIcons = {
                    ticket: '🎟️',
                    office: '🏢',
                    canteen: '🍴',
                    toilet: '🚻',
                    playground: '🛝',
                    court: '🏀',
                    parking: '🅿️'
                };
                pois.filter((poi) => poi.type !== 'entrance').forEach((poi) => {
                    const icon = L.divIcon({
                        className: '',
                        html: `<span style="display:grid;place-items:center;width:30px;height:30px;border-radius:10px;background:white;border:2px solid #156f55;box-shadow:0 2px 7px #173d3166;font-size:15px">${poiIcons[poi.type] ?? '📍'}</span>`,
                        iconSize: [30, 30],
                        iconAnchor: [15, 15]
                    });
                    L.marker([poi.latitude, poi.longitude], {
                        icon
                    }).addTo(map).bindPopup(`<strong>${poi.name}</strong><br>Park facility`);
                });
                enclosures.forEach((enclosure) => {
                    const icon = L.divIcon({
                        className: '',
                        html: `<span style="display:grid;place-items:center;width:38px;height:38px;border-radius:50%;background:#f8c85c;border:3px solid white;box-shadow:0 2px 7px #173d3166;font-size:19px">${enclosure.emoji}</span>`,
                        iconSize: [38, 38],
                        iconAnchor: [19, 19]
                    });
                    L.marker([enclosure.latitude, enclosure.longitude], {
                        icon
                    }).addTo(map).bindPopup(
                        `<strong>${enclosure.name}</strong><br><a href="${enclosure.url}" style="color:#156f55;font-weight:700">Get directions →</a>`
                    );
                });
                if (selected && route) {
                    L.polyline(route.coordinates, {
                        color: '#f6b928',
                        weight: 6,
                        lineCap: 'round',
                        lineJoin: 'round'
                    }).addTo(map);
                    L.polyline(route.coordinates, {
                        color: '#ffffff',
                        weight: 2,
                        dashArray: '8 9',
                        lineCap: 'round'
                    }).addTo(map);
                    map.fitBounds(route.coordinates, {
                        padding: [70, 70],
                        maxZoom: 19
                    });
                }
                document.querySelector('[data-locate]')?.addEventListener('click', () => navigator.geolocation
                    ?.getCurrentPosition((position) => {
                        const visitor = [position.coords.latitude, position.coords.longitude];
                        L.circleMarker(visitor, {
                            radius: 8,
                            color: '#fff',
                            weight: 3,
                            fillColor: '#2563eb',
                            fillOpacity: 1
                        }).addTo(map).bindPopup('You are here').openPopup();
                        if (selected) {
                            const locationUrl = new URL(window.location.href);
                            locationUrl.searchParams.set('latitude', position.coords.latitude.toFixed(6));
                            locationUrl.searchParams.set('longitude', position.coords.longitude.toFixed(6));
                            window.location.assign(locationUrl.toString());
                            return;
                        }

                        map.setView(visitor, 18);
                    }));
            });
        </script>
    @endpush
</x-layouts.app>
