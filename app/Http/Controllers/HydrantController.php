<?php

namespace App\Http\Controllers;

use App\Http\Requests\HydrantRequest;
use App\Models\Hydrant;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HydrantController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'status', 'location_id']);

        $hydrants = Hydrant::query()
            ->with('location')
            ->where('is_active', ($filters['status'] ?? 'aktif') !== 'nonaktif')
            ->when($filters['location_id'] ?? null, fn ($query, $id) => $query->where('location_id', $id))
            ->when($filters['q'] ?? null, fn ($query, $term) => $query->where(fn ($query) => $query
                ->whereLike('code', "%{$term}%")
                ->orWhereLike('brand', "%{$term}%")
                ->orWhereLike('serial_number', "%{$term}%")
                ->orWhereHas('location', fn ($location) => $location
                    ->whereLike('building', "%{$term}%")
                    ->orWhereLike('area', "%{$term}%"))))
            ->orderBy('code')
            ->paginate(15)
            ->withQueryString();

        return view('hydrants.index', compact('hydrants', 'filters'));
    }

    public function create(): View
    {
        return view('hydrants.form', $this->formData(new Hydrant([
            'code' => Hydrant::suggestCode(),
            'is_active' => true,
        ])));
    }

    public function store(HydrantRequest $request): RedirectResponse
    {
        $hydrant = Hydrant::create($request->validated());

        return redirect()->route('hydrants.index')->with('success', "Hydrant {$hydrant->code} berhasil ditambahkan.");
    }

    public function edit(Hydrant $hydrant): View
    {
        return view('hydrants.form', $this->formData($hydrant));
    }

    public function update(HydrantRequest $request, Hydrant $hydrant): RedirectResponse
    {
        $hydrant->update($request->validated());

        return redirect()->route('hydrants.index')->with('success', "Data Hydrant {$hydrant->code} berhasil diperbarui.");
    }

    private function formData(Hydrant $hydrant): array
    {
        return [
            'hydrant' => $hydrant,
            'locations' => Location::orderBy('building')->orderBy('area')->get(),
        ];
    }
}
