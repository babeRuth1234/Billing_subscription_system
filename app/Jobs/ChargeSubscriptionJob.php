<?php

namespace App\Jobs;

use App\Models\Subscription;
use App\Services\BillingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ChargeSubscriptionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $subscription;

    /**
     * Pass the subscription we want to charge into the box!
     */
    public function __construct(Subscription $subscription)
    {
        $this->subscription = $subscription;
    }

    /**
     * Execute the job.
     * Note: Laravel is super smart. If you type-hint BillingService here, 
     * Laravel will automatically go find our service and give it to us!
     */
    public function handle(BillingService $billingService): void
    {
        // 1. In the real world, you'd fetch the user's saved Auth Code from the database. 
        // We'll just define a dummy string for this exercise.
        $savedAuthCode = 'AUTH_xy123';
        
        // 2. Process the charge!
        $billingService->generateInvoice($this->subscription, $savedAuthCode);

        // Fun Fact: If generateInvoice throws an Exception (because Paystack is down),
        // Laravel's Queue system will automatically log the failure and try running this job again later!
    }
}
