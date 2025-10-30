<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Image;
use App\Models\Role;
use App\Models\User;
use Auth;
use Intervention\Image\Exception\NotReadableException;
use Illuminate\Http\Request;
use App\Models\DepartmentOfDirise;
use App\Models\VenderCategory;

class DepartmentOfDiriseController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index (Request $request)
    {
        $d['title'] = "Department Of Dirise";
        $d['buton_name'] = "ADD NEW";
        $pagination=10;
        if(isset($_GET['paginate'])){
           $pagination=$_GET['paginate'];
        }

        $q=DepartmentOfDirise::select('*')->orderBy('id','DESC');
        if($request->search){
            $q->where('title', 'like', "%$request->search%");  
        }

        $category =$q->paginate($pagination)->withQueryString();
        $d['category'] = $category;
        return view('admin/department-of-dirise/index',$d);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $d['title'] = "Department Of Dirise";
        return view('admin/department-of-dirise/add',$d);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $disc =$request->discription;
        $category = DepartmentOfDirise::updateOrCreate(
            [
                'id' => $request->id
            ],
            [
            'title'         => $request->input('title'),
            'discription'   => $disc,
        ]);

        if($request->hasfile('image'))
        {
            $file = $request->file('image');
            $input['imagename'] = time().'.'.$file->getClientOriginalExtension();
            $destinationPath = 'careers';
            $img = Image::make($file->getRealPath());
            $img->resize(400, 340, function ($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPath.'/'.$input['imagename']);

            DepartmentOfDirise::where('id',$request->id)->update([
                'image' => $input['imagename']
            ]);
        }

        if($request->id)
        {
            $sussus = 'Department of Dirise Updated Successfully';
        }
        else
        {
            $sussus='Department of Dirise Added Successfully';
        }
      
        return redirect('/dashboard/department-of-dirise')->with(['sussus'=>$sussus]);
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
        $d['category']=DepartmentOfDirise::findorfail($id);
        $d['title'] = "Department Of Dirise";
        return view('admin/department-of-dirise/add',$d);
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
        $category =DepartmentOfDirise::where('id',$id)->first();
        if ($category != null) {
           $category->delete();
           if($category)
           {
               $delete ='Department of Dirise Delete Successfully';
           }
           return redirect('dashboard/department-of-dirise')->with(['delete'=>$delete]);
        }
    }
}



