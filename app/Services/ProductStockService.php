<?php

namespace App\Services;

use App\Models\ProductStock;
use App\Utility\ProductUtility;
use Illuminate\Support\Facades\Auth;
use AizPackages\CombinationGenerate\Services\CombinationService;

class ProductStockService
{

    public function __construct(private ?string $user_type = null)
    {
        $this->user_type = $this->user_type ?? (Auth::check() ? Auth::user()->user_type : null);
    }

    public function store(array $data, $product)
    {

        $collection = collect($data);
        $hide_stock = $collection["hide_stock"];
        $options = ProductUtility::get_attribute_options($collection);

        //Generates the combinations of customer choice options
        $combinations = (new CombinationService())->generate_combination($options);

        $variant = '';
        if (count($combinations) > 0) {
            $product->variant_product = 1;
            $product->save();

            // Delete Simple Product Stock
            $ps = ProductStock::where([ 'product_id' => $product->id, 'variant' => '' ])->first();
            $ps ? $product->stocks()->delete() : '';

            foreach ($combinations as $key => $combination) {

                $str = ProductUtility::get_combination_string($combination, $collection);


                // Check if the stock already exists
                $product_stock = ProductStock::where([
                                                    'product_id' => $product->id,
                                                    'variant' => $str
                                                ])->first();

                $qty = request()['qty_' . str_replace('.', '_', $str)];

                $stockData = [
                    'product_id' => $product->id,
                    'variant' => $str,
                    'price' => request()['price_' . str_replace('.', '_', $str)],
                    'sku' => request()['sku_' . str_replace('.', '_', $str)],
                    'qty' => $qty,
                    'image' => request()['img_' . str_replace('.', '_', $str)],
                    'hide_stock' => $hide_stock
                ];

                if ($product_stock) {
                    check_in_out_bound($this->user_type === 'admin' ? 'admin_edit_variant' : 'seller_edit_variant', $product->id, $product_stock->variant, $product->user_id, $qty, $product_stock->qty);
                    $product_stock->update($stockData);
                } else {
                    ProductStock::create($stockData);
                    check_in_out_bound($this->user_type === 'admin' ? 'admin_add_variant' : 'seller_add_variant', $product->id, $str, $product->user_id, $qty, 0);
                }

            }
        } else {

            unset($collection['colors_active'], $collection['colors'], $collection['choice_no']);
            $qty = $collection['current_stock'];
            $price = $collection['unit_price'];
            $hide_stock = $hide_stock;
            unset($collection['current_stock']);

            $data = $collection->merge(compact('variant', 'qty', 'price', 'hide_stock'))->toArray();

            // Check if the stock already exists
            $product_stock = ProductStock::where(['product_id' => $product->id, 'variant' => ''])->first();

            if ($product_stock) {
                check_in_out_bound($this->user_type === 'admin' ? 'admin_edit_product' : 'seller_edit_product', $product->id, $product_stock->variant, $product->user_id, $qty, $product_stock->qty);
                $product_stock->update($data);
            } else{
                $product->stocks()->delete();
                ProductStock::create($data);
                check_in_out_bound($this->user_type === 'admin' ? 'admin_add_product' : 'seller_add_product', $product->id, '', $product->user_id, $qty, 0);
            }

        }
    }

    public function product_duplicate_store($product_stocks , $product_new)
    {
        foreach ($product_stocks as $key => $stock) {
            check_in_out_bound($this->user_type === 'admin' ? 'admin_duplicate_product' : 'seller_duplicate_product', $product_new->id, $stock->variant, $product_new->user_id, $stock->qty, 0);
            $product_stock              = new ProductStock;
            $product_stock->product_id  = $product_new->id;
            $product_stock->variant     = $stock->variant;
            $product_stock->price       = $stock->price;
            $product_stock->sku         = $stock->sku;
            $product_stock->qty         = $stock->qty;
            $product_stock->hide_stock         = $stock->hide_stock;
            $product_stock->save();
        }
    }
}
