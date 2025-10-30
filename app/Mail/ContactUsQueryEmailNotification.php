<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactUsQueryEmailNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $array;

    public function __construct($array)
    {
        $this->array = $array;
    }

    public function build()
    {
        return $this->view($this->array['view'])
            ->from($this->array['email'])
            ->subject($this->array['subject'])
            ->with([
                'name' => $this->array['name'],
                'email' => $this->array['email'],
                'phone' => $this->array['phone'],
                'message' => $this->array['message']
            ]);
    }
}
