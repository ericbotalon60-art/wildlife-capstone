<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Iot\SensorSimulator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SimulationController extends Controller
{
    public function store(Request $request, SensorSimulator $sensorSimulator): RedirectResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $deviceCount = $sensorSimulator->simulate();

        return back()->with('status', "Simulation completed for {$deviceCount} active devices.");
    }
}
