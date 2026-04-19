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
        // 1. Contact Paystack's API to charge the saved card
        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->post('https://api.paystack.co/transaction/charge_authorization', [
                'authorization_code' => $authorizationCode,
                'email'              => $subscription->user->email,
                'amount'             => $subscription->plan->price, // Paystack expects cents/kobo!
            ]);

        // 2. Check if the HTTP request actually connected successfully
        if ($response->failed()) {
            throw new Exception("Could not connect to Paystack.");
        }

        $data = $response->json();

        // 3. Did the charge actually succeed? 
        if ($data['status'] === true && $data['data']['status'] === 'success') {
            
            return $subscription->invoices()->create([
                'amount' => $subscription->plan->price,
                'currency' => $subscription->plan->currency,
                'status' => 'paid',
                'billing_date' => now(),
                'receipt_url' => $data['data']['reference'], // Saving Paystack's unique transaction ID
            ]);
            
        }  else {
            
            // 1. Save the invoice to a variable first
            $failedInvoice = $subscription->invoices()->create([
                'amount' => $subscription->plan->price,
                'currency' => $subscription->plan->currency,
                'status' => 'failed',
                'billing_date' => now(),
                'receipt_url' => null,
            ]);
            
            // 2. SHOUT THE EVENT TO THE SYSTEM!
            \App\Events\PaymentFailed::dispatch($subscription, $failedInvoice);

            return $failedInvoice;
            
        }
    
    }
}
