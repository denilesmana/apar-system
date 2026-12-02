<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Petugas = 'petugas';
    case Viewer = 'viewer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Petugas => 'Petugas',
            self::Viewer => 'Viewer',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Admin => 'Kelola semua data, refill, dan pengguna',
            self::Petugas => 'Scan QR dan isi hasil pengecekan',
            self::Viewer => 'Hanya melihat dashboard dan laporan',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Admin => 'brand',
            self::Petugas => 'sky',
            self::Viewer => 'slate',
        };
    }
}
