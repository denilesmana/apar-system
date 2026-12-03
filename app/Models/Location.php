<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['building', 'floor', 'area', 'notes'])]
class Location extends Model
{
    public function extinguishers(): HasMany
    {
        return $this->hasMany(Extinguisher::class);
    }

    public function hydrants(): HasMany
    {
        return $this->hasMany(Hydrant::class);
    }

    public function emergencyLights(): HasMany
    {
        return $this->hasMany(EmergencyLight::class);
    }

    public function label(): string
    {
        return collect([$this->building, $this->floor ? "Lt. {$this->floor}" : null, $this->area])
            ->filter()
            ->implode(' · ');
    }
}
