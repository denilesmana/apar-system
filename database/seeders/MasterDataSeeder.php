<?php

namespace Database\Seeders;

use App\Enums\ChecklistCategory;
use App\Enums\Role;
use App\Models\ChecklistItem;
use App\Models\ExtinguisherType;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['username' => 'admin'], [
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => Role::Admin,
        ]);

        collect([
            ['name' => 'Dry Powder ABC', 'fire_classes' => 'A, B, C', 'description' => 'Serbaguna untuk kebakaran benda padat, cair, dan listrik'],
            ['name' => 'CO2', 'fire_classes' => 'B, C', 'description' => 'Cocok untuk ruang panel listrik dan server'],
            ['name' => 'Foam AFFF', 'fire_classes' => 'A, B', 'description' => 'Untuk bahan bakar cair seperti bensin dan solar'],
            ['name' => 'Clean Agent', 'fire_classes' => 'A, B, C', 'description' => 'Tidak meninggalkan residu, aman untuk elektronik'],
        ])->each(fn (array $type) => ExtinguisherType::firstOrCreate(['name' => $type['name']], $type));

        collect([
            ['Jarum manometer di area hijau', 'Tekanan tabung masih normal'],
            ['Pin pengaman dan segel utuh', 'Belum pernah dipakai atau dibuka'],
            ['Selang tidak retak atau tersumbat', null],
            ['Nozzle bersih dan tidak rusak', null],
            ['Tabung tidak berkarat atau penyok', null],
            ['Label dan petunjuk pemakaian terbaca', null],
            ['Posisi mudah dijangkau, tidak terhalang', 'Tinggi gantungan maksimal ±125 cm dari lantai'],
        ])->each(fn (array $item, int $i) => ChecklistItem::firstOrCreate(
            ['category' => ChecklistCategory::Apar, 'name' => $item[0]],
            ['description' => $item[1], 'sort_order' => $i + 1]
        ));

        $this->call(LightChecklistSeeder::class);
    }
}
