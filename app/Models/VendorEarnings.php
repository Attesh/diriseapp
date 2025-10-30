<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class VendorEarnings extends Model

{

    use HasFactory;

        protected $table = "vendor_earnings";



    protected $fillable = [

        'id',

        'order_id',

        'vendor_id',

        'product_id',

        'amount',
        'note'

    ];

    // public function user(){
    //     $data=User::where('id','user_id')->get();
    //     return $data;
    // }

    public function user()
    {
        return $this->hasOne(User::class,'id','vendor_id');
    }

    public function vendorproduct()
    {
        return $this->hasOne(Product::class,'vendor_id','vendor_id');
        // return $this->belongsTo(Product::class);
    }
}

