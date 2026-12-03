<?php

namespace App\Models;

use App\Enums\Condition;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Hasil pengecekan satu alat: APAR (extinguisher_id) atau lampu darurat (emergency_light_id).
 * Selalu eager-load kedua relasi (lihat SUBJECT_RELATIONS) sebelum memanggil subject().
 */
#[Fillable(['extinguisher_id', 'emergency_light_id', 'user_id', 'inspected_at', 'condition', 'notes', 'latitude', 'longitude'])]
class Inspection extends Model
{
    public const SUBJECT_RELATIONS = ['extinguisher.location', 'emergencyLight.location'];

    protected function casts(): array
    {
        return [
            'inspected_at' => 'datetime',
            'condition' => Condition::class,
        ];
    }

    public function extinguisher(): BelongsTo
    {
        return $this->belongsTo(Extinguisher::class);
    }

    public function emergencyLight(): BelongsTo
    {
        return $this->belongsTo(EmergencyLight::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function results(): HasMany
    {
        return $this->hasMany(InspectionResult::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(InspectionPhoto::class);
    }

    public function subject(): Extinguisher|EmergencyLight
    {
        return $this->extinguisher_id ? $this->extinguisher : $this->emergencyLight;
    }

    public function subjectLabel(): string
    {
        return $this->extinguisher_id ? 'APAR' : $this->emergencyLight->type->label();
    }

    public function subjectIcon(): string
    {
        return $this->extinguisher_id ? 'fire-extinguisher' : $this->emergencyLight->type->icon();
    }

    public function subjectUrl(): string
    {
        return $this->extinguisher_id
            ? route('extinguishers.show', $this->extinguisher_id)
            : route('lights.show', $this->emergency_light_id);
    }

    /**
     * Filter jenis alat: apar, emergency, atau exit_sign.
     */
    #[Scope]
    protected function forSubject(Builder $query, ?string $subject): void
    {
        match ($subject) {
            'apar' => $query->whereNotNull('extinguisher_id'),
            'emergency', 'exit_sign' => $query->whereHas('emergencyLight', fn (Builder $q) => $q->where('type', $subject)),
            default => null,
        };
    }
}
