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
use App\Models\VendorPromotion;
use App\Models\UserCategory;
use Gate;
use Auth;
use DB;




class VenderPromotionController extends Controller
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
       $q = VenderCategory::select('*')->orderBy('id','DESC')->where('parent_id',0); 

        $category = VenderCategory::select('*')->orderBy('id','DESC'); 
        if($request->search){
            $q->where('id', 'like', "%$request->search%");
            $q->Orwhere('name', 'like', "%$request->search%");
            // $q->Orwhere('email', 'like', "%$request->search%");
        }
        $users=$q->paginate($pagination)->withQueryString();
         return view('admin.vender-promotion.index', compact('users','buton_name','category'));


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
     
        $promotionLevel = $request->promotion_level;
        $vendor_id = $request->vendor_id;
        $promotion_type = $request->promotion_type;
        $product_store_id = $request->product_store_id;
        $banner = $request->banner;
        foreach($promotionLevel as $key => $item){
            $vendorcategory = VendorPromotion::updateOrCreate(
                [
                    'category_id'=>$request->id,
                    'promotion_level'=>$item
                ],[
                    'vendor_id'       => $vendor_id[$key],
                    'promotion_type'  => $promotion_type[$key],
                    'product_store_id'=> $product_store_id[$key],
            ]);
            if(!empty($banner[$key])){
                if($banner[$key]){
                    $file = $banner[$key];
                    $destinationPath = 'vendor/image';
                    $name1 = time().'-'.$file->getClientOriginalName();
                    $file->move($destinationPath, $name1);
                    $vendorcategory->banner=$name1;
                    $vendorcategory->save();
                }
            }
        }

       
            $sussus = 'Data Updated Successfully';
       
         return redirect()->route('dashboard.vender-promotion.index')->with(['sussus'=>$sussus]);

    }

    // public function edit($id)
    // {
 
    //     //  abort_if(Gate::denies('user_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
    //     $title = "Author Edit";
           
    //     $d['cat'] = VenderCategory::all();      
    //     $userCategory = UserCategory::where('user_vendor_category_id',$id)->get();
    //     $d['vendors'] = User::where('id',$userCategory->user_id)->where('is_vendor',1)->where('is_approved',1)->get();    
    //     // dd($d['vendors']);
    //     $user = VenderCategory::findOrFail($id); 
    //     $d['goldData'] = VendorPromotion::where('category_id',$id)->where('promotion_level','gold')->first(); 
    //     $d['silverData'] = VendorPromotion::where('category_id',$id)->where('promotion_level','silver')->first(); 
    //     $d['bronzeData'] = VendorPromotion::where('category_id',$id)->where('promotion_level','bronze')->first(); 
            
    //     return view('admin.vender-promotion.create',$d,compact('title','user'));

    // }

    public function edit($id)
    {
        $title = "Author Edit";

        $d['cat'] = VenderCategory::all();

        // dd($d['cat']);
        $userCategories = UserCategory::where('user_vendor_category_id', $id)->get();
        $userIds = $userCategories->pluck('user_id');
        
        if ($userIds->isNotEmpty()) {
            // dd($userIds);

            $d['vendors'] = User::whereIn('id', $userIds)
                                ->where('is_vendor', 1)
                                // ->where('is_approved', 1)
                                ->get();
            // dd( $d['vendors']);

            $user = VenderCategory::findOrFail($id);
            $d['goldData'] = VendorPromotion::where('category_id', $id)->where('promotion_level', 'gold')->first();
            $d['silverData'] = VendorPromotion::where('category_id', $id)->where('promotion_level', 'silver')->first();
            $d['bronzeData'] = VendorPromotion::where('category_id', $id)->where('promotion_level', 'bronze')->first();

            return view('admin.vender-promotion.create', $d, compact('title', 'user'));
        } else {
            return response()->json(["success" => "failed"], 402);
        }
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
        return redirect()->route('dashboard.vender-promotion.index')->with(['delete'=>$delete]);

    }

    public function massDestroy(MassDestroyRoleRequest $request)
    {
        // Role::whereIn('id', request('ids'))->delete();

        // return response(null, Response::HTTP_NO_CONTENT);

    }
}
