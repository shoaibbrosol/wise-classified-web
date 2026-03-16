<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AuctionSheetMail extends Mailable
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
            ->view('emails.auction_sheet')
            ->subject($this->subject)
            ->with(['data' => $this->emailData]);
    }
}

