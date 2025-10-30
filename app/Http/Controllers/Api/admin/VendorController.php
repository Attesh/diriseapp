<?php

namespace App\Http\Controllers\Admin;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Controllers\Controller;
use App\Models\BlogsCategory;
use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Category;
use App\Models\VenderCategory;
use App\Models\User;
use App\Models\Author;
use App\Models\Role;
use Gate;
use Auth;
use DB;




class VendorController extends Controller
{
    public function index(Request $request)
    {   
        abort_if(Gate::denies('user_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "Author";
        $buton_name = "Add New";
        $pagination=10;
        if(isset($_GET['paginate'])){
            $pagination=$_GET['paginate'];
        }
        //  $q = User::select('*')->orderBy('id','DESC')->whereHas('roles', function($q)
        //  {
        //      $q->where('id','=', 13);
         
        //  }); 
        $q = User::select('*')->orderBy('id','DESC'); 

        $category = Category::select('*')->orderBy('id','DESC'); 
        //dd($category);
            if($request->search){
                $q->where('id', 'like', "%$request->search%");
                $q->Orwhere('name', 'like', "%$request->search%");
                $q->Orwhere('email', 'like', "%$request->search%");

            }
            $users=$q->paginate($pagination)->withQueryString();
            
       
            return view('admin.vendor.index', compact('users','buton_name','category'));
       
    }

    public function create()
    {
         abort_if(Gate::denies('role_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

         $roles = Role::all()->pluck('title', 'id');
         //$d['cat'] = Category::all();
         $vendorcategory = VenderCategory ::all();
 
         $title = ' Roles';

        return view('admin.vendor.create', compact('title','roles','vendorcategory'));
        


    }

    public function store(Request $request)
    {

        // dd($request->all());
        $request->validate(
            [
                'email' => 'required | email | unique:users,email,'.$request->id,
                'phone' => 'required | digits:10 | integer | unique:users,phone,'.$request->id,
               
            ]);
      
        $author = User::updateOrCreate(
            ['id'=>$request->id],[
                
                'name'    => $request->name,
            'email'    => $request->email,
            'phone'   => $request->phone,
            // 'vendorcategory'   => $request->vendorcategory ?? '',
            'cat_id'   => $request->category ?? '',
            'description'  => $request->description,
            'category_image'  => $request->category_image,
            // 'profile_image'  => $request->profile_image,

            
           
        ]);
        // $author->category()->sync($request->input('category'));
        $author->VenderCategory()->sync($request->input('VenderCategory'));
       

       //dd($author);
        if($request->profile_image){
            $file = $request->profile_image;
            $destinationPath = 'user-profile';
            $name1 = time().'-'.$file->getClientOriginalName();
            $file->move($destinationPath, $name1);
            $author->profile_image = $name1 ?? '';
            $author->save();
        }
        if($request->banner_profile){
            $file = $request->banner_profile;
            $destinationPath = 'user-profile';
            $name = time().'-'.$file->getClientOriginalName();
            $file->move($destinationPath, $name);
            $author->banner_profile = $name ?? '';
            $author->save();
        }
         // dd($author);
          $author->roles()->sync($request->input('Author',(3)));

        if($request->id)
        {
            $sussus = 'Vendor Updated Successfully';
        }
        else
        {
             $sussus='Vendor Added Successfully';
        }
         return redirect()->route('dashboard.vendor.index')->with(['sussus'=>$sussus]);




    }

    public function edit($id)
    {
 
        abort_if(Gate::denies('user_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
         $title = "Author Edit";
         $roles = Role::all()->pluck('title', 'id'); 
         //$d['vendorcategory '] = Category::all();   
         $vendorcategory  = VenderCategory  ::all();
         $user = User::findOrFail($id); 
         $user->load('roles');
         $cid = [];
         foreach($user->VenderCategory as $catId){
            $cid[]  = $catId->id;
         }
         return view('admin.vendor.create',compact('roles', 'user', 'title','vendorcategory','cid'));

    }

    public function update(UpdateRoleRequest $request, Role $role)
    {
        
        $user->update($request->all());
        $user->roles()->sync($request->input('roles', []));

    }

    public function show(Role $role)
    {
        // abort_if(Gate::denies('role_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        // $role->load('permissions');

        // return view('admin.roles.show', compact('role'));
    }

    public function destroy($id)
    {
        
        abort_if(Gate::denies('user_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $user = User::findOrFail($id);
        $user_role = DB::table('role_user')->where('user_id',$id)->delete();
        $user->delete();
        if($user)
        {
            $delete ='Vendor Delete Successfully';
        }
        return redirect()->route('dashboard.vendor.index')->with(['delete'=>$delete]);

    }

    public function massDestroy(MassDestroyRoleRequest $request)
    {
        // Role::whereIn('id', request('ids'))->delete();

        // return response(null, Response::HTTP_NO_CONTENT);

    }
}
