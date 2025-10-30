<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPlanInventory extends Model
{
    use HasFactory;
        protected $table = "user_plan_inventory";

    protected $fillable = [
        'user_id',
        'tap_payment_id',
        'response',
        'amount',
        'plan_id',
        'callback_url',
        'failure_url',
        'InvoiceId',
        'RecurringType',
        'RecurringId',
        'IntervalDays',
        'Iteration',
        'RetryCount'
    ];


    public function planId()
    {
        return $this->belongsTo(VenderPlan::class,'plan_id');
    }
}

    