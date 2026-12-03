<?php

namespace App\Http\Requests;

use App\Enums\ChecklistCategory;
use App\Enums\CheckResult;
use App\Enums\Condition;
use App\Models\ChecklistItem;
use App\Models\EmergencyLight;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Dipakai untuk inspeksi APAR dan lampu darurat. Poin checklist yang divalidasi
 * mengikuti kategori alat yang sedang dicek.
 */
class InspectionRequest extends FormRequest
{
    public function rules(): array
    {
        $itemIds = ChecklistItem::active()->forCategory($this->checklistCategory())->pluck('id');

        $rules = [
            'condition' => ['required', Rule::enum(Condition::class)],
            'notes' => ['nullable', 'string', 'max:1000', Rule::requiredIf(fn () => $this->condition !== Condition::Baik->value)],
            'results' => $itemIds->isEmpty()
                ? ['nullable', 'array', 'max:0']
                : ['required', 'array:'.$itemIds->implode(',')],
            'photos' => ['nullable', 'array', 'max:4'],
            'photos.*' => ['image', 'max:5120'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];

        foreach ($itemIds as $id) {
            $rules["results.{$id}.result"] = ['required', Rule::enum(CheckResult::class)];
            $rules["results.{$id}.notes"] = ['nullable', 'string', 'max:255'];
        }

        return $rules;
    }

    public function checklistCategory(): ChecklistCategory
    {
        $light = $this->route('light');

        return $light instanceof EmergencyLight
            ? $light->type->checklistCategory()
            : ChecklistCategory::Apar;
    }

    public function messages(): array
    {
        return [
            'results.*.result.required' => 'Poin ini belum diisi.',
            'results.array' => 'Ada poin checklist yang tidak dikenal. Muat ulang halaman lalu coba lagi.',
            'notes.required' => 'Ceritakan singkat masalahnya supaya bisa ditindaklanjuti.',
            'photos.max' => 'Maksimal 4 foto.',
        ];
    }

    public function attributes(): array
    {
        return [
            'condition' => 'kesimpulan kondisi',
            'notes' => 'catatan',
            'photos.*' => 'foto',
        ];
    }
}
