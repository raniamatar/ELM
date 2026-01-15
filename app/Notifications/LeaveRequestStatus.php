<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveRequestStatus extends Notification
{
    use Queueable;

    private $status;
    private $message;
    private $userid;

    /**
     * Create a new notification instance.
     */
    public function __construct($status,$message,$userid)
    {
        $this->status=$status;
        $this->message=$message;
        $this->userid=$userid;

    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];

        $channels=['database'];
        if($notifiable->notification_preferences['order_created']['sms']??false){
            $channels[]='vonage';
        }
        if($notifiable->notification_preferences['order_created']['mail']??false){
            $channels[]='mail';
        }
        if($notifiable->notification_preferences['order_created']['broadcast']??false){
            $channels[]='broadcast';
        }
        return $channels;

    }

    /**
     * Get the mail representation of the notification.
     */
    // public function toMail(object $notifiable): MailMessage
    // {
    //     // return (new MailMessage)
    //     //             ->line('The introduction to the notification.')
    //     //             ->action('Notification Action', url('/'))
    //     //             ->line('Thank you for using our application!');
    // }

    public function toDatabase($notifiable){
        
              
        return[
            'status'=>$this->status,
            'icon'=>'fas fa-file',
            'message'=>$this->message,
            'link'=>url('dashboard')
        
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
