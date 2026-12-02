<?php

namespace App\Enums;

use Carbon\CarbonInterface;

enum ExpiryStatus: string
{
    case Safe = 'aman';
    case Soon = 'segera';
    case Expired = 'kadaluarsa';

    public const SOON_DAYS = 30;

    public static function fromDate(CarbonInterface $date): self
    {
        $today = today();

        return match (true) {
            $date->lt($today) => self::Expired,
            $date->lte($today->copy()->addDays(self::SOON_DAYS)) => self::Soon,
            default => self::Safe,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Safe => 'Aman',
            self::Soon => 'Segera kadaluarsa',
            self::Expired => 'Kadaluarsa',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Safe => 'emerald',
            self::Soon => 'amber',
            self::Expired => 'rose',
        };
    }
}
