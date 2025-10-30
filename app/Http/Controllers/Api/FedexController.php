<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use App\Helper\ResponseBuilder;
use App\Models\BankAccount;
use App\Models\Order;
use App\Models\OrderedProducts;
use App\Models\User;
use App\Models\Address;
use App\Models\VendorProfile;
use App\Models\City;
use App\Models\VendorSetting;
use App\Models\Product;
use App\Models\Country;
use App\Helper\Helper;
use Carbon\Carbon;
use Auth;
use DB;

class FedexController extends Controller
{
    public function getAcessToken(Request $request)
    {
        if ($request->key == 'fedexRate') {
            $api_key = env('FEDEX_LIVE_API_KEY');
            $secret_key = env('FEDEX_LIVE_CLIENT_SECRET');
            $apiUrl = env('FEDEX_LIVE_API_URL');
        } elseif ($request->key == 'track') {
            $api_key = env('FEDEX_TRACK_TEST_API_KEY');
            $secret_key = env('FEDEX_TRACK_CLIENT_SECRET');
            $apiUrl = env('FEDEX_TEST_API_URL');
        } else {
            $api_key = env('FEDEX_TEST_API_KEY');
            $secret_key = env('FEDEX_TEST_CLIENT_SECRET');
            $apiUrl = env('FEDEX_TEST_API_URL');
        }

        // $apiUrl = env('FEDEX_LIVE_API_URL');
        try {
            $curl = curl_init();
            curl_setopt_array($curl, array(
                // CURLOPT_URL => 'https://apis.fedex.com/oauth/token',
                CURLOPT_URL => $apiUrl . '/oauth/token',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => 'grant_type=client_credentials&client_id=' . $api_key . '&client_secret=' . $secret_key,
                // CURLOPT_POSTFIELDS => 'grant_type=client_credentials&client_id='.env('FEDEX_LIVE_API_KEY').'&client_secret='.env('FEDEX_LIVE_CLIENT_SECRET'),
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/x-www-form-urlencoded',
                    'Cookie: ak_bmsc=AA2596F0778E8478F8AC7136CA598F81~000000000000000000000000000000~YAAQPagRYA91xdKJAQAAxxoq/RTPxl0NE3BX44o0QwxmkJRurancikmyYE4d02tl0sH/bQ8QuTyvHsSinHd/j3l8IXxuuPl0W79ATCFPP64OTyy4zSM+mf7vKxo9MzUA8wK7WaonYdNdLFoffMq0Xh4xQSM6alAVVtOvwA2Z0OACz+aK8TN7pXDIdoWAJHITx9y94IHinmmLnG3QMut5j7DS4eFvle/SUdeQtwS9B0kXEvKGrrHNSuaKUB2M/o3fpSe9KAIh20DYImo4gJLglvN0o3b9OiS/Wt9HxfmQa+2IJ+46/1psMkMk/poOR9aL7ANsc0AnaRlnrCUSn1P14XCvw482MhTnuGpQaNebA4+9SQW1VSPvFbTkgBcV; bm_sv=74E1FF1F55C46B458F8A5503DB233A88~YAAQPagRYAJ2xdKJAQAA0T8q/RQSQlEG/C6WsS0Zs9uCkW6eOVrdDysnR4KQVpAFNn8UuCwWVJqB8sLXNnwO9r/HNVokvRW9I17SKlnCEixj3APlnzhxkgpkiZ9fcD2mA/RcvmYQupPBe0sClPX4DrFwv/CqyLccCHihku+dpMv3wvWYvom7wmxYTNHh2ZiBQUKImyxZ7kCqF2yLGaNE9SsSt2fTYS9YvSzpjZMkwwwD4lTKGIbXTS190FgTIE8=~1'
                ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
            $data = json_decode($response);
            return $data->access_token;

        } catch (\Exception $e) {
            return ResponseBuilder::error($e->getMessage(), $this->serverError);
        }

    }

    // protected function orderData($id){
    //     $query = DB::table('order_meta')->where('order_id',$id)->get();

    //     if($query->count() == 0)
    //     return 0;

    //     $data = Collect($query);
    //     $customArray  =  [
    //         'shipping_last_name'   => $data->where('meta_key','shipping_last_name')->pluck('meta_value')->first(),
    //         'shipping_first_name'   => $data->where('meta_key','shipping_first_name')->pluck('meta_value')->first(),
    //         'shipping'   => $data->where('meta_key','shipping')->pluck('meta_value')->first(),
    //         'shipping_landmark'   => $data->where('meta_key','shipping_landmark')->pluck('meta_value')->first(),
    //         'shipping_zip_code'   => $data->where('meta_key','shipping_zip_code')->pluck('meta_value')->first(),
    //         'shipping_state'   => $data->where('meta_key','shipping_state')->pluck('meta_value')->first(),
    //         'shipping_country'   => $data->where('meta_key','shipping_country')->pluck('meta_value')->first(),
    //         'shipping_city'   => $data->where('meta_key','shipping_city')->pluck('meta_value')->first(),
    //         'shipping_address_type'   => $data->where('meta_key','shipping_address_type')->pluck('meta_value')->first(),
    //         'shipping_address2'   => $data->where('meta_key','shipping_address2')->pluck('meta_value')->first(),
    //         'shipping_address'   => $data->where('meta_key','shipping_address')->pluck('meta_value')->first(),
    //         'shipping_alternate_phone'   => $data->where('meta_key','shipping_alternate_phone')->pluck('meta_value')->first(),
    //         'shipping_phone'   => $data->where('meta_key','shipping_phone')->pluck('meta_value')->first(),
    //         'shipping_price'   => $data->where('meta_key','shipping_price')->pluck('meta_value')->first(),
    //         'billing_alternate_phone'   => $data->where('meta_key','billing_alternate_phone')->pluck('meta_value')->first(),
    //         'billing_first_name'   => $data->where('meta_key','billing_first_name')->pluck('meta_value')->first(),
    //         'billing_last_name'   => $data->where('meta_key','billing_last_name')->pluck('meta_value')->first(),
    //         'billing_phone'   => $data->where('meta_key','billing_phone')->pluck('meta_value')->first(),
    //         'billing_address'   => $data->where('meta_key','billing_address')->pluck('meta_value')->first(),
    //         'billing_address2'   => $data->where('meta_key','billing_address2')->pluck('meta_value')->first(),
    //         'billing_address_type'   => $data->where('meta_key','billing_address_type')->pluck('meta_value')->first(),
    //         'billing_city'   => $data->where('meta_key','billing_city')->pluck('meta_value')->first(),
    //         'billing_country'   => $data->where('meta_key','billing_country')->pluck('meta_value')->first(),
    //         'billing_state'   => $data->where('meta_key','billing_state')->pluck('meta_value')->first(),
    //         'billing_zip_code'   => $data->where('meta_key','billing_zip_code')->pluck('meta_value')->first(),
    //         'billing_landmark'   => $data->where('meta_key','billing_landmark')->pluck('meta_value')->first(),
    //         'subtotal_price'   => $data->where('meta_key','subtotal_price')->pluck('meta_value')->first(),
    //         'total_price'   => $data->where('meta_key','total_price')->pluck('meta_value')->first(),
    //         'gift_card_amount'   => $data->where('meta_key','gift_card_amount')->pluck('meta_value')->first(),
    //         'gift_card_data'   => $data->where('meta_key','gift_card_data')->pluck('meta_value')->first(),
    //         'currency_sign'   => $data->where('meta_key','currency_sign')->pluck('meta_value')->first(),
    //     ];
    //     return $customArray;
    // }

    //     public function createShipment(Request $request){
//         $orderData =  $this->orderData($request->id);
//         $orders = Order::where('id',$request->id)->first();

    //         if($orderData == 0)
//             return 'something went wrong';

    //         $orderedProducts = OrderedProducts::where('vendor_id',Auth::user()->id)->where('order_id',$request->id)->where('product_type','!=','virtual')->where('product_type','!=','booking')->get();
//         if(count($orderedProducts) <= 0){
//             return ResponseBuilder::error('Order products not found for shipment',$this->badRequest);
//         }

    //         $totalProuctCount = count($orderedProducts);
//         $orderItemData = [];
//         $unitPrice = 0;
//         $totalWeight = 0;
//         foreach($orderedProducts as $key => $item){
//             {   
//                 $productItemPrice = $item->total_price * $item->quantity;
//                 $unitPrice = $unitPrice + $productItemPrice; 
//                 $productData = Product::where('id',$item->product_id)->first();
//                 if(!$productData->weight || !$productData->weight_unit){
//                     return ResponseBuilder::error('Product ID '. $productData->id.' required data is missing for shipment ',$this->badRequest);
//                 }
//                 if($productData->weight_unit == 'gram'){
//                     $productData->weight = $productData->weight / 1000;
//                     $productData->save();
//                 }
//                 $totalWeight = $totalWeight + $productData->weight;

    //                 $weightUnit = 'KG';
//                 if($productData->weight_unit == 'kg' || $productData->weight_unit == 'gram')
//                     $weightUnit = 'KG';

    //                 if($productData->weight_unit == 'lb')
//                     $weightUnit = 'LB';

    //                 $orderItemData[] = [
//                 'groupPackageCount' => $key+1,
//                 'weight' => [ 
//                     'value' => $productData->weight ?? '10',
//                     'units' => $weightUnit ?? 'LB'
//                 ],
//                 'declaredValue' => [ 
//                     'amount' => $productItemPrice,
//                     'currency' => 'USD'
//                 ],
//             ]; 

    //             }
//         }
//         try {
//             //code...
//             $accessToken = Helper::fedexAcessToken($request->key);
//             $vendor = User::where('id',$productData->vendor_id)->first();
//             $vendorCountry = Country::where('id',$vendor->country_id)->first();
//             $vendorAddress = Address::where('user_id',$productData->vendor_id)->first();
//             $vendor_city = City::where('city_id',$vendor->city)->first();
//             // dd($vendor);

    //             $users = VendorProfile::where('user_id',$vendor->id)->first();
//             $vendorSetting = VendorSetting::where('vendor_id',$vendor->id)->pluck('value','name')->toArray();
//             $recipients_name = $orderData['shipping_first_name'].' '.$orderData['shipping_last_name'];


    //             $address = json_decode($orderData['shipping_address'],true);

    //             $recipients_address1 = $address['shipping_address'] ?? '';
//             $recipients_phone = $address['shipping_phone'] ?? '';
//             $recipients_email = $address['shipping_email'] ?? '';
//             $recipients_address2 = $address['shipping_landmark'] ?? '';
//             $recipients_city = $orderData['shipping_city'] ?? '';
//             $recipients_shipingZipCode = $orderData['shipping_zip_code'] ?? '';

    //             $recipients_country = Country::where('name',$orderData['shipping_country'])->first();
//             // dd($orderData['shipping_country']);

    //             $weightUnit = '';
//             if($productData->weight_unit == 'kg')
//             $weightUnit = 'KG';

    //             if($productData->weight_unit == 'lb')
//             $weightUnit = 'LB';

    //             // return $weightUnit;
//             $result= '{

    //                 "labelResponseOptions": "URL_ONLY",

    //                 "accountNumber": {

    //                                "value": 740561073

    //                 },

    //                 "_Comment_": "---------- SHIPMENT SECTION ----------",

    //                 "requestedShipment": {

    //                                "shipDatestamp": "'.Carbon::now()->addDays(2)->format('Y-m-d').'",

    //                                "pickupType": "CONTACT_FEDEX_TO_SCHEDULE",

    //                                "serviceType": "INTERNATIONAL_PRIORITY",

    //                                "packagingType": "YOUR_PACKAGING",

    //                                "blockInsightVisibility": false,

    //                                "labelSpecification": {

    //                                              "imageType": "PDF",

    //                                              "labelStockType": "PAPER_85X11_TOP_HALF_LABEL"

    //                                },

    //                                "shipmentSpecialServices": {

    //                                              "specialServiceTypes": [

    //                                                             "ELECTRONIC_TRADE_DOCUMENTS"

    //                                              ],

    //                                              "etdDetail": {

    //                                                             "requestedDocumentTypes": [

    //                                                                           "COMMERCIAL_INVOICE"

    //                                                             ]

    //                                              }

    //                                },

    //                                "shipper": {

    //                                              "contact": {

    //                                                             "personName": "'.$vendor->first_name.'",

    //                                                             "companyName": "'.$vendor->store_name.'",

    //                                                             "emailAddress": "'.$vendor->email.'",

    //                                                             "phoneNumber": "'.$vendor->phone.'"

    //                                              },

    //                                              "address": {

    //                                                             "streetLines": [

    //                                                                           "'.$vendor->shipping_address.'",

    //                                                                           "'.$vendor->shipping_street_1.'",

    //                                                                           "'.$vendor->shipping_street_2.'"

    //                                                             ],

    //                                                             "city": "'.$vendor_city->city_name.'",

    //                                                             "postalCode": "'.(isset($vendorSetting['zip_code']) ? $vendorSetting['zip_code'] : '').'",

    //                                                             "countryCode": "'.$vendorCountry->sortname.'",

    //                                                             "residential": false

    //                                              }

    //                                },

    //                                "recipients": [

    //                                              {

    //                                                             "contact": {

    //                                                                           "personName": "'.$recipients_name.'",

    //                                                                           "companyName": "'.$recipients_name.'",

    //                                                                           "emailAddress": "'.$recipients_email.'",

    //                                                                           "phoneNumber": "'.$recipients_phone.'"

    //                                                             },

    //                                                             "address": {

    //                                                                           "streetLines": [

    //                                                                                         "'.$recipients_address1.'",

    //                                                                                         "'.$recipients_address2.'"

    //                                                                           ],

    //                                                                           "city": "'.$recipients_city.'",

    //                                                                           "stateOrProvinceCode": "",

    //                                                                           "postalCode": "'.$recipients_shipingZipCode.'",

    //                                                                           "countryCode": "'.$recipients_country->sortname.'",

    //                                                                           "residential": false

    //                                                             }

    //                                              }

    //                                ],

    //                                "shippingChargesPayment": {

    //                                              "paymentType": "SENDER"

    //                                },

    //                                "customsClearanceDetail": {

    //                                              "dutiesPayment": {

    //                                                             "paymentType": "SENDER"

    //                                              },

    //                                              "isDocumentOnly": false,

    //                                              "totalCustomsValue": {

    //                                                             "amount": "'.$unitPrice.'",

    //                                                             "currency": "USD"

    //                                              },

    //                                              "_Comment_": "---------- COMMODITIES SECTION ----------",

    //                                              "commodities": [

    //                                                             {

    //                                                                           "description": "COMMODITY DESCRIPTION 1",

    //                                                                           "countryOfManufacture": "'.$vendorCountry->sortname.'",

    //                                                                           "weight": {

    //                                                                                         "units": "'.$weightUnit.'",

    //                                                                                         "value": "'.$totalWeight.'"

    //                                                                           },

    //                                                                           "quantity": "'.$totalProuctCount.'",

    //                                                                           "quantityUnits": "PCS",

    //                                                                           "unitPrice": {

    //                                                                                         "amount": "'.$unitPrice.'",

    //                                                                                         "currency": "USD"

    //                                                                           },

    //                                                                           "customsValue": {

    //                                                                                         "amount": "'.$unitPrice.'",

    //                                                                                         "currency": "USD"

    //                                                                           }

    //                                                             }

    //                                              ]

    //                                },

    //                                "shippingDocumentSpecification": {

    //                                              "shippingDocumentTypes": [

    //                                                             "COMMERCIAL_INVOICE"

    //                                              ],

    //                                              "commercialInvoiceDetail": {

    //                                                             "customerImageUsages": [

    //                                                                           {

    //                                                                                         "id": "IMAGE_1",

    //                                                                                         "type": "SIGNATURE",

    //                                                                                         "providedImageType": "SIGNATURE"

    //                                                                           },

    //                                                                           {

    //                                                                                         "id": "IMAGE_2",

    //                                                                                         "type": "LETTER_HEAD",

    //                                                                                         "providedImageType": "LETTER_HEAD"

    //                                                                           }

    //                                                             ],

    //                                                             "documentFormat": {

    //                                                                           "stockType": "PAPER_LETTER",

    //                                                                           "dispositions": [

    //                                                                                         {

    //                                                                                                        "dispositionType": "RETURNED"

    //                                                                                         }

    //                                                                           ],

    //                                                                           "docType": "PDF"

    //                                                             }

    //                                              }

    //                                },

    //                                "_Comment_": "---------- PACKAGE SECTION ----------",

    //                                "totalPackageCount": "1",

    //                                "requestedPackageLineItems": [

    //                                              {

    //                                                             "_Comment_": " groupPackageCount designates the number of identical packages of the specified weight + dimensions in the shipment",

    //                                                             "groupPackageCount": "1",

    //                                                             "weight": {

    //                                                                           "units": "'.$weightUnit.'",

    //                                                                           "value": "'.$totalWeight.'"

    //                                                             },

    //                                                             "dimensions": {

    //                                                                           "length": 20,

    //                                                                           "width": 20,

    //                                                                           "height": 20,

    //                                                                           "units": "CM"

    //                                                             }

    //                                              },
//                                              {

    //                                                             "_Comment_": " groupPackageCount designates the number of identical packages of the specified weight + dimensions in the shipment",

    //                                                             "groupPackageCount": "1",

    //                                                             "weight": {

    //                                                                           "units": "KG",

    //                                                                           "value": "14"

    //                                                             },

    //                                                             "dimensions": {

    //                                                                           "length": 20,

    //                                                                           "width": 20,

    //                                                                           "height": 20,

    //                                                                           "units": "CM"

    //                                                             }

    //                                              }

    //                                ]

    //                 }

    //   }';

    //             // return $result;
//             $apiUrl = env('FEDEX_TEST_API_URL');


    //             $curl = curl_init();

    //             curl_setopt_array($curl, array(
//             CURLOPT_URL => $apiUrl.'/ship/v1/shipments',
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_ENCODING => '',
//             CURLOPT_MAXREDIRS => 10,
//             CURLOPT_TIMEOUT => 0,
//             CURLOPT_FOLLOWLOCATION => true,
//             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//             CURLOPT_CUSTOMREQUEST => 'POST',
//             CURLOPT_POSTFIELDS =>$result,
//             CURLOPT_HTTPHEADER => array(
//                 'Accept: application/json',
//                 'Content-Type: application/json',
//                 'Authorization: Bearer '.$accessToken.'',
//                 'Cookie: _abck=AAFBD6F2CEE00680B108BA88ACF04229~-1~YAAQ3+/IF80EfTaOAQAA0jXbXwtvr0thtyyYA/rn+v7Zx0yI6gRBLgUzyjbCDgFnaRJKkxEbbdy34QnvQo3/4/Hw3OZlElLaErxWpq/EenmuNOTbYcrFdK0ZtOf4OtmLp+CZN2q0nr72Jalmn+HhIYiQeyGD2wHy0ou+T58hVA4C9PRFzwshqiQoeUnCmhzvLTg8idiVBCCfkdF93ni+UHC80rLxg8EoAWiqUFQ81T2fH9DSZ2DnyAJdAVGhrKrKfvAyVeuV8nA+SbAjWXk+13PrQqQ6VlnMrayR02j/URqfBVWJA/QMbM6hJAedbXqzbBeBxs88OKeYXRyUkGCjBlWTFIgOEUeRZ0tASZvhJKpIdkdW26aTVMvPlJR4ws1FkFmgVSH/~-1~-1~-1; ak_bmsc=EC4E68309BBDAF3CC2AD395DAFC56939~000000000000000000000000000000~YAAQ3+/IF84EfTaOAQAA0jXbXxdwjvzb42q8gKcvP7reEbNkh4yQXR62duR83c9Oc0uMONWuLV+2kBKih4W9p55rSvqKoHxnAbBwyQMwWqoza3JDsrhX/3Uifcv2BSeGdF/ZRrgFKYNvX5l5fQfhUr6p+iiRPfEjPpoYTUApYOKS9SDgx3ZAgb5SeEDin8nRedhO9BooMQcm3zDC1OcGo3AnilGOWJXdCGxwEMxdJXUvWrJA/JTXrRCCm3/5MolZKGCu2LAuxvlQLRvqZJEY8jpR9RL0EABv6av557u0eICiQkZo8a7i7vNVnUK24pRA6astkJFDrg9Y4EjRdMMEiMwG2rJIMmehu40f8Tbw7O2aq+U6EuMSW0xjZlxH; bm_sv=7CBC6337AD972B7094A44C349E99FA5E~YAAQd106F8YQS1aOAQAAbn3lXxcpsBNacypMMmrAP4Z9jQb5dQ8u3K5alvJQjJOdZDoCUN8ZUwCECaeCAFtHNtjF+q31Kcpi/DSfchT6V7vN5zD/EZARP410MSF/qubbMnROrQIi5wrvquQPdvopd+xwvabie+3qGi6BwXIFy90+Ae/eR26MvJzUOF0Ovk09YeWX4MoDzUEBd6+DEQWeTXLZ6Ps1w/C7huT+PIOo6ISPoGGNBfoa5VaXeofFwkRb~1; bm_sz=C3EE962D1C8F703F300682CAC0BDD1E5~YAAQ3+/IF88EfTaOAQAA0jXbXxeufPdZI0NuG3IKexvzpi0xpfekAwBs7/KPnB77gu2BWMSwy0+7VHlf3qmiB0BrFvoOC/2TAUYzttgAzZ4c81hQTMYDySBuFPKwUO74tbAhqaNbvSfaMvgF3LwUSApEkSThj/MM6sS03b7b+iBqWrE2JDVB1k++aSvRwV03a5ksA5mntFZoakutCYDoMlj7EgjVmSEe2NLZkHpa3dY+PwD7E2dJ5VD6U6js70eK0zkEpp7N3m96QQ1hUaaShfBfbhb28DoVvf4HRZUzQ8vLS0FY/X0APrxzMsXTP5PwPHg8Yefa+LwCgJ1zxMF/B++gUNnvNi8Si2BCamOY~3160370~3225145; fdx_cbid=29704539641697794242016220135671; isMobile=f; isTablet=f; isWireless=f; level=test; siteDC=wtc'
//             ),
//             ));

    //             $response = curl_exec($curl);

    //             curl_close($curl);
//             $rData = json_decode($response);
//             if(isset($rData->output) && !empty($rData->output)){
//                 $data = [
//                     'trackingNo'    => $rData->output->transactionShipments[0]->pieceResponses[0]->masterTrackingNumber,
//                     'url'    => $rData->output->transactionShipments[0]->shipmentDocuments[1]->url,
//                 ];

    //                 DB::table('shipment_data')->insert([
//                     'order_id'      => $request->id,
//                     'tracking_no'      => $data['trackingNo'],
//                     'label'         =>  $data['url'],
//                     'provider'         =>  'fedex',
//                     'resposnse'         =>  $response,
//                 ]);

    //                 $vendorOrder =  Order::where('id',$request->id)->where('vendor_id',Auth::user()->id)->first();
//                 if(!empty($vendorOrder)){
//                     $vendorOrder->is_shipment_created = 1;
//                     $vendorOrder->save();
//                 }else{
//                         $vendorOrder =  Order::where('parent_id',$request->id)->where('vendor_id',Auth::user()->id)->first();

    //                     if(!empty($vendorOrder)){
//                         $vendorOrder->is_shipment_created = 1;
//                         $vendorOrder->save();
//                     }

    //                 }
//             }else{
//                 return $rData;
//             }
//             return ResponseBuilder::successMessage('Shipment created successfull',$this->success,$data);
//         } catch (\Throwable $e) {
//             // return response()->json(['status' => false, 'message' => "something went wrong"], 200);
//             return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
//         }
//     }

    public function createShipment(Request $request)
    {
        return Auth::user()->id;
        // return $request;
        try {
            $orderData = DB::table('order_meta')->where('order_id', $request->id)->pluck('meta_value', 'meta_key')->toArray();

            if (count($orderData) == 0)
                return 'something went worng';

          return  $orderedProducts = OrderedProducts::where('vendor_id', Auth::user()->id)->where('order_id', $request->id)->where('product_type', '!=', 'virtual')->where('product_type', '!=', 'booking')->where('status', 'shipped')->get();

            if (count($orderedProducts) <= 0) {
                return ResponseBuilder::error('Order products not found for shipment', $this->badRequest);
            }
            $orderShipping = DB::table('order_shipping')->where('order_id', $request->id)->where('vendor_id', Auth::user()->id)->first();
            if (!$orderShipping) {
                return ResponseBuilder::error('Order not match', $this->badRequest);
            }
            $totalProuctCount = count($orderedProducts);
            // $orderItemData = [];
            $unitPrice = 0;
            $totalWeight = 0;
            $singleItemMaxLength = $singleItemMaxWidth = $singleItemMaxHeight = $singleItemMaxWeight = 0;
            $singleItemMaxUnit = $singleItemMaxWeightUnit = '';
            foreach ($orderedProducts as $key => $item) {
                $productItemPrice = $item->total_price * $item->quantity;
                $unitPrice = $unitPrice + $productItemPrice;
                $productData = Product::where('id', $item->product_id)->first();
                $product_dimension_details = DB::table('intenational_shipping_details')->where('product_id', $productData->parent_id > 0 ? $productData->parent_id : $productData->id)->first();
                if (!$product_dimension_details || !$product_dimension_details->weight || !$product_dimension_details->weight_unit) {
                    // Return an error response indicating missing data
                    return ResponseBuilder::error('Product ID ' . $productData->id . ' required data is missing for shipment', $this->badRequest);
                }

                if ($product_dimension_details->weight_unit == 'gram')
                    $totalWeight += $product_dimension_details->weight / 1000;
                else if ($product_dimension_details->weight_unit == 'lb')
                    $totalWeight += $product_dimension_details->weight * 0.45359237;
                else
                    $totalWeight += $product_dimension_details->weight;

                // $product_dimension_details = DB::table('intenational_shipping_details')->where('product_id', $item->parent_id > 0 ? $item->parent_id : $item->product_id)->first();
                if ($singleItemMaxWidth < $product_dimension_details->box_width) {
                    $singleItemMaxWidth = $product_dimension_details->box_width;
                    $singleItemMaxLength = $product_dimension_details->box_length;
                    $singleItemMaxHeight = $product_dimension_details->box_height;
                    $singleItemMaxUnit = $product_dimension_details->units;
                    // $singleItemMaxWeight = $product_dimension_details->weight;
                    // $singleItemMaxWeightUnit = $product_dimension_details->weight_unit;
                }
                $userOrderDetails = User::where('id', $item->user_id)->first();
                $userOrderAddress = Address::where('user_id', $item->user_id)->where('is_default', 1)->first();
            }
            // $vendor = User::where('id',$productData->vendor_id)->first();
            // // $vendorAddress = Address::where('user_id',$productData->vendor_id)->first();
            // // $users = VendorProfile::where('user_id',$vendor->id)->first();
            // $vendorSetting = VendorSetting::where('vendor_id',$vendor->id)->pluck('value','name')->toArray();
            // $vendorCountry = Country::where('id',$vendorSetting['country_id'])->first();
            // $vendor_city = City::where('city_id',$vendorSetting['city'])->first();
            // // $vendorAddress = Address::where('user_id', $productData->vendor_id)->where('address_type','both')->first();

            // $recipients_name = $orderData['shipping_first_name'].' '.$orderData['shipping_last_name'];
            // $address = json_decode($orderData['shipping_address'],true);
            // $recipients_address1 = $address['shipping_address'] ?? '';
            // $recipients_phone = $address['shipping_phone'] ?? '';
            // $recipients_email = $address['shipping_email'] ?? '';
            // $recipients_address2 = $address['shipping_landmark'] ?? '';
            // $recipients_city = $orderData['shipping_city'] ?? '';
            // $recipients_shipingZipCode = $orderData['shipping_zip_code'] ?? '';
            // $vendorZip = $vendorSetting['shipping_zip'] ?? '99999';
            // $recipients_country = Country::where('name',$orderData['shipping_country'])->first();


            $vendor = User::where('id', $productData->vendor_id)->first();
            $vendorAddress = Address::where('user_id', $vendor->id)->where('address_type', 'both')->first();
            $vendorCountry = Country::where('id', $vendorAddress->country_id)->first();

            $vendor_city = City::where('city_id', $vendor->city)->first();
            // $users = VendorProfile::where('user_id',$vendor->id)->first();
            $vendorSetting = VendorSetting::where('vendor_id', $vendor->id)->pluck('value', 'name')->toArray();

            $recipients_name = isset($orderData['shipping_first_name']) || isset($orderData['shipping_last_name']) ? ($orderData['shipping_first_name'] . ' ' . $orderData['shipping_last_name']) : ($userOrderDetails->first_name . ' ' . $userOrderDetails->last_name);
            $address = json_decode($orderData['shipping_address'], true);
            $recipients_address1 = !empty($address['shipping_address']) ? $address['shipping_address'] : $userOrderAddress->address ?? '';
            $recipients_phone = !empty($address['shipping_phone']) ? $address['shipping_phone'] : $userOrderDetails->phone;
            $recipients_email = !empty($address['shipping_email']) ? $address['shipping_email'] : $userOrderDetails->email;

            $recipients_address2 = $address['shipping_landmark'] ?? '';
            $recipients_city = !empty($orderData['shipping_city']) ? $orderData['shipping_city'] : $userOrderAddress->city;
            $recipients_shipingZipCode = $orderData['shipping_zip_code'] ?? '';
            $vendorZip = $vendorSetting['shipping_zip'] ?? '99999';
            $userCountrySortname = !empty($orderData['shipping_country']) ? $orderData['shipping_country'] : $userOrderAddress->country;
            $recipients_country = Country::where('name', $userCountrySortname)->first();

            if (isset($orderShipping->shipping_type) && $orderShipping->shipping_type == 'fedex_shipping') {
                if (isset($request->payload)) {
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
                } else {
                    $parcelDimensions[] = [
                        "groupPackageCount" => "1",
                        "weight" => [
                            "units" => 'KG',
                            "value" => $totalWeight
                            // "value" => $singleItemMaxWeight
                        ],
                        "dimensions" => [
                            "length" => $singleItemMaxLength,
                            "width" => $singleItemMaxWidth,
                            "height" => $singleItemMaxHeight,
                            "units" => 'CM'
                        ]
                    ];
                }

                // $result = Helper::fedexCreateShipment($vendor, $vendorAddress, $vendorAddress->city, $vendorZip, $vendorCountry, $recipients_name, $recipients_email, $recipients_phone, $recipients_address1, $recipients_address2, $recipients_city, $recipients_shipingZipCode, $recipients_country, $unitPrice, 'KG', $totalWeight, $parcelDimensions, $request->id); 
                $result = Helper::fedexCreateShipment($vendor, $vendorAddress, $vendorAddress->city, $vendorAddress->zip_code, $vendorCountry, $recipients_name, $recipients_email, $recipients_phone, $recipients_address1, $recipients_address2, $recipients_city, $recipients_shipingZipCode, $recipients_country, $unitPrice, 'KG', $totalWeight, $parcelDimensions, $request->id, $totalProuctCount);
                // if(!empty($result['output'])){
                //     return ResponseBuilder::success('Shipment created successfull',$this->success,$result);
                // }
            } elseif (isset($orderShipping->shipping_type) && $orderShipping->shipping_type == 'icarry_shipping') {
                $LocationName = $vendor->id . ' ' . $vendor->VendorProfile->store_name;
                // $LocationName = 'Test Location';
                // dd($LocationName);
                if (isset($request->payload)) {
                    foreach ($request->payload as $payload) {
                        $parcelDimensions[] = [
                            "Quantity" => "1",
                            "Weight" => $payload['weight'],
                            "Length" => $payload['length'],
                            "Width" => $payload['width'],
                            "Height" => $payload['height']
                        ];
                    }
                } else {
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
                $result = Helper::iCarryCreateShipmentApi($LocationName, json_decode($orderData['shipping_address'], 1), $userOrderDetails, $totalWeight, $singleItemMaxLength, $singleItemMaxWidth, $singleItemMaxHeight, $orderShipping, $parcelDimensions, strtolower($singleItemMaxUnit) == 'in' ? 'inch' : strtolower($singleItemMaxUnit), $request->id);
                // dd($result);
                // if(isset($result) && ($result['shipmentStatus'] == 'Created')){
                // return ResponseBuilder::success('Shipment created successfull',$this->success,$result);
                // }
            }
            // $result = Helper::iCarryCreateShipmentApi();
            // return Helper::fedexCreateShipment($vendor, $vendor_city, $vendorZip, $vendorCountry, $recipients_name, $recipients_email, $recipients_phone, $recipients_address1, $recipients_address2, $recipients_city, $recipients_shipingZipCode, $recipients_country, $unitPrice, $weightUnit, $totalWeight, $request->all());
            // return redirect()->route('dashboard.order.show', $request->id)->with(['error'=>$result]);
            // return ResponseBuilder::error('Something went wrong !',$result);
            return ResponseBuilder::success('Shipment created successfull', $this->success, $result);

        } catch (\Exception $e) {
            return ResponseBuilder::error($e->getMessage() . ' at line ' . $e->getLine() . ' at file ' . $e->getFile(), $this->badRequest);
            // return $e->getMessage();
            // return redirect()->route('dashboard.order.show', $request->id)->with(['error'=>'Something went wrong !']);
            // return redirect()->route('dashboard.order.show', $request->id)->with(['error'=>$e->getMessage()]);
        }
    }

    public function getFedexRates(Request $request)
    {
        $orderData = DB::table('order_meta')->where('order_id', $id)->pluck('meta_value', 'meta_key')->toArray();
        // $orderData =  $this->orderData($request->id);

        if ($orderData == 0)
            return 'something went worng';

        try {
            //code...
            $accessToken = Helper::fedexAcessToken();
            $name = $orderData['shipping_first_name'] . ' ' . $orderData['shipping_last_name'];
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://apis-sandbox.fedex.com/ship/v1/shipments',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => '{
                    "labelResponseOptions": "URL_ONLY",
                    "requestedShipment": {
                      "shipper": {
                        "contact": {
                          "personName": "SHIPPER NAME",
                          "phoneNumber": 1581069387,
                          "companyName": "Shipper Company Name"
                        },
                        "address": {
                          "streetLines": [
                            "SHIPPER STREET LINE 1"
                          ],
                          "city": "Memphis",
                          "stateOrProvinceCode": "TN",
                          "postalCode": 38116,
                          "countryCode": "US"
                        }
                      },
                      "recipients": [
                        {
                          "contact": {
                            "personName": "RECIPIENT NAME",
                            "phoneNumber": 1234567890,
                            "companyName": "Recipient Company Name"
                          },
                          "address": {
                            "streetLines": [
                              "RECIPIENT STREET LINE 1",
                              "RECIPIENT STREET LINE 2",
                              "RECIPIENT STREET LINE 3"
                            ],
                            "city": "RICHMOND",
                            "stateOrProvinceCode": "BC",
                            "postalCode": "V7C4V7",
                            "countryCode": "CA"
                          }
                        }
                      ],
                    "shipDatestamp": "' . Carbon::now()->format('Y-m-d') . '",
                    "serviceType": "INTERNATIONAL_PRIORITY",
                    "packagingType": "YOUR_PACKAGING",
                    "pickupType": "USE_SCHEDULED_PICKUP",
                    "blockInsightVisibility": false,
                    "shippingChargesPayment": {
                    "paymentType": "SENDER"
                    },
                    "labelSpecification": {
                    "imageType": "PDF",
                    "labelStockType": "PAPER_85X11_TOP_HALF_LABEL"
                    },
                    "customsClearanceDetail": {
                    "dutiesPayment": {
                        "paymentType": "SENDER"
                    },
                    "isDocumentOnly": false,
                    "commodities": [
                        {
                        "description": "Commodity description",
                        "countryOfManufacture": "US",
                        "quantity": 3,
                        "quantityUnits": "PCS",
                        "unitPrice": {
                            "amount": 100,
                            "currency": "USD"
                        },
                        "customsValue": {
                            "amount": 300,
                            "currency": "USD"
                        },
                        "weight": {
                            "units": "LB",
                            "value": 20
                        }
                        }
                    ]
                    },
                    "shippingDocumentSpecification": {
                    "shippingDocumentTypes": [
                        "COMMERCIAL_INVOICE"
                    ],
                    "commercialInvoiceDetail": {
                        "documentFormat": {
                        "docType": "PDF",
                        "stockType": "PAPER_LETTER"
                        }
                    }
                    },
                    "requestedPackageLineItems": [
                    {
                        "groupPackageCount": 1,
                        "weight": {
                        "value": 10,
                        "units": "LB"
                        },
                        "declaredValue": {
                        "amount": 100,
                        "currency": "USD"
                        }
                    },
                    {
                        "groupPackageCount": 2,
                        "weight": {
                        "value": 5,
                        "units": "LB"
                        },
                        "declaredValue": {
                        "amount": 100,
                        "currency": "USD"
                        }
                    }
                    ]
                },
                "accountNumber": {
                    "value": "740561073"
                }
                }',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $accessToken . ''
                ),
            ));

            $response = curl_exec($curl);


            curl_close($curl);
            $rData = json_decode($response);
            $data = [
                'trackingNo' => $rData->output->transactionShipments[0]->pieceResponses[0]->masterTrackingNumber,
                'url' => $rData->output->transactionShipments[0]->pieceResponses[0]->packageDocuments[0]->url,
            ];

            DB::table('shipment_data')->insert([
                'order_id' => $id,
                'tracking_no' => $data['trackingNo'],
                'label' => $data['url'],
                'provider' => 'fedex',
                'resposnse' => $response,
            ]);

            // return redirect()->route('dashboard.order.show', $id)->with(['success'=>'Shipment created sucessfully']);
            return ResponseBuilder::successMessage('Shipment created successfull', $this->success, $data['url']);
        } catch (\Throwable $th) {
            // return redirect()->route('dashboard.order.show', $id)->with(['success'=>$th->getMessage()]);
            return ResponseBuilder::error($th->getMessage(), $this->serverError);
        }
    }

    public function getPickUpRequests(Request $request)
    {
        $orderData = DB::table('order_meta')->where('order_id', $id)->pluck('meta_value', 'meta_key')->toArray();
        // $orderData =  $this->orderData($request->id);

        if ($orderData == 0)
            return 'something went wrong';

        $orderedProducts = OrderedProducts::where('vendor_id', Auth::user()->id)->where('order_id', $request->id)->where('product_type', '!=', 'virtual')->where('product_type', '!=', 'booking')->get();
        if (count($orderedProducts) <= 0) {
            return ResponseBuilder::error('Order products not found for shipment', $this->badRequest);
        }

        $vendor = User::where('id', Auth::user()->id)->first();
        $vendorDetails = VendorProfile::where('user_id', Auth::user()->id)->first();
        $name = $vendor->first_name . ' ' . $vendor->last_name;

        $countryCode = Country::where('id', $vendor->country_id)->first();
        $recipients_name = $orderData['shipping_first_name'] . ' ' . $orderData['shipping_last_name'];
        $address = json_decode($orderData['shipping_address'], true);

        $address1 = $address['shipping_address'] ?? '';
        $phone = $address['shipping_phone'] ?? '';
        $address2 = $address['shipping_landmark'] ?? '';
        $shipingCity = $orderData['shipping_city'] ?? '';
        // $shipingState = $orderData['shipping_state'] ?? '';
        $shipingZipCode = $orderData['shipping_zip_code'] ?? '';
        $shipingEmail = $orderData['shipping_email'] ?? '';
        $recipients_country = Country::where('name', $orderData['shipping_country'])->first();

        $apiUrl = env('FEDEX_TEST_API_URL');

        try {
            $accessToken = Helper::fedexAcessToken($request->key);
            $result = '{
                "associatedAccountNumber": {
                  "value": "740561073"
                },
                "originDetail": {
                  "pickupLocation": {
                    "contact": {
                      "personName": "' . $recipients_name . '",
                      "phoneNumber": "' . $phone . '"
                    },
                    "address": {
                      "streetLines": [
                        "' . $address1 . '",
                        "' . $address2 . '"
                      ],
                      "city": "' . $shipingCity . '",
                      "stateOrProvinceCode": "TN",
                      "postalCode": "' . $shipingZipCode . '",
                      "countryCode": "' . $recipients_country->sortname . '"
                    }
                  },
                  "readyDateTimestamp": "' . Carbon::now()->format('Y-m-d') . '",
                  "customerCloseTime": "17:00:00"
                },
                "carrierCode": "FDXE"
              }';

            //   return $result;
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => $apiUrl . '/pickup/v1/pickups',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $result,
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $accessToken . '',
                    'Cookie: _abck=AAFBD6F2CEE00680B108BA88ACF04229~-1~YAAQf88uF9VoOF+OAQAAwaoIYQscZsWOGTC4IShDU4ubNgooLqro3MTZcYb4Z91W06CdvdPNym2sokf1Aw4md/p0lTqeFcOAFEUg7oe27qxHoP65LFH8oapE2UvrU37cDsdSAkMRnGe/WTW7BkOp+G6s5DDlauFjzPj6VJfCx2b4IJI3msHdHW3hxrBR3PNZSrGiDNPJ8ZezOPCQ+KVi6EZ2m06gX8n1M0CTI0myaNEy7pbAhD69sb+hhLE1taVMOjqXzXRmRsMr2/ikGiNhOepVpx1gz/SHwrqKtVtdFlC1tqtA39lAjDLRgh1eiiRVkJcWAQjwfLbIGSE535JAvm+BTio1QZq3M78Z+6UGOhu74uDuh3H+spHfniCwA6MHMXaBDJdR~-1~-1~-1; ak_bmsc=78C5E01DF1F550E1D8B8E5561B449F7B~000000000000000000000000000000~YAAQf106F+BZ2l+OAQAAagv4YBfnc3VNSk+dKXSZ5cJtit54YynxTAwWQ9WpMQkiy7iBQybKDZoIsHhLNkf1GCZMXiBSs7WlRZoGQfV5Ws1UVXbeUyZsOuXMFfGu3I+aSwZi7Qoyw9ow+cmjuMuCeKzrYdgylCmyHQOAnUuf1vswgGMW3OzY/lOA6YRsKcGz90+SRYdASAutsY1DeDSBEK/wiDt/eYW6EXSMW1LzsclbokigxtOv4QCiYwpMGqg0/nMZypxeWU3Vx1IP7WKWTLolThP6i1tU8Al6bma5VKSutd6aSgcCvCocZx4lRPjzaYlsjJ05Nv1VmLSidxb/8rOs5yAl/5DrPe1MyhocHq66Y4zZezA+EPqV++S3; bm_sv=89C3C2D0B85365005DFC5FD74B92D041~YAAQd106F6EvUlaOAQAAGAYcYRfleeF13eTBng+3AFkGSFuBcjZFex6SxdP244if232UgFJC2YM8VFTvcjYkWtuS6z3L7UC1wVEkPPPYoZEYzNAVxDMHcnELtXecsoyvWswuL8dCXs6/WdNN2QGm+F6Q/5+SYPxHfkm0ZmZ7wNBbeWQ7py+nwHacagKPo7udh+ub7j44HDGyui9WiDY7vGqJiM6H8qtrH9Ua5hMZpygDR4zASdnN1ztJ/bAt/yz5~1; bm_sz=0453EBB05887066FAE06C541C0E3570B~YAAQf88uF9doOF+OAQAAwaoIYReEeL8gsrv689waC5ebsdHefw4fnLFMm1YGUsq1XZRNqIIYQkdyO73jfKmW6cFijHUAm5q+rfuFEe+qkKRTnFvlP/O/HsAoJByq9EJ0Mb0qw0/TuZRL9Q7jIo832K4e2lsmxbkZ86qQKF8CgOSky/2VVsgfXz60MfLCiWNAhwHLs8ihWBWlYrHq1wAXgctIvcp62nNVPPAPVWyF3sNI3ZNsatJGfYwchD38hnXAuMPKkAcLnTnIYwFv2KqDze2ukGVlAE59/ak5hgrBfqq+xmYwWdLTjFI7jvuvDKCVPdB0+/RySyRQkuRzLKrmrmPYy7OTYLYSP6JSfKhR~4273733~3753538; fdx_cbid=29704539641697794242016220135671; isMobile=f; isTablet=f; isWireless=f; level=test; siteDC=edc'
                ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
            $rData = json_decode($response);
            if (isset($rData->output) && !empty($rData->output)) {
                $data = [
                    'pickupConfirmationCode' => $rData->output->pickupConfirmationCode,
                ];

                DB::table('shipment_data')->where('order_id', $request->id)->update([
                    'pickup_confirmation_code' => $data['pickupConfirmationCode'],
                    'pickup_response' => $response,
                ]);
                return ResponseBuilder::successMessage('PickUp Request created successfully', $this->success, $data);
            } else {
                return $rData;
            }
            // return ResponseBuilder::successMessage('PickUp Request created successfully',$this->success,$rData);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => "something went wrong"], 200);
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
        }

    }

    public function getTrackShipment(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        $apiUrl = env('FEDEX_API_URL');
        $accessToken = Helper::fedexAcessToken();
        try {
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => $apiUrl . '/track/v1/trackingnumbers',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => '{
            "trackingInfo": [
                {
                    "trackingNumberInfo": {
                        "trackingNumber": "' . $request->tracking_number . '"
                    }
                }
            ],
            "includeDetailedScans": true
            }',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $accessToken . '',
                    'Cookie: _abck=AAFBD6F2CEE00680B108BA88ACF04229~-1~YAAQf88uF9VoOF+OAQAAwaoIYQscZsWOGTC4IShDU4ubNgooLqro3MTZcYb4Z91W06CdvdPNym2sokf1Aw4md/p0lTqeFcOAFEUg7oe27qxHoP65LFH8oapE2UvrU37cDsdSAkMRnGe/WTW7BkOp+G6s5DDlauFjzPj6VJfCx2b4IJI3msHdHW3hxrBR3PNZSrGiDNPJ8ZezOPCQ+KVi6EZ2m06gX8n1M0CTI0myaNEy7pbAhD69sb+hhLE1taVMOjqXzXRmRsMr2/ikGiNhOepVpx1gz/SHwrqKtVtdFlC1tqtA39lAjDLRgh1eiiRVkJcWAQjwfLbIGSE535JAvm+BTio1QZq3M78Z+6UGOhu74uDuh3H+spHfniCwA6MHMXaBDJdR~-1~-1~-1; ak_bmsc=D0E69D6878404190B362C44881AFFC6E~000000000000000000000000000000~YAAQd106F/6PwJmOAQAAdk/LoxekSrRHmJoqHLGUVc1LQK9ft0dnFjRAxMQc+SBqqTfC4nQomSy1hXt+uBdBEb3eQDuScuCGAfS9ap3INSMAKwDju1u7cdSG4IUou/ipZtZRH0RA/h9lC5w5fRqtoAGRHJ6Stng4wUG5AAP2BAoqwc3VLWum7I5w/vqyIWVwqKnCmBzTZT1FTAi73XTQ6BvqrilsQh3+C/foiWx60oRsQ1Naa+9MYsNEJrhz9JtQGcUecrBGQBRwUQ/dEDB+yEOVVvDjrFn46QcLjw+RkcW6ixO5qrP0jFKTuRrjt+eqdlQ3lZ0xsSIEHA1hj9MWSq6YZNKGaL1tVMV8d17XqILhEnzstPRROxSX; bm_sv=A5F61A2FFE142F5F2B31767484F98575~YAAQf106F5ewQpCOAQAAOjTaoxf7M2Ll7vXIaTV85v/yTUjNoTBIAODm0WVhbgwiTv9UI9z709SCKuphW0HlQuGQsmaeiGYDMwuEzFnqEtdXwyWER3M87Zm1J6rA8O3PYXo75SpRq64Gs5VyeOuGa9pfBEzkxdw/nHptJjW3E/BaXN4MltRE+mEGJ8qHHeJuxhhkkJoBMV4TNM8YLan2EmAaqfHhY6NVwM4BX0SABB3wgS/UnPbj+PyVKMccMP4=~1; fdx_cbid=29704539641697794242016220135671'
                ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
            $trackData = json_decode($response);
            if (isset($trackData->output) && !empty($trackData->output)) {
                $data = [
                    'tracking_number' => $trackData->output->completeTrackResults[0]->trackingNumber,
                    'completeTrackResults' => $trackData->output->completeTrackResults[0]->trackResults[0]->latestStatusDetail,
                ];
            } else {
                return $trackData;
            }
            return ResponseBuilder::successMessage('Your Track Shipment Details:', $this->success, $data);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => "something went wrong"], 200);
            // return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),$this->badRequest);
        }
    }

}