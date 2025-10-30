<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCategory extends Model
{
    use HasFactory;
    
     protected $table = "user_user_category";


     public static function getAllActiveProduct($keyword = null) {
        $data = UserCategory::where('user_vendor_category_id',$request->category_id)
        ->join('users', 'user_id', '=' , 'id')
        ->select('id','store_logo', 'store_image', 'store_name', 'email', 'store_phone', 'description')
        ->get(); 
        return $data;
    }

    public function vendorCateogies()
    {
        return $this->hasOne(VenderCategory::class,'id','user_vendor_category_id');
    }
}
