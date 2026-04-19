<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    //
    protected $fillable = ['subscription_id', 'amount', 'currency', 'status', 'billing_date', 'receipt_url'];

    public function subscription(){
        return $this->belongsTo(Subscription::class);
    }
}
