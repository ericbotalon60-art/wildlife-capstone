<x-layouts.app title="Enclosures · Albay Park & Wildlife">
    <section class="shell py-8"><a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-[#318066]">← Staff
            dashboard</a>
        <div class="mt-5 grid gap-6 lg:grid-cols-[.8fr_1.2fr]">
            <section class="card p-6">
                <p class="text-xs font-bold tracking-[.18em] text-[#318066]">PARK MANAGEMENT</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight">Add an enclosure</h1>
                <p class="mt-2 text-sm leading-6 text-[#648177]">Click the OSM map to drop its visitor-map pin, then save
                    the enclosure details.</p>
                @if (session('status'))
                    <p class="mt-5 rounded-xl bg-[#e7f6e9] p-3 text-sm font-semibold text-[#20713c]">
                        {{ session('status') }}</p>
                @endif
                <form method="POST" action="{{ route('admin.enclosures.store') }}" class="mt-6 space-y-4">
                    @csrf<label class="block text-sm font-bold">Enclosure name<input name="name"
                            value="{{ old('name') }}" required
                            class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal outline-none focus:ring-2 focus:ring-[#156f55]"></label><label
                        class="block text-sm font-bold">Description
                        <textarea name="description" rows="3"
                            class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal outline-none focus:ring-2 focus:ring-[#156f55]">{{ old('description') }}</textarea>
                    </label>
                    <div class="grid grid-cols-2 gap-3"><label class="block text-sm font-bold">Latitude<input
                                id="enclosure-latitude" name="latitude" value="{{ old('latitude') }}" required readonly
                                class="mt-2 w-full rounded-xl border border-[#cbded0] bg-[#f5faf6] px-3 py-2.5 font-normal"></label><label
                            class="block text-sm font-bold">Longitude<input id="enclosure-longitude" name="longitude"
                                value="{{ old('longitude') }}" required readonly
                                class="mt-2 w-full rounded-xl border border-[#cbded0] bg-[#f5faf6] px-3 py-2.5 font-normal"></label>
                    </div><label class="block text-sm font-bold">Status<select name="status"
                            class="mt-2 w-full rounded-xl border border-[#cbded0] bg-white px-3 py-2.5 font-normal">
                            <option value="open">Open</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="closed">Closed</option>
                        </select></label>
                    @if ($errors->any())
                        <p class="rounded-xl bg-red-50 p-3 text-sm font-semibold text-red-700">{{ $errors->first() }}
                        </p>
                    @endif
                    <button class="primary-button w-full" type="submit">Save enclosure pin</button>
                </form>
            </section>
            <section class="relative min-h-145 overflow-hidden rounded-[2rem] border border-[#c5dbcb]">
                <div id="enclosure-editor-map" class="absolute inset-0"></div>
                <div class="absolute left-4 top-4 z-[500] rounded-xl bg-white/95 px-3 py-2 text-xs font-bold shadow">
                    Click anywhere inside the park to place a pin.</div>
            </section>
        </div>
    </section>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const enclosures = {{ Illuminate\Support\Js::from($mapEnclosures) }};
                const map = L.map('enclosure-editor-map').setView([13.1575, 123.7304], 18);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 20,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);
                enclosures.forEach((item) => L.circleMarker([item.latitude, item.longitude], {
                    radius: 7,
                    color: '#fff',
                    weight: 2,
                    fillColor: '#156f55',
                    fillOpacity: 1
                }).addTo(map).bindPopup(`<strong>${item.name}</strong>`));
                let draftMarker;
                map.on('click', (event) => {
                    document.getElementById('enclosure-latitude').value = event.latlng.lat.toFixed(6);
                    document.getElementById('enclosure-longitude').value = event.latlng.lng.toFixed(6);
                    if (draftMarker) {
                        draftMarker.setLatLng(event.latlng);
                    } else {
                        draftMarker = L.marker(event.latlng).addTo(map);
                    }
                });
            });
        </script>
    @endpush
</x-layouts.app>
