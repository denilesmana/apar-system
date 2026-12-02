<?php

namespace App\Http\Controllers;

use App\Enums\Condition;
use App\Enums\ExpiryStatus;
use App\Http\Requests\ExtinguisherRequest;
use App\Models\Extinguisher;
use App\Models\ExtinguisherType;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExtinguisherController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'location', 'type', 'condition', 'expiry', 'inspection', 'status']);

        $extinguishers = Extinguisher::query()
            ->with(['type', 'location'])
            ->where('is_active', ($filters['status'] ?? 'aktif') !== 'nonaktif')
            ->filter($filters)
            ->orderBy('code')
            ->paginate(15)
            ->withQueryString();

        return view('extinguishers.index', [
            'extinguishers' => $extinguishers,
            'filters' => $filters,
            'locations' => Location::orderBy('building')->orderBy('area')->get(),
            'types' => ExtinguisherType::orderBy('name')->get(),
            'conditions' => Condition::cases(),
            'expiryStatuses' => ExpiryStatus::cases(),
        ]);
    }

    public function show(Extinguisher $extinguisher): View
    {
        $extinguisher->load([
            'type',
            'location',
            'inspections' => fn ($q) => $q->with('inspector')->limit(10),
            'maintenances' => fn ($q) => $q->with('user')->limit(10),
        ]);

        return view('extinguishers.show', compact('extinguisher'));
    }

    public function create(): View
    {
        return view('extinguishers.form', $this->formData(new Extinguisher([
            'code' => Extinguisher::suggestCode(),
            'is_active' => true,
        ])));
    }

    public function store(ExtinguisherRequest $request): RedirectResponse
    {
        $extinguisher = Extinguisher::create($request->validated());

        return redirect()
            ->route('extinguishers.show', $extinguisher)
            ->with('success', "APAR {$extinguisher->code} berhasil ditambahkan. QR-nya sudah siap dicetak.");
    }

    public function edit(Extinguisher $extinguisher): View
    {
        return view('extinguishers.form', $this->formData($extinguisher));
    }

    public function update(ExtinguisherRequest $request, Extinguisher $extinguisher): RedirectResponse
    {
        $extinguisher->update($request->validated());

        return redirect()
            ->route('extinguishers.show', $extinguisher)
            ->with('success', 'Data APAR berhasil diperbarui.');
    }

    private function formData(Extinguisher $extinguisher): array
    {
        return [
            'extinguisher' => $extinguisher,
            'locations' => Location::orderBy('building')->orderBy('area')->get(),
            'types' => ExtinguisherType::orderBy('name')->get(),
        ];
    }
}
