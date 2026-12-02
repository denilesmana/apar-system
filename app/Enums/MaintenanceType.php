<?php

namespace App\Enums;

enum MaintenanceType: string
{
    case Refill = 'refill';
    case Service = 'servis';
    case Replacement = 'ganti_unit';
    case HydrostaticTest = 'uji_hidrostatik';

    public function label(): string
    {
        return match ($this) {
            self::Refill => 'Refill',
            self::Service => 'Servis',
            self::Replacement => 'Ganti unit',
            self::HydrostaticTest => 'Uji hidrostatik',
        };
    }

    public function updatesExpiry(): bool
    {
        return $this !== self::Service;
    }
}
