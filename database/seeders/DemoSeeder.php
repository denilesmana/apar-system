<?php

namespace Database\Seeders;

use App\Enums\ChecklistCategory;
use App\Enums\CheckResult;
use App\Enums\Condition;
use App\Enums\MaintenanceType;
use App\Enums\Role;
use App\Models\ChecklistItem;
use App\Models\Extinguisher;
use App\Models\ExtinguisherType;
use App\Models\Location;
use App\Models\User;
use App\Services\MaintenanceRecorder;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(MaintenanceRecorder $maintenance): void
    {
        mt_srand(2026);

        $inspectors = collect([
            ['name' => 'Budi Santoso', 'username' => 'budi'],
            ['name' => 'Sari Wulandari', 'username' => 'sari'],
        ])->map(fn (array $u) => User::firstOrCreate(['username' => $u['username']], $u + [
            'password' => 'password',
            'role' => Role::Petugas,
        ]));

        User::firstOrCreate(['username' => 'manajer'], [
            'name' => 'Rina Manajer HSE',
            'password' => 'password',
            'role' => Role::Viewer,
        ]);

        $locations = collect([
            ['Gedung A', '1', 'Lobby utama'],
            ['Gedung A', '1', 'Pantry'],
            ['Gedung A', '2', 'Ruang meeting'],
            ['Gedung A', '2', 'Lorong sisi timur'],
            ['Gedung A', '3', 'Ruang server'],
            ['Gedung B', '1', 'Gudang bahan baku'],
            ['Gedung B', '1', 'Area produksi'],
            ['Gedung B', '2', 'Ruang panel listrik'],
            ['Area luar', null, 'Pos satpam'],
            ['Area luar', null, 'Ruang genset'],
        ])->map(fn (array $l) => Location::firstOrCreate(['building' => $l[0], 'floor' => $l[1], 'area' => $l[2]]));

        $types = ExtinguisherType::pluck('id', 'name');
        $items = ChecklistItem::active()->forCategory(ChecklistCategory::Apar)->get();
        $brands = ['Yamato', 'Servvo', 'Chubb', 'Viking'];

        foreach (range(1, 24) as $n) {
            $location = $locations[($n - 1) % $locations->count()];
            $type = match (true) {
                str_contains($location->area, 'server'), str_contains($location->area, 'panel') => 'CO2',
                str_contains($location->area, 'genset') => 'Foam AFFF',
                default => 'Dry Powder ABC',
            };

            $expiresAt = match (true) {
                $n <= 2 => today()->subDays(mt_rand(5, 40)),
                $n <= 5 => today()->addDays(mt_rand(3, 28)),
                default => today()->addDays(mt_rand(60, 600)),
            };

            $extinguisher = Extinguisher::firstOrCreate(['code' => sprintf('APAR-%03d', $n)], [
                'extinguisher_type_id' => $types[$type],
                'location_id' => $location->id,
                'brand' => $brands[$n % count($brands)],
                'serial_number' => 'SN'.mt_rand(100000, 999999),
                'capacity_kg' => [3, 3, 6, 6, 9][$n % 5],
                'manufactured_at' => today()->subYears(mt_rand(1, 4)),
                'expires_at' => $expiresAt,
                'last_refilled_at' => $expiresAt->copy()->subYear(),
            ]);

            if ($extinguisher->inspections()->exists()) {
                continue;
            }

            foreach (range(5, 0) as $monthsAgo) {
                $isCurrentMonth = $monthsAgo === 0;
                if (($isCurrentMonth && mt_rand(1, 100) > 62) || (! $isCurrentMonth && mt_rand(1, 100) > 92)) {
                    continue;
                }

                $date = now()->startOfMonth()->subMonths($monthsAgo)->addDays(mt_rand(0, $isCurrentMonth ? max(now()->day - 1, 0) : 25))->setTime(mt_rand(8, 16), mt_rand(0, 59));
                if ($date->isFuture()) {
                    $date = now()->subMinutes(mt_rand(30, 240));
                }
                $roll = mt_rand(1, 100);
                $condition = $roll > 92 ? Condition::Rusak : ($roll > 78 ? Condition::PerluPerbaikan : Condition::Baik);

                $inspection = $extinguisher->inspections()->create([
                    'user_id' => $inspectors->random()->id,
                    'inspected_at' => $date,
                    'condition' => $condition,
                    'notes' => match ($condition) {
                        Condition::Baik => null,
                        Condition::PerluPerbaikan => collect(['Label mulai pudar', 'Posisi terhalang rak, sudah dipindah sementara', 'Selang agak kaku'])->random(),
                        Condition::Rusak => collect(['Jarum manometer di area merah', 'Segel putus, kemungkinan pernah dipakai'])->random(),
                    },
                ]);

                $inspection->results()->createMany($items->map(fn (ChecklistItem $item, int $i) => [
                    'checklist_item_id' => $item->id,
                    'result' => $condition !== Condition::Baik && $i === mt_rand(0, $items->count() - 1)
                        ? CheckResult::NotOk
                        : CheckResult::Ok,
                ])->all());

                $extinguisher->forceFill(['last_condition' => $condition, 'last_inspected_at' => $date])->save();
            }
        }

        $admin = User::where('username', 'admin')->first();
        Extinguisher::whereIn('code', ['APAR-007', 'APAR-012'])->get()->each(fn (Extinguisher $e) => $maintenance->record(
            extinguisher: $e,
            user: $admin,
            type: MaintenanceType::Refill,
            performedAt: today()->subDays(mt_rand(10, 40)),
            newExpiresAt: today()->addYear(),
            vendor: 'CV Mitra Proteksi',
            notes: 'Refill rutin tahunan',
        ));

        $this->call([EmergencyLightSeeder::class, FloorLayoutSeeder::class]);
    }
}
