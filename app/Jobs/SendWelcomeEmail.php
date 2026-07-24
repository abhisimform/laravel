<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

class SendWelcomeEmail implements ShouldQueue // <-- Crucial: Tells Laravel to queue it, not run it immediately!
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public User $user)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Http::post('https://emailprovider.com', [
            'email' => $this->user->email,
            'message' => 'Welcome to our platform!'
        ]);
    }
}
