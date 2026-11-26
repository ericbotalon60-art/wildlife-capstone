<?php

namespace App\Services\Iot;

use App\Models\Alert;
use App\Models\Device;

class AlertEvaluator
{
    public function evaluateTemperature(Device $device, float $temperature): void
    {
        $device->loadMissing('enclosure.animals.species');
        $species = $device->enclosure?->animals->first()?->species;

        if (! $species?->temp_max || $temperature <= $species->temp_max) {
            return;
        }

        Alert::query()->firstOrCreate(
            [
                'device_id' => $device->id,
                'message' => "Temperature is {$temperature}°C, above {$species->common_name}'s {$species->temp_max}°C comfort limit.",
                'acknowledged_at' => null,
            ],
            [
                'enclosure_id' => $device->enclosure_id,
                'severity' => $temperature >= ((float) $species->temp_max + 3) ? 'critical' : 'warning',
                'triggered_at' => now(),
            ],
        );
    }
}
