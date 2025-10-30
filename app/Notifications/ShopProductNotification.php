<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ShopProductNotification extends Notification
{
    use Queueable;

    protected $type;
    protected $product;
    protected $status;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($type, $product, $status='pending')
    {
        $this->type = $type;
        $this->product = $product;
        $this->status = $status;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail','database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $mailMessage = new MailMessage();
        if ($this->status === 'Low Stock') {
            return $mailMessage
                ->subject('Low Stock Alert: ' . $this->product->name)
                ->greeting('Hello ' . $notifiable->name . ',')
                ->line('The stock for the following product is running low:')
                ->line('**Product:** ' . $this->product->name)
                ->line('**Stock Status:** ' . $this->status)
                ->line('**Product Type:** ' . ucfirst($this->type))
                ->action('View Product', url('/product/' . $this->product->slug))
                ->line('Please restock as soon as possible.')
                ->line('Thank you for using our platform!');
        }
        else {
            return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
        }

    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'id'        => $this->product['id'],
            'name'      => $this->product['name'],
            'status'    => $this->status,
            'type'      => $this->type
        ];
    }
}
