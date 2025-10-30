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
use App\Models\UserCategory;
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
       $q = VenderCategory::select('*')->where('parent_id' ,0)->orderBy('id','DESC'); 

        $category = VenderCategory::select('*')->where('parent_id' , 0)->orderBy('id','DESC'); 
        if($request->search){
            $q->where('id', 'like', "%$request->search%");
            $q->Orwhere('name', 'like', "%$request->search%");
            $q->Orwhere('arab_name', 'like', "%$request->search%");
            $q->Orwhere('status', 'like', "%$request->search%");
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
        $d['cat'] = VenderCategory::all();
        $d['VendorCategory'] = [];
        // $d['vendor'] = 
        return view('admin.vender-category.create',$d);

    }

    public function store(Request $request)
    {
        $vendorcategory = VenderCategory::updateOrCreate(
            ['id'=>$request->id],[
                'name'    => $request->name,
                'arab_name'    => $request->arab_name,
                'status'        => $request->input('status'),
                'parent_id'     => $request->input('parent_cat'),
                'description'   => $request->description ?? '',
                'position'      => $request->position ?? '',
                // 'profile_image'  => $request->profile_image,
                // 'banner_profile'  => $request->banner_profile,
                'of_the_month'  => $request->input('of_the_month') ?? NULL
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
        $vendor = UserCategory::where('user_vendor_category_id', $id)->get();
        $d['VendorCategory'] = [];
        
        foreach ($vendor as $value) {
            $user = User::find($value->user_id);

            // Check if user exists before adding to the array
            if ($user) {
                $d['VendorCategory'][] = $user;
            }
        }

        $user = VenderCategory::findOrFail($id); 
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
