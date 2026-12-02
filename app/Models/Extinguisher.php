<?php

namespace App\Models;

use App\Enums\Condition;
use App\Enums\ExpiryStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable([
    'code', 'extinguisher_type_id', 'location_id', 'brand', 'serial_number', 'capacity_kg',
    'manufactured_at', 'expires_at', 'last_refilled_at', 'is_active', 'notes',
])]
class Extinguisher extends Model
{
    protected static function booted(): void
    {
        static::creating(function (Extinguisher $extinguisher) {
            $extinguisher->qr_token ??= static::newToken();
        });
    }

    protected function casts(): array
    {
        return [
            'capacity_kg' => 'float',
            'manufactured_at' => 'date',
            'expires_at' => 'date',
            'last_refilled_at' => 'date',
            'last_inspected_at' => 'datetime',
            'last_condition' => Condition::class,
            'is_active' => 'boolean',
        ];
    }

    public static function newToken(): string
    {
        return Str::lower(Str::random(24));
    }

    public static function suggestCode(): string
    {
        $last = static::query()
            ->where('code', 'like', 'APAR-%')
            ->orderByDesc('id')
            ->value('code');

        $number = $last ? ((int) Str::afterLast($last, '-')) + 1 : 1;

        return sprintf('APAR-%03d', $number);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(ExtinguisherType::class, 'extinguisher_type_id');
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

    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class)->latest('performed_at')->latest('id');
    }

    protected function expiryStatus(): Attribute
    {
        return Attribute::get(fn () => ExpiryStatus::fromDate($this->expires_at));
    }

    protected function daysUntilExpiry(): Attribute
    {
        return Attribute::get(fn () => (int) today()->diffInDays($this->expires_at, false));
    }

    public function isInspectedThisMonth(): bool
    {
        return $this->last_inspected_at?->gte(now()->startOfMonth()) ?? false;
    }

    public function scanUrl(): string
    {
        return route('scan.show', $this->qr_token);
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true);
    }

    #[Scope]
    protected function expired(Builder $query): void
    {
        $query->whereDate('expires_at', '<', today());
    }

    #[Scope]
    protected function expiringSoon(Builder $query): void
    {
        $query->whereDate('expires_at', '>=', today())
            ->whereDate('expires_at', '<=', today()->addDays(ExpiryStatus::SOON_DAYS));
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
        $query->where(fn (Builder $q) => $q
            ->whereIn('last_condition', [Condition::PerluPerbaikan->value, Condition::Rusak->value])
            ->orWhereDate('expires_at', '<=', today()->addDays(ExpiryStatus::SOON_DAYS)));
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
            ->when($filters['location'] ?? null, fn (Builder $q, $id) => $q->where('location_id', $id))
            ->when($filters['type'] ?? null, fn (Builder $q, $id) => $q->where('extinguisher_type_id', $id))
            ->when($filters['condition'] ?? null, fn (Builder $q, $c) => match ($c) {
                'belum' => $q->whereNull('last_condition'),
                'bermasalah' => $q->whereIn('last_condition', [Condition::PerluPerbaikan->value, Condition::Rusak->value]),
                default => $q->where('last_condition', $c),
            })
            ->when($filters['expiry'] ?? null, fn (Builder $q, $e) => match ($e) {
                ExpiryStatus::Expired->value => $q->expired(),
                ExpiryStatus::Soon->value => $q->expiringSoon(),
                ExpiryStatus::Safe->value => $q->whereDate('expires_at', '>', today()->addDays(ExpiryStatus::SOON_DAYS)),
                default => $q,
            })
            ->when(($filters['inspection'] ?? null) === 'belum', fn (Builder $q) => $q->uninspectedThisMonth());
    }
}
