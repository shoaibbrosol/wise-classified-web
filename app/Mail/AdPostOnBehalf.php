<?php
namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
class AdPostOnBehalf extends Mailable
{
    use Queueable, SerializesModels;
    public $details;
    /**
     * Create a new message instance.
     */
    public function __construct($details, $subject)
    {
        $this->details = $details;
        $this->subject = $subject;
    }
    public function build()
    {
        $from = 'info@wisewheels.com.pk';
        $name = 'WiseWheels';
        return $this->from($from, $name)
            ->view('emails.ad_post_on_behalf')
            ->subject($this->subject)
            ->with(['data' => $this->details]);
    }
}

