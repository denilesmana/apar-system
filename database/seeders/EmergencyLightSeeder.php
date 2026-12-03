<?php

namespace Database\Seeders;

use App\Enums\CheckResult;
use App\Enums\Condition;
use App\Enums\LightType;
use App\Enums\Role;
use App\Models\ChecklistItem;
use App\Models\EmergencyLight;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

/**
 * Data DEMO: 6 Lampu Emergency + 4 Exit Sign beserta riwayat pengecekan 3 bulan terakhir.
 * Bisa dijalankan sendiri (lokasi & petugas dibuat bila belum ada) dan berulang kali
 * tanpa menggandakan data.
 *
 *   php artisan db:seed --class=EmergencyLightSeeder
 */
class EmergencyLightSeeder extends Seeder
{
    private const PLAN = [
        // [jenis, kode, gedung, lantai, area, merek]
        [LightType::Emergency, 'EL-001', 'Gedung A', '1', 'Lobby utama', 'Philips'],
        [LightType::Emergency, 'EL-002', 'Gedung A', '1', 'Pantry', 'Hori'],
        [LightType::Emergency, 'EL-003', 'Gedung A', '2', 'Lorong sisi timur', 'Fumi'],
        [LightType::Emergency, 'EL-004', 'Gedung A', '3', 'Ruang server', 'Philips'],
        [LightType::Emergency, 'EL-005', 'Gedung B', '1', 'Area produksi', 'Hori'],
        [LightType::Emergency, 'EL-006', 'Gedung B', '2', 'Ruang panel listrik', 'Fumi'],
        [LightType::ExitSign, 'EXIT-001', 'Gedung A', '1', 'Lobby utama', 'Philips'],
        [LightType::ExitSign, 'EXIT-002', 'Gedung A', '2', 'Lorong sisi timur', 'Hori'],
        [LightType::ExitSign, 'EXIT-003', 'Gedung B', '1', 'Gudang bahan baku', 'Fumi'],
        [LightType::ExitSign, 'EXIT-004', 'Gedung B', '1', 'Area produksi', 'Philips'],
    ];

    public function run(): void
    {
        mt_srand(2027);

        $this->call(LightChecklistSeeder::class);

        $inspectors = $this->inspectors();
        $checklists = collect(LightType::cases())->mapWithKeys(fn (LightType $type) => [
            $type->value => ChecklistItem::active()->forCategory($type->checklistCategory())->get(),
        ]);

        foreach (self::PLAN as [$type, $code, $building, $floor, $area, $brand]) {
            $light = EmergencyLight::firstOrCreate(['code' => $code], [
                'type' => $type,
                'location_id' => Location::firstOrCreate(['building' => $building, 'floor' => $floor, 'area' => $area])->id,
                'brand' => $brand,
                'serial_number' => 'EL'.mt_rand(100000, 999999),
                'installed_at' => today()->subMonths(mt_rand(6, 30)),
            ]);

            if (! $light->inspections()->exists()) {
                $this->seedInspections($light, $checklists[$type->value], $inspectors);
            }
        }
    }

    private function inspectors(): Collection
    {
        $inspectors = User::whereIn('role', [Role::Petugas->value, Role::Admin->value])->get();

        return $inspectors->isNotEmpty() ? $inspectors : collect([
            User::firstOrCreate(['username' => 'budi'], [
                'name' => 'Budi Santoso',
                'password' => 'password',
                'role' => Role::Petugas,
            ]),
        ]);
    }

    private function seedInspections(EmergencyLight $light, Collection $items, Collection $inspectors): void
    {
        foreach (range(2, 0) as $monthsAgo) {
            if ($monthsAgo === 0 && mt_rand(1, 100) > 55) {
                continue;
            }

            $date = now()->startOfMonth()->subMonths($monthsAgo)
                ->addDays(mt_rand(0, $monthsAgo === 0 ? max(now()->day - 1, 0) : 25))
                ->setTime(mt_rand(8, 16), mt_rand(0, 59));
            if ($date->isFuture()) {
                $date = now()->subMinutes(mt_rand(30, 240));
            }

            $roll = mt_rand(1, 100);
            $condition = $roll > 90 ? Condition::Rusak : ($roll > 75 ? Condition::PerluPerbaikan : Condition::Baik);
            $failedIndex = $condition === Condition::Baik ? null : mt_rand(0, max($items->count() - 1, 0));

            $inspection = $light->inspections()->create([
                'user_id' => $inspectors->random()->id,
                'inspected_at' => $date,
                'condition' => $condition,
                'notes' => match ($condition) {
                    Condition::Baik => null,
                    Condition::PerluPerbaikan => collect(['Cover kotor dan buram', 'Hanya bertahan ±20 menit saat listrik diputus'])->random(),
                    Condition::Rusak => collect(['Lampu tidak menyala saat listrik diputus', 'Baterai soak, indikator mati'])->random(),
                },
            ]);

            $inspection->results()->createMany($items->values()->map(fn (ChecklistItem $item, int $i) => [
                'checklist_item_id' => $item->id,
                'result' => $i === $failedIndex ? CheckResult::NotOk : CheckResult::Ok,
            ])->all());

            $light->forceFill(['last_condition' => $condition, 'last_inspected_at' => $date])->save();
        }
    }
}
