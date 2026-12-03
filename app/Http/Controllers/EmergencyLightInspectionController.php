<?php

namespace App\Http\Controllers;

use App\Enums\CheckResult;
use App\Enums\Condition;
use App\Http\Requests\InspectionRequest;
use App\Models\ChecklistItem;
use App\Models\EmergencyLight;
use App\Services\InspectionRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmergencyLightInspectionController extends Controller
{
    public function create(EmergencyLight $light): View
    {
        abort_unless($light->is_active, 404);

        return view('lights.inspect', [
            'light' => $light->load('location', 'latestInspection'),
            'items' => ChecklistItem::active()->forCategory($light->type->checklistCategory())->get(),
            'conditions' => Condition::cases(),
            'results' => CheckResult::cases(),
        ]);
    }

    public function store(InspectionRequest $request, EmergencyLight $light, InspectionRecorder $recorder): RedirectResponse
    {
        abort_unless($light->is_active, 404);

        $inspection = $recorder->record(
            subject: $light,
            inspector: $request->user(),
            condition: Condition::from($request->validated('condition')),
            results: $request->validated('results', []),
            notes: $request->validated('notes'),
            photos: $request->file('photos', []),
            latitude: $request->validated('latitude'),
            longitude: $request->validated('longitude'),
        );

        return redirect()
            ->route('inspections.show', $inspection)
            ->with('success', "Pengecekan {$light->code} tersimpan. Terima kasih!");
    }
}
