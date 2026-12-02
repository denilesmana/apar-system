<?php

namespace App\Enums;

enum Condition: string
{
    case Baik = 'baik';
    case PerluPerbaikan = 'perlu_perbaikan';
    case Rusak = 'rusak';

    public function label(): string
    {
        return match ($this) {
            self::Baik => 'Baik',
            self::PerluPerbaikan => 'Perlu perbaikan',
            self::Rusak => 'Rusak',
        };
    }

    public function hint(): string
    {
        return match ($this) {
            self::Baik => 'Siap dipakai, tidak ada masalah',
            self::PerluPerbaikan => 'Masih bisa dipakai, ada yang perlu dibenahi',
            self::Rusak => 'Tidak layak pakai, segera ganti',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Baik => 'emerald',
            self::PerluPerbaikan => 'amber',
            self::Rusak => 'rose',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Baik => 'circle-check',
            self::PerluPerbaikan => 'triangle-alert',
            self::Rusak => 'circle-x',
        };
    }
}
