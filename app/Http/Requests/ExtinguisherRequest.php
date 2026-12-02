<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExtinguisherRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('extinguishers')->ignore($this->route('extinguisher'))],
            'extinguisher_type_id' => ['required', 'exists:extinguisher_types,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'brand' => ['nullable', 'string', 'max:50'],
            'serial_number' => ['nullable', 'string', 'max:50'],
            'capacity_kg' => ['required', 'numeric', 'gt:0', 'max:999'],
            'manufactured_at' => ['nullable', 'date', 'before_or_equal:today'],
            'expires_at' => ['required', 'date'],
            'last_refilled_at' => ['nullable', 'date', 'before_or_equal:today'],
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
            'code' => 'kode APAR',
            'extinguisher_type_id' => 'jenis APAR',
            'location_id' => 'lokasi',
            'capacity_kg' => 'kapasitas',
            'manufactured_at' => 'tanggal produksi',
            'expires_at' => 'tanggal kadaluarsa',
            'last_refilled_at' => 'tanggal refill terakhir',
        ];
    }
}
