<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HydrantRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('hydrants')->ignore($this->route('hydrant'))],
            'location_id' => ['nullable', 'exists:locations,id'],
            'brand' => ['nullable', 'string', 'max:50'],
            'serial_number' => ['nullable', 'string', 'max:50'],
            'installed_at' => ['nullable', 'date', 'before_or_equal:today'],
            'is_active' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => strtoupper(trim((string) $this->code)),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function attributes(): array
    {
        return [
            'code' => 'kode Hydrant',
            'location_id' => 'lokasi',
            'brand' => 'merek',
            'serial_number' => 'nomor seri',
            'installed_at' => 'tanggal pemasangan',
        ];
    }
}
