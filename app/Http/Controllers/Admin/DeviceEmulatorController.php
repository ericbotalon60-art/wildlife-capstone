<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmulateDeviceRequest;
use App\Models\Device;
use App\Models\SensorReading;
use App\Services\Iot\AlertEvaluator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class DeviceEmulatorController extends Controller
{
    public function index(): View
    {
        abort_unless(request()->user()?->role === 'admin', 403);

        return view('admin.emulator.index', [
            'devices' => Device::query()->with('enclosure.animals.species')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(EmulateDeviceRequest $request, AlertEvaluator $alertEvaluator): RedirectResponse
    {
        $validated = $request->validated();
        $device = Device::query()->with('enclosure')->findOrFail($validated['device_id']);

        foreach (['temperature', 'humidity', 'water_level', 'light'] as $type) {
            SensorReading::query()->create([
                'device_id' => $device->id,
                'type' => $type,
                'value' => $validated[$type],
                'recorded_at' => now(),
            ]);
        }

        $device->forceFill([
            'battery_pct' => $validated['battery_pct'],
            'last_seen_at' => now(),
        ])->save();
        $alertEvaluator->evaluateTemperature($device, (float) $validated['temperature']);

        return back()->with('status', "Custom readings saved for {$device->name}.");
    }
}
