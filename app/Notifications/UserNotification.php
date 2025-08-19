<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $url = "https://rentmeall.co/";
        return (new MailMessage)
                 ->from('admin@rentmeall.co', 'Barrett Blair')
                 ->error()
                ->subject('Subject')
                ->greeting('Hello!')
                ->line('One of your invoices has been paid!')
                ->lineIf(1 > 0, "Amount paid: 100")
                ->action('View Invoice', $url)
                ->line('Thank you for using our application!'); //->markdown('mail.user.notification');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
              'invoice_id' => '12',
        'amount' => '1000',
        ];
    }
}
