<?php

namespace App\Models;

use App\Enums\Condition;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['extinguisher_id', 'user_id', 'inspected_at', 'condition', 'notes', 'latitude', 'longitude'])]
class Inspection extends Model
{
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
}
