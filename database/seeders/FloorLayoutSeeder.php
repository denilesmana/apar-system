<?php

namespace Database\Seeders;

use App\Enums\LightType;
use App\Models\FloorLayout;
use App\Models\Hydrant;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Data DEMO: satu denah per gedung/lantai, digambar otomatis (SVG) dari data lokasi,
 * APAR, Hydrant, dan lampu yang sudah ada. Tidak butuh ekstensi GD.
 * Menjalankan ulang akan memperbarui gambarnya sesuai data terbaru.
 *
 *   php artisan db:seed --class=FloorLayoutSeeder
 */
class FloorLayoutSeeder extends Seeder
{
    private const WIDTH = 1200;

    private const HEIGHT = 820;

    private const MARKERS = [
        'apar' => ['#dc2626', 'A', 'APAR'],
        'hydrant' => ['#2563eb', 'H', 'Hydrant'],
        'emergency' => ['#f59e0b', 'E', 'Lampu Emergency'],
        'exit_sign' => ['#16a34a', 'X', 'Exit Sign'],
    ];

    public function run(): void
    {
        $uploader = User::where('username', 'admin')->value('id');

        Location::query()
            ->with([
                'extinguishers' => fn ($q) => $q->active()->orderBy('code'),
                'hydrants' => fn ($q) => $q->where('is_active', true)->orderBy('code'),
                'emergencyLights' => fn ($q) => $q->active()->orderBy('code'),
            ])
            ->orderBy('building')->orderBy('floor')->orderBy('area')
            ->get()
            ->groupBy(fn (Location $l) => $l->building.'|'.$l->floor)
            ->each(function (Collection $rooms) use ($uploader) {
                $first = $rooms->first();
                $title = 'Denah APAR & Hydrant '.$first->building.($first->floor ? ' Lt. '.$first->floor : '');
                $path = FloorLayout::DIRECTORY.'/demo-'.Str::slug($title).'.svg';

                Storage::disk(FloorLayout::DISK)->put($path, $this->drawPlan($title, $rooms));

                FloorLayout::updateOrCreate(['title' => $title], [
                    'building' => $first->building,
                    'floor' => $first->floor,
                    'description' => 'Contoh denah (data demo) yang digambar otomatis dari data lokasi. Ganti dengan denah asli lewat tombol Ubah.',
                    'image_path' => $path,
                    'uploaded_by' => $uploader,
                ]);
            });
    }

