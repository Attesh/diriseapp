<?php
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Laravel\Cashier\Billable;

class VendorRegister extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens, Billable;

    /**

     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'vendor_register';

    protected $fillable = [
        "name",
        "phone",
        "description",
        "profile_image",
        "category_image",
        "first_name",
        "last_name",
        "email",
        "password",
        "user_wallet",
        "default_card",
        "category_id",
        "bio",
    ];
    /**
     * The attributes that should be hidden for arrays.



     *



     * @var array



     */

    protected $hidden = ["password", "remember_token"];

    /**



     * The attributes that should be cast to native types.



     *



     * @var array



     */

    protected $casts = [
        "email_verified_at" => "datetime",
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function withdrow()
    {
        return $this->belongsToMany(Withdrow::class, "vendor_id");
    }

    public function coupn()
    {
        return $this->belongsToMany(Coupon::class);
    }

    public function order()
    {
        return $this->hasMany(Order::class);
    }
    public function products()
    {
        return $this->hasMany(Product::class,'vendor_id','id');
    }

    public function cities()
    {
        return $this->belongsToMany(City::class);
    }

    public function author()
    {
        return $this->belongsToMany(Author::class);
    }

    public function VenderCategory()
    {
        return $this->belongsToMany(
            VenderCategory::class,"user_user_category","user_id","user_vendor_category_id"
        );
    }
}
