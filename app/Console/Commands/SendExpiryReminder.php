<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\Extinguisher;
use App\Models\User;
use App\Notifications\ExpiryReminder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

#[Signature('apar:reminder')]
#[Description('Kirim email pengingat APAR yang kadaluarsa atau akan kadaluarsa ke semua admin')]
class SendExpiryReminder extends Command
{
    public function handle(): int
    {
        $extinguishers = Extinguisher::active()
            ->with('location')
            ->where(fn ($q) => $q->expired()->orWhere(fn ($q) => $q->expiringSoon()))
            ->orderBy('expires_at')
            ->get();

        if ($extinguishers->isEmpty()) {
            $this->info('Semua APAR aman, tidak ada pengingat yang dikirim.');

            return self::SUCCESS;
        }

        $admins = User::where('role', Role::Admin)->where('is_active', true)->whereNotNull('email')->get();

        Notification::send($admins, new ExpiryReminder($extinguishers));

        $this->info("Pengingat {$extinguishers->count()} APAR dikirim ke {$admins->count()} admin.");

        return self::SUCCESS;
    }
}
