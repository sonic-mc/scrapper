<?php

namespace App\Notifications;

use App\Models\Job;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewJobNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Job $job)
    {
    }

    public function via($notifiable): array
    {
        // Basic email; extend with 'database' or custom WhatsApp channel.
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $job = $this->job;

        return (new MailMessage)
            ->subject('New Job: ' . $job->title)
            ->greeting('Hello!')
            ->line('A new job matching your interests has been scraped.')
            ->line('Title: ' . $job->title)
            ->line('Company: ' . $job->company)
            ->line('Location: ' . $job->location)
            ->line('Source: ' . $job->source)
            ->line('Category: ' . ($job->category ?? 'N/A'))
            ->action('View Job', $job->url ?? url('/jobs'))
            ->line('Description snippet:')
            ->line(str($job->description)->limit(200));
    }
}

