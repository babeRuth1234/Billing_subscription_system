<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsageRecord extends Model
{
    //
    protected $fillable = ['subscription_id', 'feature_name', 'quantity', 'recorded_at'];

    public function subscription(){
        return $this->belongsTo(Subscription::class);
    }
}
