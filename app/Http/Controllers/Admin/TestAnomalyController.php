<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\SensorReading;
use App\Services\Iot\AlertEvaluator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestAnomalyController extends Controller
{
    public function store(Request $request, AlertEvaluator $alertEvaluator): RedirectResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $device = Device::query()->where('is_active', true)->whereNotNull('enclosure_id')->firstOrFail();
        $temperature = 40.0;
        SensorReading::query()->create(['device_id' => $device->id, 'type' => 'temperature', 'value' => $temperature, 'recorded_at' => now()]);
        $alertEvaluator->evaluateTemperature($device, $temperature);

        return back()->with('status', "Test anomaly sent to {$device->enclosure->name}. Check Active alerts.");
    }
}
