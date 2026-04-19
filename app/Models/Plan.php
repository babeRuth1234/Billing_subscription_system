<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = ['slug', 'name', 'description', 'price', 'currency', 'interval', 'trial_period_days']; 
    //

    public function subscriptions(){
        return $this->hasMany(Subscription::class);
    }
    public function isFree(){
    return $this->price === 0;
}

}
