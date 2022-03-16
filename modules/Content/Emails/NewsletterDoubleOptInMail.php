<?php

namespace Modules\Content\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Newsletter;

class NewsletterDoubleOptInMail extends Mailable
{
    use Queueable, SerializesModels;
    /**
     * @var array
     */
    public $token;

    /**
     * Create a new message instance.
     * @param $token
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            ->subject(config('app.name').' - '.gt('potwierdź subskrypcję newslettera'))
            ->from(config('mail.from.address'))
            ->markdown('content::frontend.emails.newsletter_doubleoptin');
    }
}
