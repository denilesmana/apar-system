<?php

namespace App\Http\Requests;

use App\Enums\MaintenanceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaintenanceRequest extends FormRequest
{
    public function rules(): array
    {
        $updatesExpiry = MaintenanceType::tryFrom((string) $this->type)?->updatesExpiry() ?? false;

        return [
            'type' => ['required', Rule::enum(MaintenanceType::class)],
            'performed_at' => ['required', 'date', 'before_or_equal:today'],
            'new_expires_at' => [Rule::requiredIf($updatesExpiry), 'nullable', 'date', 'after:performed_at'],
            'vendor' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'type' => 'jenis perawatan',
            'performed_at' => 'tanggal pengerjaan',
            'new_expires_at' => 'tanggal kadaluarsa baru',
        ];
    }
}
