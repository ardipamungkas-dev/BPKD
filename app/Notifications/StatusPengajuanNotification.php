<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StatusPengajuanNotification extends Notification
{
    use Queueable;

    public $pengajuan;
    public $pesan;

    public function __construct($pengajuan, $pesan)
    {
        $this->pengajuan = $pengajuan;
        $this->pesan = $pesan;
    }

    public function via($notifiable)
    {
        return ['database']; // Menyimpan notif ke database agar bisa ditampilkan di icon lonceng
    }

    public function toArray($notifiable)
    {
        return [
            'uuid_pengajuan' => $this->pengajuan->uuid,
            'id_skpd' => $this->pengajuan->id_skpd,
            'keterangan' => $this->pengajuan->keterangan ?? 'Pengajuan Dokumen',
            'pesan' => $this->pesan,
        ];
    }
}