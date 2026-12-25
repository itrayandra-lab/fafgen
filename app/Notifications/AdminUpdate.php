<?php

namespace App\Notifications;

use App\Models\User\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;

/**
 * Kabar untuk ADMIN yang muncul di "Kotak Update". Tidak perlu persetujuan; hanya memberi tahu ada yang baru.
 * category: konten | sampel | karyawan | verifikasi
 */
class AdminUpdate extends Notification
{
    use Queueable;

    public function __construct(
        private string $category,
        private string $title,
        private string $message,
        private ?string $url = null,
    ) {
    }

    /** Kirim ke semua admin. Gagal mengirim kabar tidak boleh menggagalkan aksi pengguna. */
    public static function send(string $category, string $title, string $message, ?string $url = null): void
    {
        try {
            NotificationFacade::send(
                User::whereIn('role', ['admin', 'super_admin'])->get(),
                new self($category, $title, $message, $url)
            );
        } catch (\Throwable $e) {
            \Log::warning('AdminUpdate gagal dikirim: ' . $e->getMessage());
        }
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title'    => $this->title,
            'message'  => $this->message,
            'type'     => 'info',
            'category' => $this->category,
            'url'      => $this->url,
        ];
    }
}
