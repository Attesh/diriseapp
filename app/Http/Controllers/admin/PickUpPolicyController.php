<?php

namespace App\Http\Controllers\Admin;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Controllers\Controller;
use App\Models\BlogsCategory;
use App\Models\VenderCategory;
use App\Models\VenderType;
use App\Models\PickupPolicy;
use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Category;
use App\Models\User;
use App\Models\Author;
use App\Models\Role;
use Gate;
use Auth;
use DB;




class PickUpPolicyController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('pickUp_policy_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "PickUp Policy";
        $buton_name = "Add New";
        $pagination=10;
        if(isset($_GET['paginate'])){
        $pagination=$_GET['paginate'];
       }
       $q = PickupPolicy::select('*')->orderBy('id','DESC')->where('vendor_id',Auth::user()->id); 
        if($request->search){
            $q->where('id', 'like', "%$request->search%");
            $q->Orwhere('title', 'like', "%$request->search%");
            // $q->Orwhere('vendor_category_id', 'like', "%$request->search%");
        }
        $users=$q->paginate($pagination)->withQueryString();
        return view('admin.pickup-policy.index', compact('users','buton_name'));       
    }

    public function create()
    {
        $vendor_type['pickup_policy']=PickupPolicy::all();
        // $vendor_type['vendor_type']=VenderCategory::where('status','active')->get();
        return view('admin.pickup-policy.create',$vendor_type);

    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $pickupPolicy = PickupPolicy::updateOrCreate(
            ['id'=>$request->id],[
                'vendor_id' => $user->id,
                'title'   => $request->title,
                'description'    => $request->description,
                'pick_option' => $request->pick_option,
                'vendor_will_pay' => $request->vendor_will_pay,
                'handling_days' => $request->handling_days,
                'is_default'    => $request->is_default ?? 0
            ]);
        // dd($PickupPolicy);
        $pickupPolicy->save();

        $defaultPickUpPolicy = PickupPolicy::where('vendor_id',$user->id)->where('id', '!=', $pickupPolicy->id)->update([
            'is_default' => 0
        ]);
       
        if($request->id)
        {
            $sussus = 'PickUp Policy Updated Successfully';
        }
        else
        {
             $sussus='PickUp Policy Added Successfully';
        }
         return redirect()->route('dashboard.pickup-policy.index')->with(['sussus'=>$sussus]);
    }

    public function edit($id)
    {
 
        abort_if(Gate::denies('pickUp_policy_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "PickUp Policy Edit";
        $d['shipping_policy']=PickupPolicy::all();
        // $d['vendor_category_id'] = VenderType::all();      
        $user = PickupPolicy::findOrFail($id); 
        return view('admin.pickup-policy.create',$d,compact('title','user'));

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
        
        // abort_if(Gate::denies('user_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $user = PickupPolicy::findOrFail($id);
        $user->delete();
        if($user)
        {
            $delete ='PickUp Policy Delete Successfully';
        }
        return redirect()->route('dashboard.pickup-policy.index')->with(['delete'=>$delete]);

    }

    public function massDestroy(MassDestroyRoleRequest $request)
    {
        // Role::whereIn('id', request('ids'))->delete();

        // return response(null, Response::HTTP_NO_CONTENT);

    }
}
