<?php

namespace App\Http\Controllers\Admin;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Controllers\Controller;
use App\Models\BlogsCategory;
use App\Models\VenderCategory;
use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Category;
use App\Models\User;
use App\Models\Author;
use App\Models\Role;
use Gate;
use Auth;
use DB;




class VenderCategoryController extends Controller
{
    public function index(Request $request)
    {
         abort_if(Gate::denies('user_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
         $title = "Vendor Category";
         $buton_name = "Add New";
         $pagination=10;
         if(isset($_GET['paginate'])){
            $pagination=$_GET['paginate'];
       }
       $q = VenderCategory::select('*')->orderBy('id','DESC'); 

        $category = VenderCategory::select('*')->orderBy('id','DESC'); 
        if($request->search){
            $q->where('id', 'like', "%$request->search%");
            $q->Orwhere('name', 'like', "%$request->search%");
            $q->Orwhere('email', 'like', "%$request->search%");
        }
        $users=$q->paginate($pagination)->withQueryString();
         return view('admin.vender-category.index', compact('users','buton_name','category'));


        //return view('admin.vendercategory.index');
       
    }

    public function create()
    {

        //  abort_if(Gate::denies('role_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        //  $roles = Role::all()->pluck('title', 'id');
        //  $title = ' Roles';
        //  return view('admin.vendercategory.create',$d, compact('title','roles'));
        
        return view('admin.vender-category.create');

    }

    public function store(Request $request)
    {
        
        // $request->validate(
        //     [
        //         'email' => 'required | email | unique:users,email,'.$request->id,
        //         'phone' => 'required | digits:10 | integer | unique:users,phone,'.$request->id,
               
        //     ]);
      
        $vendorcategory = VenderCategory::updateOrCreate(
            ['id'=>$request->id],[
                'name'    => $request->name,
                'status'        => $request->input('status'),
                'description'   => $request->description ?? '',
                'profile_image'  => $request->profile_image,
                'banner_profile'  => $request->banner_profile,
        ]);
        if($request->profile_image){
            $file = $request->profile_image;
            $destinationPath = 'vendor/image';
            $name1 = time().'-'.$file->getClientOriginalName();
            $file->move($destinationPath, $name1);
            $vendorcategory->profile_image=$name1;
            $vendorcategory->save();
        }
        if($request->banner_profile){
            $file = $request->banner_profile;
            $destinationPath = 'vendor/image';
            $name = time().'-'.$file->getClientOriginalName();
            $file->move($destinationPath, $name);
            $vendorcategory->banner_profile = $name ?? '';
            $vendorcategory->save();
        }

        //dd($vendorcategory);
        if($request->id)
        {
            $sussus = 'Vendor Category Updated Successfully';
        }
        else
        {
             $sussus='Vendor Category Added Successfully';
        }
         return redirect()->route('dashboard.vender-category.index')->with(['sussus'=>$sussus]);




    }

    public function edit($id)
    {
 
         abort_if(Gate::denies('user_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
         $title = "Author Edit";
           //  $roles = Role::all()->pluck('title', 'id'); 
           
           $d['cat'] = VenderCategory::all();      
            $user = VenderCategory::findOrFail($id); 
           //  $user->load('roles');
        return view('admin.vender-category.create',$d,compact('title','user'));

    }

    public function update(UpdateRoleRequest $request, Role $role)
    {
        
        // $user->update($request->all());
        // $user->roles()->sync($request->input('roles', []));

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
        $user = VenderCategory::findOrFail($id);
        $user->delete();
        if($user)
        {
            $delete ='Vendor Category Delete Successfully';
        }
        return redirect()->route('dashboard.vender-category.index')->with(['delete'=>$delete]);

    }

    public function massDestroy(MassDestroyRoleRequest $request)
    {
        // Role::whereIn('id', request('ids'))->delete();

        // return response(null, Response::HTTP_NO_CONTENT);

    }
}
