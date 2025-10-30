<?php

namespace App\Http\Resources\Admin;

use App\Helper\Helper;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Product;
use App\Models\User;

class GiveawayProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */

    public function __construct($resource, $additionalData, $warehouse_id = NULL) {
        parent::__construct($resource);
        $this->additionalData = $additionalData;
        $this->warehouse_id = $warehouse_id;
    }

    public function toArray($request)
    {
        $storedata = [];
        $storemeta = VendorSetting::where('vendor_id', $product->vendor_id)->pluck('value', 'name');
        $vendorDetails = User::where('id',$product->vendor_id)->first();

        $vendorZipCode = Address::where('user_id',$product->vendor_id)->where('address_type','both')->first();
        // return $vendorZipCode;
        $storedata['first_name'] = isset($storemeta['first_name']) ? $storemeta['first_name'] : '';
        $storedata['last_name'] = isset($storemeta['last_name']) ? $storemeta['last_name'] : '';
        $storedata['store_id'] = $product->vendor_id;
        $storedata['profile_img'] = isset($vendorDetails['profile_image']) ? url('images/vendor/settings/' . $vendorDetails['profile_image'] ) : '';
        $storedata['banner_profile'] = isset($vendorDetails['banner_profile']) ? url('images/vendor/settings/' . $vendorDetails['banner_profile'] ) : '';
        $product['storemeta'] = $storedata;


        $max_shipping_days = 0;
        $lowestDeliveryPrice = '';
        $shipping_date = '';

        $product_shipping_days = (isset($this->shippingPolicy) && isset($this->shippingPolicy->days)) ? $this->shippingPolicy->days : 0;
        $max_shipping_days = ($max_shipping_days < $product_shipping_days) ? $product_shipping_days : $max_shipping_days;
        
        $localShippinDate = Carbon::now()->addDays($max_shipping_days)->format('Y-m-d');

        $user_country_id = isset($request->country_id) ? $request->country_id : (isset($user->country_id) ? $user->country_id : '');
        if(isset($user_country_id) && $user_country_id == 117 && isset($vendorDetails->country_id) && $vendorDetails->country_id == 117)
        {
            $shippingMethods = ['economic', 'standard', 'express', 'free'];
            
            foreach ($shippingMethods as $method) {
                $key = $method . '_shipping_is_applied';
                $overKey = $method . '_shipping_over';
                
                if (Setting::getValueByKey($key) == 'on') {
                    $product_Shipping = Setting::getDataByKey($overKey)->toArray() + ['vendor_id' => $vendorDetails->id];

                    $shippingPrice = $product_Shipping['value']; 
                    
                    // Check if this shipping method has a lower price than the current lowest price
                    if (empty($product['lowestDeliveryPrice']) || $shippingPrice < $product['lowestDeliveryPrice']) {
                        $product['lowestDeliveryPrice'] = $shippingPrice;
                        $product['shipping_date'] = $localShippinDate;
                    }
                }
            }
        }else{
            if(empty($product->weight)){
                $product['shipping_date'] = 'No Internation Shipping Available';
            }
            $userZipCode = $request->zip_code ?? '99999';
            $userCountry = Country::where('id', $request->country_id ?? '117')->first('sortname');
            $fedex_shipping_rate = Helper::fedexRate(1, 'kg', $product->weight, $product->s_price, $request->key, $userZipCode, $userCountry->sortname, $vendorZipCode->zip_code ?? '99999', $vendorDetails->country->sortname ?? 'KW', $max_shipping_days);
            // if(isset($fedex_shipping_rate->output) && !empty($fedex_shipping_rate->output)){
            if(isset($fedex_shipping_rate['output'])){
                foreach ($fedex_shipping_rate['output']['rateReplyDetails'] as $serviceDetail) {
                    $deliveryPrice = $serviceDetail['ratedShipmentDetails'][0]['totalNetCharge'];
                    if (isset($serviceDetail['commit']['dateDetail'])) {
                        $deliveryDate = $serviceDetail['commit']['dateDetail']['dayFormat'];
                    } else {
                        // If the delivery date is unavailable, set it to a default value or handle it accordingly
                        $deliveryDate = 'N/A';
                    }
                    // Check if delivery date is available
                    if (isset($deliveryPrice)) {
                        if(empty($product['lowestDeliveryPrice']) || $deliveryPrice < $product['lowestDeliveryPrice']) {
                            $product['shipping_date'] = $deliveryDate;
                            // $product['shipping_date'] = $deliveryDate;
                            // $product['shipping_date'] = $serviceDetail['commit']['dateDetail']['dayFormat'];
                            $product['lowestDeliveryPrice'] = $deliveryPrice;
                        }
                    }
                }
            }else{
                $product['shipping_date'] = 'No Internation Shipping Available';
            }
            // }
        }



        $galleryImage = [];
        if (!empty($this->gallery_image)) {
            foreach (json_decode($this->gallery_image) as $key1 => $value) {
                $value1 = $value;
                $value1 = url('products/gallery/' . $value);
                $galleryImage[] = $value1;
            }
        }

        $categories = $this->categories->pluck('name')->toArray();

        return [
            'id'          => $this->id,
            'vendor_id'   => $this->vendor_id ?? '',
            'address_id'  => new AddressResource($this->address),
            'cat_id'   => $categories ?? '',
            'pname'  => $this->pname ?? '',
            'slug'  => $this->slug ?? '',
            'product_type' => $this->product_type,
            'item_type' => $this->item_type,
            'featured_image' => !empty($this->featured_image) ? url('products/feature/' . $this->featured_image) : '',
            // 'featured_image' => !empty($this->featured_image) ? url(config('app.feature_image').'/'.$this->featured_image) : '',
            'gallery_image' => $galleryImage ?? '',
            'in_stock' => $this->in_stock ?? '',
            'p_price' => $this->p_price ?? '',
            'short_description' => $this->short_description ?? '',
            'long_description' => $this->long_description ?? '',
            'account_status' => boolval($this->is_publish),
            'is_complete' => $this->is_complete,
            // 'feature_image_app' => !empty($data->image) ? url(config('app.feature_image').'/'.$data->image) : '',
            // 'feature_image_web' => !empty($data->image) ? url(config('app.gallery_image').'/'.$data->image) : '',
        ];
    }
}
