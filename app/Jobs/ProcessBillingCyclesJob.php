<?php

namespace App\Jobs;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessBillingCyclesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Finds subscriptions ending today and dispatches worker jobs for each one.
     */
    public function handle(): void
    {
        // 1. Query the database for active subscriptions that are due for billing today (or earlier)
        $subscriptionsDue = Subscription::where('status', 'active')
            ->whereDate('ends_at', '<=', now())
            ->get();

        // 2. Loop through every single one, and throw it onto the queue!
        foreach ($subscriptionsDue as $subscription) {
            
            // This is the magic! This instantly throws it into the background queue 
            // without waiting for Paystack to respond.
            ChargeSubscriptionJob::dispatch($subscription);
            
        }
    }
}
