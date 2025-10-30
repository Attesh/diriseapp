<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reviews;
use App\Models\Feedback;
use Auth;

class ReviewController extends Controller
{

    public function index(Request $request)
    {

        $d['title'] = "Reviews";
        $d['review']=Feedback::all();
        $pagination=10;
        if(isset($_GET['paginate'])){
            $pagination=$_GET['paginate'];
        }
        $q=Feedback::select('feedback.*','users.first_name','users.email')->join('users','users.id','feedback.user_id')->orderBy('id','DESC');
        $user = Auth::guard('api')->user();
        if(Auth::user()->roles->first()->title == 'Admin'){
            $q=Feedback::select('feedback.*','users.first_name','users.email')->leftjoin('users','users.id','feedback.user_id')->orderBy('feedback.id','DESC');
        }
        elseif(Auth::user()->roles->first()->title == 'Vendor'){
            // $q=Reviews::select('*')->where('vendor_id',Auth::user()->id);
            $prod_id = Feedback::leftjoin('products','products.id','=','feedback.product_id')->where('products.vendor_id','=',Auth::user()->id)->get();
        }
        if($request->search){
            $q->Where('users.first_name', 'like', "%$request->search%");  
            $q->orWhere('users.email', 'like', "%$request->search%");  
        }

        $d['review']=$q->paginate($pagination)->withQueryString();
        // dd($d['review']);
        return view('admin.reviews.index',$d);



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



        $review = Feedback::findOrFail($id);



        $review->delete();



        if(Auth::user()->roles->first()->title == 'Vendor'){



        $type='Review';



       \Helper::addToLog('Review Deleted', $type);



       }



        return back();



    }



}



