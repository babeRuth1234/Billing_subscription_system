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

    

    public function __construct(Subscription $subscription)
    {
        $this->subscription = $subscription;
    }

    

    public function handle(BillingService $billingService): void
    {
        
        
        $savedAuthCode = 'AUTH_xy123';
        
        
        $billingService->generateInvoice($this->subscription, $savedAuthCode);

        
        
    }
}
