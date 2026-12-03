<?php

namespace App\Http\Controllers;

use App\Http\Requests\LocationRequest;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $locations = Location::query()
            ->withCount([
                'extinguishers' => fn ($q) => $q->active(),
                'hydrants' => fn ($q) => $q->where('is_active', true),
                'emergencyLights' => fn ($q) => $q->active(),
            ])
            ->when($request->q, fn ($q, $term) => $q->whereLike('building', "%{$term}%")->orWhereLike('area', "%{$term}%"))
            ->orderBy('building')
            ->orderBy('floor')
            ->orderBy('area')
            ->paginate(20)
            ->withQueryString();

        return view('locations.index', compact('locations'));
    }

    public function create(): View
    {
        return view('locations.form', ['location' => new Location]);
    }

    public function store(LocationRequest $request): RedirectResponse
    {
        Location::create($request->validated());

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(Location $location): View
    {
        return view('locations.form', compact('location'));
    }

    public function update(LocationRequest $request, Location $location): RedirectResponse
    {
        $location->update($request->validated());

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->extinguishers()->exists() || $location->hydrants()->exists() || $location->emergencyLights()->exists()) {
            return back()->with('error', 'Lokasi masih dipakai oleh APAR, Hydrant, atau lampu darurat. Pindahkan asetnya dulu.');
        }

        $location->delete();

        return redirect()->route('locations.index')->with('success', 'Lokasi dihapus.');
    }
}
