<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plan;
use App\Services\SubscriptionService;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    /**
     * Subscribe the authenticated user to a plan.
     */
    public function store(Request $request, SubscriptionService $subscriptionService)
    {
        // 1. Validate that the plan they clicked actually exists
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $plan = Plan::find($request->plan_id);
        $user = Auth::user();

        // 2. Look at how clean this is! One line of code to do the heavy lifting!
        $subscriptionService->subscribe($user, $plan);

        // 3. Since we are using React/Inertia, we just redirect back with a success message!
        return redirect()->back()->with('success', 'You are now subscribed to ' . $plan->name);
    }
}
