<?php

namespace App\Models;

use Auth;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Str;
use App\Models\ProductStock;
use Illuminate\Support\Collection;
use App\Traits\PreventDemoModeChanges;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

//class ProductsImport implements ToModel, WithHeadingRow, WithValidation
class ProductsImport implements ToCollection, WithHeadingRow, WithValidation, ToModel
{
    use PreventDemoModeChanges;

    private $rows = 0;

    public function collection(Collection $rows)
    {
        $canImport = true;
        $user = Auth::user();

        $rowsArray = $rows->toArray();

        if ($user->user_type == 'seller') {
            $rules = [
                '*.name' => 'required|string|max:255',
                '*.description' => 'required',
                '*.category_id' => 'required|integer',
                '*.current_stock' => 'required|integer|min:0',
                '*.sku' => 'nullable|unique:products,sku,NULL,id,user_id,' . Auth::id(),
                '*.barcode' => 'nullable|unique:products,barcode,NULL,id,user_id,' . Auth::id(),
            ];
        }else{
            $rules = [
                '*.name' => 'required|string|max:255',
                '*.category_id' => 'required|integer',
                '*.current_stock' => 'required|integer|min:0',
                '*.sku' => 'nullable|unique:products,sku,NULL,id,user_id,' . Auth::id(),
                '*.barcode' => 'nullable|unique:products,barcode,NULL,id,user_id,' . Auth::id(),
                '*.dirise_sku' => 'nullable|unique:products,dirise_sku,NULL,id,user_id,' . Auth::id(),
            ];
        }

        // Custom error messages
        $messages = [
            '*.name.required' => 'The product name is required in all rows.',
            '*.description.required' => 'The product description is required in all rows.',
            '*.category_id.required' => 'The category ID is required in all rows.',
            '*.current_stock.required' => 'The current stock is required in all rows.',
            '*.current_stock.numeric' => 'The current stock must be an integer in all rows.',
            '*.dirise_sku.unique' => 'Dirise SKU must be unique.',
            '*.sku.unique' => 'SKU must be unique.',
            '*.barcode.unique' => 'Barcode must be unique.',
        ];

        // Validating all rows at once
        $validator = Validator::make($rowsArray, $rules, $messages);

        if ($validator->fails()) {

            $errors = $validator->errors();
            $uniqueMessages = array_unique($errors->all());

            foreach ($uniqueMessages as $message) {
                flash($message)->warning();
            }

            // Stopping further processing
            return;
        }


        if ($user->user_type == 'seller' && addon_is_activated('seller_subscription')) {
            if (
                (count($rows) + $user->products()->count()) > $user->shop->product_upload_limit
                || $user->shop->package_invalid_at == null
                || Carbon::now()->diffInDays(Carbon::parse($user->shop->package_invalid_at), false) < 0
            ) {
                $canImport = false;
                flash(translate('Please upgrade your package.'))->warning();
            }
        }

        if ($canImport) {

            foreach ($rows as $row) {

                $approved = 1;

                if ($user->user_type == 'seller' && get_setting('product_approve_by_admin') == 1) {
                    $approved = 0;
                }

                if ($user->user_type == 'seller') {
                    $row['dirise_sku'] = '';
                }

                $skus = manage_skus_barcodes($row['dirise_sku'], $row['sku'], $row['barcode']);

                $productId = Product::create([
                    'name' => $row['name'],
                    'description' => $row['description'] ?? null,
                    'arabic_description' => $row['arabic_description'] ?? null,
                    'added_by' => $user->user_type == 'seller' ? 'seller' : 'admin',
                    'user_id' => $user->user_type == 'seller' ? $user->id : User::where('user_type', 'admin')->first()->id,
                    'approved' => $approved,
                    'category_id' => $row['category_id'],
                    'brand_id' => $row['brand_id'] ?? null,
                    'tags' => $row['tags'] ?? null,
                    'dirise_sku' => $skus['dirise_sku'],
                    'sku' => $row['sku'],
                    'barcode' => $skus['barcode'],
                    'unit_price' => $row['unit_price'] ?? 1,
                    'unit' => $row['unit'] ?? null,
                    'current_stock' => $row['current_stock'] ?? 0,
                    'low_stock_quantity' => $row['low_stock_quantity'] ?? 0,
                    'colors' => json_encode(array()),
                    'choice_options' => json_encode(array()),
                    'variations' => json_encode(array()),
                    'weight' => $row['weight'] ?? null,
                    'length' => $row['length'] ?? null,
                    'width' => $row['width'] ?? null,
                    'height' => $row['height'] ?? null,
                    'est_shipping_days' => $row['est_shipping_days'] ?? null,
                    'video_provider' => $row['video_provider'] ?? null,
                    'video_link' => $row['video_link'] ?? null,
                    'meta_title' => $row['meta_title'] ?? null,
                    'meta_description' => $row['meta_description'] ?? null,
                    'slug' => preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', strtolower($row['slug'] ?? $row['name']))) . '-' . Str::random(5),
                    'thumbnail_img' => $this->downloadThumbnail($row['thumbnail_img']),
                    'photos' => $this->downloadGalleryImages($row['photos']),
                ]);

                ProductStock::create([
                    'product_id' => $productId->id,
                    'qty' => $row['current_stock'] ?? 0,
                    'price' => $row['unit_price'] ?? 0,
                    'sku' => $row['sku'] ?? '',
                    'variant' => '',
                ]);

                ProductCategory::insert([
                    "product_id" => $productId->id,
                    "category_id" => $row['category_id']
                ]);
            }

            flash(translate('Products imported successfully'))->success();
        }
    }

    public function model(array $row)
    {
        ++$this->rows;
    }

    public function getRowCount(): int
    {
        return $this->rows;
    }

    public function rules(): array
    {
        return [];
    }

    public function downloadThumbnail($url)
    {
        try {
            $upload = new Upload;
            $upload->external_link = $url;
            $upload->type = 'image';
            $upload->save();

            return $upload->id;
        } catch (\Exception $e) {
        }
        return null;
    }

    public function downloadGalleryImages($urls)
    {
        $data = array();
        foreach (explode(',', str_replace(' ', '', $urls)) as $url) {
            $data[] = $this->downloadThumbnail($url);
        }
        return implode(',', $data);
    }
}
