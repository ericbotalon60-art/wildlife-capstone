<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnclosureRequest;
use App\Models\Enclosure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class EnclosureController extends Controller
{
    public function index(): View
    {
        abort_unless(request()->user()?->role === 'admin', 403);

        $enclosures = Enclosure::query()->with('animals.species')->orderBy('name')->get();

        return view('admin.enclosures.index', [
            'enclosures' => $enclosures,
            'mapEnclosures' => $enclosures->map(fn (Enclosure $enclosure): array => [
                'name' => $enclosure->name,
                'latitude' => (float) $enclosure->latitude,
                'longitude' => (float) $enclosure->longitude,
                'animal' => $enclosure->animals->first()?->species->common_name,
            ])->values(),
        ]);
    }

    public function store(StoreEnclosureRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $slug = Str::slug($validated['name']);

        Enclosure::query()->create([
            ...$validated,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.enclosures.index')->with('status', 'Enclosure created and pinned on the park map.');
    }
}
