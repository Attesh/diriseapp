<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\Admin\CategoryCollection;
use App\Notifications\PasswordResetRequest;
use App\Notifications\PasswordResetSuccess;
use App\PasswordReset as AppPasswordReset;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Storage;
use App\Models\ProductAvailability;
use App\Models\ServiceTimeSloat;
use App\Models\Setting;
use App\Helper\Helper;
use App\Helper\ResponseBuilder;
use App\Models\UserWalletTransection;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Notifications\UserRegister;
use App\Models\UserDeviceToken;
use DrewM\MailChimp\MailChimp;
use App\Models\VendorSetting;
use App\Models\UserCategory;
use App\Models\PasswordReset;
use App\Models\VenderSubcategory;
use App\Models\Category;
use App\Models\Product;
use App\Models\ReferralUser;
use App\Models\Giveaway;
use App\Models\VenderCategory;
use App\Models\InternationShippingDetail;
use App\Models\Address;
use App\Models\UserPlanInventory;
use Illuminate\Http\Request;
use App\Models\GiftCardUser;
use App\Newsletter as Chimp;
use App\UserVerifyToken;
use Twilio\Rest\Client;
use App\Notifications;
use App\MailTemplate;
use App\PhoneTemp;
use Carbon\Carbon;
use Image as Img;
use Newsletter;
use Validator;
use App\Role;
use Config;
use Str;
use DB;
use Carbon\CarbonPeriod;

