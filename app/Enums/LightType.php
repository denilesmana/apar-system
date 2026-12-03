<?php

namespace App\Enums;

enum LightType: string
{
    case Emergency = 'emergency';
    case ExitSign = 'exit_sign';

    public function label(): string
    {
        return match ($this) {
            self::Emergency => 'Lampu Emergency',
            self::ExitSign => 'Exit Sign',
        };
    }

    public function codePrefix(): string
    {
        return match ($this) {
            self::Emergency => 'EL',
            self::ExitSign => 'EXIT',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Emergency => 'lightbulb',
            self::ExitSign => 'door-open',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Emergency => 'amber',
            self::ExitSign => 'emerald',
        };
    }

    public function checklistCategory(): ChecklistCategory
    {
        return match ($this) {
            self::Emergency => ChecklistCategory::Emergency,
            self::ExitSign => ChecklistCategory::ExitSign,
        };
    }
}
