<?php

namespace App\Http\Controllers\api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\Admin\ShippingPolicyCollection;
use App\Http\Resources\Admin\PickupPolicyCollection;
use App\Http\Resources\Admin\LegalDocumentCollection;
use App\Http\Resources\Admin\OfferCollection;
use App\Http\Resources\Admin\ShippingPolicyResource;
use App\Http\Resources\Admin\LegelDocumentResource;
use App\Http\Resources\Admin\PickupPolicyResource;
use App\Http\Resources\Admin\ReturnPolicyCollection;
use App\Models\Page;
use App\Models\PageMeta;
use App\Models\Setting;
use App\Models\Contact;
use App\Models\Mails;
use App\Models\Offer;
use App\Models\Faqs;
use App\Models\PickupPolicy;
use App\Models\ReturnPolicy;
use App\Models\ReferralUser;
use App\Models\ShippingPolicy;
use App\Models\LegalDocument;
use App\Models\User;
use Validator;
use DB;
use Mail;
use Auth;
use App\Mail\Mailtemp;

class PageApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $page = Page::select('id', 'title', 'arab_title', 'content', 'arab_content')->where('id', '=', $request->id)->first();

        // if (!empty($request->language) && $request->language == "arabic") {
        //     $page->title = $page->arab_title;
        //     $page->content = $page->arab_content;
        // }
        $metatitle = $this->getMeta($page->id, 'Pagemeta_title');
        $metades = $this->getMeta($page->id, 'Pagemeta_details');
        $metakeyword = $this->getMeta($page->id, 'Pagemeta_keywords');
        $page['metatitle'] = !empty($metatitle) ? $metatitle : "";
        $page['meta_details'] = !empty($metades) ? $metades : "";
        $page['meta_keyword'] = !empty($metakeyword) ? $metakeyword : "";

        return response()->json(['status' => true, 'message' => "page", 'data' => $page], 200);
    }

    public function getMeta($pageid, $title)
    {
        $PageMeta = PageMeta::where('page_id', $pageid)->where('key', $title)->first();
        return $PageMeta->value;
    }


    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */
    public function create()
    {
       //
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
      //
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * creating contact us form.
     *
     * @param 
     * @return \Illuminate\Http\Response
     */
    public function contact_us(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',             
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }
        $contact = [
            'name'      => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'company'      => $request->company,
            'message'      => $request->message,
        ];
        $mail_data1 = Mails::where('msg_category', 'contact us')->first();
        DB::table('contact_us')->insert($contact);
        $Setting = Setting::where('name','email')->first();
        $basicinfo = [

            '{email}' =>  $request->email,
            '{name}' =>  $request->name,
            '{phone}' =>  $request->phone,
            '{message}' =>  $request->message,
            
        ];
        
        $msg = $mail_data1->message;
        foreach ($basicinfo as $key => $info) {
            $msg = str_replace($key, $info, $msg);
        }

        $configs = [
            'from_email' => $mail_data1->from_email,
            "reply_email" => $mail_data1->reply_email,
            'subject' => $mail_data1->subject,
            'name' => $mail_data1->name,
            'message' => $msg,
        ];
        
        Mail::to($Setting->value)->send(new Mailtemp($configs));
        return response()->json(['status' => true, 'message' => "Thank you for Contact Us.",  $contact], 200);     
    }


    /**
     * get the faq list on behalf of type.
     *
     * @param  int  $type
     * @return \Illuminate\Http\Response
     */
    public function faq_list()
    {
        try { 
            $faq = Faqs::where('type','faq')->where('status',1)->orderBy('created_at','DESC')->get()->map(function($data){
                return [
                    'id' => $data->id,
                    'question' => (string)$data->title,
                    'arab_question' => (string)$data->arab_title,
                    'answer' => (string)$data->description,
                    'arab_description' => (string)$data->arab_description
                    
                ];
            });
            $terms = Faqs::where('type','terms')->where('status',1)->orderBy('created_at','DESC')->get()->map(function($data){
                return [
                    'id' => $data->id,
                    'question' => (string)$data->title,
                    'arab_question' => (string)$data->arab_title,
                    'answer' => (string)$data->description,
                    'arab_description' => (string)$data->arab_description
                    
                ];
            });
            $return_policy = Faqs::where('type','return_policy')->where('status',1)->orderBy('created_at','DESC')->get()->map(function($data){
                return [
                    'id' => $data->id,
                    'question' => (string)$data->title,
                    'arab_question' => (string)$data->arab_title,
                    'answer' => (string)$data->description,
                    'arab_description' => (string)$data->arab_description
                    
                ];
            });
            $privacy_policy = Faqs::where('type','privacy_policy')->where('status',1)->orderBy('created_at','DESC')->get()->map(function($data){
                return [
                    'id' => $data->id,
                    'question' => (string)$data->title,
                    'arab_question' => (string)$data->arab_title,
                    'answer' => (string)$data->description,
                    'arab_description' => (string)$data->arab_description
                    
                ];
            });
            return response()->json(['status' => true, 'message' => "Faq-list", 'faq'=> $faq,'terms'=> $terms,'return_policy'=> $return_policy,'privacy_policy'=> $privacy_policy], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => "Something went wrong",  ], 200);
        }
    }

    /**
     * Get return policy of auth user.
     *
     * @param
     * @return \Illuminate\Http\Response
     */
    public function returnPolicy()
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        $policy = ReturnPolicy::where('user_id',$user->id)->orWhere('user_id',1)->where('is_default',1)->orderBy('created_at','desc')->get();
       
        if (!empty($policy)) {

            $this->response = new ReturnPolicyCollection($policy);

            return response()->json(['status' => true, 'message' => "success", 'return_policy' => $this->response], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess"], 200);
        }
    }

    /**
     * Get shipping policy of auth user.
     *
     * @param
     * @return \Illuminate\Http\Response
     */
    public function shippingPolicy()
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        $policy = ShippingPolicy::where('vendor_id',$user->id)->orWhere('vendor_id',1)->where('is_default',1)->orderBy('created_at','desc')->get();
       
        if (!empty($policy)) {
            $this->response = new ShippingPolicyCollection($policy);

            return response()->json(['status' => true, 'message' => "success", 'Shipping Policy' => $this->response], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess"], 200);
        }
    }

    /**
     * Post remove shipping policy of auth user.
     *
     * @param
     * @return \Illuminate\Http\Response
     */
    public function removeShippingPolicy(Request $request){
        try{

            $user = Auth::guard('api')->user();
            
            $validator = Validator::make($request->all(), [
                'id' => 'required',
            ]);
        
            $shippingPolicy = ShippingPolicy::where('vendor_id',$user->id)->where('id',$request->id)->first();
            if(!empty($shippingPolicy)){
                $shippingPolicy->delete();
                return response()->json(['status' => true, 'message' => "Shipping policy removed"], 200);
            }else{
                return response()->json(['status' => true, 'message' => "Invalid shipping policy id"], 200);
            }
        }catch(\Exception $e){
            // return $e->getMessage();
            return response()->json(['status' => false, 'message' => "Something Went Wrong"],200);
        }  
    }

    /**
     * Get list of users whom i referred.
     *
     * @param
     * @return \Illuminate\Http\Response
     */
    public function myReferals(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        $referral = ReferralUser::leftjoin('users','users.id','referral_user.referral_to')
                ->where('referral_user.referral_by',$user->id)
                ->select('referral_user.*','users.email','users.first_name')
                ->get();

        if (!empty($referral)) {
            return response()->json(['status' => true, 'message' => "success", 'my_referrals' => $referral], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess"], 200);
        }
    }
    
    public function vendorShippingPolicy(Request $request){

        if(Auth::guard('api')->check()){
            $user = Auth::guard('api')->user();
        }

        $validator = Validator::make($request->all(), [
            'title'            => 'required',
            'shipping_type' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 200);
        }

        if($request->shipping_type == 'free_shipping'){
            $d['shipping_policy'] = shippingPolicy::updateOrCreate(
                [
                    'id'       => $request->id,
                ],
                [
                    'vendor_id'         => Auth::user()->id,
                    'title'             => $request->title,
                    'description'       => $request->description ?? '',
                    'shipping_type'     => $request->shipping_type,
                    'shipping_zone'     => $request->shipping_zone ?? '',
                    'above_shipping'    => $request->above_shipping,
                    'price_limit'       => $request->price_limit,

                ]);
        }elseif($request->shipping_type == 'partial_shipping'){
            $d['shipping_policy'] = shippingPolicy::updateOrCreate(
                [
                    'id'       => $request->id,
                ],
                [
                    'vendor_id'         => Auth::user()->id,
                    'title'             => $request->title,
                    'description'       => $request->description ?? '',
                    'shipping_type'     => $request->shipping_type,
                    'range1_min'        => $request->range1_min,
                    'range1_max'        => $request->range1_max,
                    'range1_percent'    => $request->range1_percent,
                    'range2_min'        => $request->range2_min,
                    'range2_max'        => $request->range2_max,
                    'range2_percent'    => $request->range2_percent,        
                ]);
        }else{
            $d['shipping_policy'] = shippingPolicy::updateOrCreate(
                [
                    'id'       => $request->id,
                ],
                [
                    'vendor_id'         => Auth::user()->id,
                    'title'             => $request->title,
                    'description'       => $request->description ?? '',
                    'shipping_type'     => $request->shipping_type,   
                ]);
        }

        if($request->id)
        {
            $sussus = 'Shipping-policy updated successfully';
        }
        else
        {
                $sussus='Shipping-policy added successfully';
        }
        return response()->json(['status' => true, 'message' =>$sussus], 200);
    }

    public function VendorpickupPolicy(Request $request){

        if(Auth::guard('api')->check()){
            $user = Auth::guard('api')->user();
        }

        $validator = Validator::make($request->all(), [
            'title'            => 'required',
            
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 200);
        }
        if($request->pick_option =='split_charges'){
            $d['pickup_policy'] = PickupPolicy::updateOrCreate(
                [
                    'id'       => $request->id,
                ],
                [
                    'vendor_id'         => Auth::user()->id,
                    'title'             => $request->title,
                    'description'       => $request->description ?? '',
                    'pick_option'       => $request->pick_option,
                    'vendor_will_pay'   => $request->vendor_will_pay ?? '',
                    'handling_days'     => $request->handling_days,
                    
                ]);
        }else{

            $d['pickup_policy'] = PickupPolicy::updateOrCreate(
                [
                    'id'       => $request->id,
                ],
                [
                    'vendor_id'         => Auth::user()->id,
                    'title'             => $request->title,
                    'description'       => $request->description ?? '',
                    'pick_option'       => $request->pick_option,
                    'handling_days'     => $request->handling_days,
                    
                ]);
        }
            
            if($request->id)
        {
            $sussus = 'Pickup-Policy Updated Successfully';
        }
        else
        {
            $sussus='Pickup-Policy Added Successfully';
        }
        return response()->json(['status' => true, 'message' =>$sussus], 200);
    }

    public function pickupPolicy()
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        $policy = PickupPolicy::where('vendor_id',$user->id)->orWhere('vendor_id',1)->where('is_default',1)->orderBy('created_at','desc')->get();
       
        if (!empty($policy)) {
            $this->response = new PickupPolicyCollection($policy);

            return response()->json(['status' => true, 'message' => "success", 'Pickup Policy' => $this->response], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess"], 200);
        }
    }


    /**
     * Post remove shipping policy of auth user.
     *
     * @param
     * @return \Illuminate\Http\Response
     */
    public function removePickUpPolicy(Request $request){
        try{

            $user = Auth::guard('api')->user();
            
            $validator = Validator::make($request->all(), [
                'id' => 'required',
            ]);
        
            $pickupPolicy = PickupPolicy::where('vendor_id',$user->id)->where('id',$request->id)->first();
            if(!empty($pickupPolicy)){
                $pickupPolicy->delete();
                return response()->json(['status' => true, 'message' => "PickUp policy removed"], 200);
            }else{
                return response()->json(['status' => true, 'message' => "Invalid pickup policy id"], 200);
            }
        }catch(\Exception $e){
            // return $e->getMessage();
            return response()->json(['status' => false, 'message' => "Something Went Wrong"],200);
        }  
    }
    
    public function singlePickupPolicy(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        $singlePolicy = PickupPolicy::where('id',$request->id)->first();
       
        if (!empty($singlePolicy)) {
            $this->response = new PickupPolicyResource($singlePolicy);

            return response()->json(['status' => true, 'message' => "success", 'pickup policy' => $this->response], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess"], 200);
        }
    }


    public function allLegalDocument()
    {

        $allLegalDocument = LegalDocument::all();
        if (!empty($allLegalDocument)) {
            $this->response = new LegalDocumentCollection($allLegalDocument);
            return response()->json(['status' => true, 'message' => "success",'legal_documents'=> $this->response ], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess"], 200);
        }
    }
    public function singleLegalDocument(Request $request)
    {
        $singleDocument = LegalDocument::where('id',$request->id)->first();
        if (!empty($singleDocument)) {
            $this->response = new LegelDocumentResource($singleDocument);

            return response()->json(['status' => true, 'message' => "success", 'Single_Legel_Document' => $this->response], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess"], 200);
        }
    }

    public function allOffer(){
        $offer = Offer::where('status' , '1')->get();
        if(!empty($offer)){
            $this->response =new OfferCollection($offer);
            return response()->json(['status' => true, 'message' =>"success" , 'offer' =>$this->response],200);
        }else{
            return response()->json(['status' =>false , 'messsage' => "unsuucess"],200);
        }
    }

    public function singleShippingPolicy(Request $request){
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        $singleShipping = ShippingPolicy::where('id' ,$request->id)->first();

        if (!empty($singleShipping)) {
            $this->response = new ShippingPolicyResource($singleShipping);

            return response()->json(['status' => true, 'message' => "success", 'Single_shipping_policy' => $this->response], 200);
        } else {
            return response()->json(['status' => false, 'message' => "unsuccess"], 200);
        }
    }
}