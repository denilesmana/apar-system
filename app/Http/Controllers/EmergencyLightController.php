<?php

namespace App\Http\Controllers;

use App\Enums\Condition;
use App\Enums\LightType;
use App\Http\Requests\EmergencyLightRequest;
use App\Models\EmergencyLight;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmergencyLightController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'type', 'location', 'condition', 'inspection', 'status']);

        $lights = EmergencyLight::query()
            ->with('location')
            ->where('is_active', ($filters['status'] ?? 'aktif') !== 'nonaktif')
            ->filter($filters)
            ->orderBy('code')
            ->paginate(15)
            ->withQueryString();

        return view('lights.index', [
            'lights' => $lights,
            'filters' => $filters,
            'types' => LightType::cases(),
            'locations' => Location::orderBy('building')->orderBy('area')->get(),
            'conditions' => Condition::cases(),
        ]);
    }

    public function show(EmergencyLight $light): View
    {
        $light->load([
            'location',
            'inspections' => fn ($q) => $q->with('inspector')->limit(10),
        ]);

        return view('lights.show', compact('light'));
    }

    public function create(Request $request): View
    {
        $type = LightType::tryFrom((string) $request->query('type')) ?? LightType::Emergency;

        return view('lights.form', $this->formData(new EmergencyLight([
            'type' => $type,
            'code' => EmergencyLight::suggestCode($type),
            'is_active' => true,
        ])));
    }

    public function store(EmergencyLightRequest $request): RedirectResponse
    {
        $light = EmergencyLight::create($request->validated());

        return redirect()
            ->route('lights.show', $light)
            ->with('success', "{$light->type->label()} {$light->code} berhasil ditambahkan.");
    }

    public function edit(EmergencyLight $light): View
    {
        return view('lights.form', $this->formData($light));
    }

    public function update(EmergencyLightRequest $request, EmergencyLight $light): RedirectResponse
    {
        $light->update($request->validated());

        return redirect()
            ->route('lights.show', $light)
            ->with('success', "Data {$light->code} berhasil diperbarui.");
    }

    private function formData(EmergencyLight $light): array
    {
        return [
            'light' => $light,
            'types' => LightType::cases(),
            'suggestedCodes' => collect(LightType::cases())
                ->mapWithKeys(fn (LightType $t) => [$t->value => EmergencyLight::suggestCode($t)]),
            'locations' => Location::orderBy('building')->orderBy('area')->get(),
        ];
    }
}
