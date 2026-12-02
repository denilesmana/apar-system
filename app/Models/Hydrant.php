<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['code', 'location_id', 'brand', 'serial_number', 'installed_at', 'is_active', 'notes'])]
class Hydrant extends Model
{
    protected function casts(): array
    {
        return [
            'installed_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public static function suggestCode(): string
    {
        $last = static::query()
            ->where('code', 'like', 'HYD-%')
            ->orderByDesc('id')
            ->value('code');

        $number = $last ? ((int) Str::afterLast($last, '-')) + 1 : 1;

        return sprintf('HYD-%03d', $number);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}
