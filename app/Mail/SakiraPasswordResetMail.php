<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class SakiraPasswordResetMail extends Mailable
{
    public function __construct(public string $resetUrl, public int $minutes = 30) {}

    public function build(): static
    {
        return $this->subject('Reset kata sandi SaKiRa')
            ->view('emails.sakira-password-reset')
            ->text('emails.sakira-password-reset-text');
    }
}
