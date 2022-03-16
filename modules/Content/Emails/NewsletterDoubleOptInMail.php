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
    public $newsletterEntity;

    /**
     * Create a new message instance.
     * @param Newsletter $newsletterEntity
     */
    public function __construct(Newsletter $newsletterEntity)
    {
        $this->newsletterEntity = $newsletterEntity;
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