    /**
     * @param  Collection<int, Location>  $rooms
     */
    private function drawPlan(string $title, Collection $rooms): string
    {
        [$w, $h] = [self::WIDTH, self::HEIGHT];
        $cols = min(3, max(1, $rooms->count()));
        $rows = (int) ceil($rooms->count() / $cols);
        [$left, $top, $gap] = [40, 100, 16];
        $hallTop = 640;
        $roomW = ($w - 2 * $left - ($cols - 1) * $gap) / $cols;
        $roomH = ($hallTop - $top - 20 - ($rows - 1) * $gap) / max($rows, 1);

        $svg = [];
        $svg[] = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.$w.' '.$h.'" width="'.$w.'" height="'.$h.'" font-family="Arial, Helvetica, sans-serif">';
        $svg[] = '<rect width="100%" height="100%" fill="#f8fafc"/>';
        $svg[] = '<rect width="100%" height="70" fill="#0f172a"/>';
        $svg[] = '<text x="40" y="44" font-size="26" font-weight="bold" fill="#ffffff">'.e($title).'</text>';
        $svg[] = '<text x="'.($w - 40).'" y="44" font-size="15" fill="#94a3b8" text-anchor="end">Contoh denah · data demo</text>';

        foreach ($rooms->values() as $i => $room) {
            $x = $left + ($i % $cols) * ($roomW + $gap);
            $y = $top + intdiv($i, $cols) * ($roomH + $gap);

            $svg[] = '<rect x="'.$x.'" y="'.$y.'" width="'.$roomW.'" height="'.$roomH.'" rx="10" fill="#ffffff" stroke="#334155" stroke-width="3"/>';
            $svg[] = '<text x="'.($x + 16).'" y="'.($y + 30).'" font-size="18" font-weight="bold" fill="#0f172a">'.e($room->area).'</text>';
            // Pintu ke koridor
            $svg[] = '<rect x="'.($x + $roomW / 2 - 30).'" y="'.($y + $roomH - 3).'" width="60" height="6" fill="#f8fafc"/>';

            $markers = collect()
                ->concat($room->extinguishers->map(fn ($e) => ['apar', $e->code]))
                ->concat($room->hydrants->map(fn ($h) => ['hydrant', $h->code]))
                ->concat($room->emergencyLights->map(fn ($l) => [$l->type->value, $l->code]));

            foreach ($markers->values() as $m => [$kind, $code]) {
                $perRow = max(1, (int) floor(($roomW - 32) / 110));
                $mx = $x + 40 + ($m % $perRow) * 110;
                $my = $y + 75 + intdiv($m, $perRow) * 62;
                if ($my > $y + $roomH - 25) {
                    break;
                }
                $svg[] = $this->marker($kind, $mx, $my);
                $svg[] = '<text x="'.$mx.'" y="'.($my + 32).'" font-size="12" fill="#334155" text-anchor="middle">'.e($code).'</text>';
            }
        }

        // Koridor & jalur evakuasi
        $svg[] = '<rect x="'.$left.'" y="'.$hallTop.'" width="'.($w - 2 * $left).'" height="56" rx="8" fill="#e2e8f0" stroke="#94a3b8" stroke-width="2" stroke-dasharray="8 6"/>';
        $svg[] = '<text x="'.($left + 20).'" y="'.($hallTop + 34).'" font-size="16" fill="#475569">Koridor · jalur evakuasi</text>';
        $arrowY = $hallTop + 28;
        $svg[] = '<line x1="'.($w / 2 - 120).'" y1="'.$arrowY.'" x2="'.($w - $left - 150).'" y2="'.$arrowY.'" stroke="#16a34a" stroke-width="5" stroke-linecap="round"/>';
        $svg[] = '<path d="M '.($w - $left - 160).' '.($arrowY - 12).' L '.($w - $left - 140).' '.$arrowY.' L '.($w - $left - 160).' '.($arrowY + 12).' Z" fill="#16a34a"/>';
        $svg[] = '<rect x="'.($w - $left - 120).'" y="'.($hallTop + 10).'" width="110" height="36" rx="6" fill="#16a34a"/>';
        $svg[] = '<text x="'.($w - $left - 65).'" y="'.($hallTop + 35).'" font-size="18" font-weight="bold" fill="#ffffff" text-anchor="middle">EXIT</text>';

        // Legenda
        $lx = $left;
        foreach (self::MARKERS as $kind => [, , $label]) {
            $svg[] = $this->marker($kind, $lx + 14, 760);
            $svg[] = '<text x="'.($lx + 36).'" y="765" font-size="15" fill="#334155">'.e($label).'</text>';
            $lx += 210;
        }

        $svg[] = '</svg>';

        return implode("\n", $svg);
    }

    private function marker(string $kind, float $x, float $y): string
    {
        [$color, $letter] = self::MARKERS[$kind];
        $shape = in_array($kind, ['hydrant', LightType::ExitSign->value], true)
            ? '<rect x="'.($x - 14).'" y="'.($y - 14).'" width="28" height="28" rx="5" fill="'.$color.'"/>'
            : '<circle cx="'.$x.'" cy="'.$y.'" r="14" fill="'.$color.'"/>';

        return $shape.'<text x="'.$x.'" y="'.($y + 5).'" font-size="14" font-weight="bold" fill="#ffffff" text-anchor="middle">'.$letter.'</text>';
    }
}
