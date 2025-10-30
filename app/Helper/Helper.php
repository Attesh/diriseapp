<?php

namespace App\Helper;
use DB;
use App\BookingActivity;
use App\Models\LogActivity;
use App\Models\ProductAttribute;
use App\Models\VenderPlan;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\UserDeviceToken;
use Carbon\Carbon;
use Image as Img;
use Intervention\Image\ImageManagerStatic as Image;
use Auth;
use Request;


class Helper
{

  
  public static  function FatoohpaymetMethod()
  {
    $curl = curl_init();
    $urlAPI =env("FATOORAH_API_URL");
    $apiKey = env("FATOORAH_API_KEY");
    curl_setopt_array($curl, array(
    CURLOPT_URL => $urlAPI.'/v2/InitiatePayment',
    // CURLOPT_URL => "https://apitest.myfatoorah.com/v2/InitiatePayment",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS =>'{
    "InvoiceAmount": 100,
    "CurrencyIso": "kwd",
    // "ImageUrl": "https://backend.diriseApp.com/assets/images/brand/logo.png"
    "ImageUrl": "https://dirise.eoxyslive.com/assets/images/brand/logo.png"
    }',
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json',
        // 'Authorization: Bearer 2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM'
        'Authorization: Bearer '.env("FATOORAH_API_KEY").''
    ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);
    return $response;
  }
  
  // public static  function yearfm($months)
  // {
  //   $str = '';

  //   if(($y = round(bcdiv($months, 12))))
  //     {
  //       $str .= "$y Year".($y-1 ? 's' : null);
  //     }
  //   if(($m = round($months % 12)))
  //     {
  //       $str .= ($y ? ' ' : null)."$m Month".($m-1 ? 's' : null);
  //     }
  //   return empty($str) ? false : $str;
  // }


  public static function yearfm($months)
  {
      $str = '';

      if (($y = floor($months / 12))) {
          $str .= "$y Year" . ($y > 1 ? 's' : '');
      }
      
      if (($m = $months % 12)) {
          $str .= ($y ? ' ' : '') . "$m Month" . ($m > 1 ? 's' : '');
      }

      return empty($str) ? false : $str;
  }

  public static function imageUpload($image,$path){

    $extention = $image->getClientOriginalExtension();
    $filename = time().'.'.$extention;
    $image->move($path, $filename);
    return $filename;
	}

  public static function withdarawStatus()
  {
    return $status=[
      '0' => 'pending',
      '1' => 'approved',
      '2' => 'rejected',
    ];
  }


  public static function initiatePaymentFatoorah($postFields){
    // $apiKey = env("FATOORAH_API_KEY", "2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM");
    // $apiURL = env("FATOORAH_API_URL", "https://apitest.myfatoorah.com");

    $apiURL = env("FATOORAH_API_URL");
    $apiKey = env("FATOORAH_API_KEY");
    // $json = Helper::callAPI("https://apitest.myfatoorah.com/v2/InitiatePayment", $apiKey, $postFields);
    $json = Helper::callAPI("https://api.myfatoorah.com/v2/InitiatePayment", $apiKey, $postFields);
    return $json->Data->PaymentMethods;
	}

