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

    

    public function handle(): void
    {
        
        $subscriptionsDue = Subscription::where('status', 'active')
            ->whereDate('ends_at', '<=', now())
            ->get();

        
        foreach ($subscriptionsDue as $subscription) {
            
            
            
            ChargeSubscriptionJob::dispatch($subscription);
            
        }
    }
}
