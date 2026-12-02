<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'fire_classes', 'description'])]
class ExtinguisherType extends Model
{
    public function extinguishers(): HasMany
    {
        return $this->hasMany(Extinguisher::class);
    }
}
