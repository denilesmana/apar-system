<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Gambar denah/layout penempatan APAR dan Hydrant per gedung atau lantai.
 */
#[Fillable(['title', 'building', 'floor', 'description', 'image_path', 'uploaded_by'])]
class FloorLayout extends Model
{
    public const DISK = 'public';

    public const DIRECTORY = 'layouts';

    protected static function booted(): void
    {
        static::deleted(fn (FloorLayout $layout) => Storage::disk(self::DISK)->delete($layout->image_path));
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function imageUrl(): string
    {
        return Storage::disk(self::DISK)->url($this->image_path);
    }

    public function placeLabel(): string
    {
        return collect([$this->building, $this->floor ? "Lt. {$this->floor}" : null])
            ->filter()
            ->implode(' · ') ?: 'Umum';
    }
}
