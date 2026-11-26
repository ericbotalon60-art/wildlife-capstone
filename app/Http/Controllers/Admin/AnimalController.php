<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnimalRequest;
use App\Models\Animal;
use App\Models\Enclosure;
use App\Models\Species;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class AnimalController extends Controller
{
    public function index(): View
    {
        return view('admin.animals.index', [
            'animals' => Animal::query()->with(['species', 'enclosure'])->latest()->get(),
            'enclosures' => Enclosure::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreAnimalRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $species = Species::query()->firstOrCreate(
            ['common_name' => $validated['common_name']],
            [
                'scientific_name' => $validated['scientific_name'] ?? null,
                'description' => $validated['description'] ?? null,
                'diet' => $validated['diet'] ?? null,
                'habitat' => $validated['habitat'] ?? null,
                'conservation_status' => $validated['conservation_status'] ?? null,
            ],
        );

        Animal::query()->create([
            'enclosure_id' => $validated['enclosure_id'],
            'species_id' => $species->id,
            'slug' => Str::slug($validated['common_name']).'-'.Str::lower(Str::random(5)),
            'description' => $validated['description'] ?? null,
            'cover_emoji' => $validated['cover_emoji'],
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.animals.index')->with('status', 'Animal profile added successfully.');
    }
}
