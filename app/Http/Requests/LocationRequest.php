<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LocationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'building' => ['required', 'string', 'max:100'],
            'floor' => ['nullable', 'string', 'max:20'],
            'area' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return ['building' => 'gedung', 'floor' => 'lantai', 'area' => 'area'];
    }
}
