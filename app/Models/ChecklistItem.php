<?php

namespace App\Models;

use App\Enums\ChecklistCategory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['category', 'name', 'description', 'sort_order', 'is_active'])]
class ChecklistItem extends Model
{
    protected function casts(): array
    {
        return [
            'category' => ChecklistCategory::class,
            'is_active' => 'boolean',
        ];
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    #[Scope]
    protected function forCategory(Builder $query, ChecklistCategory $category): void
    {
        $query->where('category', $category->value);
    }
}
