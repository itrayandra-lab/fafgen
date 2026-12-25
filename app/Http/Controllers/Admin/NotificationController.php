<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    /**
     * List all notifications for the admin.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $notifications = $user->notifications()
            ->when($request->filled('type'), function ($q) use ($request) {
                $q->where('data', 'LIKE', '%"type":"' . $request->type . '"%');
            })
            ->when($request->filled('category'), function ($q) use ($request) {
                $q->where('data', 'LIKE', '%"category":"' . preg_replace('/[^a-z]/', '', $request->category) . '"%');
            })
            ->when($request->filled('unread'), function ($q) {
                $q->whereNull('read_at');
            })
            ->paginate(20);

        $stats = [
            'total'   => $user->notifications()->count(),
            'unread'  => $user->unreadNotifications()->count(),
            'read'    => $user->readNotifications()->count(),
        ];

        $categories = [
            'konten'     => ['🎬', 'Konten karyawan'],
            'sampel'     => ['🧴', 'Pengajuan sampel'],
            'karyawan'   => ['👤', 'Karyawan baru'],
            'verifikasi' => ['🪪', 'Verifikasi'],
            'pembayaran' => ['💳', 'Pembayaran'],
        ];

        return view('admin.notifications.index', compact('notifications', 'stats', 'categories'));
    }

    /**
     * Mark a single notification as read.
     */
    public function markRead(DatabaseNotification $notification)
    {
        $user = auth()->user();

        // Security: only allow if this notif belongs to this admin
        if ($notification->notifiable_id !== $user->id || $notification->notifiable_type !== get_class($user)) {
            abort(403);
        }

        $notification->markAsRead();

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    /**
     * Mark ALL notifications as read.
     */
    public function markAllRead()
    {
        $user = auth()->user();
        $user->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    /**
     * Destroy (delete) a notification.
     */
    public function destroy(DatabaseNotification $notification)
    {
        $user = auth()->user();

        if ($notification->notifiable_id !== $user->id || $notification->notifiable_type !== get_class($user)) {
            abort(403);
        }

        $notification->delete();

        return back()->with('success', 'Notifikasi dihapus.');
    }
}
