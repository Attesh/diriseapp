<?php
namespace App\Imports;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\ProductAttribute;
use App\Models\ProductVariants;
use App\Models\UserCategory;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Helper\Helper;
use DB;
use Auth;

class ImportProduct implements ToModel, WithStartRow, WithCustomCsvSettings, WithHeadingRow
{

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    use Importable;
     public function toCollection(Collection $collection)
    {
        //
    }
    public function startRow(): int
    {
        return 2;
    }

     public function getCsvSettings(): array
    {
        # Define your custom import settings for only this class
        return [
            'input_encoding' => 'UTF-8'
        ];
    }

   public function model(array $row)
    { 
        $vendorId = Auth::user();
        $vendor = User::where('id',$vendorId->id)->first();
        $vendorid = $vendor->id;

            $vendorCategory = UserCategory::where('user_id',$vendorid)->first();
            $categoryNames = explode(',', $row['category_name']);
            $categories = Category::whereIn('title', $categoryNames)->where('vendor_category',$vendorCategory->user_vendor_category_id)->pluck('id')->toArray();

        $categoryIds = implode(',', $categories);
        $Product = NULL;
        
        if(!empty($row['name']))
        {
            $Product = Product::updateOrCreate(
                [
                    'vendor_id' => $vendorid,    
                    'pname' => !empty($row['name']) ? $row['name'] : '',
                ],[
                'vendor_id' => $vendorid,
                'cat_id'    => $categoryIds,
                'cat_id_2' => NULL,
                'cat_id_3' => NULL,
                'brand_slug' => !empty($row['brand_slug']) ? $row['brand_slug'] : '',
                'pname' => !empty($row['name']) ? $row['name'] : '',
                'arab_pname' => !empty($row['arab_pname']) ? $row['arab_pname'] : '',
                'product_type' => !empty($row['type']) ? $row['type'] : '',
                'sku_id' => !empty($row['sku']) ? $row['sku'] : '',
                'p_price' => !empty($row['normal_price']) ? $row['normal_price'] : '',
                'weight' => !empty($row['weight']) ? $row['weight'] : '',
                'weight_unit' => !empty($row['weight_unit']) ? $row['weight_unit'] : '',
                'time' => !empty($row['time']) ? $row['time'] : '',
                'time_period' => !empty($row['time_period']) ? $row['time_period'] : '',
                's_price' => !empty($row['after_sales_price']) ? $row['after_sales_price'] : '',
                'commission' => !empty($row['commission']) ? $row['commission'] : '',
                'best_saller' => !empty($row['best_saller']) ? $row['best_saller'] : '',
                'featured' => !empty($row['featured']) ? $row['featured'] : '',
                'tax_apply' => !empty($row['tax_apply']) ? $row['tax_apply'] : '',
                'tax_type' => !empty($row['taxin']) ? $row['taxin'] : '',
                'short_description' => !empty($row['short_description']) ? $row['short_description'] : '',
                'arab_short_description' => !empty($row['arab_short_description']) ? $row['arab_short_description'] : '',
                'long_description' => !empty($row['detailed_description']) ? $row['detailed_description'] : '',
                'arab_long_description' => !empty($row['arab_long_description']) ? $row['arab_long_description'] : '',
    
                'featured_image' => Helper::excelImportSaveImage(trim($row['featured_image']), 'products/feature') ? Helper::excelImportSaveImage(trim($row['featured_image']), 'products/feature') : 0,
                'in_stock' => !empty($row['number_of_products']) ? $row['number_of_products'] : '',
                'stock_alert' => !empty($row['stock_alert']) ? $row['stock_alert'] : '',
                'keyword' => !empty($row['keyword']) ? $row['keyword'] : '',
                'return_days' => !empty($row['return_policy']) ? $row['return_policy'] : '',
                // 'shipping_type' => !empty($row['shipping_type']) ? $row['shipping_type'] : '',
                // 'shipping_charge' => !empty($row['shipping_charge']) ? $row['shipping_charge'] : '',
                'avg_rating' => !empty($row['avg_rating']) ? $row['avg_rating'] : '',
                'meta_title' => !empty($row['meta_title']) ? $row['meta_title'] : '',
                'meta_keyword' => !empty($row['meta_keyword']) ? $row['meta_keyword'] : '',
                'meta_description' => !empty($row['meta_discription']) ? $row['meta_discription'] : '',
                'offer_start_date' =>!empty($row['offer_start_date']) ? $row['offer_start_date'] : '',
                'offer_end_date' => !empty($row['offer_end_date']) ? $row['offer_end_date'] : '',
                'offer_discount' => !empty($row['offer_discount']) ? $row['offer_discount'] : '',
                'top_hunderd' => !empty($row['top_hunderd']) ? $row['top_hunderd'] : '',
                'is_publish' => 1,
                'in_offer' => !empty($row['in_offer']) ? $row['in_offer'] : '',
            ]);
    
                
            if(isset($row['gallery_image'])){
                $gallery_images = [];
                foreach (explode(',',trim($row['gallery_image'])) as $image) {
                    $gallery_images[] = Helper::excelImportSaveImage($image, 'products/feature') ? Helper::excelImportSaveImage($image, 'products/feature') : NULL;
                    // $gallery_images[] = Helper::excelImportSaveImage($image, 'products/gallery') ? Helper::excelImportSaveImage($image, 'products/gallery') : NULL;
                }
                $Product->gallery_image = json_encode($gallery_images);
            }
            $Product->save();

        if(!empty($row['color']) && !empty($row['size'])){
            if(!empty($row['type']) && ($row['type'] == "variants")){
                $attributeValues = [
                    'color' => [],
                    'size' => []
                ];
                
                // Check if color and size attributes exist in the database
                $colorAttribute = Attribute::where('slug', 'color')->first();
                $sizeAttribute = Attribute::where('slug', 'size')->first();
                
                // If color and size attributes exist, add their values to the array
                if ($colorAttribute && $sizeAttribute) {
                    $colorValues = explode(',', $row['color']);
                    $sizeValues = explode(',', $row['size']);
                
                    foreach ($colorValues as $color) {
                        $colorValue = AttributeValue::where('attr_id', $colorAttribute->id)
                                                    ->where('attr_value_name', $color)
                                                    ->pluck('id'); // Pluck IDs from the database directly
                
                        if ($colorValue->isNotEmpty()) {
                            $attributeValues['color'] = array_merge($attributeValues['color'], $colorValue->toArray()); // Merge arrays
                        }
                    }
                
                    foreach ($sizeValues as $size) {
                        $sizeValue = AttributeValue::where('attr_id', $sizeAttribute->id)
                                                    ->where('attr_value_name', $size)
                                                    ->pluck('id'); // Pluck IDs from the database directly
                
                        if ($sizeValue->isNotEmpty()) {
                            $attributeValues['size'] = array_merge($attributeValues['size'], $sizeValue->toArray()); // Merge arrays
                        }
                    }
                }
            
            foreach ($attributeValues['color'] as $colorId) {
                foreach ($attributeValues['size'] as $sizeId) {
                    // $ChildProduct = Product::updateOrCreate(
                    //     [
                    //         'vendor_id' => $vendorid,
                    //         'pname' => !empty($row['name']) ? $row['name'] : '',
                    //     ],[
                    $ChildProduct = Product::create([
                        'vendor_id' => $vendorid,
                        'parent_id' => $Product->id,
                        'cat_id'    => $categoryIds,
                        'cat_id_2' => NULL,
                        'cat_id_3' => NULL,
                        'brand_slug' => !empty($row['brand_slug']) ? $row['brand_slug'] : '',
                        'pname' => !empty($row['name']) ? $row['name'] : '',
                        'arab_pname' => !empty($row['arab_pname']) ? $row['arab_pname'] : '',
                        'product_type' => !empty($row['type']) ? $row['type'] : '',
                        'sku_id' => !empty($row['sku']) ? $row['sku'] : '',
                        'p_price' => !empty($row['normal_price']) ? $row['normal_price'] : '',
                        'weight' => !empty($row['weight']) ? $row['weight'] : '',
                        'weight_unit' => !empty($row['weight_unit']) ? $row['weight_unit'] : '',
                        'time' => !empty($row['time']) ? $row['time'] : '',
                        'time_period' => !empty($row['time_period']) ? $row['time_period'] : '',
                        's_price' => !empty($row['after_sales_price']) ? $row['after_sales_price'] : '',
                        'commission' => !empty($row['commission']) ? $row['commission'] : '',
                        'new' => !empty($row['new']) ? $row['new'] : '',
                        'best_saller' => !empty($row['best_saller']) ? $row['best_saller'] : '',
                        'featured' => !empty($row['featured']) ? $row['featured'] : '',
                        'tax_apply' => !empty($row['tax_apply']) ? $row['tax_apply'] : '',
                        'tax_type' => !empty($row['taxin']) ? $row['taxin'] : '',
                        'short_description' => !empty($row['short_description']) ? $row['short_description'] : '',
                        'arab_short_description' => !empty($row['arab_short_description']) ? $row['arab_short_description'] : '',
                        'long_description' => !empty($row['detailed_description']) ? $row['detailed_description'] : '',
                        'arab_long_description' => !empty($row['arab_long_description']) ? $row['arab_long_description'] : '',
                        'featured_image' => Helper::excelImportSaveImage(trim($row['featured_image']), 'products/feature') ? Helper::excelImportSaveImage(trim($row['featured_image']), 'products/feature') : 0,
                        'in_stock' => !empty($row['number_of_products']) ? $row['number_of_products'] : '',
                        'stock_alert' => !empty($row['stock_alert']) ? $row['stock_alert'] : '',
                        'keyword' => !empty($row['keyword']) ? $row['keyword'] : '',
                        'return_days' => !empty($row['return_policy']) ? $row['return_policy'] : '',
                        'shipping_type' => !empty($row['shipping_type']) ? $row['shipping_type'] : '',
                        'shipping_charge' => !empty($row['shipping_charge']) ? $row['shipping_charge'] : '',
                        'avg_rating' => !empty($row['avg_rating']) ? $row['avg_rating'] : '',
                        'meta_title' => !empty($row['meta_title']) ? $row['meta_title'] : '',
                        'meta_keyword' => !empty($row['meta_keyword']) ? $row['meta_keyword'] : '',
                        'meta_description' => !empty($row['meta_discription']) ? $row['meta_discription'] : '',
                        'offer_start_date' =>!empty($row['offer_start_date']) ? $row['offer_start_date'] : '',
                        'offer_end_date' => !empty($row['offer_end_date']) ? $row['offer_end_date'] : '',
                        'offer_discount' => !empty($row['offer_discount']) ? $row['offer_discount'] : '',
                        'top_hunderd' => !empty($row['top_hunderd']) ? $row['top_hunderd'] : '',
                        'is_publish' => 1,
                        'in_offer' => !empty($row['in_offer']) ? $row['in_offer'] : '',
                    ]);


                    $updateVariants = ProductVariants::updateOrCreate(
                        [
                            'p_id' => $ChildProduct->id,
                            'variant_id' => json_encode(['size' => $sizeId,'color' => $colorId]),
                        ],[
                            'parent_id' => $Product->id,
                            'p_id' => $ChildProduct->id,
                            'variant_id' => json_encode(['size' => $sizeId,'color' => $colorId]),
                            'variant_value' => json_encode(['size' => strval($sizeId),'color' => strval($colorId)]),
                            'variant_sku' => !empty($row['variant_sku']) ? $row['variant_sku'] : '',
                            'variant_price' => !empty($row['variant_price']) ? $row['variant_price'] : '',
                            'variant_stock' => !empty($row['variant_number_of_products']) ? $row['variant_number_of_products'] : '',
                            'variant_images' => Helper::excelImportSaveImage(trim($row['featured_image']), 'products/gallery') ? Helper::excelImportSaveImage(trim($row['featured_image']), 'products/gallery') : 0,
                        ]);

                    foreach($attributeValues as $v_k => $v_val){

                        $getatrid = Attribute::where('slug',$v_k)->first();

                        if ($getatrid) {
                            if (is_array($v_val)) {
                                foreach ($v_val as $termId) {
                                    DB::table('variations')->insert([
                                        'product_id' => $ChildProduct->id,
                                        'parent_id' => $Product->id,
                                        'variant_id' => $updateVariants,
                                        'attribute_id' => $getatrid->id,
                                        'attribute_term_id' => $termId,
                                    ]);
                                }
                            } else {
                                DB::table('variations')->insert([
                                    'product_id' => $ChildProduct->id,
                                    'parent_id' => $Product->id,
                                    'variant_id' => $updateVariants,
                                    'attribute_id' => $getatrid->id,
                                    'attribute_term_id' => $v_val,
                                ]);
                            }
                        }
                    }         
                }           
                }
                // dd($Product.$ChildProduct);
            }
        }
        return $Product;
    }
}


}