<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $token;
    public string $emailAddress;

    public function __construct(string $token, string $email)
    {
        $this->token = $token;
        $this->emailAddress = $email;
    }

    public function build()
    {
        return $this->subject('Reset your password')
            ->view('emails.reset_password')
            ->with([
                'token' => $this->token,
                'email' => $this->emailAddress,
            ]);
    }
}
