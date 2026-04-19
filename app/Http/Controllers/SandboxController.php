<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Invoice;
use App\Services\SubscriptionService;
use App\Services\BillingService;
use App\Services\UsageTrackingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Jobs\ProcessBillingCyclesJob;
use App\Events\PaymentFailed;
use Illuminate\Support\Facades\Log;

class SandboxController extends Controller
{
    public function index()
    {
        // Auto-create/login a dummy developer account so you aren't blocked by auth!
        if (!Auth::check()) {
            $user = \App\Models\User::firstOrCreate(
                ['email' => 'dev@sandbox.local'],
                ['name' => 'Sandbox Dev', 'password' => bcrypt('password')]
            );
            Auth::login($user);
        }

        // Seed dummy plans if none exist for Sandbox purposes
        if (Plan::count() === 0) {
            Plan::create(['slug' => 'pro_monthly', 'name' => 'Pro Plan', 'description' => 'No Trial', 'price' => 2900, 'currency' => 'USD', 'interval' => 'month', 'trial_period_days' => 0]);
            Plan::create(['slug' => 'enterprise', 'name' => 'Enterprise Plan', 'description' => '14-Day Trial', 'price' => 9900, 'currency' => 'USD', 'interval' => 'month', 'trial_period_days' => 14]);
        }

        $user = Auth::user();

        // Get the single latest active subscription
        $subscription = $user->subscriptions()->latest('created_at')->first();

        // Load relations and aggregations
        if ($subscription) {
            $subscription->load('plan');
            $invoices = Invoice::where('subscription_id', $subscription->id)->latest('created_at')->take(4)->get();
            $usageTotal = $subscription->usageRecords()->sum('quantity');
        } else {
            $invoices = collect();
            $usageTotal = 0;
        }

        return Inertia::render('Sandbox', [
            'user' => $user,
            'activeSubscription' => $subscription,
            'invoices' => $invoices,
            'usageTotal' => $usageTotal,
            'plans' => Plan::all()
        ]);
    }

    public function subscribe(Request $request, SubscriptionService $subscriptionService)
    {
        $plan = Plan::where('slug', $request->plan_slug)->firstOrFail();
        $subscriptionService->subscribe(Auth::user(), $plan);
        return back()->with('message', 'Subscribed to ' . $plan->name);
    }

    public function cancel()
    {
        $sub = Auth::user()->subscriptions()->latest()->first();
        if ($sub && compact('sub')) {
            $sub->cancel();
        }
        return back()->with('message', 'Subscription canceled.');
    }

    public function fastForward()
    {
        $sub = Auth::user()->subscriptions()->where('status', 'active')->latest()->first();
        if ($sub) {
            $sub->update(['ends_at' => now()->subDay()]);
        }
        return back()->with('message', 'Fast-forwarded ends_at to yesterday!');
    }

    public function runCron()
    {
        ProcessBillingCyclesJob::dispatchSync();
        return back()->with('message', 'Executed daily cron job!');
    }

    public function paymentSuccess(BillingService $billingService)
    {
        $sub = Auth::user()->subscriptions()->latest()->first();
        if (!$sub) return back()->with('error', 'No subscription found.');

        // 🟢 INTERCEPT THE PAYSTACK HTTP CALL SO IT ALWAYS SUCCEEDS IN OUR SANDBOX!
        Http::fake([
            'api.paystack.co/*' => Http::response([
                'status' => true,
                'data' => [
                    'status' => 'success',
                    'reference' => 'SANDBOX_SUCCESS_' . uniqid()
                ]
            ], 200)
        ]);

        $billingService->generateInvoice($sub, 'dummy_auth_code');
        return back()->with('message', 'Simulated successful payment!');
    }

    public function paymentFailure(BillingService $billingService)
    {
        $sub = Auth::user()->subscriptions()->latest()->first();
        if (!$sub) return back()->with('error', 'No subscription found.');

        // 🔴 INTERCEPT PAYSTACK SO IT FAILS (Simulate card decline)
        Http::fake([
            'api.paystack.co/*' => Http::response([
                'status' => true,
                'data' => [
                    'status' => 'failed',
                    'reference' => 'SANDBOX_FAIL_' . uniqid()
                ]
            ], 200)
        ]);

        $billingService->generateInvoice($sub, 'dummy_auth_code');
        return back()->with('message', 'Simulated failed payment!');
    }

    public function threeStrikeNuke(BillingService $billingService)
    {
        $sub = Auth::user()->subscriptions()->where('status', 'active')->latest()->first();
        if (!$sub) return back()->with('error', 'No ACTIVE subscription found.');

        Http::fake([
            'api.paystack.co/*' => Http::response([
                'status' => true,
                'data' => ['status' => 'failed', 'reference' => 'STRIKE_FAIL_' . uniqid()]
            ], 200)
        ]);

        // Trigger failure 3 times to watch the Event Listener auto-cancel it!
        for($i = 0; $i < 3; $i++) {
            $billingService->generateInvoice($sub, 'dummy_auth_code');
        }

        return back()->with('message', 'Dropped the 3-strike nuke!');
    }

    public function addUsage(Request $request, UsageTrackingService $usageService)
    {
        $sub = Auth::user()->subscriptions()->where('status', 'active')->latest()->first();
        if ($sub) {
            $usageService->recordUsage($sub, 'api_call', $request->input('quantity', 1));
        }
        return back()->with('message', 'Added usage units!');
    }
}
