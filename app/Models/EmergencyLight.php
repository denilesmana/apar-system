<?php

namespace App\Models;

use App\Enums\Condition;
use App\Enums\LightType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

/**
 * Lampu Emergency dan Exit Sign. Keduanya punya data dan alur pengecekan yang sama,
 * yang membedakan hanya kolom `type` (dan checklist yang dipakai). Lampu tidak memakai QR:
 * petugas membuka pengecekan dari menu Lampu Darurat.
 */
#[Fillable(['code', 'type', 'location_id', 'brand', 'serial_number', 'installed_at', 'is_active', 'notes'])]
class EmergencyLight extends Model
{
    protected function casts(): array
    {
        return [
            'type' => LightType::class,
            'installed_at' => 'date',
            'last_inspected_at' => 'datetime',
            'last_condition' => Condition::class,
            'is_active' => 'boolean',
        ];
    }

    public static function suggestCode(LightType $type): string
    {
        $prefix = $type->codePrefix();

        $last = static::query()
            ->where('code', 'like', "{$prefix}-%")
            ->orderByDesc('id')
            ->value('code');

        $number = $last ? ((int) Str::afterLast($last, '-')) + 1 : 1;

        return sprintf('%s-%03d', $prefix, $number);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class)->latest('inspected_at');
    }

    public function latestInspection(): HasOne
    {
        return $this->hasOne(Inspection::class)->latestOfMany('inspected_at');
    }

    public function isInspectedThisMonth(): bool
    {
        return $this->last_inspected_at?->gte(now()->startOfMonth()) ?? false;
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true);
    }

    #[Scope]
    protected function uninspectedThisMonth(Builder $query): void
    {
        $query->where(fn (Builder $q) => $q
            ->whereNull('last_inspected_at')
            ->orWhere('last_inspected_at', '<', now()->startOfMonth()));
    }

    #[Scope]
    protected function needsAttention(Builder $query): void
    {
        $query->whereIn('last_condition', [Condition::PerluPerbaikan->value, Condition::Rusak->value]);
    }

    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        $query->when($term, fn (Builder $q) => $q->where(fn (Builder $q) => $q
            ->whereLike('code', "%{$term}%")
            ->orWhereLike('serial_number', "%{$term}%")
            ->orWhereLike('brand', "%{$term}%")
            ->orWhereHas('location', fn (Builder $l) => $l
                ->whereLike('building', "%{$term}%")
                ->orWhereLike('area', "%{$term}%"))));
    }

    #[Scope]
    protected function filter(Builder $query, array $filters): void
    {
        $query
            ->search($filters['q'] ?? null)
            ->when(LightType::tryFrom($filters['type'] ?? ''), fn (Builder $q, LightType $type) => $q->where('type', $type->value))
            ->when($filters['location'] ?? null, fn (Builder $q, $id) => $q->where('location_id', $id))
            ->when($filters['condition'] ?? null, fn (Builder $q, $c) => match ($c) {
                'belum' => $q->whereNull('last_condition'),
                'bermasalah' => $q->needsAttention(),
                default => $q->where('last_condition', $c),
            })
            ->when(($filters['inspection'] ?? null) === 'belum', fn (Builder $q) => $q->uninspectedThisMonth());
    }
}
