<?php

namespace App\Events;

use App\Models\Subscription;
use App\Models\Invoice;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentFailed
{
    use Dispatchable, SerializesModels;

    public $subscription;
    public $invoice;

    public function __construct(Subscription $subscription, Invoice $invoice)
    {
        $this->subscription = $subscription;
        $this->invoice = $invoice;
    }
}
