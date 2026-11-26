<x-layouts.app title="IoT Reports · Albay Park & Wildlife">
    <section class="shell py-8"><a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-[#318066]">← Staff
            dashboard</a>
        <div class="mt-4 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold tracking-[.18em] text-[#318066]">STAFF REPORTING</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight">Environmental reports</h1>
                <p class="mt-2 text-sm text-[#648177]">Latest recorded conditions from environment monitors.</p>
            </div>
            <form method="GET" class="flex gap-2"><select name="device_id"
                    class="rounded-xl border border-[#cbded0] bg-white px-3 py-2 text-sm">
                    <option value="">All devices</option>
                    @foreach ($devices as $device)
                        <option value="{{ $device->id }}" @selected($selectedDeviceId === $device->id)>{{ $device->device_uid }}
                        </option>
                    @endforeach
                </select>
                <button class="ghost-button px-4 py-2" type="submit">Filter</button>
            </form>
        </div>
        <div class="mt-7 grid gap-4 sm:grid-cols-3">
            <div class="card p-5">
                <p class="text-sm text-[#648177]">Readings in report</p>
                <p class="mt-2 text-3xl font-black">{{ $readingCount }}</p>
            </div>
            <div class="card p-5">
                <p class="text-sm text-[#648177]">Average temperature</p>
                <p class="mt-2 text-3xl font-black">{{ $averageTemperature ?? '—' }}<span class="text-base"> °C</span>
                </p>
            </div>
            <div class="card p-5">
                <p class="text-sm text-[#648177]">Average humidity</p>
                <p class="mt-2 text-3xl font-black">{{ $averageHumidity ?? '—' }}<span class="text-base"> %</span></p>
            </div>
        </div>
        <div class="mt-6 grid gap-6 lg:grid-cols-[1.3fr_.7fr]">
            <section class="card overflow-hidden">
                <div class="border-b border-[#e3eee5] px-6 py-5">
                    <h2 class="font-black">Latest readings</h2>
                </div>
                <div class="max-h-125 overflow-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="sticky top-0 bg-[#f7faf7] text-xs uppercase tracking-wider text-[#6c887d]">
                            <tr>
                                <th class="px-6 py-3">Time</th>
                                <th class="px-4 py-3">Enclosure</th>
                                <th class="px-4 py-3">Reading</th>
                                <th class="px-6 py-3">Value</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#eef3ef]">
                            @forelse($readings as $reading)
                                <tr>
                                    <td class="px-6 py-3 text-xs text-[#718c82]">
                                        {{ $reading->recorded_at->format('M j, H:i') }}</td>
                                    <td class="px-4 py-3 font-semibold">
                                        {{ $reading->device->enclosure?->name ?? 'Unassigned' }}</td>
                                    <td class="px-4 py-3 capitalize">{{ str_replace('_', ' ', $reading->type) }}</td>
                                    <td class="px-6 py-3 font-black">
                                        {{ $reading->value }}{{ $reading->type === 'temperature' ? ' °C' : ($reading->type === 'humidity' || $reading->type === 'water_level' ? '%' : ($reading->type === 'light' ? ' lux' : '')) }}
                                    </td>
                            </tr>@empty<tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-[#648177]">No readings match
                                        this report.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
            <aside class="card overflow-hidden">
                <div class="border-b border-[#e3eee5] px-6 py-5">
                    <h2 class="font-black">Active alerts</h2>
                </div>
                <div class="divide-y divide-[#eef3ef]">
                    @forelse($activeAlerts as $alert)
                        <div class="p-5">
                            <p class="font-black">{{ $alert->enclosure->name }}</p>
                            <p class="mt-1 text-sm leading-5 text-[#648177]">{{ $alert->message }}</p>
                            <p class="mt-2 text-xs font-bold text-[#8a5b00]">{{ strtoupper($alert->severity) }} ·
                                {{ $alert->triggered_at->diffForHumans() }}</p>
                    </div>@empty<p class="p-6 text-sm text-[#648177]">No active alerts.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </section>
</x-layouts.app>
