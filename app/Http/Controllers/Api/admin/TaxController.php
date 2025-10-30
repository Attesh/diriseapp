<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tax;
use Auth;

class TaxController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $d['title'] = "TAX";
        $d['buton_name'] = "ADD NEW";
        $d['tax']=Tax::all();
         $pagination=10;
        if(isset($_GET['paginate'])){
            $pagination=$_GET['paginate'];
        }
         $q=Tax::select('*')->orderBy('id','DESC');
            if($request->search){
                $q->where('title', 'like', "%$request->search%");  
            }
             $d['tax']=$q->paginate($pagination)->withQueryString();
        
        return view('admin/tax/index',$d);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $d['title'] = "Tax Create";
        return view('admin/tax/add',$d);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if(Auth::user()->roles->first()->title == 'Admin'){

             $page = Tax::updateOrCreate(
            [
                'id' => $request->id
            ],
            [
            // 'user_id'   => Auth::user()->id,
            'title'     => $request->input('title'),
            'tax_amount'     => $request->input('amount'),
            'vendor_id'     => 0,
            
            ]);

        }
        else{

             $page = Tax::updateOrCreate(
                    [
                        'id' => $request->id
                    ],
                    [
                    // 'user_id'   => Auth::user()->id,
                    'title'     => $request->input('title'),
                    'tax_amount'     => $request->input('amount'),
                    'vendor_id'     => Auth::user()->id,
                    
                    ]);

        }
       
       
        
   //$page->update();
   if($request->id)
        {
            $sussus = 'Tax Updated Successfully';
        }
        else
        {
             $sussus='Tax Added Successfully';
        }
        //return redirect('/dashboard/support-category')->with(['sussus'=>$sussus]);
    return redirect('/dashboard/tax')->with(['sussus'=>$sussus]);
    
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
        
        $d['title'] = "PAGE";
        $d['tax']=Tax::findorfail($id);
        return view('admin/tax/add',$d);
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
        $tax = Tax::findOrFail($id);
        $tax->delete();
        if($tax)
       {
           $delete ='Tax Delete Successfully';
       }
       return redirect('/dashboard/tax')->with(['delete'=>$delete]);
        //return back();
    }
}
