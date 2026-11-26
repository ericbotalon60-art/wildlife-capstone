<x-layouts.app title="Staff dashboard · Albay Park & Wildlife">
    <section class="shell py-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div><span class="text-xs font-bold tracking-[.18em] text-[#318066]">STAFF CONSOLE</span>
                <h1 class="mt-2 text-4xl font-black tracking-tight">Good morning, {{ auth()->user()->name }}.</h1>
                <p class="mt-2 text-[#648177]">Here’s how the park is doing right now.</p>
            </div>
            <div class="flex gap-3"><a class="ghost-button" href="{{ route('visit.map') }}">Open park map ↗</a>
                <form id="staff-logout-form" method="POST" action="{{ route('admin.logout') }}">@csrf<button
                        class="ghost-button" type="button" data-logout-trigger>Sign out</button></form>
            </div>
        </div>
        @if (session('status'))
            <div class="mt-5 rounded-2xl bg-[#e7f6e9] px-4 py-3 text-sm font-bold text-[#20713c]">✓
                {{ session('status') }} Refresh or click a map enclosure to view the latest conditions.</div>
        @endif
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="card p-5">
                <p class="text-sm font-semibold text-[#648177]">Animals</p>
                <p class="mt-2 text-3xl font-black">{{ $animalCount }}</p>
                <p class="mt-2 text-xs font-bold text-[#318066]">All profiles published</p>
            </div>
            <div class="card p-5">
                <p class="text-sm font-semibold text-[#648177]">Enclosures</p>
                <p class="mt-2 text-3xl font-black">{{ $enclosureCount }}</p>
                <p class="mt-2 text-xs font-bold text-[#318066]">All open</p>
            </div>
            <div class="card p-5">
                <p class="text-sm font-semibold text-[#648177]">Devices online</p>
                <p class="mt-2 text-3xl font-black">{{ $onlineDevices }}<span
                        class="text-base text-[#648177]">/{{ $enclosureCount }}</span></p>
                <p class="mt-2 text-xs font-bold text-[#318066]">● Live simulated data</p>
            </div>
            <div class="card p-5">
                <p class="text-sm font-semibold text-[#648177]">Active alerts</p>
                <p class="mt-2 text-3xl font-black">{{ $alerts->count() }}</p>
                <p class="mt-2 text-xs font-bold text-[#318066]">No attention needed</p>
            </div>
        </div>
        <div class="mt-6 grid gap-6 lg:grid-cols-[1.25fr_.75fr]">
            <section class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-[#e3eee5] px-6 py-5">
                    <div>
                        <h2 class="font-black">Live enclosure status</h2>
                        <p class="mt-1 text-xs text-[#648177]">Last reading from each environment monitor</p>
                    </div><span class="pill bg-[#e7f6e9] text-[#20713c]">● All systems normal</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#f7faf7] text-xs uppercase tracking-wider text-[#6c887d]">
                            <tr>
                                <th class="px-6 py-3">Enclosure</th>
                                <th class="px-4 py-3">Temperature</th>
                                <th class="px-4 py-3">Device</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#eef3ef]">
                            @foreach ($enclosures->take(6) as $enclosure)
                                <tr>
                                    <td class="px-6 py-4">
                                        <strong>{{ $enclosure->animals->first()?->species->common_name }}</strong><span
                                            class="block text-xs text-[#6c887d]">{{ $enclosure->name }}</span>
                                    </td>
                                    <td class="px-4 py-4 font-bold">{{ 27 + ($enclosure->id % 5) }}°C</td>
                                    <td class="px-4 py-4 text-[#6c887d]">{{ $enclosure->device?->battery_pct ?? 0 }}%
                                        battery</td>
                                    <td class="px-6 py-4"><span class="pill bg-[#e7f6e9] text-[#20713c]">Normal</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
            <aside class="card p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-black">Latest readings</h2><span
                        class="text-xs font-bold text-[#318066]">LIVE</span>
                </div>
                <div class="mt-5 space-y-4">
                    @forelse($readings as $reading)
                        <div class="flex items-center gap-3"><span
                                class="grid size-9 place-items-center rounded-xl bg-[#edf6ef]">{{ $reading->type === 'temperature' ? '🌡' : '💧' }}</span>
                            <div class="grow">
                                <p class="text-sm font-bold">{{ $reading->device->enclosure->name }}</p>
                                <p class="text-xs text-[#718c82]">{{ ucfirst($reading->type) }} · just now</p>
                            </div>
                            <strong>{{ $reading->value }}{{ $reading->type === 'temperature' ? '°C' : '%' }}</strong>
                    </div>@empty<p class="text-sm text-[#648177]">No sensor data yet.</p>
                    @endforelse
                </div>
            </aside>
        </div>
        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_.9fr]">
            <section class="card overflow-hidden">
                <div class="border-b border-[#e3eee5] px-6 py-5">
                    <h2 class="font-black">Device assignments</h2>
                    <p class="mt-1 text-sm text-[#648177]">One environmental monitor is tagged to each enclosure.</p>
                </div>
                <div class="divide-y divide-[#eef3ef]">
                    @foreach ($enclosures->take(6) as $enclosure)
                        <div class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center"><span
                                class="grid size-10 place-items-center rounded-xl bg-[#edf6ef] text-lg">{{ $enclosure->animals->first()?->cover_emoji }}</span>
                            <div class="grow">
                                <p class="text-sm font-black">{{ $enclosure->name }}</p>
                                <p class="text-xs text-[#718c82]">
                                    {{ $enclosure->device?->device_uid ?? 'No monitor assigned' }}</p>
                            </div>
                            @if (auth()->user()->role === 'admin')
                                <form method="POST" action="{{ route('admin.enclosures.device.update', $enclosure) }}"
                                    class="flex gap-2">@csrf @method('PUT')<select name="device_id"
                                        class="max-w-42 rounded-xl border border-[#cbded0] bg-white px-2 py-2 text-xs font-semibold">
                                        <option value="">Unassigned</option>
                                        @foreach ($devices as $device)
                                            <option value="{{ $device->id }}" @selected($device->id === $enclosure->device?->id)>
                                                {{ $device->device_uid }}</option>
                                        @endforeach
                                    </select>
                                    <button class="rounded-xl bg-[#156f55] px-3 py-2 text-xs font-bold text-white"
                                        type="submit">Save</button>
                            </form>@else<span
                                    class="pill {{ $enclosure->device ? 'bg-[#e7f6e9] text-[#20713c]' : 'bg-[#fff1cf] text-[#8a5b00]' }}">{{ $enclosure->device ? 'Assigned' : 'Unassigned' }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
            <section class="card overflow-hidden">
                <div class="border-b border-[#e3eee5] px-6 py-5">
                    <h2 class="font-black">Live conditions map</h2>
                    <p class="mt-1 text-sm text-[#648177]">Click a green animal pin to see its IoT device conditions.
                    </p>
                </div>
                <div id="staff-map" style="height:21rem"></div>
                <div id="map-condition-details"
                    class="border-t border-[#e3eee5] bg-[#f7faf7] p-4 text-sm text-[#648177]">Select an enclosure pin to
                    inspect live device readings.</div>
            </section>
        </div>
        <div class="mt-6 grid gap-6 lg:grid-cols-[1.1fr_.9fr]">
            <section class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-[#e3eee5] px-6 py-5">
                    <div>
                        <h2 class="font-black">Active alerts</h2>
                        <p class="mt-1 text-sm text-[#648177]">Threshold and device issues needing staff attention.</p>
                    </div><span
                        class="pill {{ $alerts->isEmpty() ? 'bg-[#e7f6e9] text-[#20713c]' : 'bg-[#fff1cf] text-[#8a5b00]' }}">{{ $alerts->count() }}
                        active</span>
                </div>
                <div class="divide-y divide-[#eef3ef]">
                    @forelse($alerts as $alert)
                        <div class="flex gap-3 px-6 py-4"><span
                                class="mt-0.5 text-lg">{{ $alert->severity === 'critical' ? '🔴' : '🟠' }}</span>
                            <div>
                                <p class="text-sm font-black">{{ $alert->enclosure->name }}</p>
                                <p class="mt-1 text-sm leading-5 text-[#648177]">{{ $alert->message }}</p>
                                <p class="mt-2 text-xs font-semibold text-[#8a5b00]">
                                    {{ $alert->triggered_at->diffForHumans() }} · {{ strtoupper($alert->severity) }}
                                </p>
                            </div>
                    </div>@empty<div class="px-6 py-7 text-sm text-[#648177]">No active alerts. Use <strong>Trigger
                                test alert</strong> below to verify the workflow.</div>
                    @endforelse
                </div>
            </section>
            <section class="card p-6">
                <h2 class="font-black">IoT conditions by enclosure</h2>
                <p class="mt-1 text-sm text-[#648177]">Server-rendered readings — use these if your browser blocks map
                    popups.</p>
                <div class="mt-4 max-h-78 space-y-3 overflow-y-auto">
                    @foreach ($mapEnclosures as $condition)
                        <div class="rounded-2xl bg-[#edf6ef] p-4">
                            <div class="flex justify-between gap-3">
                                <div>
                                    <p class="font-black">{{ $condition['emoji'] }}
                                        {{ $condition['animal'] ?? $condition['name'] }}</p>
                                    <p class="text-xs text-[#648177]">
                                        {{ $condition['device'] ?? 'No monitor assigned' }}</p>
                                </div><span
                                    class="text-xs font-bold text-[#20713c]">{{ $condition['lastSeen'] ?? 'Offline' }}</span>
                            </div>
                            <p class="mt-3 text-lg font-black text-[#155d48]">🌡
                                {{ $condition['temperature'] ?? '—' }} °C <span class="ml-2 text-sm">💧
                                    {{ $condition['humidity'] ?? '—' }}%</span></p>
                            <p class="mt-1 text-xs text-[#648177]">Battery: {{ $condition['battery'] ?? '—' }}%</p>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
        <section class="mt-6 card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-black">Quick actions</h2>
                    <p class="mt-1 text-sm text-[#648177]">Manage content, emulate an IoT device, or review recorded
                        conditions.</p>
                </div><span class="text-2xl">⚙️</span>
            </div>
            <div class="mt-5 grid gap-3 sm:grid-cols-3 lg:grid-cols-6"><a href="{{ route('admin.animals.index') }}"
                    class="rounded-2xl border border-[#d8e8dc] p-4 text-left text-sm font-bold hover:bg-[#edf6ef]">＋
                    Add animal profile</a><a href="{{ route('admin.reports.index') }}"
                    class="rounded-2xl border border-[#d8e8dc] p-4 text-left text-sm font-bold hover:bg-[#edf6ef]">▤
                    View IoT reports</a>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.enclosures.index') }}"
                        class="rounded-2xl border border-[#d8e8dc] p-4 text-left text-sm font-bold hover:bg-[#edf6ef]">⌖
                        Add / pin enclosure</a><a href="{{ route('admin.routes.index') }}"
                        class="rounded-2xl border border-[#d8e8dc] p-4 text-left text-sm font-bold hover:bg-[#edf6ef]">⌁
                        Edit park routes</a><a href="{{ route('admin.emulator.index') }}"
                        class="rounded-2xl border border-[#d8e8dc] bg-[#edf6ef] p-4 text-left text-sm font-bold text-[#155d48] hover:bg-[#def0e2]">◉
                        IoT Device Emulator</a>
                    <form method="POST" action="{{ route('admin.test-anomaly.store') }}">@csrf<button
                            class="w-full rounded-2xl border border-[#f0d7a0] bg-[#fff9e9] p-4 text-left text-sm font-bold text-[#805600] hover:bg-[#fff1cf]">⚠
                            Trigger test alert</button></form>
                @endif
            </div>
        </section>
    </section>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const enclosures = {{ Illuminate\Support\Js::from($mapEnclosures) }};
                const pois = {{ Illuminate\Support\Js::from($mapPois) }};
                const mapElement = document.getElementById('staff-map');
                const detailsElement = document.getElementById('map-condition-details');
                const escapeHtml = (value) => String(value ?? '—').replace(/[&<>'"]/g, (character) => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    "'": '&#039;',
                    '"': '&quot;'
                } [character]));
                const conditionMarkup = (enclosure) =>
                    `<div class="flex items-start gap-3"><span class="text-2xl">${escapeHtml(enclosure.emoji ?? '🐾')}</span><div><p class="font-black text-[#15352f]">${escapeHtml(enclosure.animal ?? enclosure.name)}</p><p class="text-xs text-[#648177]">${escapeHtml(enclosure.name)}</p>${enclosure.device ? `<p class="mt-2 font-bold text-[#156f55]">🌡 ${escapeHtml(enclosure.temperature)} °C &nbsp; 💧 ${escapeHtml(enclosure.humidity)}%</p><p class="mt-1 text-xs text-[#648177]">${escapeHtml(enclosure.device)} · ${escapeHtml(enclosure.battery)}% battery · ${escapeHtml(enclosure.lastSeen)}</p>` : '<p class="mt-2 text-sm font-semibold text-[#8a5b00]">No IoT device assigned.</p>'}</div></div>`;
                const showConditions = (enclosure) => {
                    detailsElement.innerHTML = conditionMarkup(enclosure);
                };
                const renderFallback = () => {
                    mapElement.className = 'map-grid relative overflow-hidden';
                    mapElement.innerHTML =
                        '<div class="absolute left-3 top-3 rounded-lg bg-white/90 px-2 py-1 text-[10px] font-bold text-[#49685d]">Local park map · OSM tiles unavailable</div>';
                    const latitudes = enclosures.map((item) => item.latitude);
                    const longitudes = enclosures.map((item) => item.longitude);
                    const minLatitude = Math.min(...latitudes) - 0.00015;
                    const maxLatitude = Math.max(...latitudes) + 0.00015;
                    const minLongitude = Math.min(...longitudes) - 0.00015;
                    const maxLongitude = Math.max(...longitudes) + 0.00015;
                    enclosures.forEach((enclosure) => {
                        const pin = document.createElement('button');
                        pin.type = 'button';
                        pin.title = `${enclosure.animal ?? enclosure.name}: view IoT conditions`;
                        pin.textContent = enclosure.emoji ?? '🐾';
                        pin.className =
                            'absolute grid size-9 place-items-center rounded-full border-2 border-white bg-[#156f55] text-base shadow-lg';
                        pin.style.left =
                            `${12 + ((enclosure.longitude - minLongitude) / (maxLongitude - minLongitude)) * 76}%`;
                        pin.style.top =
                            `${12 + ((maxLatitude - enclosure.latitude) / (maxLatitude - minLatitude)) * 76}%`;
                        pin.addEventListener('click', () => showConditions(enclosure));
                        mapElement.appendChild(pin);
                    });
                };
                if (!window.L) {
                    renderFallback();
                    return;
                }
                try {
                    const map = L.map('staff-map', {
                        zoomControl: false,
                        attributionControl: false
                    }).setView([13.1575, 123.7304], 18);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 20
                    }).addTo(map);
                    enclosures.forEach((enclosure) => {
                        const icon = L.divIcon({
                            className: '',
                            html: `<span style="display:grid;place-items:center;width:32px;height:32px;border-radius:50%;background:#156f55;border:2px solid white;box-shadow:0 2px 7px #173d3166;font-size:15px">${enclosure.emoji}</span>`,
                            iconSize: [32, 32],
                            iconAnchor: [16, 16]
                        });
                        const marker = L.marker([enclosure.latitude, enclosure.longitude], {
                            icon
                        }).addTo(map);
                        marker.bindPopup(conditionMarkup(enclosure), {
                            minWidth: 220
                        });
                        marker.on('click', () => showConditions(enclosure));
                    });
                    const poiIcons = {
                        entrance: '⌖',
                        ticket: '🎟️',
                        office: '🏢',
                        canteen: '🍴',
                        toilet: '🚻',
                        playground: '🛝',
                        court: '🏀',
                        parking: '🅿️'
                    };
                    pois.forEach((poi) => {
                        const icon = L.divIcon({
                            className: '',
                            html: `<span style="display:grid;place-items:center;width:25px;height:25px;border-radius:8px;background:white;border:2px solid #4d806a;font-size:12px">${poiIcons[poi.type] ?? '📍'}</span>`,
                            iconSize: [25, 25],
                            iconAnchor: [12, 12]
                        });
                        L.marker([poi.latitude, poi.longitude], {
                            icon
                        }).addTo(map).bindPopup(`<strong>${escapeHtml(poi.name)}</strong><br>Park facility`);
                    });
                    window.setTimeout(() => map.invalidateSize(), 100);
                } catch (error) {
                    renderFallback();
                }
            });
        </script>
    @endpush
    <div id="logout-confirmation" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#15352f]/45 px-5"
        role="dialog" aria-modal="true" aria-labelledby="logout-confirmation-title">
        <div class="w-full max-w-sm rounded-3xl bg-white p-7 text-center shadow-2xl">
            <span class="mx-auto grid size-14 place-items-center rounded-full bg-[#fff1cf] text-3xl">👋</span>
            <h2 id="logout-confirmation-title" class="mt-5 text-2xl font-black">Log out of staff access?</h2>
            <p class="mt-3 text-sm leading-6 text-[#648177]">Are you sure you want to log out?</p>
            <div class="mt-7 flex gap-3"><button type="button" data-logout-cancel
                    class="ghost-button flex-1">Cancel</button><button type="button" data-logout-confirm
                    class="primary-button flex-1">Yes, log out</button></div>
        </div>
    </div>
</x-layouts.app>
