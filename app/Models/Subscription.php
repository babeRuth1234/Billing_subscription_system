<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
  protected  $fillable = ['user_id', 'plan_id', 'status', 'trial_ends_at', 'starts_at', 'ends_at', 'canceled_at'];

  public function user(){
    return $this->belongsTo(User::class);
  }

  public function plan(){
    return $this->belongsTo(Plan::class);
  }

  public function invoices(){
    return $this->hasMany(Invoice::class);
  }

  public function usageRecords(){
    return $this->hasMany(UsageRecord::class);
  }

    // Check if the subscription is active or currently in a trial period
    public function isActive()
    {
        return $this->status === 'active' || $this->status === 'trialing';
    }

    // A quick method to flag it as canceled
    public function cancel()
    {
        $this->update([
            'status' => 'canceled',
            'canceled_at' => now(),
        ]);
    }

    //
}
