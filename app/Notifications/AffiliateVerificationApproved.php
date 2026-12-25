<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AffiliateVerificationApproved extends Notification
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
            'title' => 'Verifikasi Disetujui!',
            'message' => 'Selamat! Verifikasi akun affiliate kamu sudah disetujui. Sekarang kamu bisa mulai promosikan produk dan dapat komisi.',
            'type' => 'success',
            'url' => route('affiliate.dashboard'),
        ];
    }
}
