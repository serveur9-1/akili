<?php

namespace App\Jobs;

use DateTime;

use App\Models\User;
use App\Mail\MailerSystem;

use Illuminate\Support\Facades\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotifyUserOfCompletedExport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $user;
    public $filename;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user, $filename)
    {
        $this->user = $user;
        $this->filename = $filename;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->user->email)->send(new MailerSystem($this->user->name, $this->filename, "Notification de votre demande d\'exportation de données!"));
    }

    /**
     * Determine the time at which the job should timeout.
    */
    public function retryUntil(): DateTime
    {
        return now()->addMinutes(10);
    }

}
