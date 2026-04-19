<?php

namespace App\Listeners;

use App\Events\PaymentFailed;
use Illuminate\Support\Facades\Log;

class HandleFailedPayment
{
    /**
     * Handle the event side-effects.
     */
    public function handle(PaymentFailed $event): void
    {
        // 1. Unpack the data
        $subscription = $event->subscription;
        $user = $subscription->user;

        // 2. Simulate sending a warning email
        Log::info("Sent email to {$user->name}: Hey! Your payment for the {$subscription->plan->name} plan failed.");

        // 3. The 3-Strike Check!
        $failedCount = $subscription->invoices()->where('status', 'failed')->count();

        if ($failedCount >= 3) {
            // Because you built the cancel() helper function inside the Model earlier, 
            // the code here is beautifully short and clean!
            $subscription->cancel();
            
            Log::alert("User {$user->email}'s subscription was automatically canceled due to 3 failed strikes!");
        }
    }
}
