<?php

namespace App\Http\Controllers;

use App\Enums\ChecklistCategory;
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
    /** Pilihan filter jenis alat di halaman riwayat. */
    public const SUBJECTS = [
        'apar' => 'APAR',
        'emergency' => 'Lampu Emergency',
        'exit_sign' => 'Exit Sign',
    ];

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'month', 'condition', 'subject']);

        return view('inspections.index', [
            'inspections' => $this->filtered($filters)
                ->with([...Inspection::SUBJECT_RELATIONS, 'inspector'])
                ->paginate(20)
                ->withQueryString(),
            'filters' => $filters,
            'conditions' => Condition::cases(),
            'subjects' => self::SUBJECTS,
        ]);
    }

    public function show(Inspection $inspection): View
    {
        $inspection->load([...Inspection::SUBJECT_RELATIONS, 'extinguisher.type', 'inspector', 'results.checklistItem', 'photos']);

        return view('inspections.show', compact('inspection'));
    }

    public function create(Extinguisher $extinguisher): View
    {
        abort_unless($extinguisher->is_active, 404);

        return view('inspections.create', [
            'extinguisher' => $extinguisher->load('type', 'location', 'latestInspection'),
            'items' => ChecklistItem::active()->forCategory(ChecklistCategory::Apar)->get(),
            'conditions' => Condition::cases(),
            'results' => CheckResult::cases(),
        ]);
    }

    public function store(InspectionRequest $request, Extinguisher $extinguisher, InspectionRecorder $recorder): RedirectResponse
    {
        abort_unless($extinguisher->is_active, 404);

        $inspection = $recorder->record(
            subject: $extinguisher,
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
            ->with('success', "Pengecekan {$extinguisher->code} tersimpan. Terima kasih!");
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $request->only(['q', 'month', 'condition', 'subject']);
        $filename = 'inspeksi-'.($filters['subject'] ?? 'semua').'-'.($filters['month'] ?? now()->format('Y-m')).'.csv';

        return response()->streamDownload(function () use ($filters) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal', 'Jenis alat', 'Kode', 'Lokasi', 'Petugas', 'Kondisi', 'Catatan']);

            $this->filtered($filters)
                ->with([...Inspection::SUBJECT_RELATIONS, 'inspector'])
                ->lazy()
                ->each(fn (Inspection $i) => fputcsv($out, [
                    $i->inspected_at->format('Y-m-d H:i'),
                    $i->subjectLabel(),
                    $i->subject()->code,
                    $i->subject()->location?->label(),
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
            ->forSubject($filters['subject'] ?? null)
            ->when($filters['month'] ?? null, function (Builder $q, string $month) {
                $start = now()->createFromFormat('Y-m', $month)->startOfMonth();
                $q->whereBetween('inspected_at', [$start, $start->copy()->endOfMonth()]);
            })
            ->when($filters['condition'] ?? null, fn (Builder $q, string $c) => $q->where('condition', $c))
            ->when($filters['q'] ?? null, fn (Builder $q, string $term) => $q->where(fn (Builder $q) => $q
                ->whereHas('extinguisher', fn (Builder $e) => $e->search($term))
                ->orWhereHas('emergencyLight', fn (Builder $l) => $l->search($term))))
            ->latest('inspected_at');
    }
}
