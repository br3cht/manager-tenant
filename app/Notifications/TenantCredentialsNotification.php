<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class TenantCredentialsNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $tenantName,
        public readonly string $userName,
        public readonly string $email,
        public readonly string $password
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Your {$this->tenantName} Account Credentials")
            ->greeting("Hello {$this->userName}!")
            ->line("Your account for {$this->tenantName} has been created successfully.")
            ->line('Here are your login credentials:')
            ->line("Email: {$this->email}")
            ->line("Password: {$this->password}")
            ->line('Please change your password after first login.')
            ->action('Login', url('/login'));
    }
}
