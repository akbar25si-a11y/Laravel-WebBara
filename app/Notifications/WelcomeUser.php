<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Password;

// Email 1: dikirim saat akun baru dibuat (register, login Google pertama, tambah user oleh Admin)
class WelcomeUser extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => Password::createToken($notifiable),
            'email' => $notifiable->email,
        ]);

        return (new MailMessage)
            ->subject('Selamat Datang, ' . $notifiable->name . '!')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Akun Anda berhasil dibuat pada Jahitkan.')
            ->line('Nama: ' . $notifiable->name)
            ->line('Email: ' . $notifiable->email)
            ->line('Jika ingin membuat atau mengganti password, klik tombol di bawah ini.')
            ->action('Reset Password', $url)
            ->line('Link ini berlaku selama ' . config('auth.passwords.users.expire') . ' menit.')
            ->salutation('Salam, Jahitkan');
    }
}
