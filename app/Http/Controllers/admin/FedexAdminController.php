<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use App\Helper\ResponseBuilder;
use App\Models\BankAccount;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\VendorProfile;
use App\Models\OrderedProducts;
use App\Models\Country;
use App\Models\Address;
use App\Models\VendorSetting;
use App\Models\City;
use Carbon\Carbon;
use App\Helper\Helper;
use Auth;
use DB;

class FedexAdminController extends Controller
{

    // protected function orderData($id){
        
    //     $query = DB::table('order_meta')->where('order_id',$id)->get();

    //     if($query->count() == 0)
    //     return 0;

    //     $data = Collect($query);
    //     $customArray  =  [
    //         'shipping_last_name'        => $data->where('meta_key','shipping_last_name')->pluck('meta_value')->first(),
    //         'shipping_first_name'       => $data->where('meta_key','shipping_first_name')->pluck('meta_value')->first(),
    //         'shipping'                  => $data->where('meta_key','shipping')->pluck('meta_value')->first(),
    //         'shipping_landmark'         => $data->where('meta_key','shipping_landmark')->pluck('meta_value')->first(),
    //         'shipping_zip_code'         => $data->where('meta_key','shipping_zip_code')->pluck('meta_value')->first(),
    //         'shipping_state'            => $data->where('meta_key','shipping_state')->pluck('meta_value')->first(),
    //         'shipping_country'          => $data->where('meta_key','shipping_country')->pluck('meta_value')->first(),
    //         'shipping_city'             => $data->where('meta_key','shipping_city')->pluck('meta_value')->first(),
    //         'shipping_address_type'     => $data->where('meta_key','shipping_address_type')->pluck('meta_value')->first(),
    //         'shipping_address2'         => $data->where('meta_key','shipping_address2')->pluck('meta_value')->first(),
    //         'shipping_address'          => $data->where('meta_key','shipping_address')->pluck('meta_value')->first(),
    //         'shipping_alternate_phone'  => $data->where('meta_key','shipping_alternate_phone')->pluck('meta_value')->first(),
    //         'shipping_phone'            => $data->where('meta_key','shipping_phone')->pluck('meta_value')->first(),
    //         'shipping_price'            => $data->where('meta_key','shipping_price')->pluck('meta_value')->first(),
    //         'billing_alternate_phone'   => $data->where('meta_key','billing_alternate_phone')->pluck('meta_value')->first(),
    //         'billing_first_name'        => $data->where('meta_key','billing_first_name')->pluck('meta_value')->first(),
    //         'billing_last_name'         => $data->where('meta_key','billing_last_name')->pluck('meta_value')->first(),
    //         'billing_phone'             => $data->where('meta_key','billing_phone')->pluck('meta_value')->first(),
    //         'billing_address'           => $data->where('meta_key','billing_address')->pluck('meta_value')->first(),
    //         'billing_address2'          => $data->where('meta_key','billing_address2')->pluck('meta_value')->first(),
    //         'billing_address_type'      => $data->where('meta_key','billing_address_type')->pluck('meta_value')->first(),
    //         'billing_city'              => $data->where('meta_key','billing_city')->pluck('meta_value')->first(),
    //         'billing_country'           => $data->where('meta_key','billing_country')->pluck('meta_value')->first(),
    //         'billing_state'             => $data->where('meta_key','billing_state')->pluck('meta_value')->first(),
    //         'billing_zip_code'          => $data->where('meta_key','billing_zip_code')->pluck('meta_value')->first(),
    //         'billing_landmark'          => $data->where('meta_key','billing_landmark')->pluck('meta_value')->first(),
    //         'subtotal_price'            => $data->where('meta_key','subtotal_price')->pluck('meta_value')->first(),
    //         'total_price'               => $data->where('meta_key','total_price')->pluck('meta_value')->first(),
    //         'gift_card_amount'          => $data->where('meta_key','gift_card_amount')->pluck('meta_value')->first(),
    //         'gift_card_data'            => $data->where('meta_key','gift_card_data')->pluck('meta_value')->first(),
    //         'currency_sign'             => $data->where('meta_key','currency_sign')->pluck('meta_value')->first(),
    //     ];
    //     return $customArray;
    // }

