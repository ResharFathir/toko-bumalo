<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SizeAvailable extends Notification
{
    public function __construct(public Product $product, public string $size) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Stok kembali tersedia di Bumalo.id')
            ->greeting('Ukuran yang kamu tunggu sudah tersedia')
            ->line($this->product->displayName().' · EU '.$this->size)
            ->action('Lihat produk', route('products.show', $this->product));
    }
}
