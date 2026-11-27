<?php

namespace App\Notifications;

use App\Models\Order;
use App\Services\Cart;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderUpdate extends Notification
{
    public function __construct(public Order $order, public string $event)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $o = $this->order;
        $mail = (new MailMessage)->greeting('Halo '.$o->customer_name.',');

        match ($this->event) {
            'created' => $mail
                ->subject("Pesanan {$o->invoice_number} diterima")
                ->line('Terima kasih sudah belanja di Brawchandise. Pesananmu sudah kami terima.')
                ->line('Total transfer: **'.Cart::rupiah($o->total_amount).'**')
                ->line('Rekening: '.config('shop.bank.name').' '.config('shop.bank.number').' a.n. '.config('shop.bank.holder'))
                ->line('Setelah transfer, unggah bukti pembayaran di halaman pesanan.'),

            'verified' => $mail
                ->subject("Pembayaran pesanan {$o->invoice_number} terverifikasi")
                ->line('Pembayaranmu sudah kami verifikasi. Pesanan sedang kami proses.'),

            'rejected' => $mail
                ->subject("Bukti transfer pesanan {$o->invoice_number} belum bisa diterima")
                ->line('Bukti transfermu belum bisa kami terima.')
                ->line('Alasan: '.$o->rejection_reason)
                ->line('Silakan unggah ulang bukti yang benar di halaman pesanan.'),

            'shipped' => $mail
                ->subject("Pesanan {$o->invoice_number} sudah dikirim")
                ->line('Pesananmu sudah dikirim.')
                ->line('Kurir: '.$o->shipping_courier)
                ->line('Nomor resi: **'.$o->tracking_number.'**'),

                'cancelled' => $mail
    ->subject("Pesanan {$o->invoice_number} dibatalkan")
    ->line('Pesanan ini sudah dibatalkan.')
    ->line('Jika ini keliru, hubungi kami lewat WhatsApp.'),

            default => $mail->subject("Pembaruan pesanan {$o->invoice_number}")
                ->line('Status pesananmu: '.$o->status_label),
        };

        return $mail
            ->action('Lihat pesanan', route('orders.show', $o))
            ->salutation('Salam, Brawchandise');
    }
}