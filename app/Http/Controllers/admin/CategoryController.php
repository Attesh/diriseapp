<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Image;
use App\Models\Role;
use App\Models\User;
use Auth;
use Intervention\Image\Exception\NotReadableException;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\VenderCategory;

class CategoryController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */



    public function index (Request $request)
    {



        $d['title'] = "CATEGORY";

        $d['buton_name'] = "ADD NEW";

        $pagination=10;

        if(isset($_GET['paginate'])){

            $pagination=$_GET['paginate'];

        }

        $q=Category::select('*')->orderBy('id','DESC');

        if($request->search){

            $q->where('title', 'like', "%$request->search%");  

        }



        $category =$q->paginate($pagination)->withQueryString();

        

        foreach($category as $key => $val){

            $categoryParent = Category::where('parent_id','!=',0)->where('id',$val->id)->first();

            if(!empty($categoryParent)){

                $Parent = Category::where('id','=',$categoryParent->parent_id)->first();

                $category[$key]['parent_name'] = !empty($Parent->title) ? $Parent->title : '';

            }

        }

        $d['category'] = $category;

        return view('admin/category/index',$d);

    }



    // public function pagination(Request $request)



    // {

    //     $pagevalue=$request->option;

    //      $category=Category::all();



    //     foreach($category as $key => $val){



    //         $categoryParent = Category::where('parent_id','!=',0)->where('id',$val->id)->first();



    //         if(!empty($categoryParent)){



    //             $Parent = Category::where('id','=',$categoryParent->parent_id)->first();







    //             $category[$key]['parent_name'] = !empty($Parent->title) ? $Parent->title : '';



    //         }



    //     }





    //     $d['category'] = $category;

    //     $paginationvalue =  Category::paginate($pagevalue)->withQueryString();



    //      $html = '';

    //   foreach ($paginationvalue as $key => $item) {

    //       $list = Category::where('id', $item)->first(); 

    //       $html.='

    //                 <tr>

    //                 <td>'.$item->id .'  </td>

    //                 <td>'.$item->title .'  </td>

    //                 <td>'.$item->parent_name . '  </td>

    //                 <td>

    //                 <a class="btn btn-sm btn-secondary" href="'.route("dashboard.category.edit", $item->id).'"><i class="fa fa-edit"></i> </a>

    //                 <form action="'.route("dashboard.category.destroy", $item->id).'" method="POST"onsubmit="return confirm("Are you sure");" style="display: inline-block;">

    //                     <input type="hidden" name="_method" value="DELETE">

    //                     <input type="hidden" name="_token" value="'.csrf_token().'">

    //                     <button type="submit" class="btn btn-sm btn-danger" value="'.trans("global.delete").'"><i class="fa fa-trash"></i></button>

    //                 </form>

    //                 </td>

    //                 </tr>';

            

       

       

    //   }

      

    //   $html .= '';

    //    return response()->json(['paginationvalue'=>$paginationvalue, 'html' => $html], 201);



    // }





    /**



     * Show the form for creating a new resource.



     *



     * @return \Illuminate\Http\Response



     */



    public function create()



    {

        $d['title'] = "CATEGORY";



        $d['cat'] = Category::all();

        $d['vendor_cat'] = VenderCategory::all();

       // $d['vendor'] = Role::where('title', 'Vendor')->first()->users();

        $d['vendor'] = User::join('role_user', 'role_user.user_id', '=', 'users.id')->where('role_user.role_id','=',3)->get();



        return view('admin/category/add',$d);



    }







    /**



     * Store a newly created resource in storage.



     *



     * @param  \Illuminate\Http\Request  $request



     * @return \Illuminate\Http\Response



     */



    public function store(Request $request)



    {



      //dd(Auth::user()->id);



        if($request->level == 1) {



            $level = 2;



        } else if($request->level == 2) {



            $level = 3;



        } else if($request->level == 3) {



            $level = 4;



        }



        $disc =$request->discription;

          



       $category = Category::updateOrCreate(



            [



                'id' => $request->id



            ],

           

            [



            // 'user_id'   => Auth::user()->id,



            'title'         => $request->input('title'),



            'commision'         => $request->input('commision'),



            'discription'   => $disc,



            'parent_id'     => $request->input('parent_cat',0),

            'vendor_category' => $request->input('vendor_cat',0),


            'level'         => !empty($level) ? $level : 0,



            'status'        => $request->input('status'),

            'arab_title'        => $request->input('arab_title'),

            'arab_description'        => $request->input('arab_description'),

            'vendor_id'        => !empty($request->input('vendor_id')) ? $request->input('vendor_id') : Auth::user()->id

        ]);

        if($request->hasfile('category_image'))

          {

            $file = $request->file('category_image');

          

            $input['imagename'] = time().'.'.$file->getClientOriginalExtension();

         

            $destinationPath = 'category';

            $img = Image::make($file->getRealPath());

            $img->resize(400, 340, function ($constraint) {

                $constraint->aspectRatio();

            })->save($destinationPath.'/'.$input['imagename']);

            Category::where('id',$category->id)->update([



                'category_image' => $input['imagename']



            ]);



          }

           if($request->hasfile('category_image_banner'))

          {

            $file = $request->file('category_image_banner');

          

            $input['imagename'] = time().'.'.$file->getClientOriginalExtension();

         

            $destinationPath ='category';

            $img = Image::make($file->getRealPath());

            $img->resize(400, 340, function ($constraint) {

                $constraint->aspectRatio();

            })->save($destinationPath.'/'.$input['imagename']);

            Category::where('id',$category->id)->update([



                'category_image_banner' => $input['imagename']



            ]);



          }



       
          if($request->id)
          {
              $sussus = 'Category Updated Successfully';
          }
          else
          {
               $sussus='Category Added Successfully';
          }


        // $category->update();
      
    return redirect('/dashboard/category')->with(['sussus'=>$sussus]);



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



        $d['category']=Category::findorfail($id);



        $d['title'] = "CATEGORY";



        $d['cat'] = Category::all();

         $d['vendor'] = User::join('role_user', 'role_user.user_id', '=', 'users.id')->where('role_user.role_id','=',3)->get();

         $d['vendor_cat'] = VenderCategory::all();

        return view('admin/category/add',$d);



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



       $category =Category::where('id',$id)->first();



        if ($category != null) {



           $category->delete();

          
           if($category)
           {
               $delete ='User Delete Successfully';
           }
           return redirect('dashboard/category')->with(['delete'=>$delete]);
           
           // return redirect('dashboard/category')->with('success', 'Student deleted successfully');



        }



    }



}



