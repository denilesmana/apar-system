<?php

namespace App\Notifications;

use App\Models\Extinguisher;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

class ExpiryReminder extends Notification
{
    use Queueable;

    /**
     * @param  Collection<int, Extinguisher>  $extinguishers
     */
    public function __construct(public Collection $extinguishers) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject("Pengingat: {$this->extinguishers->count()} APAR perlu perhatian")
            ->greeting("Halo {$notifiable->name},")
            ->line('APAR berikut sudah atau akan segera kadaluarsa:');

        foreach ($this->extinguishers as $extinguisher) {
            $mail->line(sprintf(
                '• %s — %s — %s (%s)',
                $extinguisher->code,
                $extinguisher->location?->label() ?? 'Tanpa lokasi',
                $extinguisher->expires_at->translatedFormat('d M Y'),
                $extinguisher->expiry_status->label(),
            ));
        }

        return $mail->action('Lihat daftar APAR', route('extinguishers.index', ['expiry' => 'segera']));
    }
}
