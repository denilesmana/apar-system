<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FloorLayoutRequest extends FormRequest
{
    /** Ukuran maksimal gambar dalam KB. Ikuti upload_max_filesize di .docker/php.ini (10M). */
    public const MAX_KB = 10240;

    public function rules(): array
    {
        $creating = ! $this->route('layout');

        return [
            'title' => ['required', 'string', 'max:120'],
            'building' => ['nullable', 'string', 'max:100'],
            'floor' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::MAX_KB],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'Pilih gambar denah yang akan diunggah.',
            'image.max' => 'Ukuran gambar maksimal 10 MB.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul denah',
            'building' => 'gedung',
            'floor' => 'lantai',
            'description' => 'keterangan',
            'image' => 'gambar denah',
        ];
    }
}
