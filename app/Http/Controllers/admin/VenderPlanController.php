<?php

namespace App\Http\Controllers\Admin;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Controllers\Controller;
use App\Models\BlogsCategory;
use App\Models\VenderCategory;
use App\Models\VenderPlan;
use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Category;
use App\Models\User;
use App\Models\Author;
use App\Models\Role;
use Gate;
use Auth;
use DB;




class VenderPlanController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('user_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "Vendor Plan";
        $buton_name = "Add New";
        $pagination=10;
        if(isset($_GET['paginate'])){
            $pagination=$_GET['paginate'];
        }
        $q = VenderPlan::select('*')->orderBy('id','DESC'); 
        if($request->search){
            $q->where('id', 'like', "%$request->search%");
            $q->Orwhere('title', 'like', "%$request->search%");
            $q->Orwhere('business_type', 'like', "%$request->search%");
            $q->Orwhere('currency', 'like', "%$request->search%");
        }
        $users=$q->paginate($pagination)->withQueryString();
        // $vendor_type=VenderCategory::pluck('name')->first();
        // // return $vendor_type;
        return view('admin.vender-plan.index', compact('users','buton_name'));       
    }

    public function create()
    {
        $vendor_type['vendor_plan']=VenderPlan::all();
        // $vendor_type['vendor_type']=VenderCategory::where('status','active')->get();
        return view('admin.vender-plan.create',$vendor_type);

    }

    public function store(Request $request)
    {
        // dd($request->all());
        $vendorcategory = VenderPlan::updateOrCreate(
            ['id'=>$request->id],[
                'title'    => $request->title,
                'business_type' => $request->business_type,
                'amount'   => $request->amount,
                'validity' => $request->validity,
        ]);
        $vendorcategory->save();
       
        if($request->id)
        {
            $sussus = 'Vendor Plan Updated Successfully';
        }
        else
        {
             $sussus='Vendor Plan Added Successfully';
        }
         return redirect()->route('dashboard.vender-plan.index')->with(['sussus'=>$sussus]);
    }

    public function edit($id)
    {
 
        abort_if(Gate::denies('user_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "Author Edit";
        $vendor_type['venderplan']=VenderPlan::all();
        // $d['vendor_category_id'] = VenderType::all();      
        $user = VenderPlan::findOrFail($id); 
        return view('admin.vender-plan.create',$vendor_type,compact('title','user'));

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

        // return view('admin.vender-plan.show', compact('role'));
    }

    public function destroy($id)
    {
        
        abort_if(Gate::denies('user_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $user = VenderPlan::findOrFail($id);
        $user->delete();
        if($user)
        {
            $delete ='Vendor Type Delete Successfully';
        }
        return redirect()->route('dashboard.vender-plan.index')->with(['delete'=>$delete]);

    }

    public function massDestroy(MassDestroyRoleRequest $request)
    {
        // Role::whereIn('id', request('ids'))->delete();

        // return response(null, Response::HTTP_NO_CONTENT);

    }
}
