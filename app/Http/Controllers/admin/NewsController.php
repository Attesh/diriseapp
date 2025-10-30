<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use Auth;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $d['title'] = "News & Blogs";
        $d['buton_name'] = "ADD NEW";
        $d['all_msg'] = News::select('*')->orderBy('id','DESC')->get();
         $pagination=10;
        if(isset($_GET['paginate'])){
            $pagination=$_GET['paginate'];
        }if (Auth::user()->roles->first()->title == 'Admin') {
            $q=News::select('*')->orderBy('id','DESC');
         } 
         elseif (Auth::user()->roles->first()->title == 'Vendor') {
            $q=News::select('*')->orderBy('id','DESC')->where('user_id',Auth::user()->id);
         }else{
            $q = [];
         }
        
            if($request->search){
                $q->where('id', 'like', "%$request->search%")->orWhere('subject', 'like', "%$request->search%");  
            }
             $d['all_msg']=$q->paginate($pagination)->withQueryString();
        
        return view('admin/news/index',$d);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $d['title'] = "Create News";
        $d['buton_name'] = "ADD NEW";
        return view('admin/news/add',$d);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         $category = News::updateOrCreate(
            ['id' => $request->id
        ],
            [
            'user_id'   => Auth::user()->id,
            'title'     => $request->input('title'),
            'discription'     => $request->input('discription'),     
        ]);
       
        if($request->id)
        {
            $sussus = 'News Updated Successfully';
        }
        else
        {
             $sussus='News Added Successfully';
        }
        //return redirect('/dashboard/support-category')->with(['sussus'=>$sussus]);
        return redirect('/dashboard/news')->with(['sussus'=>$sussus]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $d['title'] = "View News";
        $d['news'] = News::where('id',$id)->first();
        // $d['buton_name'] = "ADD NEW";
        return view('admin/news/show',$d);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $d['title'] = "Edit News";
        $d['news'] = News::findorfail($id);
        return view('admin/news/add',$d);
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

        $MAIL = News::findOrFail($id);
        $MAIL->delete();
        if($MAIL)
        {
            $delete ='News Delete Successfully';
        }
        return redirect('/dashboard/news')->with(['delete'=>$delete]);
        //return back();
    }
}
