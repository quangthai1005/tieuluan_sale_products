<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Dữ liệu liên hệ của khách hàng.
     *
     * @var array
     */
    public $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('[Liên hệ] ' . $this->data['name'] . ' - ' . config('app.name'))
            ->replyTo($this->data['email'], $this->data['name'])
            ->view('emails.contact');
    }
}
