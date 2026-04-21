<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\Invoice;
use Illuminate\Support\Facades\Http;
use Exception;

class BillingService
{
    public function generateInvoice(Subscription $subscription, string $authorizationCode): Invoice
    {
        
        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->post('https://api.paystack.co/transaction/charge_authorization', [
                'authorization_code' => $authorizationCode,
                'email'              => $subscription->user->email,
                'amount'             => $subscription->plan->price, 
            ]);

        
        if ($response->failed()) {
            throw new Exception("Could not connect to Paystack.");
        }

        $data = $response->json();

        
        if ($data['status'] === true && $data['data']['status'] === 'success') {
            
            return $subscription->invoices()->create([
                'amount' => $subscription->plan->price,
                'currency' => $subscription->plan->currency,
                'status' => 'paid',
                'billing_date' => now(),
                'receipt_url' => $data['data']['reference'], 
            ]);
            
        }  else {
            
            
            $failedInvoice = $subscription->invoices()->create([
                'amount' => $subscription->plan->price,
                'currency' => $subscription->plan->currency,
                'status' => 'failed',
                'billing_date' => now(),
                'receipt_url' => null,
            ]);
            
            
            \App\Events\PaymentFailed::dispatch($subscription, $failedInvoice);

            return $failedInvoice;
            
        }
    
    }
}
