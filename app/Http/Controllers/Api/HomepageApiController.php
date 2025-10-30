<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\VenderCategoryCollection;
use Illuminate\Http\Request;
use App\Models\Homepage;
use App\Models\Setting;
use App\Models\Country;
use App\Models\VenderCategory;
use stdClass;

class HomepageApiController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        $homepage = Homepage::first();
        
        $data = json_decode($homepage->content);
        
        if (!empty($data)) {
            
            foreach ($data->slider as $key => $val) {
                // if(!empty($val->image)){
                    $val->image = !empty($val->image) ? url('img/slider/' . $val->image) : '';
                    $val->dark_image = !empty($val->dark_image) ? url('img/slider/' . $val->dark_image) : '';
                    $val->banner_mobile = !empty($val->banner_mobile) ? url('img/slider/' . $val->banner_mobile) : '';
                    $val->dark_banner_mobile = !empty($val->dark_banner_mobile) ? url('img/slider/' . $val->dark_banner_mobile) : '';
                // }else{
                //     $val->image = '';
                // }
                
                $category = VenderCategory::where('id',$val->id)->first();
                $val->name = $category->name ?? '';
                $val->arab_name = $category->arab_name ?? '';
                $val->status = $category->status ?? '';
                $val->description = $category->description ?? '';
                $val->profile_image = !empty($category->profile_image) ? url('vendor/image/'.$category->profile_image) : '';
                // $val->banner_profile = url('vendor/image/'.$category->banner_profile);
            }
            $data->banner_img = url('img/slider/' . $data->banner_img);
            $data->dark_banner_img = url('img/slider/' . $data->dark_banner_img);
            $data->categorybanner_img = url('img/slider/' . $data->categorybanner_img);
            $data->dark_categorybanner_img = url('img/slider/' . $data->dark_categorybanner_img);
            $vendorCategory = VenderCategory::all();
            $data->star_vendors = new VenderCategoryCollection($vendorCategory);
            return response()->json(['status' => true, 'message' => "Home Page", 'home' => $data], 200);
        } else {

            return response()->json(['status' => false, 'message' => "Home Page", 'home' => []], 200);
        }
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


    public function countryList(Type $var = null)
    {
        # code...
        $languages = Country::whereIn('id', [83, 230, 231, 160])->get();

        return response()->json(['status' => true, 'message' => "languages list", 'home' => $languages], 200);
    }
}
