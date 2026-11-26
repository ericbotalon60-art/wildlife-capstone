<?php

namespace App\Services\Iot;

use App\Models\Device;
use App\Models\SensorReading;

class SensorSimulator
{
    public function __construct(private AlertEvaluator $alertEvaluator) {}

    public function simulate(): int
    {
        $devices = Device::query()->where('is_active', true)->where('is_simulated', true)->get();

        foreach ($devices as $device) {
            $hour = (int) now()->format('G');
            $temperature = 28 + (sin(($hour - 7) * M_PI / 12) * 4) + random_int(-8, 8) / 10;
            $humidity = 79 - (($temperature - 28) * 3) + random_int(-30, 30) / 10;
            SensorReading::query()->create(['device_id' => $device->id, 'type' => 'temperature', 'value' => round($temperature, 1), 'recorded_at' => now()]);
            SensorReading::query()->create(['device_id' => $device->id, 'type' => 'humidity', 'value' => round($humidity, 1), 'recorded_at' => now()]);
            $this->alertEvaluator->evaluateTemperature($device, $temperature);
            $device->forceFill(['battery_pct' => random_int(78, 100), 'last_seen_at' => now()])->save();
        }

        return $devices->count();
    }
}
