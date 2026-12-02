<?php

namespace App\Http\Requests;

use App\Enums\CheckResult;
use App\Enums\Condition;
use App\Models\ChecklistItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InspectionRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [
            'condition' => ['required', Rule::enum(Condition::class)],
            'notes' => ['nullable', 'string', 'max:1000', Rule::requiredIf(fn () => $this->condition !== Condition::Baik->value)],
            'results' => ['required', 'array'],
            'photos' => ['nullable', 'array', 'max:4'],
            'photos.*' => ['image', 'max:5120'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];

        foreach (ChecklistItem::active()->pluck('id') as $id) {
            $rules["results.{$id}.result"] = ['required', Rule::enum(CheckResult::class)];
            $rules["results.{$id}.notes"] = ['nullable', 'string', 'max:255'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'results.*.result.required' => 'Poin ini belum diisi.',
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
