<?php

namespace App\Enums;

enum CheckResult: string
{
    case Ok = 'ok';
    case NotOk = 'tidak_ok';
    case NotApplicable = 'na';

    public function label(): string
    {
        return match ($this) {
            self::Ok => 'Sesuai',
            self::NotOk => 'Tidak sesuai',
            self::NotApplicable => 'N/A',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Ok => 'emerald',
            self::NotOk => 'rose',
            self::NotApplicable => 'slate',
        };
    }
}