  public static function executePaymentFatoorah($postFields) {
    // $apiKey = env("FATOORAH_API_KEY", "2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM");
    // $apiURL = env("FATOORAH_API_URL", "https://apitest.myfatoorah.com");

    $apiURL =env("FATOORAH_API_URL");
    $apiKey = env("FATOORAH_API_KEY");
    // $json = Helper::callAPI("https://apitest.myfatoorah.com/v2/ExecutePayment", $apiKey, $postFields);
    $json = Helper::callAPI("https://api.myfatoorah.com/v2/ExecutePayment", $apiKey, $postFields);
    return $json->Data;
}
//GET Banks Endpoint

public static function getBanks(){
    $curl = curl_init();
    // $apiKey = env("FATOORAH_API_KEY", "2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM");

    $urlAPI =env("FATOORAH_API_URL");
    $apiKey = env("FATOORAH_API_KEY");

    curl_setopt_array($curl, array(
      CURLOPT_URL => $urlAPI.'v2/GetBanks',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
      CURLOPT_POSTFIELDS =>'{
      "SupplierName": "Omi",
      "Mobile": "Yadav",
      "Email": "omi@yopmail.com",
      "CommissionValue": 0,
      "CommissionPercentage": 0,
      "IsActive": true
    }',
    CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    return json_decode($response);

}

//------------------------------------------------------------------------------
/*
 * Call API Endpoint Function
 */

  public static function callAPI($endpointURL, $apiKey, $postFields = [], $requestType = 'POST') {
    $curl = curl_init($endpointURL);
    curl_setopt_array($curl, array(
        CURLOPT_CUSTOMREQUEST  => $requestType,
        CURLOPT_POSTFIELDS     => json_encode($postFields),
        CURLOPT_HTTPHEADER     => array("Authorization: Bearer ".$apiKey, 'Content-Type: application/json'),
        CURLOPT_RETURNTRANSFER => true,
    ));
    

    $response = curl_exec($curl);
    $curlErr  = curl_error($curl);
    curl_close($curl);

    if ($curlErr) {
        //Curl is not working in your server
        die("Curl Error: $curlErr");
    }

    $error = Helper::handleError($response);
    if ($error) {
        die("Error: $error");
    }

    return json_decode($response);
  }

public static function MyFatoorahCheckPayment($postFields = []) {

  // $apiKey = env("FATOORAH_API_KEY", "2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM");

  $apiURL =env("FATOORAH_API_URL");
  $apiKey = env("FATOORAH_API_KEY");

  $curl = curl_init($apiURL.'/v2/getPaymentStatus');
  curl_setopt_array($curl, array(
      CURLOPT_CUSTOMREQUEST  => 'POST',
      CURLOPT_POSTFIELDS     => json_encode($postFields),
      CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
      CURLOPT_RETURNTRANSFER => true,
  ));

  $response = curl_exec($curl);
  $curlErr  = curl_error($curl);
  curl_close($curl);

  if ($curlErr) {
      //Curl is not working in your server
      die("Curl Error: $curlErr");
  }

  $error = Helper::handleError($response);
  if ($error) {
      die("Error: $error");
  }

  return json_decode($response);
}
//------------------------------------------------------------------------------
/*
 * Handle Endpoint Errors Function 
 */

 public static function handleError($response) {

  $json = json_decode($response);
  if (isset($json->IsSuccess) && $json->IsSuccess == true) {
      return null;
  }

  //Check for the errors
  if (isset($json->ValidationErrors) || isset($json->FieldsErrors)) {
      $errorsObj = isset($json->ValidationErrors) ? $json->ValidationErrors : $json->FieldsErrors;
      $blogDatas = array_column($errorsObj, 'Error', 'Name');

      $error = implode(', ', array_map(function ($k, $v) {
                  return "$k: $v";
              }, array_keys($blogDatas), array_values($blogDatas)));
  } else if (isset($json->Data->ErrorMessage)) {
      $error = $json->Data->ErrorMessage;
  }

  if (empty($error)) {
      $error = (isset($json->Message)) ? $json->Message : (!empty($response) ? $response : 'API key or API URL is not correct');
  }

  return $error;
}

  public static function tapPaymentCreateToken($cardNumber,$exp_month,$exp_year,$cvc,$customerName){

    $client = new \GuzzleHttp\Client();
    
    $response = $client->request('POST', 'https://api.tap.company/v2/tokens', [
      'body' => '{"card":{"number":'.$cardNumber.',"exp_month":'.$exp_month.',"exp_year":'.$exp_year.',"cvc":'.$cvc.',"name":"'.$customerName.'","address":{"country":"Kuwait","line1":"Salmiya, 21","city":"Kuwait city","street":"Salim","avenue":"Gulf"}},"client_ip":"192.168.1.20"}',
      'headers' => [
        'Authorization' => 'Bearer sk_test_XKokBfNWv6FIYuTMg5sLPjhJ',
        'accept' => 'application/json', 
        'content-type' => 'application/json',
      ],
    ]);
    
    return json_decode($response->getBody(),true);
}


    public static function createPayment($amount,$customerName,$customerEmail,$customerPhone,$token){

      $client = new \GuzzleHttp\Client();

      $response = $client->request('POST', 'https://api.tap.company/v2/charges', [
        'body' => 
        '{"amount":'.$amount.',"currency":"KWD","customer_initiated":true,"threeDSecure":true,"save_card":false,"description":"Test Description","metadata":{"udf1":"Metadata 1"},"reference":{"transaction":"txn_01","order":"ord_01"},"receipt":{"email":true,"sms":true},"customer":{"first_name":"'.$customerName.'","middle_name":"test","last_name":"test","email":"'.$customerEmail.'","phone":{"country_code":965,"number":51234567}},"source":{"id":"src_all"},"post":{"url":"https://dirise.eoxyslive.com/api/tap-payment"},"redirect":{"url":"https://dirise.eoxyslive.com/api/tap-payment"}}',
        'headers' => [
          'Authorization' => 'Bearer sk_test_XKokBfNWv6FIYuTMg5sLPjhJ',
          'accept' => 'application/json',
          'content-type' => 'application/json',
        ],
      ]);

      return json_decode($response->getBody(),true);
	}
    public static function checkPaymentStatus($tapID){
      
      $client = new \GuzzleHttp\Client();
      
      $response = $client->request('GET', 'https://api.tap.company/v2/charges/'.$tapID.'', [
        'headers' => [
          'Authorization' => 'Bearer sk_test_XKokBfNWv6FIYuTMg5sLPjhJ',
          'accept' => 'application/json',
        ],
      ]);
      
      return json_decode($response->getBody(),true);
	}

    public static function saveVarints($request, $pid){
        $products = Product::where('parent_id', '=', $pid)->get();
        foreach ($products as $pk => $pv) {
          if ($pv->id != null) {
            DB::table('products_variants')->where('p_id', '=', $pv->id)->delete();
            Product::destroy($pv->id);
          }
        }
        $user = Auth::guard('api')->user();
        $parent_product = Product::where('id', '=', $pid)->first();
        $variant_sku = $request->variant_sku;
        $variant_price = $request->variant_price;
        $variant_stock = $request->variant_stock;
        $variant = $request->variant_value;
        if(!empty($variant_sku)){
          foreach ($variant_sku as $k => $v) {
            $product = Product::create([
              'vendor_id'         => $parent_product->vendor_id,
              'product_type'    => $parent_product->product_type,
              'pname'             => $parent_product->pname,
              'cat_id'             => $parent_product->cat_id,
              'cat_id_2'             => $parent_product->cat_id_2,
              'cat_id_3'             => $parent_product->cat_id_3,
              'sku_id'            =>  $variant_sku[$k][0],
              'commission'        => $parent_product->commission,
              'p_price'           => $parent_product->p_price,
              's_price'           => $variant_price[$k][0],
              'tax_apply'       => $parent_product->tax_apply,
              'tax_type'       => $parent_product->tax,
              'short_description' => $parent_product->short_description,
              'long_description' => $parent_product->content,
              'offer_start_date'    => $parent_product->discount_start,
              'offer_end_date'          => $parent_product->discount_end,
              'offer_discount'          => $parent_product->offer_discount,
              'in_stock'          => $variant_stock[$k][0],
              'shipping_type'    => $parent_product->shipping_type,
              'shipping_charge'    => $parent_product->shipping_price,
              'meta_title'         => $parent_product->meta_title,
              'meta_keyword'          => $parent_product->meta_keyword,
              'meta_description'      => $parent_product->meta_description,
              'parent_id'             => $parent_product->id,
              'arab_pname'          => $parent_product->arab_pname,
              'arab_short_description'          => $parent_product->arab_short_description,
              'arab_long_description'          => $parent_product->arab_long_description,
              'stock_alert'            => $request->stock_alert
            ]);
            $thumb = [];
            $i = 0;
            $updateVariants = [
              'parent_id' => $pid,
              'p_id' => $product->id,
              'variant_id' => $variant[$k][0], //$variant->variant_id,
              'variant_value' => $variant[$k][0], //$variant->id,
              'variant_sku' => $variant_sku[$k][0],
              'variant_price' => $variant_price[$k][0],
              'variant_stock' => $variant_stock[$k][0],
            ];
    
            if (isset($request->file('variant_images')[$k]) && $request->file('variant_images')[$k]) {
              $files = $request->file('variant_images')[$k];
              if (isset($files)) {
                foreach ($files as $file) {
                  $name = uniqid() . $file->getClientOriginalName();
                  $file->move('products/gallery', $name);
                  $thumb[$i++] = $name;
                }
                $product->gallery_image = $thumb;
                $product->update();
                $updateVariants['variant_images'] = '["' . implode(",", $thumb) . '"]';
              }
            } else {
              $prv_img = $request->prv_img[$k];
              $updateVariants['variant_images'] = implode(',', $prv_img);
            }
            $variant_values = json_decode($variant[$k][0]);
            $variant_value = [];
            $products_variants_id = DB::table('products_variants')->insertGetId($updateVariants);
            foreach ($variant_values as $key => $value) {
              $variant_values = DB::table('attributes_value')->where('id', '=', $value)->first();
              $variant_value[$key] = $variant_values->attr_value_name;
              $pa = ProductAttribute::firstOrNew(
                array(
                  'product_id' => $pid,
                  'attr_value_id' => $value,
                )
              );
              $pa->attr_id = $variant_values->attr_id;
              $pa->save();
              DB::table('variations')->insert([
                'product_id' => $product->id,
                'parent_id' => $pid,
                'variant_id' => $products_variants_id,
                'attribute_id' => $variant_values->attr_id, //$variant->variant_id,
                'attribute_term_id' => $value, //$variant->id,
              ]);
            }
          }
        }
	}

    public static function multiImageUpload($images,$path){

        $multi = [];

            foreach ($images as $img) {
                $name = $img->getClientOriginalName();
                $img->move($path, $name);
                  $multi[] =  $name;
            }
            return $multi;
        
    }
    public static function addToLog($subject,$type='')
    {
        $log = [];
        $log['subject'] = $subject;
        $log['url'] = Request::fullUrl();
        $log['method'] = Request::method();
        $log['type'] = $type;
        $log['ip'] = Request::ip();
        $log['agent'] = Request::header('user-agent');
        $log['user_id'] = auth()->check() ? auth()->user()->id : 1;
        LogActivity::create($log);
    }


    public static function logActivityLists()
    {
        $pagination=10;
        $logs = LogActivity::latest();
        $log_pagination = $logs->paginate($pagination)->withQueryString();
        return $log_pagination;
    }

    public static  function generateBarcodeNumber()
    {
        $number = mt_rand(1000000000, 9999999999); 
        if ($number) {
            return $number;
            // return generateBarcodeNumber();
        }
    }
    public static function dayFromNumber($day)
    {

        $days = [
           '1' => 'Monday',
           '2' => 'Tuesday',
           '3' => 'Wednesday',
           '4' => 'Thursday',
           '5' => 'Friday',
           '6' => 'Saturday',
           '7' => 'Sunday',
        ];
        return $days[$day];

    }

    public static function imageThumbnail($imageUrl, $destinationPath, $height, $width, $old_image = null)
    {   
        try {
            if (!empty($old_image)) {
                if (File::exists($destinationPath.'/'.$old_image)) {
                    unlink($destinationPath.'/'.$old_image);
                }
            }

            $imageContent = file_get_contents($imageUrl);
            $imageName = time() . '_thumbnail.jpg';

            file_put_contents($destinationPath . '/' . $imageName, $imageContent);

            $img = Img::make($destinationPath . '/' . $imageName);
            $img->resize($height, $width, function ($const) {
                $const->aspectRatio();
            })->save();

            return $imageName;
        } catch (\Exception $e) {
            return 0;
        }
    }

    public static function productImageThumbnail($imageUrl, $destinationPath, $height, $width, $old_image = null)
    {   
        try {
            if (!empty($old_image)) {
                $oldImagePath = $destinationPath . '/' . $old_image;
                if (File::exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $imageContent = file_get_contents($imageUrl);
            $imageName = time() . '_thumbnail.jpg';
            $thumbnailPath = $destinationPath . '/' . $imageName;

            file_put_contents($thumbnailPath, $imageContent);

            $img = Img::make($thumbnailPath);
            $img->resize($height, $width, function ($const) {
                $const->aspectRatio();
            })->save($thumbnailPath, 90); // Specify the quality and format (if needed)

            return $imageName;
        } catch (\Exception $e) {
            return 0;
        }
    }


    public static function fedexAcessToken($keyData) {
      try {
        if($keyData == 'fedexRate'){
            $api_key = env('FEDEX_LIVE_API_KEY');
            $secret_key = env('FEDEX_LIVE_CLIENT_SECRET');
            $apiUrl = env('FEDEX_LIVE_API_URL');
          }elseif($keyData == 'track'){
            $api_key = env('FEDEX_TRACK_TEST_API_KEY');
            $secret_key = env('FEDEX_TRACK_CLIENT_SECRET');
            $apiUrl = env('FEDEX_TEST_API_URL');
          }else{
            $api_key = env('FEDEX_TEST_API_KEY');
            $secret_key = env('FEDEX_TEST_CLIENT_SECRET');
            $apiUrl = env('FEDEX_TEST_API_URL');
          }


          $curl = curl_init();
          curl_setopt_array($curl, array(
          CURLOPT_URL => $apiUrl.'/oauth/token',
          // CURLOPT_URL => 'https://apis-sandbox.fedex.com/oauth/token',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => 'grant_type=client_credentials&client_id='.$api_key.'&client_secret='.$secret_key,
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
          return $e->getMessage();
      }

  }

  public static function createSupplier(){
    $curl = curl_init();
    $apiKey = env("FATOORAH_API_KEY", "2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM");
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://apitest.myfatoorah.com/v2/CreateSupplier',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS =>'{
        "SupplierName": "Lavi",
        "Mobile": "7665025654",
        "Email": "lavi@yopmail.com",
        "CommissionValue": 0,
        "CommissionPercentage": 0,
        "IsActive": true
      }',
    CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    return json_decode($response);
  }  

  public static function editSupplier(){
    $curl = curl_init();
    $apiKey = env("FATOORAH_API_KEY", "2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM");
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://apitest.myfatoorah.com/v2/EditSupplier',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS =>'{
        "SupplierCode": 3,
        "SupplierName": "Chetan",
        "Mobile": "7340479434",
        "Email": "chetan@yopmail.com",
        "CommissionValue": 0,
        "CommissionPercentage": 0,
        "DepositTerms": ""
      }',
    CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    return json_decode($response);
  }

  public static function getSuppliers(){

  $curl = curl_init();
  $apiKey = env("FATOORAH_API_KEY", "2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM");
  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://apitest.myfatoorah.com/v2/GetSuppliers',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
  ));

  $response = curl_exec($curl);

  curl_close($curl);
  return json_decode($response);
  }

  public static function getSupplierDetails(){

  $curl = curl_init();
  $apiKey = env("FATOORAH_API_KEY", "2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM");
  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://apitest.myfatoorah.com//v2/GetSupplierDetails',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
  ));

