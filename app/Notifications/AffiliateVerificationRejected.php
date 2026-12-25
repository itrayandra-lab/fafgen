<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AffiliateVerificationRejected extends Notification
{
    use Queueable;

    public function __construct(public string $reason)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Verifikasi Ditolak',
            'message' => 'Verifikasi ditolak. Alasan: ' . $this->reason . ' — Silakan perbaiki data dan kirim ulang.',
            'type' => 'error',
            'url' => route('affiliate.verification'),
        ];
    }
}
