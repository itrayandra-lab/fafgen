<?php

namespace App\Notifications;

use App\Models\Affiliate\Affiliate;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/** Untuk ADMIN: ada affiliate yang baru mengirim data verifikasi dan perlu diperiksa. */
class AffiliateVerificationNeedsReview extends Notification
{
    use Queueable;

    public function __construct(private Affiliate $affiliate)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $name = $this->affiliate->user?->name ?? 'Seorang affiliate';

        return [
            'title' => 'Ada verifikasi baru yang perlu diperiksa',
            'message' => "{$name} sudah mengirim data verifikasi (KTP, selfie, dan rekening). Klik untuk memeriksa lalu Setujui atau Tolak.",
            'type' => 'info',
            'category' => 'verifikasi',
            'url' => route('admin.verification.show', $this->affiliate),
        ];
    }
}
