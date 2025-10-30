<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class UserCurrentAddress extends Model

{

    use HasFactory;

    protected $table = "user_current_address";

    // protected $casts = [
    //     'is_default' => 'boolean',
    // ];

    protected $fillable = [
        'user_id',
        'device_id',
        'address',
        'city',
        'country',
        'state',
        'town',
        'zip_code',
    ];

}