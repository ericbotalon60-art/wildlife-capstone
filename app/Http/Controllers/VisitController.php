<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Enclosure;
use App\Models\Poi;
use App\Models\SensorReading;
use App\Services\Gis\ParkRoutePlanner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    public function landing(): View
    {
        return view('visit.landing', ['animalCount' => Animal::query()->where('is_published', true)->count(), 'enclosureCount' => Enclosure::query()->where('status', 'open')->count()]);
    }

    public function directory(): View
    {
        return view('visit.directory', ['animals' => Animal::query()->with(['species', 'enclosure'])->where('is_published', true)->orderBy('id')->get()]);
    }

    public function show(Animal $animal): View
    {
        abort_unless($animal->is_published, 404);
        $animal->load(['species', 'enclosure.device']);
        $latestReading = $animal->enclosure->device ? SensorReading::query()->whereBelongsTo($animal->enclosure->device)->where('type', 'temperature')->latest('recorded_at')->first() : null;

        return view('visit.show', compact('animal', 'latestReading'));
    }

    public function map(Request $request, ParkRoutePlanner $parkRoutePlanner, ?Animal $animal = null): View
    {
        $animals = Animal::query()->with(['species', 'enclosure'])->where('is_published', true)->orderBy('id')->get();
        $selectedAnimal = $animal?->load(['species', 'enclosure']);
        $pois = Poi::query()->where('is_visible', true)->orderBy('name')->get();
        $origin = $this->routeOrigin($request);

        return view('visit.map', [
            'animals' => $animals,
            'selectedAnimal' => $selectedAnimal,
            'mapEnclosures' => $animals->map(function (Animal $animal): array {
                return [
                    'name' => $animal->species->common_name,
                    'emoji' => $animal->cover_emoji,
                    'latitude' => (float) $animal->enclosure->latitude,
                    'longitude' => (float) $animal->enclosure->longitude,
                    'url' => route('visit.map', $animal),
                ];
            })->values(),
            'mapSelectedAnimal' => $selectedAnimal ? [
                'name' => $selectedAnimal->species->common_name,
                'emoji' => $selectedAnimal->cover_emoji,
                'latitude' => (float) $selectedAnimal->enclosure->latitude,
                'longitude' => (float) $selectedAnimal->enclosure->longitude,
            ] : null,
            'route' => $selectedAnimal ? $parkRoutePlanner->routeTo($selectedAnimal->enclosure, $selectedAnimal->species->common_name, $origin) : null,
            'mapPois' => $pois->map(fn (Poi $poi): array => [
                'name' => $poi->name,
                'type' => $poi->type,
                'latitude' => (float) $poi->latitude,
                'longitude' => (float) $poi->longitude,
            ])->values(),
        ]);
    }

    /**
     * @return array{0: float, 1: float}|null
     */
    private function routeOrigin(Request $request): ?array
    {
        $latitude = $request->query('latitude');
        $longitude = $request->query('longitude');

        if (! is_numeric($latitude) || ! is_numeric($longitude)) {
            return null;
        }

        $latitude = (float) $latitude;
        $longitude = (float) $longitude;

        if ($latitude < 13.156 || $latitude > 13.160 || $longitude < 123.729 || $longitude > 123.732) {
            return null;
        }

        return [$latitude, $longitude];
    }
}
