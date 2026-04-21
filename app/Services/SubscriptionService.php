<?php

namespace App\Services;

use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;

class SubscriptionService
{
    

    public function subscribe(User $user, Plan $plan): Subscription
    {
        
        $trialEndsAt = $plan->trial_period_days > 0 
            ? now()->addDays($plan->trial_period_days) 
            : null;

        
        if ($trialEndsAt) {
            $billingCycleEnds = $trialEndsAt;
        } else {
            $billingCycleEnds = $plan->interval === 'year' 
                ? now()->addYear() 
                : now()->addMonth();
        }

        
        
        return $user->subscriptions()->create([
            'plan_id' => $plan->id,
            'status' => $trialEndsAt ? 'trialing' : 'active',
            'starts_at' => now(),
            'trial_ends_at' => $trialEndsAt,
            'ends_at' => $billingCycleEnds,
        ]);
    }
}
