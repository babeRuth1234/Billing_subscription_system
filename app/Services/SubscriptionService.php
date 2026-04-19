<?php

namespace App\Services;

use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;

class SubscriptionService
{
    /**
     * Handles the logic for subscribing a user to a plan.
     */
    public function subscribe(User $user, Plan $plan): Subscription
    {
        // 1. Calculate if there's a trial, and when it ends
        $trialEndsAt = $plan->trial_period_days > 0 
            ? now()->addDays($plan->trial_period_days) 
            : null;

        // 2. Figure out when the current billing cycle actually ends
        if ($trialEndsAt) {
            $billingCycleEnds = $trialEndsAt;
        } else {
            $billingCycleEnds = $plan->interval === 'year' 
                ? now()->addYear() 
                : now()->addMonth();
        }

        // 3. Create the subscription through the User relationship!
        // Because we set up the relationships in Step 2, Laravel knows to inject the user_id automatically.
        return $user->subscriptions()->create([
            'plan_id' => $plan->id,
            'status' => $trialEndsAt ? 'trialing' : 'active',
            'starts_at' => now(),
            'trial_ends_at' => $trialEndsAt,
            'ends_at' => $billingCycleEnds,
        ]);
    }
}
