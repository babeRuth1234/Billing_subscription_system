<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plan;
use App\Services\SubscriptionService;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    

    public function store(Request $request, SubscriptionService $subscriptionService)
    {
        
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $plan = Plan::find($request->plan_id);
        $user = Auth::user();

        
        $subscriptionService->subscribe($user, $plan);

        
        return redirect()->back()->with('success', 'You are now subscribed to ' . $plan->name);
    }
}
