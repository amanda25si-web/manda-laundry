<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LaundrySelesai extends Notification
{
    use Queueable;

    protected $nama;
    protected $noTransaksi;
    protected $layanan;

    public function __construct($nama, $noTransaksi, $layanan)
    {
        $this->nama = $nama;
        $this->noTransaksi = $noTransaksi;
        $this->layanan = $layanan;
    }

    public function via(object $notifiable): array
{
    return ['mail'];
}

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Laundry Anda Sudah Selesai')
            ->greeting('Halo, ' . $this->nama . '!')
            ->line('Kami ingin menginformasikan bahwa laundry Anda sudah selesai diproses.')
            ->line('Nomor Transaksi: ' . $this->noTransaksi)
            ->line('Jenis Layanan: ' . $this->layanan)
            ->line('Silakan datang ke Laundry Kita untuk mengambil laundry Anda.')
            ->line('Terima kasih telah menggunakan layanan Laundry Kita!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'nama' => $this->nama,
            'no_transaksi' => $this->noTransaksi,
            'layanan' => $this->layanan,
            'pesan' => 'Laundry Anda sudah selesai dan siap diambil.',
        ];
    }
}
