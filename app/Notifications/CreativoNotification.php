<?php

namespace App\Notifications;

use App\Models\CommissionRequest;
use App\Models\User;
use Illuminate\Notifications\Notification;

// Satu kelas untuk semua notifikasi in-app: cukup judul, isi, dan tautan tujuan.
class CreativoNotification extends Notification
{
    public function __construct(
        private string $title,
        private string $body,
        private ?string $url = null,
    ) {}

    public static function send(?User $user, string $title, string $body, ?string $url = null): void
    {
        $user?->notify(new self($title, $body, $url));
    }

    // Notifikasi untuk klien atau freelancer pada sebuah pesanan komisi.
    public static function order(CommissionRequest $order, string $to, string $title, string $text): void
    {
        $toClient = $to === 'client';

        self::send(
            $toClient ? $order->client : $order->freelancerProfile?->user,
            $title,
            '"' . $order->package_title . '" · ' . $text,
            route($toClient ? 'orders' : 'freelancer.commissions', [], false)
        );
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return ['title' => $this->title, 'body' => $this->body, 'url' => $this->url];
    }
}
