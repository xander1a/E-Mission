<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MissionCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mission;

    /**
     * Create a new message instance.
     */
    public function __construct($mission)
    {
        $this->mission = $mission;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Mission Created Successfully')
                    ->view('email');
    }
}