    public function createShipment(Request $request,$id) {
        try {
            // $file = file_put_contents('shipment-label/file.pdf', file_get_contents('https://kw.icarry.com/api-frontend/SmartwareShipment/PdfPackagingSlip/176312'));
            $orderData = DB::table('order_meta')->where('order_id',$id)->pluck('meta_value', 'meta_key')->toArray();
            
            if(count($orderData) == 0)
            return 'something went worng';
        
            $orderedProducts = OrderedProducts::where('vendor_id',Auth::user()->id)->where('order_id',$id)->where('product_type','!=','virtual')->where('product_type','!=','booking')->get();

            if(count($orderedProducts) <= 0){
                return ResponseBuilder::error('Order products not found for shipment',$this->badRequest);
            }
            $orderShipping = DB::table('order_shipping')->where('order_id', $id)->where('vendor_id', Auth::user()->id)->first();
            $totalProuctCount = count($orderedProducts);
            // $orderItemData = [];
            $unitPrice = 0;
            $totalWeight = 0;
            $singleItemMaxLength = $singleItemMaxWidth = $singleItemMaxHeight = $singleItemMaxWeight = $singleItemMaxWeight = 0;
            $singleItemMaxUnit = $singleItemMaxWeightUnit = '';
            foreach($orderedProducts as $key => $item){
                $productItemPrice = $item->total_price * $item->quantity;
                $unitPrice = $unitPrice + $productItemPrice; 
                $productData = Product::where('id',$item->product_id)->first();
                $product_dimension_details = DB::table('intenational_shipping_details')->where('product_id', $productData->parent_id > 0 ? $productData->parent_id : $productData->id)->first();
                if (!$product_dimension_details || !$product_dimension_details->weight || !$product_dimension_details->weight_unit) {
                    // Return an error response indicating missing data
                    return ResponseBuilder::error('Product ID ' . $productData->id . ' required data is missing for shipment', $this->badRequest);
                }
                
                if($productData->weight_unit == 'gram')
                    $totalWeight += $productData->weight/1000;
                else if($productData->weight_unit == 'lb')
                    $totalWeight += $productData->weight*0.45359237;
                else
                    $totalWeight += $productData->weight; 

                if($singleItemMaxWidth < $product_dimension_details->box_width) {
                    $singleItemMaxWidth = $product_dimension_details->box_width;
                    $singleItemMaxLength = $product_dimension_details->box_length;
                    $singleItemMaxHeight = $product_dimension_details->box_height;
                    $singleItemMaxUnit = $product_dimension_details->units;
                    $singleItemMaxWeight = $product_dimension_details->weight;
                    $singleItemMaxWeightUnit = $product_dimension_details->weight_unit;
                }

                $userOrderDetails = User::where('id',$item->user_id)->first();
                $userOrderAddress = Address::where('user_id',$item->user_id)->where('address_type','both')->first();
            }

            $vendor = User::where('id',$productData->vendor_id)->first();
            $vendorAddress = Address::where('user_id',$vendor->id)->where('address_type','both')->first();
            $vendorCountry = Country::where('id',$vendorAddress->country_id)->first();
            $vendor_city = City::where('city_id',$vendor->city)->first();
            // $users = VendorProfile::where('user_id',$vendor->id)->first();
            $vendorSetting = VendorSetting::where('vendor_id',$vendor->id)->pluck('value','name')->toArray();

            $recipients_name = isset($orderData['shipping_first_name']) || isset($orderData['shipping_last_name']) ? ($orderData['shipping_first_name'].' '.$orderData['shipping_last_name']) : ($userOrderDetails->first_name.' '.$userOrderDetails->last_name);
            $address = json_decode($orderData['shipping_address'],true);
            $recipients_address1 = !empty($address['shipping_address']) ? $address['shipping_address'] : $userOrderAddress->address;

            $recipients_phone = !empty($address['shipping_phone']) ? $address['shipping_phone'] : $userOrderDetails->phone;
            $recipients_email = !empty($address['shipping_email']) ? $address['shipping_email'] : $userOrderDetails->email;

            $recipients_address2 = $address['shipping_landmark'] ?? '';
            $recipients_city = $orderData['shipping_city'] ?? '';
            $recipients_shipingZipCode = $orderData['shipping_zip_code'] ?? '';
            $vendorZip = $vendorSetting['shipping_zip'] ?? '99999';
            $recipients_country = Country::where('name',$orderData['shipping_country'])->first();
            if(isset($orderShipping->shipping_type) && $orderShipping->shipping_type == 'fedex_shipping') {
                if(isset($request->payload)) {
                    foreach ($request->payload as $payload) {
                        $parcelDimensions[] = [
                            "groupPackageCount" => "1",
                            "weight" => [
                                "units" => $payload['weight_unit'],
                                "value" => $payload['weight']
                            ],
                            "dimensions" => [
                                "length" => $payload['length'],
                                "width" => $payload['width'],
                                "height" => $payload['height'],
                                "units" => $payload['units']
                            ]
                        ];
                    }
                }
                else {
                    $parcelDimensions[] = [
                        "groupPackageCount" => "1",
                        "weight" => [
                            "units" => 'KG',
                            "value" => $singleItemMaxWeight
                        ],
                        "dimensions" => [
                            "length" => $singleItemMaxLength,
                            "width" => $singleItemMaxWidth,
                            "height" => $singleItemMaxHeight,
                            "units" => 'CM'
                        ]
                    ];
                }
                $result = Helper::fedexCreateShipment($vendor, $vendorAddress, $vendorAddress->city, $vendorAddress->zip_code, $vendorCountry, $recipients_name, $recipients_email, $recipients_phone, $recipients_address1, $recipients_address2, $recipients_city, $recipients_shipingZipCode, $recipients_country, $unitPrice, 'KG', $totalWeight, $parcelDimensions, $id); 
            }
            elseif(isset($orderShipping->shipping_type) && $orderShipping->shipping_type == 'icarry_shipping'){
                // $LocationName = $vendor->id.' '.$vendor->VendorProfile->store_name;
                $LocationName = 'Test Location';
                if(isset($request->payload)) {
                    foreach ($request->payload as $payload) {
                        $parcelDimensions[] = [
                            "Quantity" => "1", 
                            "Weight" => $payload['weight'], 
                            "Length" => $payload['length'], 
                            "Width" => $payload['width'], 
                            "Height" => $payload['height'] 
                        ];
                    }
                }
                else {
                    $parcelDimensions[] = [
                        "Quantity" => "1", 
                        "Weight" => $singleItemMaxWeight, 
                        "Length" => $singleItemMaxLength, 
                        "Width" => $singleItemMaxWidth, 
                        "Height" => $singleItemMaxHeight 
                    ];
                }
                // $parcelDimensions = [
                //     [
                //         "Quantity" => 1, 
                //         "Weight" => 1, 
                //         "Length" => 2, 
                //         "Width" => 3, 
                //         "Height" => 4 
                //     ], 
                //     [
                //         "Quantity" => 1, 
                //         "Weight" => 3, 
                //         "Length" => 5, 
                //         "Width" => 6, 
                //         "Height" => 3 
                //     ] 
                // ];
                $result = Helper::iCarryCreateShipmentApi($LocationName, json_decode($orderData['shipping_address'],1), $totalWeight, $singleItemMaxLength, $singleItemMaxWidth, $singleItemMaxHeight, $orderShipping, $parcelDimensions, strtolower($singleItemMaxUnit) == 'in' ? 'inch' : strtolower($singleItemMaxUnit));
            }
            // $result = Helper::iCarryCreateShipmentApi();
            // return Helper::fedexCreateShipment($vendor, $vendor_city, $vendorZip, $vendorCountry, $recipients_name, $recipients_email, $recipients_phone, $recipients_address1, $recipients_address2, $recipients_city, $recipients_shipingZipCode, $recipients_country, $unitPrice, $weightUnit, $totalWeight, $request->all());
            return redirect()->route('dashboard.order.show', $id)->with(['error'=>$result]);
        } catch (\Exception $e) {
            // return $e->getMessage();
            // return redirect()->route('dashboard.order.show', $id)->with(['error'=>'Something went wrong !']);
            return redirect()->route('dashboard.order.show', $id)->with(['error'=>$e->getMessage()]);
        }
    }
}