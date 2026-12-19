<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetPasswordCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Mã xác nhận đặt lại mật khẩu.
     *
     * @var string
     */
    public $code;

    public function __construct(string $code)
    {
        $this->code = $code;
    }

    public function build()
    {
        return $this->subject('Mã đặt lại mật khẩu - ' . config('app.name'))
            ->view('emails.reset-password-code');
    }
}
