<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StockAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public $product;
    public $user_name;
    public $product_name;
    public $newStock;
    public $product_low_stock_quantity;

    /**
     * Create a new message instance.
     */
    public function __construct($product, $user_name, $product_name, $newStock, $product_low_stock_quantity)
    {
        $this->product = $product;
        $this->user_name = $user_name;
        $this->product_name = $product_name;
        $this->newStock = $newStock;
        $this->product_low_stock_quantity = $product_low_stock_quantity;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Stock Alert: ' . $this->product_name)
                    ->view('emails.stock_alert');
    }
}