  $response = curl_exec($curl);

  curl_close($curl);
  return json_decode($response);
  }

  public static function getSupplierDocuments(){

  $curl = curl_init();
  $apiKey = env("FATOORAH_API_KEY", "2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM");
  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://apitest.myfatoorah.com//v2/GetSupplierDocuments',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
  ));

  $response = curl_exec($curl);

  curl_close($curl);
  return json_decode($response);

  }

  public static function getSupplierDashboard(){

  $curl = curl_init();
  $apiKey = env("FATOORAH_API_KEY", "2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM");
  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://apitest.myfatoorah.com//v2/GetSupplierDashboard',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
  ));

  $response = curl_exec($curl);

  curl_close($curl);
  return json_decode($response);

  }

  public static function getSupplierDeposit(){

  $curl = curl_init();
  $apiKey = env("FATOORAH_API_KEY", "2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM");
  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://apitest.myfatoorah.com//v2/GetSupplierDeposits',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
  ));

  $response = curl_exec($curl);

  curl_close($curl);
  return json_decode($response);

  }

  public static function uploadSupplierDocument(){

  $curl = curl_init();
  $apiKey = env("FATOORAH_API_KEY", "2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM");
  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://apitest.myfatoorah.com/v2/UploadSupplierDocument',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'PUT',
    CURLOPT_POSTFIELDS => array('FileUpload'=> new CURLFILE('/C:/Users/HP/Downloads/download.pdf'),'FileType' => '5','ExpireDate' => '2023-09-29T03:04:00','SupplierCode' => '2'),
    CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
  ));

  $response = curl_exec($curl);

  curl_close($curl);
  return json_decode($response);
  }

  public static function transferBalance(){

  $curl = curl_init();
  $apiKey = env("FATOORAH_API_KEY", "2g82LAFrZDbJVQ7TmSV3LxkKybngYho5gfyKxaIfdIQVup7pZBe87nS8GaLAZ-LvBBQ9aK54lDj7mQphJ5l9v9ykxcRkOA5P9H9sfbuhtxBZaWZRLDUnYOMxYpuaGjRhxDqzecf8clMuaVxp_cfbv9_bEqQ5yEVBG5QWytbthuGXXdTdrm9nuAfLDWyV2Sryn6fGfscS2VuOgx30x2elF9PsSJf8IItdrDbsei0OHsryVZOuQirw3qbSUyMFMtThamc5Xu02vF5PLAjWdVQSaij2TuRP4cr3PIMNOPoOKVu3FaS9umx23ZbGRrpp6ZA-GRWFvtJEWSuZFDjEFFKOMYiamZ0FoTheTI1wwa1NMsgvs6Na5MajrBbz0kumgR89B66znVYiAEiHjybBdJL8UNB5A8ItK73P8riTWiT2JwwzzC_EQuvM-g5lcHC9mFXqtDskfYCKXEiE-vZ-uhoq-iZ19etY4FmxNWBBvgKdVLuX514C52iuAxS5_tOnLA46kDKFx6GeIRbCG2hfAE56jLvKnx-bo4NJ2ns-Lo1q_t0j7Lbqy2mpG2aAkFaJL5YlKapk3_omWX7uR2hMMoLq4Z6gTwzeKl_Opzb4EOGzw3gIVpbyPUNs6AGbeEAoXEHMlH47gI3Do1tH57__HTAUeCbRSuD-zYrhouKrMembVUqIQ7iM");
  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://apitest.myfatoorah.com/v2/TransferBalance',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS =>'{
    "SupplierCode": 3,
    "TransferAmount": 0,
    "TransferType": "pull",
    "InternalNotes": "withdraw from the supplier 1 to the vendor."
  }',
  CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
  ));

  $response = curl_exec($curl);

  curl_close($curl);
  return json_decode($response);

  }

  
  public static function getRecurringPayment(){
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://apitest.myfatoorah.com/v2/GetRecurringPayment',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
      CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    return json_decode($response);
  }

  public static function cancelRecurringPayment(){
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://apitest.myfatoorah.com/v2/CancelRecurringPayment',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    return json_decode($response);
  }

  public static function resumeRecurringPayment(){

    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://apitest.myfatoorah.com/v2/ResumeRecurringPayment',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_HTTPHEADER     => array("Authorization: Bearer $apiKey", 'Content-Type: application/json'),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    return json_decode($response);
  }

  public static function getBearerToken(array $keyContent)
    {
        $c = new Credentials();
        $c->setKeyFileContent($keyContent);
 
        return $c->getAccessToken();
    }

  public static function fireBasePushNotification($user_id, $notification_title, $notification_body)
    {
      try {
        $authKeyContent = json_decode(file_get_contents('../config/dirise-app-firebase-adminsdk-k3cms-75190c02f4.json'), true);
        // $authKeyContent = json_decode(file_get_contents('../config/diriseapplication-firebase-adminsdk-z0km5-4821bd529d.json'), true);
        // $firebaseToken= $getToken->device_id;
        // dd($authKeyContent);
        // $getToken = UserDeviceToken::getUserById($user_id);
        $SERVER_API_KEY = self::getBearerToken($authKeyContent);
        $firebaseTokens = UserDeviceToken::where('user_id',$user_id)->pluck('device_id')->toArray();

 
        // $SERVER_API_KEY = env('NOTIFICATION_SERVER_KEY');
        
        // $data = [
        //   "registration_ids" => $firebaseToken,
        //   "notification" => [
        //     "title" => $notification_title,
        //     "body"  => strip_tags($notification_body),
        //     ]
        // ];
        foreach($firebaseTokens as $firebaseToken){
          $data = [
            "message" => [
                "token" => $firebaseToken,
                "notification" => [
                    "body" => strip_tags($notification_body),
                    "title" => $notification_title
                ]
            ]  
          ];
        }
      
      $dataString = json_encode($data);
        
      $headers = [
        'Authorization: Bearer ' . $SERVER_API_KEY,
        'Content-Type: application/json',
      ];
      
      $ch = curl_init();
      
      curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/dirise-app/messages:send');
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
      
      $response = curl_exec($ch);
      return $response;

      } catch (\Exception $e) {
        return $e->getMessage();
          return false;
      }
    }

    public static function stationDelivery($postData){
      $curl = curl_init();
      $postDataArray = is_object($postData) ? $postData->toArray() : $postData;

      curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://stationx.app:3001/tp/api/v1/order/create',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => !empty($postDataArray) ? json_encode($postDataArray) : '{}',
        CURLOPT_HTTPHEADER => array(
          'Accept: application/json',
          'Content-Type: application/json',
          'Authorization: Bearer TJNFyUnn6KPm1dC8PaQQDzP0bSN4jTm4GAY4ax31c4ZeUyHHDw5TZ0B18XU8JGab',
          // 'Cookie: userId=s%3AOwcd7hfkhnf9B5y2CHltov_4u7NmgJYe.usBGaRdUV9xQ7hDdk97axJJ245LUCD8IUGe9U6O0KM8'
        ),
      ));

      $response = curl_exec($curl);

      curl_close($curl);
      return json_decode($response, true);

    }

 
    public static function refund($postFields)
    {
      $curl = curl_init();
      $apiUrl = env('FATOORAH_API_URL');
      $apiKey = env('FATOORAH_API_KEY');
      curl_setopt_array($curl, array(
        CURLOPT_URL => $apiUrl.'/v2/MakeRefund',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($postFields),
        CURLOPT_HTTPHEADER => array(
          'Authorization: Bearer '.$apiKey,
          'Content-Type: application/json',
          'Cookie: ApplicationGatewayAffinity=3ef0c0508ad415fb05a4ff3f87fb97da; ApplicationGatewayAffinityCORS=3ef0c0508ad415fb05a4ff3f87fb97da'
        ),
      ));
  
      $response = curl_exec($curl);
  
      curl_close($curl);
      return json_decode($response, true);
    }

    public static function getRefundStatus(){

      $curl = curl_init();
      $apiUrl = env('FATOORAH_API_URL');
      $apiKey = env('FATOORAH_API_KEY');
      curl_setopt_array($curl, array(
        CURLOPT_URL => $apiUrl.'/v2/GetRefundStatus',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array('KeyType' => 'InvoiceId','Key' => '3376565'),
        CURLOPT_HTTPHEADER => array(
          'Accept: application/json',
          'Content-Type: application/json',
          'Authorization: Bearer '.$apiKey,
          'Cookie: ApplicationGatewayAffinity=3ef0c0508ad415fb05a4ff3f87fb97da; ApplicationGatewayAffinityCORS=3ef0c0508ad415fb05a4ff3f87fb97da'
        ),
      ));

      $response = curl_exec($curl);

      curl_close($curl);
      return $response;

    }

    public static function fedexRate($quantity,$weight_unit,$weight,$price,$key, $userZip, $user_country_name, $vendorZip, $vendor_country_name, $shipping_days){
      $weightUnit = '';
      if($weight_unit == 'kg')
          $weightUnit = 'KG';

      if($weight_unit == 'lb')
          $weightUnit = 'LB';

      if($weight_unit == 'gram') {
          $weightUnit = 'KG';
          $weight = $weight/1000;
      }

      $curl = curl_init();

      $result = '{
        "accountNumber": {
          "value": "202467159"
        },
        "rateRequestControlParameters": {
            "returnTransitTimes": true,
            "servicesNeededOnRateFailure": true,
            "variableOptions": "FREIGHT_GUARANTEE",
            "rateSortOrder": "SERVICENAMETRADITIONAL"
        },
        "requestedShipment": {
          "shipper": {
            "address": {
              "postalCode": "'.$vendorZip.'",
              "countryCode": "'.$vendor_country_name.'"
            }
          },
          "recipient": {
            "address": {
              "postalCode": "'.$userZip.'",
              "countryCode": "'.$user_country_name.'"
            }
          },
          "shipDateStamp": "'.Carbon::now()->addDays($shipping_days)->format('Y-m-d').'",
          "pickupType": "DROPOFF_AT_FEDEX_LOCATION",
          "rateRequestType": [
            "ACCOUNT"
          ],
          "customsClearanceDetail": {
            "dutiesPayment": {
              "paymentType": "SENDER",
              "payor": {
                "responsibleParty": null
              }
            },
            "commodities": [
                {
                    "description": "Camera",
                    "quantity": '.$quantity.',
                    "quantityUnits": "PCS",
                    "weight": {
                        "units": "'.$weightUnit.'",
                        "value": "'.$weight.'"
                    },
                    "customsValue": {
                        "amount": "'.$price.'",
                        "currency": "KUD"
                    }
                }
                ]
            },
            "packagingType": "YOUR_PACKAGING",
            "requestedPackageLineItems": [
                {
                "weight": {
                    "units": "'.$weightUnit.'",
                    "value": "'.$weight.'"
                }
                }
            ]
        }
    }';
      curl_setopt_array($curl, array(
      //   CURLOPT_URL => 'https://developer.fedex.com/api/en-in/catalog/rate/v1/rate/v1/rates/quotes',
        CURLOPT_URL => 'https://apis.fedex.com/rate/v1/rates/quotes',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $result,
        CURLOPT_HTTPHEADER => array(
          'Accept: application/json',
          'x-locale: en_US',
          'Content-Type: application/json',
          'Authorization: Bearer '.Helper::fedexAcessToken($key),
          'Cookie: _abck=AAFBD6F2CEE00680B108BA88ACF04229~-1~YAAQPKgRYCQBu6qNAQAAs+5/ygt8ist9CdHonRjP2HiM3vveQFGkiyawKpDkbLQLXYLWt5nlPGoNV4R2ozHWEpVC1yR04ndxEiG+aC4kafx92h40afAI/bmQBg7u7UcTKwsfEadI+bI9RlszDhBSW7ELzpb76d1k+WSCYWaP8PjuYmDAOB0hWTdatB4fg6c7InjPfTU2HQb0tpiZe4oxwN01d6RCl29WbltNGcsL8YFizlTlrG331VeqAqfIEh2afZ7I/FtSrqTRAIUwpLBzzdbIJk7AetaYoRIwKL3mMeGvsXcow4Bw9VNhIyLqxRMrzXqH8AKtVo5rVc7Ir3NT6vfeF0aJEAoC8qwO8rydAN512603OCgiUntUcGHX2oMLEdEEYHML~-1~-1~-1; aemserver=PROD-P-dotcom; ak_bmsc=BF0D4DAE38B6AA885817B08972514F38~000000000000000000000000000000~YAAQjM8uF6AQdpiNAQAADWkJyxaYARrI5tficM0CH3m7iNwx8qzFaJZ9cDCI1tQTd2r6iTtccTOXBO0nOA2eLE734QJm9DpYLeRAVJxphBkHsjx7lWwxb6uAohA05WOA78mBZrIKSg7QARTPqRa+Gt+K4Yvl0wYBsVvM455zegt9tixn9GinrQ6MA4KYfOg8K9bf/4QXX7EfStIBTCp675dyZrF/Boa9ETmeXoejzikVPw9QBbjL1pqyoWbDH661CnqKCAvH9anD5nGBVmY03a0Mmsh/B4Tr4PyBhM+HY1noe3vrj+i2UUYMoL+/PF6wj2knI0eT4Xgp/8IHnUnc5ed1vyQeW0EUuOLOoLntUSA5BGjyHKkVpO44MSI=; bm_sv=4C437AA959CE7D72CE0A1E27A4317C88~YAAQjM8uF4YLfpiNAQAAWgA/yxbbULJifuaXTbhB+FqLdemuP/Fcbxd5u98gtkGT0/lPWKVXwU1PCk1T9+NEHyY4B+lqpwUA+CiYi4Nah4nUE4d7EflZ4TKcEyVELZtopURa7MEu/z2EvNOTkZGL7PZOT3UwtUEYHGRBu7tyVzytR/Nq5nnJ5UMWOjVhvKlouBuOyuYHgO/uKER2ZCsFfqRh5fe1yM7Bz89k41xGB2yWt973lJy0lcrkZodrz+4=~1; bm_sz=8E54E602D114286CC8629FC0C3E7CCE2~YAAQPKgRYCYBu6qNAQAAs+5/yhbJBX7rS/HEYKG7uj3wVyGZsOk1YeY9FSL43inN68h5/3BAO5b+80sttGYre6h14IG6uodgLKK+zzYZ8CtkvGWlg/Z0UKq+J0C1Wr4nePIDTQ/DonCUuHsx6Z5EmV9pHxug0jhKMYsWX00SA7KwHvOVoL7F3gv/3DDNd/dpLanQvwIATD67Ffeejhnlz7KqoskxNXmAZJrMl9ukPCZzdzOSwERf5sn9bE2vaghnxqvn+cFF2yw/CKyP5qpVyJceKRBzSJAa5bLc0kXMC7d3N6ptQcC84drooD1CH69eiR0xpZHthBsGMvcNFg==~4338227~4474163; fdx_cbid=29704539641697794242016220135671; level=test; siteDC=wtc'
        ),
      ));
      
      $response = curl_exec($curl);
      // dd($response);
      curl_close($curl);
      $responseArray = json_decode($response, true);

      if ($responseArray !== null) {
          return $responseArray;
      } else {
          return "Error decoding JSON response.";
      }
  }

  public static function excelImportSaveImage($url, $destinationPath) {
    try {
        $image_name = basename($url);
        $full_path = $destinationPath.'/'.$image_name;
        Img::make($url)->save(public_path($full_path));

        return $image_name;
    } catch (\Exception $e) {
        // return $e->getMessage();
        return false;
    }
  }

  // public static function excelImportSaveGalleryImage($url, $destinationPath) {
  //   try {
  //       $image_name = basename($url);
  //       $full_path = $destinationPath.'/'.$image_name;
  //       Img::make($url)->save(public_path($full_path));
  //       return $image_name;
  //   } catch (\Exception $e) {
  //       // Log the exception message for debugging
  //       return false;
  //   }
  // }

  public static function getICarryToken() {
      try{
        $url = env('ICARRY_URL').'/Authenticate/GetTokenForCustomerApi';
        $postData = '{
          "Email": "test234322@yopmail.com", 
          "Password": "Test@1210"
        }';
        return self::curl_template($url, 'POST', $postData, 'generateKey');
      }
      catch (\Exception $e) {
          return false;
      }
  }
  public static function iCarryCreateWarehouseApi($locationName, $firstName, $lastName, $email, $country, $city, $address1, $address2 = NULL, $zipCode = NULL, $phoneNumber) {
    try {
      $url = env('ICARRY_URL').'/Warehouse/createWarehouseForMarketPlace';
      $postData = '{
        "name": "'.$locationName.'", 
        "IsActive": "true",
        "Address": {
          "FirstName": "'.$firstName.'", 
          "LastName": "'.$lastName.'", 
          "Email": "'.$email.'",
          "County": "'.$country.'",
          "City": "'.$city.'",
          "Address1": "'.$address1.'",
          "Address2": "'.$address2.'",
          "ZipPostalCode": "'.$zipCode.'",
          "PhoneNumber": "'.$phoneNumber.'",
        }
      }'; 
      // $postData = [
      //   "name" => $locationName, 
      //   "IsActive" => true,
      //   "Address" => [
      //     "FirstName" => $firstName, 
      //     "LastName" => $lastName, 
      //     "Email" => $email,
      //     "County" => $country,
      //     "City" => $city,
      //     "Address1" => $address1,
      //     "Address2" => $address2,
      //     "ZipPostalCode" => $zipCode,
      //     "PhoneNumber" => $phoneNumber,
      //   ]
      // ]; 

      return self::curl_template($url, 'POST', $postData);

    } catch (\Exception $e) {
      return $e->getMessage();
    }
  }
  public static function iCarryGetRateApi($pickupLocation = NULL, $deliverLocation = NULL, $deliverCountryCode = NULL, $deliverCity = NULL, $zipCode = NULL, $parcelWeight = NULL, $parcelLength = NULL, $parcelWidth = NULL, $parcelHeight = NULL, $totalWeight = NULL, $parcelUnit = NULL) {
    try {
      $url = env('ICARRY_URL').'/SmartwareShipment/EstimateRatesForMarketplace';
        // "ActualWeight": "1", 
        // "Dimensions": {
        //   "Length": "2", 
        //   "Width": "2", 
        //   "Height": "2" 
        // }, 
        // "DropAddress": {
          //   "CountryCode": "KW", 
          //   "City": "Hawally",
          //   "ZipPostCode": ""
          // }, 
          // "ParcelDimensionsList": [
          //   {
          //     "Quantity": "1", 
          //     "Weight": "1", 
          //     "Length": "2", 
          //     "Width": "3", 
          //     "Height": "4"
          //   } 
          // ] 
        $postData = '{
        "pickupLocation": "'.$pickupLocation.'",
        "DropOffLocation": "'.$deliverLocation.'",
        "ActualWeight": "'.$totalWeight.'", 
        "Dimensions": {
          "Length": "'.$parcelLength.'", 
          "Width": "'.$parcelWidth.'", 
          "Height": "'.$parcelHeight.'" 
        }, 
        "PackageType": "Parcel", 
        "DropAddress": {
          "CountryCode": "'.$deliverCountryCode.'", 
          "City": "'.$deliverCity.'",
          "ZipPostCode": "'.$zipCode.'"
        }, 
        "ParcelDimensionsList": [
          {
            "Quantity": "1", 
            "Weight": "'.$parcelWeight.'", 
            "Length": "'.$parcelLength.'", 
            "Width": "'.$parcelWidth.'", 
            "Height": "'.$parcelHeight.'"
          } 
        ] 
      }'; 
      // dd($postData);
      // $postData = [
      //   "pickupLocation" => $pickupLocation, 
      //   // "CODAmount" => 0, 
      //   // "COdCurrency" => "KWD", 
      //   "DropOffLocation" => $deliverLocation, 
      //   // "ToLongitude" => 48.0333332, 
      //   // "ToLatitude" => 29.333332,
      //   "ActualWeight" => 1, 
      //   "Dimensions" => [
      //     "Length" => 2, 
      //     "Width" => 2, 
      //     "Height" => 2 
      //   ], 
      //   "PackageType" => "Parcel", 
      //   "DropAddress" => [
      //     "CountryCode" => "KW", 
      //     "City" => "Hawally",
      //     "ZipPostCode" => ""
      //   ], 
      //   "ParcelDimensionsList" => [
      //     [
      //       "Quantity" => 1, 
      //       "Weight" => 1, 
      //       "Length" => 2, 
      //       "Width" => 3, 
      //       "Height" => 4 
      //     ] 
      //   ] 
      // ];
      return self::curl_template($url, 'POST', $postData);

    } catch (\Exception $e) {
      return $e->getMessage();
    }
  }

  public static function iCarryCreateShipmentApi($pickupLocation = NULL, $deliveryDetail = NULL,$userOrderDetails = NULL, $weight = NULL, $length = NULL, $width = NULL, $height = NULL, $orderShipping, $parcelDimension, $unit, $order_id) {
    try {
      // return json_encode($parcelDimension);
      // return json_encode($deliveryDetail);
      $url = env('ICARRY_URL').'/SmartwareShipment/CreateOrderForMarketPlace';
      // "pickupLocation": "'.$pickupLocation.'",
      // "FirstName": "test6",
      // "LastName": "user",
      // "Email": "Test6Order@test.com",
      // "PhoneNumber": "01145236975",
      // "Country": "Kuwait",
      // "City": "Hawally",
      // "Address1": "Hawally, Kuwait",
      // "Address2": "",
      // "ZipPostalCode": ""
      // "Length": "2",
      // "Width": "2",
      // "Height": "2",
      // "Unit": "cm",
      // "SystemShipmentProvider": "Shipping.ICarry.PickN\'Tick",
      // "MethodId": "262",
      $postData = json_encode([
        "pickupLocation" => $pickupLocation,
        "ParcelDimensionsList" => $parcelDimension,
        "dropOffAddress" => [
            "FirstName" => $deliveryDetail['shipping_first_name'],
            "LastName" => $deliveryDetail['shipping_last_name'],
            "Email" => $deliveryDetail['shipping_email'],
            "PhoneNumber" => !empty($deliveryDetail['shipping_phone']) ? $deliveryDetail['shipping_phone'] : $userOrderDetails->phone,
            "Country" => $deliveryDetail['shipping_country'],
            "City" => $deliveryDetail['shipping_city'],
            "Address1" => $deliveryDetail['shipping_address'],
            "Address2" => $deliveryDetail['shipping_address2'],
            "ZipPostalCode" => $deliveryDetail['shipping_zip_code']
        ],
        "ActualWeight" => $weight,
        "PackageType" => "Parcel",
        "Length" => $length,
        "Width" => $width,
        "Height" => $height,
        "Unit" => $unit,
        "Notes" => "test note",
        "SystemShipmentProvider" => $orderShipping->shipment_provider,
        "MethodId" => $orderShipping->method_id,
        "ParcelQuantity" => count($parcelDimension),
        "ParcelDescription" => ""
    ]);
// dd($postData);
      // $postData = '{
      //   "pickupLocation": "'.$pickupLocation.'",
      //   "ParcelDimensionsList": '.json_encode($parcelDimension).',
      //   "dropOffAddress": {
      //     "FirstName": "'.$deliveryDetail['shipping_first_name'].'",
      //     "LastName": "'.$deliveryDetail['shipping_last_name'].'",
      //     "Email": "'.$deliveryDetail['shipping_email'].'",
      //     "PhoneNumber": "'.$deliveryDetail['shipping_phone'] ?? $userOrderDetails->phone.'",
      //     "Country": "'.$deliveryDetail['shipping_country'].'",
      //     "City": "'.$deliveryDetail['shipping_city'].'",
      //     "Address1": "'.$deliveryDetail['shipping_address'].'",
      //     "Address2": "'.$deliveryDetail['shipping_address2'].'",
      //     "ZipPostalCode": "'.$deliveryDetail['shipping_zip_code'].'"
      //   },
      //   "ActualWeight": "'.$weight.'",
      //   "PackageType": "Parcel",
      //   "Length": "'.$length.'",
      //   "Width": "'.$width.'",
      //   "Height": "'.$height.'",
      //   "Unit": "'.$unit.'",
      //   "Notes": "test note",
      //   "SystemShipmentProvider": "'.$orderShipping->shipment_provider.'",
      //   "MethodId": "'.$orderShipping->method_id.'",
      //   "ParcelQuantity": "'.count($parcelDimension).'",
      //   "ParcelDescription": ""
      // }';
      $response = self::curl_template($url, 'POST', $postData); 
      // return($response['shipmentStatus']);
      // dd($response);
      
      // if(isset($response) && ($response['shipmentStatus'] == 'Created')){
      if(isset($response) && ($response !== 'Unsupported City') && (($response['shipmentStatus'] == 'Created') || ($response['shipmentStatus'] == 'Processed'))){
        $label_name = time().'-'.$order_id.'.pdf';
        // $label_name = time().'-'.$id;
        // dd(file_get_contents(env('ICARRY_URL').'/SmartwareShipment/PdfPackagingSlip/'.$response['Id']));
        $file = file_put_contents('shipment-label/'.$label_name, file_get_contents(env('ICARRY_URL').'/SmartwareShipment/PdfPackagingSlip/'.$response['Id']));
        // $file = file_put_contents('shipment-label/'.$label_name, file_get_contents(env('ICARRY_URL').'/SmartwareShipment/PdfPackagingSlip/176312'));
        DB::table('shipment_data')->insert([
          'order_id'            => $order_id,
          'shipment_order_id'   => $response['Id'],
          'tracking_no'         => $response['TrackingNumber'],
          'label'               => url('/shipment-label'.'/'.$label_name),
          'provider'            => 'icarry',
          'resposnse'           => json_encode($response),
        ]);

        $vendorOrder =  Order::where('id',$order_id)->where('vendor_id',Auth::user()->id)->first();
        if(!empty($vendorOrder)){
          $vendorOrder->is_shipment_created = 1;
          $vendorOrder->save();
        }else{
          $vendorOrder =  Order::where('parent_id',$order_id)->where('vendor_id',Auth::user()->id)->first();
        
          if(!empty($vendorOrder)){
            $vendorOrder->is_shipment_created = 1;
            $vendorOrder->save();
          }
        }
        // return ['trackingNo' => $response['TrackingNumber'], 'url' => env('ICARRY_URL').'/SmartwareShipment/PdfPackagingSlip/'.$response['Id']];
        return ['trackingNo' => $response['TrackingNumber'], 'url' => url('/shipment-label'.'/'.$label_name)];
        // return redirect()->route('dashboard.order.show', $id)->with(['success'=>'Shipment created sucessfully']);
      }
      else{
        return json_encode($response);
        // return redirect()->route('dashboard.order.show', $id)->with(['error'=>'Please provide valid details for shipment']);
      }

    } catch (\Exception $e) {
      // return $e->getMessage();
      return ResponseBuilder::error($e->getMessage().' at line '.$e->getLine() .' at file '.$e->getFile(),400);
    }
  }

  public static function curl_template($url, $type, $postData = NULL, $key = NULL) {
    try {
      // return json_encode($postData);
      $curl = curl_init();

      curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => $type,
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_HTTPHEADER => array(
          'Accept: application/json',
          'Content-Type: application/json',
          !isset($key) ? 'Authorization: Bearer '.self::getICarryToken()['token'] : ''
        ),
      ));

      $response = curl_exec($curl);

      curl_close($curl);
      return json_decode($response, 1);

    } catch (\Exception $e) {
      return $e->getMessage();
    }
  }
  // public static function iCarryApi($type, $pickupLocation = NULL, $deliverLocation = NULL, $longitude = NULL, $latitude = NULL, $deliverCountryCode = NULL, $deliverCity = NULL) {
  // public static function iCarryApi($type, $pickupLocation = NULL, $deliverLocation = NULL, $deliverCountryCode = NULL, $deliverCity = NULL, $zipCode = NULL, $parcelWeight = NULL, $parcelLength = NULL, $parcelWidth = NULL, $parcelHeight = NULL) {
  //   try {
  //     if($type == 'createWarehouse') {
  //       $url = env('ICARRY_URL').'/Warehouse/createWarehouseForMarketPlace';
  //       $postData = [
  //         "name" => "Test Location", 
  //         "IsActive" => true,
  //         "Address" => [
  //           "FirstName" => "", 
  //           "LastName" => "", 
  //           "Email" => "",
  //           "County" => "",
  //           "City" => "",
  //           "Address1" => "",
  //           "Address2" => "",
  //           "ZipPostalCode" => "",
  //           "PhoneNumber" => "",
  //         ]
  //       ]; 
  //     }
  //     elseif($type == 'getRate') {
  //       $url = env('ICARRY_URL').'/SmartwareShipment/EstimateRatesForMarketplace';
  //       $postData = [
  //         "pickupLocation" => "Test Location", 
  //         "CODAmount" => 0, 
  //         "COdCurrency" => "KWD", 
  //         "DropOffLocation" => "Hawally", 
  //         // "ToLongitude" => 48.0333332, 
  //         // "ToLatitude" => 29.333332, 
  //         "ActualWeight" => 1, 
  //         "Dimensions" => [
  //           "Length" => 2, 
  //           "Width" => 2, 
  //           "Height" => 2 
  //         ], 
  //         "PackageType" => "Parcel", 
  //         "DropAddress" => [
  //             "CountryCode" => "KW", 
  //             "City" => "Hawally",
  //             "ZipPostCode" => ""
  //         ], 
  //         "ParcelDimensionsList" => [
  //           [
  //               "Quantity" => 1, 
  //               "Weight" => 1, 
  //               "Length" => 2, 
  //               "Width" => 3, 
  //               "Height" => 4 
  //           ] 
  //         ] 
  //       ]; 
  //     }
  //     elseif($type == 'createOrder') {
  //       $url = env('ICARRY_URL').'/SmartwareShipment/CreateOrderForMarketPlace';
  //       $postData = [
  //         "ProcessOrder" => "false", 
  //         "pickupLocation" => "Test Location", 
  //         "ParcelDimensionsList" => [
  //           [
  //               "Quantity" => 1, 
  //               "Weight" => 1, 
  //               "Length" => 2, 
  //               "Width" => 3, 
  //               "Height" => 4 
  //           ] 
  //         ], 
  //         "dropOffAddress" => [
  //           "FirstName" => "test6", 
  //           "LastName" => "user", 
  //           "Email" => "Test6Order@test.com", 
  //           "PhoneNumber" => "01145236975", 
  //           "Country" => "Kuwait", 
  //           "City" => "Kuwait City", 
  //           "Address1" => "kuwait City, kuwait", 
  //           "Address2" => "", 
  //           "ZipPostalCode" => "" 
  //         ], 
  //         "CODAmount" => 0, 
  //         "COdCurrency" => "KWD", 
  //         "ActualWeight" => 1, 
  //         "PackageType" => "Parcel", 
  //         "Length" => 2, 
  //         "Width" => 2, 
  //         "Height" => 2, 
  //         "Notes" => "test", 
  //         "SystemShipmentProvider" => "Shipping.ICarry.PickN'Tick", 
  //         "MethodId" => "262", 
  //         "MethodName" => "Same Day - (Collection Cut-off time 3:00 PM)", 
  //         "MethodDescription" => "test", 
  //         "Price" => 7.08, 
  //         "ParcelQuantity" => 1, 
  //         "ParcelDescription" => "test_api" 
  //       ]; 
  //     }


  //     $curl = curl_init();

  //     curl_setopt_array($curl, array(
  //       CURLOPT_URL => $url,
  //       CURLOPT_RETURNTRANSFER => true,
  //       CURLOPT_ENCODING => '',
  //       CURLOPT_MAXREDIRS => 10,
  //       CURLOPT_TIMEOUT => 0,
  //       CURLOPT_FOLLOWLOCATION => true,
  //       CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  //       CURLOPT_CUSTOMREQUEST => 'POST',
  //       CURLOPT_POSTFIELDS => json_encode($postData),
  //       CURLOPT_HTTPHEADER => array(
  //         'Content-Type: application/json',
  //         'Authorization: Bearer '.Helper::getICarryToken()['token']
  //       ),
  //     ));

  //     $response = curl_exec($curl);

  //     curl_close($curl);
  //     return json_decode($response, 1);

  //   } catch (\Exception $e) {
  //     return $e->getMessage();
  //   }
  // }

  public static function fedexCreateShipment($vendor, $vendorAddress, $vendor_city, $vendorZip, $vendorCountry, $recipients_name, $recipients_email, $recipients_phone, $recipients_address1, $recipients_address2, $recipients_city, $recipients_shipingZipCode, $recipients_country, $unitPrice, $weightUnit, $totalWeight, $parcelDimension, $order_id) {
    try {
      $phone = !empty($vendorAddress->phone) ? $vendorAddress->phone : $vendor->phone;

    //   $result = '{
    //     "labelResponseOptions": "URL_ONLY",
    //     "accountNumber": {
    //                     "value": 740561073
    //     },
    //     "_Comment_": "---------- SHIPMENT SECTION ----------",
    //     "requestedShipment": {
    //         "shipDatestamp": "2024-05-06",
    //         "pickupType": "CONTACT_FEDEX_TO_SCHEDULE",
    //         "serviceType": "INTERNATIONAL_PRIORITY",
    //         "packagingType": "YOUR_PACKAGING",
    //         "blockInsightVisibility": false,
    //         "labelSpecification": {
    //             "imageType": "PDF",
    //             "labelStockType": "PAPER_85X11_TOP_HALF_LABEL"
    //         },
    //         "shipmentSpecialServices": {
    //             "specialServiceTypes": [
    //                 "ELECTRONIC_TRADE_DOCUMENTS"
    //             ],
    //             "etdDetail": {
    //                 "requestedDocumentTypes": [
    //                     "COMMERCIAL_INVOICE"
    //                 ]
    //             }
    //         },
    //         "shipper": {
    //             "contact": {
    //                 "personName": "Shipper123",
    //                 "companyName": "New Company",
    //                 "emailAddress": "shubhamraj@yopmail.com",
    //                 "phoneNumber": "1234567889"
    //             },
    //             "address": {
    //                 "streetLines": [
    //                     "SENDER ADDRESS LINE 1",
    //                     "SENDER ADDRESS LINE 2",
    //                     "SENDER ADDRESS LINE 3"
    //                 ],
    //                 "city": "Sender City Name",
    //                 "postalCode": "20128",
    //                 "countryCode": "IT",
    //                 "residential": false
    //             }
    //         },
    //         "recipients": [
    //             {
    //                 "contact": {
    //                     "personName": "Luis",
    //                     "companyName": "Fedex",
    //                     "emailAddress": "recipient@recipient.com",
    //                     "phoneNumber": "3211654987"
    //                 },
    //                 "address": {
    //                     "streetLines": [
    //                         "tets ",
    //                         "India",
    //                         "Kuwait"
    //                     ],
    //                     "city": "NEW YORK",
    //                     "stateOrProvinceCode": "NY",
    //                     "postalCode": "10010",
    //                     "countryCode": "US",
    //                     "residential": false
    //                 }
    //             }
    //         ],
    //         "shippingChargesPayment": {
    //             "paymentType": "SENDER"
    //         },
    //         "customsClearanceDetail": {
    //             "dutiesPayment": {
    //                 "paymentType": "SENDER"
    //             },
    //             "isDocumentOnly": false,
    //             "totalCustomsValue": {
    //                 "amount": "30.00",
    //                 "currency": "EUR"
    //             },
    //             "_Comment_": "---------- COMMODITIES SECTION ----------",
    //             "commodities": [
    //                 {
    //                     "description": "COMMODITY DESCRIPTION 1",
    //                     "countryOfManufacture": "IT",
    //                     "weight": {
    //                         "units": "KG",
    //                         "value": "12.1"
    //                     },
    //                     "quantity": "2",
    //                     "quantityUnits": "PCS",
    //                     "unitPrice": {
    //                         "amount": "30.00",
    //                         "currency": "EUR"
    //                     },
    //                     "customsValue": {
    //                         "amount": "30.00",
    //                         "currency": "EUR"
    //                     }
    //                 }
    //             ]
    //         },
    //         "shippingDocumentSpecification": {
    //             "shippingDocumentTypes": [
    //                 "COMMERCIAL_INVOICE"
    //             ],
    //             "commercialInvoiceDetail": {
    //                 "customerImageUsages": [
    //                     {
    //                         "id": "IMAGE_1",
    //                         "type": "SIGNATURE",
    //                         "providedImageType": "SIGNATURE"
    //                     },
    //                     {
    //                         "id": "IMAGE_2",
    //                         "type": "LETTER_HEAD",
    //                         "providedImageType": "LETTER_HEAD"
    //                     }
    //                 ],
    //                 "documentFormat": {
    //                     "stockType": "PAPER_LETTER",
    //                     "dispositions": [
    //                         {
    //                             "dispositionType": "RETURNED"
    //                         }
    //                     ],
    //                     "docType": "PDF"
    //                 }
    //             }
    //         },
    //         "_Comment_": "---------- PACKAGE SECTION ----------",
    //         "totalPackageCount": "1",
    //         "requestedPackageLineItems": [
    //             {
    //                 "_Comment_": " groupPackageCount designates the number of identical packages of the specified weight + dimensions in the shipment",
    //                 "groupPackageCount": "1",
    //                 "weight": {
    //                     "units": "KG",
    //                     "value": "12.1"
    //                 },
    //                 "dimensions": {
    //                     "length": 20,
    //                     "width": 20,
    //                     "height": 20,
    //                     "units": "CM"
    //                 }
    //             },
    //             {
    //                 "_Comment_": " groupPackageCount designates the number of identical packages of the specified weight + dimensions in the shipment",
    //                 "groupPackageCount": "1",
    //                 "weight": {
    //                     "units": "KG",
    //                     "value": "14"
    //                 },
    //                 "dimensions": {
    //                     "length": 20,
    //                     "width": 20,
    //                     "height": 20,
    //                     "units": "CM"
    //                 }
    //             }
    //         ]
    //     }
    // }';
      $result = '{
        "labelResponseOptions": "URL_ONLY",
        "accountNumber": {
            "value": 740561073
        },
        "_Comment_": "---------- SHIPMENT SECTION ----------",
        "requestedShipment": {
          "shipDatestamp": "'.Carbon::now()->addDays(2)->format('Y-m-d').'",
          "pickupType": "USE_SCHEDULED_PICKUP",
          "serviceType": "INTERNATIONAL_PRIORITY",
          "packagingType": "YOUR_PACKAGING",
          "blockInsightVisibility": false,
          "labelSpecification": {
            "imageType": "PDF",
            "labelStockType": "PAPER_85X11_TOP_HALF_LABEL"
          },
          "shipmentSpecialServices": {
            "specialServiceTypes": [
              "ELECTRONIC_TRADE_DOCUMENTS"
            ],
            "etdDetail": {
              "requestedDocumentTypes": [
                "COMMERCIAL_INVOICE"
              ]
            }
          },
          "shipper": {
            "contact": {
              "personName": "'.$vendor->first_name.'",
              "companyName": "'.$vendor->store_name.'",
              "emailAddress": "'.$vendor->email.'",
              "phoneNumber": "'.$phone.'"
            },
            "address": {
              "streetLines": [
                "'.$vendorAddress->address.'",
                "SENDER ADDRESS LINE 2",
                "SENDER ADDRESS LINE 3"
              ],
              "city": "'.$vendor_city.'",
              "stateOrProvinceCode": "NY",
              "postalCode": "'.$vendorZip.'",
              "countryCode": "'.$vendorCountry->sortname.'",
              "residential": false
            }
          },
          "recipients": [
            {
              "contact": {
                "personName": "'.$recipients_name.'",
                "companyName": "Fedex",
                "emailAddress": "'.$recipients_email.'",
                "phoneNumber": "'.$recipients_phone.'"
              },
              "address": {
                "streetLines": [
                  "'.$recipients_address1.'",
                  "'.$recipients_address2.'"
                ],
                "city": "'.$recipients_city.'",
                "stateOrProvinceCode": "ID",
                "postalCode": "'.$recipients_shipingZipCode.'",
                "countryCode": "'.$recipients_country->sortname.'",
                "residential": false
              }
            }
          ],
          "shippingChargesPayment": {
            "paymentType": "SENDER"
          },
          "customsClearanceDetail": {
            "dutiesPayment": {
              "paymentType": "SENDER"
            },
            "isDocumentOnly": false,
            "totalCustomsValue": {
              "amount": "'.$unitPrice.'",
              "currency": "USD"
            },
            "_Comment_": "---------- COMMODITIES SECTION ----------",
            "commodities": [
              {
                "description": "COMMODITY DESCRIPTION 1",
                "countryOfManufacture": "IT",
                "weight": {
                  "units": "'.$weightUnit.'",
                  "value": "'.$totalWeight.'"
                },
                "quantity": "2",
                "quantityUnits": "PCS",
                "unitPrice": {
                  "amount": "'.$unitPrice.'",
                  "currency": "USD"
                },
                "customsValue": {
                  "amount": "'.$unitPrice.'",
                  "currency": "USD"
                }
              }
            ]
          },
          "shippingDocumentSpecification": {
            "shippingDocumentTypes": [
              "COMMERCIAL_INVOICE"
            ],
            "commercialInvoiceDetail": {
              "customerImageUsages": [
                {
                  "id": "IMAGE_1",
                  "type": "SIGNATURE",
                  "providedImageType": "SIGNATURE"
                },
                {
                  "id": "IMAGE_2",
                  "type": "LETTER_HEAD",
                  "providedImageType": "LETTER_HEAD"
                }
              ],
              "documentFormat": {
                "stockType": "PAPER_LETTER",
                "dispositions": [
                  {
                    "dispositionType": "RETURNED"
                  }
                ],
                "docType": "PDF"
              }
            }
          },
          "_Comment_": "---------- PACKAGE SECTION ----------",
          "totalPackageCount": "'.count($parcelDimension).'",
          "requestedPackageLineItems": '.json_encode($parcelDimension).'
        }
      }';
      // dd($result);

      DB::table('error_logs')->insert(['user_id'=>$vendor->id,'type'=>'shipment','payload' => $result]);
      $apiUrl = env('FEDEX_TEST_API_URL');

      $curl = curl_init();

      curl_setopt_array($curl, array(
        CURLOPT_URL => $apiUrl.'/ship/v1/shipments',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>$result,
        CURLOPT_HTTPHEADER => array(
          'Accept: application/json',
          'Content-Type: application/json',
          'Authorization: Bearer '.self::fedexAcessToken('label').'',
          'Cookie: _abck=AAFBD6F2CEE00680B108BA88ACF04229~-1~YAAQ3+/IF80EfTaOAQAA0jXbXwtvr0thtyyYA/rn+v7Zx0yI6gRBLgUzyjbCDgFnaRJKkxEbbdy34QnvQo3/4/Hw3OZlElLaErxWpq/EenmuNOTbYcrFdK0ZtOf4OtmLp+CZN2q0nr72Jalmn+HhIYiQeyGD2wHy0ou+T58hVA4C9PRFzwshqiQoeUnCmhzvLTg8idiVBCCfkdF93ni+UHC80rLxg8EoAWiqUFQ81T2fH9DSZ2DnyAJdAVGhrKrKfvAyVeuV8nA+SbAjWXk+13PrQqQ6VlnMrayR02j/URqfBVWJA/QMbM6hJAedbXqzbBeBxs88OKeYXRyUkGCjBlWTFIgOEUeRZ0tASZvhJKpIdkdW26aTVMvPlJR4ws1FkFmgVSH/~-1~-1~-1; ak_bmsc=EC4E68309BBDAF3CC2AD395DAFC56939~000000000000000000000000000000~YAAQ3+/IF84EfTaOAQAA0jXbXxdwjvzb42q8gKcvP7reEbNkh4yQXR62duR83c9Oc0uMONWuLV+2kBKih4W9p55rSvqKoHxnAbBwyQMwWqoza3JDsrhX/3Uifcv2BSeGdF/ZRrgFKYNvX5l5fQfhUr6p+iiRPfEjPpoYTUApYOKS9SDgx3ZAgb5SeEDin8nRedhO9BooMQcm3zDC1OcGo3AnilGOWJXdCGxwEMxdJXUvWrJA/JTXrRCCm3/5MolZKGCu2LAuxvlQLRvqZJEY8jpR9RL0EABv6av557u0eICiQkZo8a7i7vNVnUK24pRA6astkJFDrg9Y4EjRdMMEiMwG2rJIMmehu40f8Tbw7O2aq+U6EuMSW0xjZlxH; bm_sv=7CBC6337AD972B7094A44C349E99FA5E~YAAQd106F8YQS1aOAQAAbn3lXxcpsBNacypMMmrAP4Z9jQb5dQ8u3K5alvJQjJOdZDoCUN8ZUwCECaeCAFtHNtjF+q31Kcpi/DSfchT6V7vN5zD/EZARP410MSF/qubbMnROrQIi5wrvquQPdvopd+xwvabie+3qGi6BwXIFy90+Ae/eR26MvJzUOF0Ovk09YeWX4MoDzUEBd6+DEQWeTXLZ6Ps1w/C7huT+PIOo6ISPoGGNBfoa5VaXeofFwkRb~1; bm_sz=C3EE962D1C8F703F300682CAC0BDD1E5~YAAQ3+/IF88EfTaOAQAA0jXbXxeufPdZI0NuG3IKexvzpi0xpfekAwBs7/KPnB77gu2BWMSwy0+7VHlf3qmiB0BrFvoOC/2TAUYzttgAzZ4c81hQTMYDySBuFPKwUO74tbAhqaNbvSfaMvgF3LwUSApEkSThj/MM6sS03b7b+iBqWrE2JDVB1k++aSvRwV03a5ksA5mntFZoakutCYDoMlj7EgjVmSEe2NLZkHpa3dY+PwD7E2dJ5VD6U6js70eK0zkEpp7N3m96QQ1hUaaShfBfbhb28DoVvf4HRZUzQ8vLS0FY/X0APrxzMsXTP5PwPHg8Yefa+LwCgJ1zxMF/B++gUNnvNi8Si2BCamOY~3160370~3225145; fdx_cbid=29704539641697794242016220135671; isMobile=f; isTablet=f; isWireless=f; level=test; siteDC=wtc'
        ),
      ));

      $response = curl_exec($curl);
// return $response;
      curl_close($curl);
      $rData = json_decode($response,1);

      // return $rData;

      if(isset($rData->output) && !empty($rData->output)){
        $label_name = time().'-'.$order_id;
        $file = file_put_contents('shipment-label/'.$label_name, file_get_contents($rData->output->transactionShipments[0]->shipmentDocuments[1]->url));
        $data = [
          'trackingNo'    => $rData->output->transactionShipments[0]->pieceResponses[0]->masterTrackingNumber,
          // 'url'    => $rData->output->transactionShipments[0]->shipmentDocuments[1]->url,
          'url'    => url('/shipment-label'.'/'.$label_name),
        ];

        DB::table('shipment_data')->insert([
          'order_id'      => $order_id,
          'tracking_no'      => $data['trackingNo'],
          'label'         =>  $data['url'],
          'provider'         =>  'fedex',
          'resposnse'         =>  $response,
        ]);

        $vendorOrder =  Order::where('id',$order_id)->where('vendor_id',Auth::user()->id)->first();
        if(!empty($vendorOrder)){
          $vendorOrder->is_shipment_created = 1;
          $vendorOrder->save();
        }else{
          $vendorOrder =  Order::where('parent_id',$order_id)->where('vendor_id',Auth::user()->id)->first();
        
          if(!empty($vendorOrder)){
            $vendorOrder->is_shipment_created = 1;
            $vendorOrder->save();
          }
        }
        // return 'success';
        // return $data;
        return redirect()->route('dashboard.order.show', $order_id)->with(['success'=>'Shipment created sucessfully']);
      }else{
        // return 'error';
        return $rData;
        return redirect()->route('dashboard.order.show', $order_id)->with(['error'=>'Please provide valid details for shipment']);
      }
    } catch (\Exception $e) {
      return $e->getMessage();
    }
  }
  

}