<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Payment;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function checkout($planId)
    {
        $plan = Plan::findOrFail($planId);
        return view('subscription.checkout', compact('plan'));
    }


    public function process($planId)
{
    $plan = Plan::findOrFail($planId);
    Payment::create([
        'user_id' => auth()->id(),
        'amount'  => $plan->price,
        'status'  => 'paid',
        'paid_at' => now(),
    ]);

    $expiresAt = match ($plan->interval) {
        'yearly'  => now()->addYear(),
        'monthly' => now()->addMonth(),
        default   => now()->addMonth(),
    };


    Subscription::create([
        'user_id'    => auth()->id(),
        'plan_id'    => $plan->id,
        'status'     => 'active',
        'started_at' => now(),
        'expires_at' => $expiresAt,
    ]);

    return redirect('/dashboard')->with('success', 'Subscription activated!');
}

}
