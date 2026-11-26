<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\Animal;
use App\Models\Device;
use App\Models\Enclosure;
use App\Models\Poi;
use App\Models\SensorReading;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $enclosures = Enclosure::query()->with(['animals.species', 'device'])->orderBy('name')->get();

        return view('admin.dashboard', [
            'animalCount' => Animal::query()->count(),
            'enclosureCount' => Enclosure::query()->count(),
            'onlineDevices' => Device::query()->where('is_active', true)->count(),
            'alerts' => Alert::query()->with('enclosure')->whereNull('acknowledged_at')->latest('triggered_at')->take(4)->get(),
            'readings' => SensorReading::query()->with('device.enclosure')->latest('recorded_at')->take(6)->get(),
            'enclosures' => $enclosures,
            'mapEnclosures' => $enclosures->map(function (Enclosure $enclosure): array {
                return [
                    'name' => $enclosure->name,
                    'animal' => $enclosure->animals->first()?->species->common_name,
                    'emoji' => $enclosure->animals->first()?->cover_emoji,
                    'latitude' => (float) $enclosure->latitude,
                    'longitude' => (float) $enclosure->longitude,
                    'device' => $enclosure->device?->device_uid,
                    'battery' => $enclosure->device?->battery_pct,
                    'lastSeen' => $enclosure->device?->last_seen_at?->diffForHumans(),
                    'temperature' => $enclosure->device ? SensorReading::query()
                        ->where('device_id', $enclosure->device->id)
                        ->where('type', 'temperature')
                        ->latest('recorded_at')
                        ->value('value') : null,
                    'humidity' => $enclosure->device ? SensorReading::query()
                        ->where('device_id', $enclosure->device->id)
                        ->where('type', 'humidity')
                        ->latest('recorded_at')
                        ->value('value') : null,
                ];
            })->values(),
            'devices' => Device::query()->orderBy('name')->get(),
            'mapPois' => Poi::query()->where('is_visible', true)->orderBy('name')->get()->map(fn (Poi $poi): array => [
                'name' => $poi->name,
                'type' => $poi->type,
                'latitude' => (float) $poi->latitude,
                'longitude' => (float) $poi->longitude,
            ])->values(),
        ]);
    }
}
