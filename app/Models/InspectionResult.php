<?php

namespace App\Models;

use App\Enums\CheckResult;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['checklist_item_id', 'result', 'notes'])]
class InspectionResult extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return ['result' => CheckResult::class];
    }

    public function checklistItem(): BelongsTo
    {
        return $this->belongsTo(ChecklistItem::class);
    }
}
