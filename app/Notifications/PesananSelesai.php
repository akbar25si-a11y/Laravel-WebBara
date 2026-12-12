<?php

namespace App\Notifications;

use App\Models\Pesanan;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// Email 2 (kondisi custom): status pesanan berubah menjadi "Selesai"
class PesananSelesai extends Notification
{
    public function __construct(public Pesanan $pesanan)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pesanan Anda sudah selesai')
            ->greeting('Halo, ' . $notifiable->first_name . ' ' . $notifiable->last_name . '!')
            ->line('Jahitan Anda sudah selesai dan siap diambil.')
            ->line('Jenis pakaian: ' . $this->pesanan->jenis_pakaian)
            ->line('Jumlah: ' . $this->pesanan->jumlah)
            ->line('Harga: Rp ' . number_format($this->pesanan->harga, 0, ',', '.'))
            ->salutation('Salam, Jahitkan');
    }
}
