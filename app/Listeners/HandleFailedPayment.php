<?php

namespace App\Listeners;

use App\Events\PaymentFailed;
use Illuminate\Support\Facades\Log;

class HandleFailedPayment
{
    

    public function handle(PaymentFailed $event): void
    {
        
        $subscription = $event->subscription;
        $user = $subscription->user;

        
        Log::info("Sent email to {$user->name}: Hey! Your payment for the {$subscription->plan->name} plan failed.");

        
        $failedCount = $subscription->invoices()->where('status', 'failed')->count();

        if ($failedCount >= 3) {
            
            
            $subscription->cancel();
            
            Log::alert("User {$user->email}'s subscription was automatically canceled due to 3 failed strikes!");
        }
    }
}
