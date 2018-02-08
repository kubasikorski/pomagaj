<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Class FrontendResetPasswordNotification
 * @package App\Notifications
 */
class FrontendResetPasswordNotification extends Notification
{
    use Queueable;

    /**
     * @var string
     */
    protected $token;

    /**
     * @var string
     */
    protected $route;

    /**
     * Create a new notification instance.
     * @param string $token
     * @param string $route
     */
    public function __construct($token, $route)
    {
        $this->token = $token;
        $this->route = $route;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(trans('auth.email_reset_password_subject'))
            ->line(trans('auth.email_reset_password_info'))
            ->line(trans('auth.email_reset_password_incentive'))
            ->action(trans('auth.email_reset_password_action'), url(config('app.url').route($this->route, [\App::getLocale(), $this->token], false)))
            ->line(trans('auth.email_reset_password_ignore'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
