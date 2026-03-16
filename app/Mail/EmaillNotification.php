<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmaillNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $emailData;
    public $subject;

    public function __construct($emailData, $subject = 'Wise Wheels')
    {
        $this->emailData = $emailData;
        $this->subject = $subject;
    }

    public function build()
    {
        return $this->from('info@wisewheels.com.pk', 'WiseWheels')
            ->view('emails.error_email')
            ->subject($this->subject)
            ->with(['data' => $this->emailData]);
    }
}
