<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;
        protected $table="settings";

    protected $fillable=['id','name','value'];

    public $timestamps=true;

    public static function getAllSettingData() {
        return static::pluck('value','name');
    }
    public static function getValueByKey($key=null) {
        return static::where('name',$key)->pluck('value')->first();
    }
    public static function getDataByKey($key) {
        return static::where('name',$key)->first(['id', 'name', 'value']);
    }
}
