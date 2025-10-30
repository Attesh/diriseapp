<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class LowStockNotification extends Notification
{
    use Queueable;

    protected $type;
    protected $product;
    protected $status;

    /**
     * Create a new notification instance.
     */
    public function __construct($type, $product, $status = 'pending')
    {
        $this->type = $type;
        $this->product = $product;
        $this->status = $status;
    }

    /**
     * Get the notification's delivery channels.
     * Only store in the database (no email).
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification (for database storage).
     */
    public function toArray($notifiable)
    {
        return [
            'id'        => $this->product['id'],
            'name'      => $this->product['name'],
            'status'    => $this->status,
            'type'      => $this->type,
            // 'message'   => "The product {$this->product->name} is in {$this->status} status.",
        ];
    }
}
