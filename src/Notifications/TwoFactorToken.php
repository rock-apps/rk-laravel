<?php

namespace Rockapps\RkLaravel\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Rockapps\RkLaravel\Models\User;
use Zenvia\Model\Sms;
use Zenvia\Model\SmsFacade;

class TwoFactorToken extends ResetPasswordNotification
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['sms'];
    }

    /**
     * @param  mixed $notifiable
     */
    public function toSms($notifiable)
    {
        /** @var User $notifiable */
$sms = new SmsFacade();
$sms->send();
$sms2 = new Sms();
$sms2->
        var_dump($notifiable->two_factor_token);

//        return (new MailMessage)
//            ->greeting('Olá ' . $notifiable->getFirstName() . ',')
//            ->subject('Ativação de E-mail')
//            ->line('Você está recebendo este e-mail pois se cadastrou! Clique no botão abaixo para confirmar seu e-mail')
//            ->action('Confirmar E-mail', url('activation/email', $code))
//            ;
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
