<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderPaymentData extends Model
{
    use HasFactory;
    protected $table = "order_payment_data";

    protected $fillable = [
        'user_id',
        'response',
        'InvoiceId',
        'amount',
        'order_id',
        'callback_url',
       
    ];
}
