<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AffiliateVerificationSubmitted extends Notification
{
    use Queueable;

    public function __construct()
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Verifikasi Submitted',
            'message' => 'Data verifikasi kamu sudah terkirim dan sedang menunggu review admin (1-3 hari kerja).',
            'type' => 'info',
            'url' => route('affiliate.dashboard'),
        ];
    }
}
