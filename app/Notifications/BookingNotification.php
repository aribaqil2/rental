<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Order $order,
        public string $message,
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if (! in_array(config('mail.default'), ['log', 'array', null], true)) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Booking '.$this->order->booking_code)
            ->line($this->message)
            ->line('Status: '.$this->order->statusLabel());
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'booking_code' => $this->order->booking_code,
            'message' => $this->message,
            'status' => $this->order->status,
        ];
    }
}
