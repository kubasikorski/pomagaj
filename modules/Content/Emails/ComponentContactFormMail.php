<?php

namespace Modules\Content\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ComponentContactFormMail extends Mailable
{
    use Queueable, SerializesModels;
    /**
     * @var array
     */
    public $form;

    /**
     * Create a new message instance.
     * @param array $form
     */
    public function __construct($form = [])
    {
        $this->form = $form;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            ->subject(config('app.name').' - '.gt('Formularz kontaktowy'))
            ->from(config('mail.from.address'))
            ->markdown('content::frontend.emails.component_contact_form');
    }
}
