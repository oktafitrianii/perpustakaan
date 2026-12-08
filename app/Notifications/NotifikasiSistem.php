<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NotifikasiSistem extends Notification
{
    use Queueable;

    protected string $judul;
    protected string $pesan;
    protected string $url;
    protected string $jenis;

    public function __construct(
        string $judul,
        string $pesan,
        string $url = '#',
        string $jenis = 'informasi'
    ) {
        $this->judul = $judul;
        $this->pesan = $pesan;
        $this->url = $url;
        $this->jenis = $jenis;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'url' => $this->url,
            'jenis' => $this->jenis,
            'waktu' => now()->toDateTimeString(),
        ];
    }
}