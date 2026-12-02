<?php

namespace App\Http\Controllers;

use App\Enums\CheckResult;
use App\Enums\Condition;
use App\Http\Requests\InspectionRequest;
use App\Models\ChecklistItem;
use App\Models\Extinguisher;
use App\Models\Inspection;
use App\Services\InspectionRecorder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InspectionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'month', 'condition']);

        return view('inspections.index', [
            'inspections' => $this->filtered($filters)
                ->with(['extinguisher.location', 'inspector'])
                ->paginate(20)
                ->withQueryString(),
            'filters' => $filters,
            'conditions' => Condition::cases(),
        ]);
    }

    public function show(Inspection $inspection): View
    {
        $inspection->load(['extinguisher.location', 'extinguisher.type', 'inspector', 'results.checklistItem', 'photos']);

        return view('inspections.show', compact('inspection'));
    }

    public function create(Extinguisher $extinguisher): View
    {
        abort_unless($extinguisher->is_active, 404);

        return view('inspections.create', [
            'extinguisher' => $extinguisher->load('type', 'location', 'latestInspection'),
            'items' => ChecklistItem::active()->get(),
            'conditions' => Condition::cases(),
            'results' => CheckResult::cases(),
        ]);
    }

    public function store(InspectionRequest $request, Extinguisher $extinguisher, InspectionRecorder $recorder): RedirectResponse
    {
        $inspection = $recorder->record(
            extinguisher: $extinguisher,
            inspector: $request->user(),
            condition: Condition::from($request->validated('condition')),
            results: $request->validated('results'),
            notes: $request->validated('notes'),
            photos: $request->file('photos', []),
            latitude: $request->validated('latitude'),
            longitude: $request->validated('longitude'),
        );

        return redirect()
            ->route('inspections.show', $inspection)
            ->with('success', "Pengecekan {$extinguisher->code} tersimpan. Terima kasih!");
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $request->only(['q', 'month', 'condition']);
        $filename = 'inspeksi-apar-'.($filters['month'] ?? now()->format('Y-m')).'.csv';

        return response()->streamDownload(function () use ($filters) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal', 'Kode APAR', 'Lokasi', 'Petugas', 'Kondisi', 'Catatan']);

            $this->filtered($filters)
                ->with(['extinguisher.location', 'inspector'])
                ->lazy()
                ->each(fn (Inspection $i) => fputcsv($out, [
                    $i->inspected_at->format('Y-m-d H:i'),
                    $i->extinguisher->code,
                    $i->extinguisher->location?->label(),
                    $i->inspector->name,
                    $i->condition->label(),
                    $i->notes,
                ]));

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filtered(array $filters): Builder
    {
        return Inspection::query()
            ->when($filters['month'] ?? null, function (Builder $q, string $month) {
                $start = now()->createFromFormat('Y-m', $month)->startOfMonth();
                $q->whereBetween('inspected_at', [$start, $start->copy()->endOfMonth()]);
            })
            ->when($filters['condition'] ?? null, fn (Builder $q, string $c) => $q->where('condition', $c))
            ->when($filters['q'] ?? null, fn (Builder $q, string $term) => $q->whereHas(
                'extinguisher', fn (Builder $e) => $e->search($term)
            ))
            ->latest('inspected_at');
    }
}
