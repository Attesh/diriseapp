<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WoocommerceProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'userid','store_id','woocommerce_id','name','slug','permalink',
        'date_created','date_modified','type','status','currency','featured',
        'catalog_visibility','description','short_description','sku','price',
        'regular_price','sale_price','on_sale','purchasable','total_sales',
        'virtual','downloadable','stock_quantity','stock_status','weight',
        'shipping_required','menu_order','categories','tags','images','attributes','meta_data',
    ];

    protected $casts = [
        'featured'          => 'boolean',
        'on_sale'           => 'boolean',
        'purchasable'       => 'boolean',
        'virtual'           => 'boolean',
        'downloadable'      => 'boolean',
        'shipping_required' => 'boolean',
        'date_created'      => 'datetime',
        'date_modified'     => 'datetime',
        'price'             => 'decimal:2',
        'regular_price'     => 'decimal:2',
        'sale_price'        => 'decimal:2',
        'categories'        => 'array',
        'tags'              => 'array',
        'images'            => 'array',
        'attributes'        => 'array',
        'meta_data'         => 'array',
    ];

    public function store()
    {
        return $this->belongsTo(WoocommerceStore::class, 'store_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }
}
