<?php

namespace App\Enums;

enum ChecklistCategory: string
{
    case Apar = 'apar';
    case Emergency = 'emergency';
    case ExitSign = 'exit_sign';

    public function label(): string
    {
        return match ($this) {
            self::Apar => 'APAR',
            self::Emergency => 'Lampu Emergency',
            self::ExitSign => 'Exit Sign',
        };
    }

    public function placeholder(): string
    {
        return match ($this) {
            self::Apar => 'Jarum manometer di area hijau',
            self::Emergency => 'Lampu menyala saat tombol test ditekan',
            self::ExitSign => 'Tulisan EXIT dan panah terbaca jelas',
        };
    }
}
