<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ComplaintStatusUpdated extends Notification
{
    use Queueable;

    protected $complaint;
    protected $newStatus;
    protected $messageText;

    public function __construct($complaint, $newStatus, $messageText)
    {
        $this->complaint = $complaint;
        $this->newStatus = $newStatus;
        $this->messageText = $messageText;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Complaint Status Update: ' . $this->complaint->title)
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('The status of your complaint has been updated to: ' . $this->newStatus)
                    ->line('Message: ' . $this->messageText)
                    ->action('View Complaint', url('/citizen/complaints/' . $this->complaint->_id))
                    ->line('Thank you for using our civic platform!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
