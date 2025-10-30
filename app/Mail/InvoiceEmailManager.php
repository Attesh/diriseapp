<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvoiceEmailManager extends Mailable
{
    use Queueable, SerializesModels;

    public $data = [];

    /**
     * Create a new message instance.
     *
     * @param array $data Array containing 'order', 'subject', 'view', and any other variables
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $view = $this->data['view'];
        $subject = $this->data['subject'];
        $variables = $this->data;
        unset($variables['view']);

        return $this->subject($subject)
                    ->view($view)
                    ->with($variables);
    }
}
