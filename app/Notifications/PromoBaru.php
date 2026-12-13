<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * EMAIL 2 - KONDISI CUSTOM (studi kasus toko):
 * Saat Admin menambahkan PROMO baru dengan status "Aktif",
 * seluruh user ber-role Pelanggan mendapat email info promo.
 *
 * Dipanggil di PromoController@store.
 */
class PromoBaru extends Notification
{
    use Queueable;

    /**
     * @param object $promo hasil query promo JOIN produk
     *                      (nama_promo, diskon_persen, tanggal_mulai, tanggal_selesai, nama_produk, harga)
     */
    public function __construct(public object $promo)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $p = $this->promo;

        $hargaAwal  = (float) $p->harga;
        $hargaPromo = $hargaAwal - ($hargaAwal * $p->diskon_persen / 100);

        $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $tgl    = fn ($d) => \Illuminate\Support\Carbon::parse($d)->format('d M Y');

        return (new MailMessage)
            ->subject('Promo Baru: ' . $p->nama_promo . ' - Diskon ' . $p->diskon_persen . '%')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Ada promo baru untuk Anda:')
            ->line('Promo: ' . $p->nama_promo)
            ->line('Produk: ' . $p->nama_produk)
            ->line('Diskon: ' . $p->diskon_persen . '%')
            ->line('Harga: ' . $rupiah($hargaAwal) . ' menjadi ' . $rupiah($hargaPromo))
            ->line('Periode: ' . $tgl($p->tanggal_mulai) . ' s/d ' . $tgl($p->tanggal_selesai))
            ->action('Lihat Promo', route('home'))
            ->line('Jangan sampai terlewat!')
            ->salutation('Salam, Sistem Management');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'nama_promo'    => $this->promo->nama_promo,
            'diskon_persen' => $this->promo->diskon_persen,
        ];
    }
}
