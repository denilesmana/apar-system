<?php

namespace App\Models;

use App\Enums\MaintenanceType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'extinguisher_id', 'user_id', 'type', 'performed_at',
    'previous_expires_at', 'new_expires_at', 'vendor', 'notes',
])]
class Maintenance extends Model
{
    protected function casts(): array
    {
        return [
            'type' => MaintenanceType::class,
            'performed_at' => 'date',
            'previous_expires_at' => 'date',
            'new_expires_at' => 'date',
        ];
    }

    public function extinguisher(): BelongsTo
    {
        return $this->belongsTo(Extinguisher::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
