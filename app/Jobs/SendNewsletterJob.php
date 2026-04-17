<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendNewsletterJob implements ShouldQueue
{
    use Queueable;

    public $newsletter;

    /**
     * Create a new job instance.
     */
    public function __construct(\App\Models\Newsletter $newsletter)
    {
        $this->newsletter = $newsletter;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $subscribers = \App\Models\NewsletterSubscriber::all();

        foreach ($subscribers as $subscriber) {
            \Illuminate\Support\Facades\Mail::to($subscriber->email)->send(new \App\Mail\NewsletterMail($this->newsletter));
        }

        $this->newsletter->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }
}
