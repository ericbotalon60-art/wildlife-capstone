<x-layouts.app title="IoT Device Emulator · Albay Park & Wildlife">
    <section class="shell py-8"><a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-[#318066]">← Staff
            dashboard</a>
        <div class="mt-5 grid gap-6 lg:grid-cols-[.85fr_1.15fr]">
            <section class="card p-6">
                <p class="text-xs font-bold tracking-[.18em] text-[#318066]">SIMULATED DEVICE CONSOLE</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight">IoT Device Emulator</h1>
                <p class="mt-2 text-sm leading-6 text-[#648177]">Submit exact environmental readings as if they came from
                    a physical enclosure device. Values immediately update the dashboard and reports.</p>
                @if (session('status'))
                    <p class="mt-5 rounded-xl bg-[#e7f6e9] p-3 text-sm font-semibold text-[#20713c]">✓
                        {{ session('status') }}</p>
                @endif
                <form method="POST" action="{{ route('admin.emulator.store') }}" class="mt-6 space-y-4">
                    @csrf<label class="block text-sm font-bold">Target device<select name="device_id" required
                            class="mt-2 w-full rounded-xl border border-[#cbded0] bg-white px-3 py-2.5 font-normal">
                            <option value="">Select an active device</option>
                            @foreach ($devices as $device)
                                <option value="{{ $device->id }}" @selected(old('device_id') == $device->id)>
                                    {{ $device->device_uid }} · {{ $device->enclosure?->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <div class="grid grid-cols-2 gap-3"><label class="block text-sm font-bold">Temperature °C<input
                                name="temperature" type="number" step="0.1" min="0" max="60"
                                value="{{ old('temperature', 30) }}" required
                                class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal"></label><label
                            class="block text-sm font-bold">Humidity %<input name="humidity" type="number"
                                step="0.1" min="0" max="100" value="{{ old('humidity', 76) }}" required
                                class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal"></label><label
                            class="block text-sm font-bold">Water level %<input name="water_level" type="number"
                                step="0.1" min="0" max="100" value="{{ old('water_level', 82) }}"
                                required
                                class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal"></label><label
                            class="block text-sm font-bold">Light / UV lux<input name="light" type="number"
                                min="0" max="80000" value="{{ old('light', 12000) }}" required
                                class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal"></label>
                    </div><label class="block text-sm font-bold">Battery %<input name="battery_pct" type="number"
                            min="0" max="100" value="{{ old('battery_pct', 95) }}" required
                            class="mt-2 w-full rounded-xl border border-[#cbded0] px-3 py-2.5 font-normal"></label>
                    @if ($errors->any())
                        <p class="rounded-xl bg-red-50 p-3 text-sm font-semibold text-red-700">{{ $errors->first() }}
                        </p>
                    @endif
                    <button class="primary-button w-full" type="submit">Send simulated readings</button>
                </form>
            </section>
            <section class="card p-6">
                <h2 class="text-xl font-black">How it works</h2>
                <div class="mt-5 space-y-4">
                    <div class="rounded-2xl bg-[#edf6ef] p-4">
                        <p class="font-black">1. Select a tagged device</p>
                        <p class="mt-1 text-sm text-[#648177]">Choose an active monitor assigned to an enclosure.</p>
                    </div>
                    <div class="rounded-2xl bg-[#edf6ef] p-4">
                        <p class="font-black">2. Set the conditions</p>
                        <p class="mt-1 text-sm text-[#648177]">Use realistic values or test a high temperature such as
                            40°C.</p>
                    </div>
                    <div class="rounded-2xl bg-[#fff8e8] p-4">
                        <p class="font-black text-[#805600]">3. Observe alerts</p>
                        <p class="mt-1 text-sm text-[#77551b]">A temperature above the species comfort limit creates an
                            active warning or critical alert.</p>
                    </div>
                </div><a class="ghost-button mt-6 w-full" href="{{ route('admin.reports.index') }}">Open reports →</a>
            </section>
        </div>
    </section>
</x-layouts.app>
