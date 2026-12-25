<?php

namespace App\Notifications;

use App\Models\User\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/** Kabar singkat untuk pengguna (mis. karyawan): sampel disetujui, hadiah diumumkan, dan sebagainya. */
class UserNotice extends Notification
{
    use Queueable;

    public function __construct(
        private string $title,
        private string $message,
        private string $type = 'info',   // info | success | error
    ) {
    }

    public static function send(?User $user, string $title, string $message, string $type = 'info'): void
    {
        if (!$user) {
            return;
        }
        try {
            $user->notify(new self($title, $message, $type));
        } catch (\Throwable $e) {
            \Log::warning('UserNotice gagal dikirim: ' . $e->getMessage());
        }
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return ['title' => $this->title, 'message' => $this->message, 'type' => $this->type];
    }
}
