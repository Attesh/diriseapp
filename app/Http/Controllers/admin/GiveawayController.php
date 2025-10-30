<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Image;
use App\Models\Role;
use App\Models\User;
use App\Models\Giveaway;
use App\Models\Address;
use App\Models\InternationShippingDetail;
use Auth;
use Intervention\Image\Exception\NotReadableException;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\VenderCategory;

class GiveawayController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */



    public function index (Request $request)
    {
        $d['title'] = "Giveaway Products";
        $d['buton_name'] = "ADD NEW";
        $pagination=10;

        if(isset($_GET['paginate'])){

            $pagination=$_GET['paginate'];

        }
        $q=Giveaway::select('*')->orderBy('id','DESC');

        if($request->search){

            $q->where('product_name', 'like', "%$request->search%");  

        }

        $category =$q->paginate($pagination)->withQueryString();

        $d['category'] = $category;
        $d['giveaway'] = Giveaway::all();

        return view('admin/giveaway/index',$d);

    }

    public function create()
{
    $d['title'] = "CATEGORY";
    
    $d['vendor_cats'] = VenderCategory::where('parent_id', 0)->where('status', 'active')->select('id', 'name')->get();
    
    $d['categories'] = [];

    foreach ($d['vendor_cats'] as $vendor_cat) {
        $categories = Category::where('vendor_category', $vendor_cat->id)->get();
        $d['categories'] = $categories;
    }
    
    // $d['vendor'] = User::join('role_user', 'role_user.user_id', '=', 'users.id')->where('role_user.role_id','=',3)->get();
    
    return view('admin.giveaway.add', $d);
}


    public function getSubcategories(Request $request)
    {
        $subCategory = [];
        $iddss = isset($request->categoryId)?$request->categoryId:$request->vcat;
        $subCategory =Category::where('vendor_category', $iddss)->where('parent_id',0)->pluck('title','id')->toArray();
       
        if(count($subCategory)>0){
            $output= "<option value=''>Select Parent Sub Category</option>";
            foreach($subCategory as $k => $item){
                $select = (isset($request->parentcat) && ($k == $request->parentcat)) ? 'selected' : '';
                $output .= '<option value="'.$k.'" '.$select.'>'.$item.'</option>';
            }
        }
        else {
            $output= "<option value=''>Not Available</option>";
        }
        return response()->json(['success' => true, 'data' => $output]);
    }

    public function getSubsubcategories(Request $request)
    {
        $iddss = ($request->categoryId != 'null')?$request->categoryId:$request->pcat;
        $subCategory = [];
        $subCategory =Category::where('parent_id',$iddss)->pluck('title','id')->toArray();
       
        if(count($subCategory)>0){
            $output= "<option value=''>Select Sub Category</option>";
            foreach($subCategory as $k => $item){
                $select = (isset($request->subcat) && ($k == $request->subcat)) ? 'selected' : '';
                $output .= '<option value="'.$k.'" '.$select.'>'.$item.'</option>';
            }
        }
        else {
            $output= "<option value=''>Not Available</option>";
        }
        return response()->json(['success' => true, 'data' => $output]);
    }
  
    /**

     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)
    {
        // dd($request->all());
        // $disc =$request->discription;
       $giveaway = Giveaway::updateOrCreate(
            [
                'id' => $request->id

            ],
            [
            'user_id'             => Auth::user()->id,
            'product_name'        => $request->input('product_name'),
            'category_id'         => $request->input('category_id'),
            'subcategory_id'      => $request->input('subcategory_id'),
            'sub_subcategory_id'  => $request->input('sub_subcategory_id'),
            'delivery_size'       => $request->input('delivery_size'),
            'long_description'    => $request->input('long_description'),
            'serial_number'       => $request->input('serial_number'),
            'product_number'      => $request->input('product_number'),
            'meta_title'          => $request->input('meta_title'),
            'meta_description'    => $request->input('meta_description'),
            // 'vendor_id'        => !empty($request->input('vendor_id')) ? $request->input('vendor_id') : Auth::user()->id

        ]);
        $address = Address::updateOrCreate(
            [
                'giveaway_id' => $request->id
            ],
            [
                'giveaway_id' => $giveaway->id ?? 0,
                'user_id'   => Auth::user()->id,
                'address'   =>$request->input('street'),
                'city'   =>$request->input('city'),
                'state'   =>$request->input('state'),
                'zip_code'   =>$request->input('zip_code'),
                'town'   =>$request->input('town'),
                'instruction'   =>$request->input('special_instruction'),
            ]);

            $intenationalShipping = InternationShippingDetail::updateOrCreate(
                [
                    'giveaway_id' => $request->id
                ],
                [
                    'giveaway_id'       => $giveaway->id ?? 0,
                    'user_id'           => Auth::user()->id,
                    'weight'            =>$request->input('weight'),
                    'material'          =>$request->input('material'),
                    'type_of_packages'  =>$request->input('type_of_packages'),
                    'description'       =>$request->input('description'),
                    'box_height'        =>$request->input('box_height'),
                    'box_width'         =>$request->input('box_width'),
                    'box_length'        =>$request->input('box_length'),
                    'units'             =>$request->input('units'),
                    
                ]);

       
    return redirect('/dashboard/giveaway');

    }

    /**
     * Display the specified resource.
     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function show($id)
    {
        //
    }
    /**

     * Show the form for editing the specified resource

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */
    public function edit($id)
{
    $d['title'] = "CATEGORY";
    
    $d['vendor_cats'] = VenderCategory::where('parent_id', 0)->where('status', 'active')->select('id', 'name')->get();
    
    $d['categories'] = [];
    $d['subCategory'] = [];
    

    foreach ($d['vendor_cats'] as $vendor_cat) {
        $categories = Category::where('vendor_category', $vendor_cat->id)->get();
        $d['categories'] = $categories;
    }

    // Retrieve the giveaway with the given ID for editing
    $d['giveaway'] = Giveaway::findOrFail($id);
    $d['address'] = Address::where('giveaway_id', $id)->firstOrFail();
    $d['internationalShipping'] = InternationShippingDetail::where('giveaway_id' , $id)->firstOrFail();

    return view('admin.giveaway.add', $d);
}
    // public function edit($id)
    // {
    //     $d['category']=Category::findorfail($id);
    //     $d['title'] = "CATEGORY";
    //     $d['cat'] = Category::all();

    //      $d['vendor'] = User::join('role_user', 'role_user.user_id', '=', 'users.id')->where('role_user.role_id','=',3)->get();

    //      $d['vendor_cat'] = VenderCategory::all();

    //     return view('admin/category/add',$d);
    // }

    public function update(Request $request, $id)

    {

    }

    /**

     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function destroy($id)
    {

    $giveaway = Giveaway::find($id);
    if ($giveaway) {
    $address = Address::where('giveaway_id', $id)->first();
    $internationShipping = InternationShippingDetail::where('giveaway_id', $id)->first();

    if ($address) {
        $address->delete();
    }
    if ($internationShipping) {
        $internationShipping->delete();
    }
    if($giveaway)
    {
        $delete ='Giveaway Product Delete Successfully';
    }
    $giveaway->delete();

    return redirect('dashboard/giveaway')->with(['delete'=>$delete]);


    }
        return redirect('dashboard/giveaway')->with(['error' => 'Giveaway not found.']);

    }



}



