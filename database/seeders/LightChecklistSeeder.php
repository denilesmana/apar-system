<?php

namespace Database\Seeders;

use App\Enums\ChecklistCategory;
use App\Models\ChecklistItem;
use Illuminate\Database\Seeder;

/**
 * Checklist default Lampu Emergency & Exit Sign. Aman dijalankan di production
 * dan berulang kali: poin yang sudah ada (berdasarkan nama) tidak diubah.
 *
 *   php artisan db:seed --class=LightChecklistSeeder
 */
class LightChecklistSeeder extends Seeder
{
    public const ITEMS = [
        'emergency' => [
            ['Lampu menyala saat tombol test ditekan', null],
            ['Lampu tetap menyala saat listrik diputus', 'Matikan MCB atau cabut steker beberapa menit, lampu harus tetap terang'],
            ['Indikator pengisian baterai menyala', 'Lampu indikator (charging) menyala saat listrik normal'],
            ['Cover dan lensa bersih, tidak pecah', null],
            ['Terpasang kokoh, kabel dan steker aman', null],
            ['Tidak terhalang benda', 'Cahaya bisa menerangi jalur evakuasi'],
        ],
        'exit_sign' => [
            ['Lampu menyala terang', null],
            ['Tulisan EXIT dan panah terbaca jelas', null],
            ['Arah panah sesuai jalur evakuasi', null],
            ['Tetap menyala saat listrik diputus', 'Uji mode darurat dengan mematikan MCB beberapa menit'],
            ['Indikator pengisian baterai menyala', null],
            ['Terlihat jelas, tidak terhalang', 'Bisa dilihat dari ujung lorong'],
            ['Cover tidak pecah, terpasang kokoh', null],
        ],
    ];

    public function run(): void
    {
        foreach (self::ITEMS as $category => $items) {
            foreach ($items as $i => [$name, $description]) {
                ChecklistItem::firstOrCreate(
                    ['category' => ChecklistCategory::from($category), 'name' => $name],
                    ['description' => $description, 'sort_order' => $i + 1]
                );
            }
        }
    }
}
