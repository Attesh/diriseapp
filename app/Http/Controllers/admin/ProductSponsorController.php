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
use App\Models\ProductSponsor;
use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Category;
use App\Models\User;
use App\Models\Author;
use App\Models\Role;
use Illuminate\Support\Facades\File;
use Gate;
use Auth;
use DB;




class ProductSponsorController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('product_sponsor_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "Product-Sponsor";
        $buton_name = "Add New";
        $pagination=10;
        if(isset($_GET['paginate'])){
        $pagination=$_GET['paginate'];
       }
       $q = ProductSponsor::select('*')->orderBy('id','DESC')->where('vendor_id',Auth::user()->id); 
        if($request->search){
            $q->where('sponsor_name', 'like', "%$request->search%")
                ->orWhere('sponsor_type', 'like', "%$request->search%");
        }
        $users=$q->paginate($pagination)->withQueryString();
        // $vendor_type=VenderCategory::pluck('name')->first();
        return view('admin.product-sponsor.index', compact('users','buton_name'));       
    }

    public function create()
    {
        $vendor_type['product_sponsor']=ProductSponsor::all();
        // $vendor_type['vendor_type']=VenderCategory::where('status','active')->get();
        return view('admin.product-sponsor.add',$vendor_type);

    }

    public function store(Request $request)
    {
        $user = Auth::user();
       
        $rules = [
            'sponsor_name' => 'required',
            'sponsor_type' => 'required',
        ];
    
        if (!$request->id) {
            $rules['sponsor_logo'] = 'required|image|mimes:png,jpg,jpeg';
        } else {
            $rules['sponsor_logo'] = 'image|mimes:png,jpg,jpeg';
        }
        
        $request->validate($rules);    
       
        $data = [
            'vendor_id' => $user->id,
            'sponsor_name'   => $request->sponsor_name,
            'sponsor_type' => $request->sponsor_type,
        ];
        if ($request->hasFile('sponsor_logo')) {
            $file = $request->file('sponsor_logo');
            $filename = $file->getClientOriginalName();
            $name = $file->move('product-sponsor',$filename);
            $data['sponsor_logo'] = $name;
        }
        $productSponsor = ProductSponsor::updateOrCreate(
            ['id'=>$request->id],$data);

        $sussus = $request->id ? 'Product Sponsor Updated Successfully' : 'Product Sponsor Added Successfully';

        return redirect()->route('dashboard.product-sponsor.index')->with(['sussus'=>$sussus]);
    }

    public function edit($id)
    {
        abort_if(Gate::denies('product_sponsor_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $name = "Product Sponsor Edit";
        $returnpolicy['product_sponsor']=ProductSponsor::all();
        // $d['vendor_category_id'] = VenderType::all();      
        $user = ProductSponsor::findOrFail($id); 
        return view('admin.product-sponsor.add',$returnpolicy,compact('name','user'));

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
        
        abort_if(Gate::denies('product_sponsor_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $user = ProductSponsor::findOrFail($id);
        $user->delete();
        if($user)
        {
            $delete ='Product Sponsor Delete Successfully';
        }
        return redirect()->route('dashboard.product-sponsor.index')->with(['delete'=>$delete]);

    }

    public function massDestroy(MassDestroyRoleRequest $request)
    {
        // Role::whereIn('id', request('ids'))->delete();

        // return response(null, Response::HTTP_NO_CONTENT);

    }
}
