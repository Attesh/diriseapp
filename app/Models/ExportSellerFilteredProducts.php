<?php

namespace App\Models;

use App\Models\Product;
use App\Traits\PreventDemoModeChanges;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportSellerFilteredProducts implements FromCollection, WithMapping, WithHeadings
{
    use PreventDemoModeChanges;

    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        return Product::with(['stocks'])
            ->where('auction_product', 0)
            ->where('wholesale_product', 0)
            ->where('user_id', auth()->id() )
            ->when($this->filters['search'] ?? null, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhereHas('stocks', function ($sq) use ($search) {
                            $sq->where('sku', 'like', "%$search%");
                        });
                });
            })
            ->orderBy('id', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'name',
            'description',
            'arabic_description',
            'category_id',
            'brand_id',
            'tags',
            'dirise_sku',
            'sku',
            'barcode',
            'unit_price',
            'unit',
            'current_stock',
            'low_stock_quantity',
            'weight',
            'length',
            'width',
            'height',
            'est_shipping_days',
            'video_provider',
            'video_link',
            'meta_title',
            'meta_description',
            'slug',
            'thumbnail_img',
            'photos',
        ];
    }

    public function map($product): array
    {
        $quantity = $product->stocks->sum('qty');
        // Optional helper to convert image ID or object to URL if needed
        $getImageUrl = function ($image) {
            if (is_numeric($image)) {
                $upload = \App\Models\Upload::find($image);
                return $upload ? $upload->external_link : '';
            }
            return $image; // fallback if already URL
        };

        return [
            $product->name,
            $product->description,
            $product->arabic_description,
            $product->category_id,
            $product->brand_id,
            $product->tags,
            $product->dirise_sku,
            $product->sku,
            $product->barcode,
            $product->unit_price,
            $product->unit,
            $quantity,
            $product->low_stock_quantity,
            $product->weight,
            $product->length,
            $product->width,
            $product->height,
            $product->est_shipping_days,
            $product->video_provider,
            $product->video_link,
            $product->meta_title,
            $product->meta_description,
            $product->slug,
            $getImageUrl($product->thumbnail_img),
            collect(explode(',', $product->photos))->map($getImageUrl)->implode(','),
        ];
    }
}
