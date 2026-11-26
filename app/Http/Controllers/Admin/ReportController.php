<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\Device;
use App\Models\SensorReading;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $deviceId = $request->integer('device_id') ?: null;
        $readingQuery = SensorReading::query()->with('device.enclosure')->latest('recorded_at');

        if ($deviceId) {
            $readingQuery->where('device_id', $deviceId);
        }

        $readings = $readingQuery->take(100)->get();
        $temperatureReadings = $readings->where('type', 'temperature');
        $humidityReadings = $readings->where('type', 'humidity');

        return view('admin.reports.index', [
            'devices' => Device::query()->with('enclosure')->orderBy('name')->get(),
            'selectedDeviceId' => $deviceId,
            'readings' => $readings->take(50),
            'activeAlerts' => Alert::query()->with('enclosure')->whereNull('acknowledged_at')->latest('triggered_at')->get(),
            'readingCount' => $readings->count(),
            'averageTemperature' => $temperatureReadings->isNotEmpty() ? round($temperatureReadings->avg('value'), 1) : null,
            'averageHumidity' => $humidityReadings->isNotEmpty() ? round($humidityReadings->avg('value'), 1) : null,
        ]);
    }
}
