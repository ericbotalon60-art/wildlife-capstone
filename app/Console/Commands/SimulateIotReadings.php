<?php

namespace App\Console\Commands;

use App\Services\Iot\SensorSimulator;
use Illuminate\Console\Command;

class SimulateIotReadings extends Command
{
    protected $signature = 'iot:simulate';

    protected $description = 'Write a simulated environmental reading for every active enclosure device';

    /**
     * Execute the console command.
     */
    public function handle(SensorSimulator $sensorSimulator): int
    {
        $deviceCount = $sensorSimulator->simulate();

        $this->info("Simulated readings for {$deviceCount} devices.");

        return self::SUCCESS;
    }
}
