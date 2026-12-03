<?php

namespace App\Http\Controllers;

use App\Enums\Condition;
use App\Enums\LightType;
use App\Models\EmergencyLight;
use App\Models\Extinguisher;
use App\Models\Inspection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $active = Extinguisher::active();

        $total = (clone $active)->count();
        $inspectedThisMonth = $total - (clone $active)->uninspectedThisMonth()->count();

        $conditions = (clone $active)
            ->selectRaw('last_condition, count(*) as total')
            ->groupBy('last_condition')
            ->pluck('total', 'last_condition');

        $breakdown = collect(Condition::cases())
            ->map(fn (Condition $c) => ['label' => $c->label(), 'tone' => $c->tone(), 'total' => (int) ($conditions[$c->value] ?? 0)])
            ->push(['label' => 'Belum pernah dicek', 'tone' => 'slate', 'total' => (int) ($conditions[''] ?? 0)]);

        return view('dashboard', [
            'stats' => [
                'total' => $total,
                'good' => (int) ($conditions[Condition::Baik->value] ?? 0),
                'attention' => (int) (($conditions[Condition::PerluPerbaikan->value] ?? 0) + ($conditions[Condition::Rusak->value] ?? 0)),
                'expiring' => (clone $active)->expiringSoon()->count(),
                'expired' => (clone $active)->expired()->count(),
            ],
            'progress' => [
                'done' => $inspectedThisMonth,
                'total' => $total,
                'percent' => $total > 0 ? (int) round($inspectedThisMonth / $total * 100) : 0,
            ],
            'breakdown' => $breakdown,
            'monthly' => $this->monthlyInspections(),
            'attention' => (clone $active)->needsAttention()->with('location', 'type')->orderBy('expires_at')->limit(6)->get(),
            'recent' => Inspection::with([...Inspection::SUBJECT_RELATIONS, 'inspector'])->latest('inspected_at')->limit(6)->get(),
            'lights' => $this->lightSummary(),
        ]);
    }

    /**
     * Ringkasan per jenis lampu: total aktif, sudah dicek bulan ini, dan yang bermasalah.
     */
    private function lightSummary(): array
    {
        return collect(LightType::cases())->map(function (LightType $type) {
            $query = EmergencyLight::active()->where('type', $type->value);
            $total = (clone $query)->count();

            return [
                'type' => $type,
                'total' => $total,
                'done' => $total - (clone $query)->uninspectedThisMonth()->count(),
                'attention' => (clone $query)->needsAttention()->count(),
            ];
        })->all();
    }

    private function monthlyInspections(): array
    {
        $start = now()->startOfMonth()->subMonths(5);

        $counts = Inspection::where('inspected_at', '>=', $start)
            ->pluck('inspected_at')
            ->countBy(fn ($date) => $date->format('Y-m'));

        return collect(range(0, 5))
            ->map(fn (int $i) => $start->copy()->addMonths($i))
            ->map(fn ($month) => [
                'label' => $month->translatedFormat('M'),
                'total' => $counts[$month->format('Y-m')] ?? 0,
                'current' => $month->isSameMonth(now()),
            ])
            ->all();
    }
}
