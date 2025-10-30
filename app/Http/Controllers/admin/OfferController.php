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
use App\Models\Offer;
use App\Models\Product;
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




class OfferController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('offer_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "Offer";
        $buton_name = "Add New";
        $pagination=10;
        if(isset($_GET['paginate'])){
        $pagination=$_GET['paginate'];
       }
       $q = Offer::select('*')->orderBy('id','DESC'); 
        if($request->search){
            $q->where('product_id', 'like', "%$request->search%")
                ->orWhere('description', 'like', "%$request->search%");
        }
        $offer=$q->paginate($pagination)->withQueryString();
        return view('admin.offer.index', compact('offer','buton_name'));       
    }

  
    public function create()
    {abort_if(Gate::denies('offer_add'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        
        $offers = Offer::all();
        $products = Product::where('parent_id', '0')->where('in_stock', '>', '0')->get();

        return view('admin.offer.add', compact('offers', 'products'));
    }

    public function store(Request $request)
    {
        // $user = Auth::user();
       
        $rules = [
            'description' => 'required',
            'status' => 'required',
        ];
    
        if (!$request->id) {
            $rules['banner_img'] = 'required|image|mimes:png,jpg,jpeg';
        } else {
            $rules['banner_img'] = 'image|mimes:png,jpg,jpeg';
        }
        
        $request->validate($rules);    
       
        $data = [
            // 'vendor_id'     => $user->id,
            'description'   => $request->description,
            'status'        => $request->status,
            'product_id'    => $request->product_id,
        ];
        if ($request->hasFile('banner_img')) {
            $file = $request->file('banner_img');
            $filename = $file->getClientOriginalName();
            $name = $file->move('offer',$filename);
            $data['banner_img'] = $filename;
        }
        $use = Offer::updateOrCreate(
            ['id'=>$request->id],$data);

        $sussus = $request->id ? 'Offer Updated Successfully' : 'Offer Added Successfully';

        return redirect()->route('dashboard.offer.index')->with(['sussus'=>$sussus]);
    }

    public function edit($id)
    {
        abort_if(Gate::denies('offer_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $name = "Offer Edit";    
        $offer = Offer::findOrFail($id); 
        $products = Product::where('parent_id', '0')->get(); 
        return view('admin.offer.add', compact('name', 'offer', 'products')); 
    }
    

    public function show($id)
    {
        abort_if(Gate::denies('offer_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        // $userId = Auth::user()->id;
        $offer['user'] = Offer::where('id',$id)->first();
        $offer['products']= Product::where('parent_id', '0')->get(); 

        return view('admin.offer.show',$offer);
    }

    public function destroy($id)
    {
        
        abort_if(Gate::denies('offer_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $offer = Offer::findOrFail($id);
        $offer->delete();
        if($offer)
        {
            $delete ='Offer Delete Successfully';
        }
        return redirect()->route('dashboard.offer.index')->with(['delete'=>$delete]);

    }

    
}
