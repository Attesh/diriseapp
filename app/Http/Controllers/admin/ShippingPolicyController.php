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
use App\Models\ShippingPolicy;
use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Category;
use App\Models\User;
use App\Models\Author;
use App\Models\Role;
use Gate;
use Auth;
use DB;




class ShippingPolicyController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('shipping_policy_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "Shipping Policy";
        $buton_name = "Add New";
        $pagination=10;
        if(isset($_GET['paginate'])){
        $pagination=$_GET['paginate'];
       }
       $q = ShippingPolicy::select('*')->orderBy('id','DESC')->where('vendor_id',Auth::user()->id); 
        if($request->search){
            $q->where('id', 'like', "%$request->search%");
            $q->Orwhere('days', 'like', "%$request->search%");
            // $q->Orwhere('vendor_category_id', 'like', "%$request->search%");
        }
        $users=$q->paginate($pagination)->withQueryString();
        // $vendor_type=VenderCategory::pluck('name')->first();
        return view('admin.shipping-policy.index', compact('users','buton_name'));       
    }

    public function create()
    {
        $vendor_type['shipping_policy']=ShippingPolicy::all();
        // $vendor_type['vendor_type']=VenderCategory::where('status','active')->get();
        return view('admin.shipping-policy.create',$vendor_type);

    }

    public function store(Request $request)
    {
        // dd($request->all());
        $user = Auth::user();
        $shippingPolicy = ShippingPolicy::updateOrCreate(
            ['id'=>$request->id],[
                'vendor_id' => $user->id,
                'title'   => $request->title,
                'days'    => $request->days,
                'description' => $request->description,
                'shipping_charges' => $request->shipping_charges,
                'price_limit' => $request->price_limit,
                'is_default'  => $request->is_default ?? 0 ,
                'shipping_zone'  => $request->shipping_zone,
            ]);

        $shippingPolicy->save();

        $defaultShippingPolicy = ShippingPolicy::where('vendor_id',$user->id)->where('id', '!=', $shippingPolicy->id)->update([
            'is_default' => 0
        ]);
       
        if($request->id)
        {
            $sussus = 'Shipping Policy Updated Successfully';
        }
        else
        {
             $sussus='Shipping Policy Added Successfully';
        }
         return redirect()->route('dashboard.shipping-policy.index')->with(['sussus'=>$sussus]);
    }

    public function edit($id)
    {
 
        abort_if(Gate::denies('shipping_policy_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "Shipping Policy Edit";
        $returnpolicy['shipping_policy']=ShippingPolicy::all();
        // $d['vendor_category_id'] = VenderType::all();      
        $user = ShippingPolicy::findOrFail($id); 
        return view('admin.shipping-policy.create',$returnpolicy,compact('title','user'));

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
        $user = ShippingPolicy::findOrFail($id);
        $user->delete();
        if($user)
        {
            $delete ='Shipping Policy Delete Successfully';
        }
        return redirect()->route('dashboard.shipping-policy.index')->with(['delete'=>$delete]);

    }

    public function massDestroy(MassDestroyRoleRequest $request)
    {
        // Role::whereIn('id', request('ids'))->delete();

        // return response(null, Response::HTTP_NO_CONTENT);

    }
}