class GiveawayApiController extends Controller
{
    public function addGiveawayProduct(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        if (!isset($user)) {
            return response()->json(['status' => true, 'message' => "user not found", 'data' => []], 200);
        }

        // $validator = Validator::make($request->all(), [
        //     'product_name'        => 'required',
        //     'category_id'         => 'required',
        //     'delivery_size'       => 'required',
        //     'long_description'    => 'required',
        //     'serial_number'       => 'required',
        //     'product_number'      => 'required',
        //     'special_instruction' => 'required',
        //     'street'              => 'required',
        //     'city'                => 'required',
        //     'state'               => 'required',
        // ]);

        // if ($validator->fails()) {
        //     return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        // }
    
        $product = Product::updateOrCreate([
            'id' => $request->id
        ], [
            // 'user_id'           => $user->id,
            'pname'                 => $request->product_name,
            'item_type'             => $request->item_type,
            // 'category_id'           => $request->category_id,
            // 'subcategory_id'        => $request->subcategory_id,
            // 'sub_subcategory_id'    => $request->sub_subcategory_id,
            'delivery_size'         => $request->delivery_size,
            'long_description'      => $request->long_description,
            'serial_number'         => $request->serial_number,
            'product_number'        => $request->product_number,
            'meta_title'            => $request->meta_title,
            'meta_description'      => $request->meta_description,
        
            'special_instruction'      => $request->special_instruction,
           
        ]);

        
        // if ($request->hasfile('featured_image')) {
        //     $file = $request->file('featured_image');
        //     $input['imagename'] = time() . '.' . $file->getClientOriginalExtension();
        //     $destinationPath = 'products/feature';
        //     $img = Image::make($file->getRealPath());
        //     $img->resize(600, 540, function ($constraint) {
        //       $constraint->aspectRatio();
        //       $constraint->upsize();
        //     })->save($destinationPath . '/' . $input['imagename'], 90);
      
        //     Product::where('id', $product->id)->update([
        //       'featured_image' => $input['imagename']
        //     ]);
        //   }
      
        //   if (!empty($request->file('featured_image'))) {
        //       $thumbnail = Helper::imageThumbnail($request->file('featured_image'), 'products/thumbnail/', 150, 110);
        //       $product['feature_image_app'] = $thumbnail;
        //       $thumbnail_web = Helper::imageThumbnail($request->file('featured_image'), 'products/thumbnail/', 350, 140);
        //       $product['feature_image_web'] = $thumbnail_web;
      
        //       $product->save();
        //   }
      
      
        //   if ($request->hasfile('gallery_image')) {
        //       $file1 = $request->file('gallery_image');
        //       foreach ($file1 as $image) {
        //         $name = $image->getClientOriginalName();
        //         $destinationPath = 'products/gallery';
      
        //         $image->move($destinationPath, $name);
        //         $gallery_image_name[] =  $name;
        //       }
        //   }
        //   $result = [];
         
        //   $varimg = json_decode($request->gallery_image1);
        //   if (!empty($gallery_image_name) && !empty($varimg)) {
        //     $result = array_merge($gallery_image_name, $varimg);
        //   } else if (!empty($gallery_image_name)) {
        //     $result = $gallery_image_name;
        //   } else {
        //     $result = $varimg;
        //   }
          
        //   Product::where('id', '=', $product->id)->update([
        //     'gallery_image' => json_encode($result)
      
        //   ]);
        if ($request->hasfile('featured_image')) {
            $file = $request->file('featured_image');
            $input['imagename'] = time() . '.' . $file->getClientOriginalExtension();
            $destinationPath = 'products/feature';
            $img = Img::make($file->getRealPath());
            $img->resize(600, 540, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($destinationPath . '/' . $input['imagename'], 90);

            Product::where('id', $product->id)->update([
                'featured_image' => $input['imagename']
            ]);
        }
        $gallery_image_name = [];
        if ($request->hasfile('gallery_image')) {
            $file1 = $request->file('gallery_image');
            foreach ($file1 as $image) {
              
                $name = $image->getClientOriginalName();
                $destinationPath = 'giveaway-product/gallery';

                $image->move($destinationPath, $name);
                $gallery_image_name[] =  $name;
            }
        }
        if(!empty($request->galleryTempData) && !empty($gallery_image_name)){
         
            $galleryTempData = explode(',',$request->galleryTempData);
            $gallery_image_name = array_merge($galleryTempData,$gallery_image_name);
        }elseif(!empty($request->galleryTempData) && empty($gallery_image_name)){
            $galleryTempData = explode(',',$request->galleryTempData);
            $gallery_image_name = $galleryTempData;
        }

        Product::where('id', '=', $product->id)->update([
            'gallery_image' => json_encode($gallery_image_name)
        ]);


        $internaionalShipping = InternationShippingDetail::updateOrCreate([
            'giveaway_id' => $request->id
        ],[
            'giveaway_id'       => $giveawayProduct->id ?? 0,
            'weight'            =>$request->weight,
            'weight_unit'       =>$request->weight_unit,
            'material'          =>$request->material,
            'type_of_packages'  =>$request->type_of_packages,
            'description'       =>$request->description,
            'box_height'        =>$request->box_height,
            'box_width'         =>$request->box_width,
            'box_length'        =>$request->box_length,
            'units'             =>$request->units,
        ]);

        $address = Address::updateOrCreate(
            [
                'giveaway_id' => $request->id,
                'user_id'       => Auth::user()->id,
            ],
            [
                'giveaway_id'   => $product->id,
                'user_id'       => Auth::user()->id,
                'address'       =>$request->street,
                'city'          =>$request->city,
                'state'         =>$request->state,
                'zip_code'      =>$request->zip_code,
                'town'          =>$request->town,
                'instruction'   =>$request->special_instruction,
            ]);
            // dd($address);
        $message = 'Giveaway Product ' . (isset($request->id) ? 'updated' : 'added') . ' successfully.';

        return response()->json(['status' => true, 'message' => $message], 200);
    }

   

    public function productSubCategory(Request $request){
        try{

            if (Auth::guard('api')->check()) {
                $user = Auth::guard('api')->user();
            }
            if (!isset($user)) {
                return response()->json(['status' => true, 'message' => "user not found", 'data' => []], 200);
            }
            $validator = Validator::make($request->all(), [
                'category_id' => 'required'     
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
            }

            // $categoryID = Category::find($request->category_id);
            // if(!$categoryID) {
            //     return ResponseBuilder::error(trans('Invalid Category Id'),$this->success);
            // }

            $category = Category::where('parent_id',$request->category_id)->get();
            if(!$category){
                $categoryList = new CategoryCollection($category);
            }
            $categoryList = [];
            return response()->json(['status' => true, 'message' => 'Category Show Successfully','data'=>$categoryList], 200);

            }catch(\Exception $e){
                return response()->json(['status' => true, 'message' => 'Something went Wrong'], 200);
            }
        }
        
        public function singleGiveawayProduct(Request $request)
        {
            try{

                if (Auth::guard('api')->check()) {
                    $user = Auth::guard('api')->user();
                }
                if (!isset($user)) {
                    return response()->json(['status' => true, 'message' => "Data not found", 'data' => []], 200);
                }
                $validator = Validator::make($request->all(), [
                    'id' => 'required'     
                ]);
                if ($validator->fails()) {
                    return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
                }


                $product = Giveaway::findOrFail($request->id);
                if(!empty($product)){
                    $d['giveaway'] = Giveaway::where('id',$request->id)->first();
                    $d['giveaway']['featured_image'] = !empty($d['giveaway']->featured_image) ? url('giveaway-product/feature/'.$d['giveaway']->featured_image) : "";
                    if (isset($d['giveaway']->gallery_image) && $d['giveaway']->gallery_image != "null") {
                        foreach (json_decode($d['giveaway']->gallery_image) as $gall_val) {
                            $value1 = url('giveaway-product/gallery/' . $gall_val);
                            $gallery_data[] = $value1;
                        }
                        $d['giveaway']->gallery_image = $gallery_data;
                    }
                    // $d['giveaway']['gallery_image'] = !empty($d['giveaway']->gallery_image) ? url('giveaway-product/gallery/'.$d['giveaway']->gallery_image) : "";
                    // return $d['giveaway']->featured_image;
                    // $d['giveaway'] = Giveaway::where('id',$request->id)->first();

                    $d['address'] = Address::where('giveaway_id', $request->id)->first();
                    $d['internationalShipping'] = InternationShippingDetail::where('giveaway_id' , $request->id)->first();
                    

                    return response()->json(['status' => true, 'message' => 'Giveaway product details','data'=>$d], 200);
                }else{
                    return response()->json(['status' =>false, 'message' => 'Invalid Id'],200);
                }
            
            }catch(\Exception $e){
                // return $e;
                return response()->json(['status' => true, 'message' => 'Something went Wrong'], 200);
            }
    }
}