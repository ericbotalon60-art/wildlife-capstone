<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Enclosure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeviceAssignmentController extends Controller
{
    public function update(Request $request, Enclosure $enclosure): RedirectResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $validated = $request->validate([
            'device_id' => ['nullable', 'integer', 'exists:devices,id'],
        ]);

        DB::transaction(function () use ($enclosure, $validated): void {
            Device::query()->where('enclosure_id', $enclosure->id)->update(['enclosure_id' => null]);

            if ($validated['device_id'] ?? null) {
                Device::query()->whereKey($validated['device_id'])->update([
                    'enclosure_id' => $enclosure->id,
                    'is_active' => true,
                ]);
            }
        });

        return back()->with('status', "Device assignment updated for {$enclosure->name}.");
    }
}
