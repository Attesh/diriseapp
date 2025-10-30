<?php
namespace App\Http\Controllers\Admin;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Models\UserWalletTransection;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Models\OrderedProducts;
use App\Imports\ImportCustomer;
use Illuminate\Http\Request;
use App\Exports\ExportUser;
use App\Models\OrderMeta;
use App\Models\Category;
use App\Models\UserBids;
use App\Models\Product;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Role;
use App\Models\User;
use Hash;
use Gate;
use DB;
use Laravel\Passport\Token;
use Auth;
class UsersController extends Controller
{
    public function loginVendorWithToken(Request $request)
    {
        if(!$request->token){
            return redirect()->back();
        }
        $accessToken = Token::where('id', $request->token)->first();
        // dd($accessToken->user->status);
        if(!$accessToken){
            return 'fail';
        }
        if(isset($accessToken->user->status) && $accessToken->user->status == 1){
            Auth::login($accessToken->user);    
        }else{
            Auth::logout();
            return redirect("login")->withSuccess('Your account is de-activated by Admin.');
        }
        // Auth::login($accessToken->user);
        // return Auth::user();
        return redirect()->to(url(''));
    }

    public function loginCustomerWithToken(Request $request)
    {
        if(!$request->token){
            return redirect()->back();
        }
        $accessToken = Token::where('id', $request->token)->first();
        // dd($accessToken->user->status);
        if(!$accessToken){
            return 'fail';
        }
        if(isset($accessToken->user->status) && $accessToken->user->status == 1){
            Auth::login($accessToken->user);    
        }else{
            Auth::logout();
            return redirect("login")->withSuccess('Your account is de-activated by Admin.');
        }
        // Auth::login($accessToken->user);
        // return Auth::user();
        return redirect()->to(url(''));
    }
    public function index(Request $request)
    {
        abort_if(Gate::denies('user_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "Users";
        $buton_name = "Add New";
        $users = User::all();
        $pagination=10;
        if(isset($_GET['paginate'])){
            $pagination=$_GET['paginate'];
        }
         $q=User::select('*')->orderBy('id','DESC');
            // if($request->search){
            //     $q->where('id', 'like' ,"%$request->search%")->orWhere('first_name', 'like', "%$request->search%")->orWhere('email', 'like' , "%$request->search%");
            // }
            if ($request->search) {
                $q->where('is_vendor', 0)  
                  ->where(function($query) use ($request) {
                      $query->where('id', 'like', "%{$request->search}%")
                            ->orWhere('first_name', 'like', "%{$request->search}%")
                            ->orWhere('email', 'like', "%{$request->search}%");
                  });
            }
            
            $users=$q->paginate($pagination)->withQueryString();
            return view('admin.users.index', compact('users','title','buton_name'));
    }


    public function index2()
    {
        abort_if(Gate::denies('vuser_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "Users";
        $buton_name = "Add New"; 
        $users = User::join('address', 'address.user_id', '=', 'users.id')->where('address.is_default', '=', '1')->get();
        $pagination=10;
        if(isset($_GET['paginate'])){
            $pagination=$_GET['paginate'];
        }
        $users =User::paginate($pagination)->withQueryString();
        return view('admin.users.index2', compact('users','title','buton_name'));
    }


    public function create()
    {
         abort_if(Gate::denies('user_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
         $category = Category::where('parent_id',false)->get();
         $title = "User Add";
         $roles = Role::all()->pluck('title', 'id');
         return view('admin.users.create', compact('roles','title','category'));
    }


    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate(
            [
                'email' => 'required | email | unique:users,email,'.$request->id,
                'name' => 'required',
                // 'phone' => 'required | digits:10 | integer | unique:users,phone,'.$request->id,
               
            ]);
        $password = Hash::make($request->password);
        

        $user = User::updateOrCreate(
            ['id'=>$request->id],[
            'name'    => $request->name,
            'last_name'     => $request->last_name,
            'email'         => $request->email,
            'category_id'   => $request->category_id ?? '',
            'bio'           => $request->bio ?? '',
            'password'      => $password,
            'country_code'  => $request->country_code ?? '',
            'store_name'  => $request->store_name ?? '',
            'phone'  => $request->phone ?? '',
        ]);
        if($request->business_banner){
            $file = $request->business_banner;
            $destinationPath = 'user-profile';
            $name = time().'-'.$file->getClientOriginalName();
            $file->move($destinationPath, $name);
            $user->business_banner = $name ?? '';
            $user->save();
        }
        if($request->profile_image){
            $file = $request->profile_image;
            $destinationPath = 'user-profile';
            $name1 = time().'-'.$file->getClientOriginalName();
            $file->move($destinationPath, $name1);
            $user->profile_image = $name1 ?? '';
            $user->save();
        }
        $user->roles()->sync($request->input('role'));
        if($request->id)
        {
            $sussus = 'User Updated Successfully';
        }
        else
        {
             $sussus='User Added Successfully';
        }
        return redirect()->route('dashboard.users.index')->with(['sussus'=>$sussus]);
    }

    public function toggleBlock($id)
    {
        // Find the user by ID
        $user = User::find($id);
    
        // Toggle the block status
        if ($user->block == 0) {
            $user->block = 1; // Block the user
        } else {
            $user->block = 0; // Unblock the user
        }
    
        // Save the changes
        $user->save();
    
        // Redirect back with a success message
        return redirect()->route('dashboard.users.index')->with('sussus', 'User status updated successfully.');
    }
    
    

    public function storeTransection($id){
        $d['title'] = 'Store Cradit Transections';
        $UserWalletTransection =UserWalletTransection::select('*')->where('user_id',$id);
        $pagination=10;
        if(isset($_GET['paginate'])){
            $pagination=$_GET['paginate'];
        }
        $d['UserWalletTransection'] = $UserWalletTransection->paginate($pagination)->withQueryString();
        
        return view('admin.users.store-cradit-trans',$d);
    }


    public function edit($id)
    {
        abort_if(Gate::denies('user_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
         $title = "User Edit";

        $roles = Role::all()->pluck('title', 'id');
        $category = Category::where('parent_id',false)->get();
         $user = User::findOrFail($id);
        $user->load('roles');
        return view('admin.users.create', compact('roles', 'user','title','category'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->all());
        $user->roles()->sync($request->input('roles', []));

    }


    public function show($id)
    {
        $d['title']         = "User";
        $user = User::where('id',$id)->first();
        $userOrder = Order::where('user_id',$id)->where('parent_id',0)->get();

        foreach($userOrder as $key => $val){
            $orderMeta = OrderMeta::where('order_id',$val->id)->pluck('meta_value','meta_key');
            $OrderedProducts = OrderedProducts::where('order_id',$val->id)->get();
            $userOrder[$key]['order_meta'] = $orderMeta;
            $userOrder[$key]['order_product'] = $OrderedProducts;
        }

        $topsellingproduct = Order::where('user_id',$id)
            ->join('ordered_products', 'ordered_products.order_id', '=', 'orders.id')
            ->join('products', 'products.id', '=', 'ordered_products.product_id')
            ->selectRaw('products.*, SUM(ordered_products.quantity) AS quantity_sold')
            ->groupBy(['products.id']) // should group by primary key
            ->orderByDesc('quantity_sold')
            ->take(5) // 20 best-selling products
            ->get();

        $topsellingcategory = Order::where('user_id',$id)
            ->join('ordered_products', 'ordered_products.order_id', '=', 'orders.id')
            ->join('categories', 'categories.id', '=', 'ordered_products.category')
            ->selectRaw('categories.*')
            ->groupBy(['categories.id']) 
            ->take(5) // 20 best-selling products
            ->get();

        $usercart = Cart::where('user_id',$id)->get();

        foreach($usercart as $cart_key => $cart_val){

            $pro = Product::where('id',$cart_val->product_id)->first();

            $usercart[$cart_key]['pro_name'] = $pro->pname;
        }

        $d['user']         = $user;
        $d['userOrder']         = $userOrder;
        $d['topsellingproduct']         = $topsellingproduct;
        $d['topsellingcategory']         = $topsellingcategory;
        $d['usercart']         = $usercart;
        $usersbid = UserBids::where('user_id',$id)->get();

        foreach($usersbid as $bid_key => $bid_val){
            $user = User::where('id',$bid_val->user_id)->first();
            $product = Product::where('id',$bid_val->product_id)->first();
            $usersbid[$bid_key]['user'] = !empty($user->name) ? $user->name : '';
            $usersbid[$bid_key]['product'] = !empty($product->pname) ? $product->pname : '';

        }
        $d['usersbid']         = $usersbid;

        return view('admin.users.show',$d);
    }

    public function destroy($id)
    {
        abort_if(Gate::denies('user_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $user = User::findOrFail($id);
        $user_role = DB::table('role_user')->where('user_id',$id)->delete();
        $user->delete();
        if($user)
        {
            $delete ='User Delete Successfully';
        }
        return redirect()->route('dashboard.users.index')->with(['delete'=>$delete]);
       // $user->delete();
       //return back();
    }


    public function massDestroy(MassDestroyUserRequest $request)
    {
        User::whereIn('id', request('ids'))->delete();
        return response(null, Response::HTTP_NO_CONTENT);
    }


    public function storeCradit(Request $request){
        $d['title'] = "Users";
        $pagination=10;  
        if(isset($_GET['paginate'])){
            $pagination=$_GET['paginate'];
        }

        $d['users']=User::query()
            ->whereHas('roles', function($query){ 
                $query->where('title','=', 'User');
                })->where('user_wallet','!=',0)->paginate($pagination)->withQueryString();
        return view('admin.users.store-cradit',$d);
    }


    public function customer(Request $request){
        $d['title'] = "Customers";

        $pagination=10;  
        if(isset($_GET['paginate'])){
            $pagination=$_GET['paginate'];
        }

        $setting = Role::where('title', 'User')->first()->users();
        if($request->search){
            $setting->where('first_name', 'like', "%$request->search%"); 
        }
        $d['setting']=$setting->paginate($pagination)->withQueryString();
        return view('admin.customer',$d);
    }


    public function importView(Request $request){
        return redirect('/dashboard/product');
    }
  

    public function importCustomer(Request $request){
        $fileName = time().'_'.request()->importfile->getClientOriginalName();
        Excel::import(new ImportCustomer, $request->file('importfile')->storeAs('product-csv', $fileName));
        return redirect()->back();
    }


    public function clearCache(Request $request){
        return view('admin.clear-cache');
    }

    public function exportUsers(Request $request){
        return Excel::download(new ExportUser, 'users.xlsx');
    }

    // public function logoutVendor(){
    //     if(Auth::user())
    //         $accessToken = Token::where('user_id', Auth::user()->id)->delete();
    //     // return Auth::user()->roles->contains(1);
    //     if(Auth::user()->roles->contains('title' , 'Admin'));
    //     {
    //         Auth::logout();
    //         // return redirect()->to(url('https://dirise.eoxyslive.com/'));
    //         return redirect()->to(url('https://admin.diriseApp.com/'));
    //     }
    //     else
    //     {
    //         Auth::logout();
    //         // return redirect()->to(url('https://dev-dirise.eoxyslive.com/en/dashboard/'));
    //         return redirect()->to(url('https://diriseApp.com/en/dashboard/'));
    //     }
    // }

    public function logoutVendor()
{
    if (Auth::check()) {
        Token::where('user_id', Auth::id())->delete();

        if (Auth::user()->roles->contains('title', 'Admin')) {
            Auth::logout();
              // return redirect()->to(url('https://dirise.eoxyslive.com/'));
            return redirect()->to('https://admin.diriseApp.com/');
        } else {
            Auth::logout();
              // return redirect()->to(url('https://dev-dirise.eoxyslive.com/en/dashboard/'));
            return redirect()->to('https://diriseApp.com/en/dashboard/');
        }
    }
    return redirect()->to('https://diriseApp.com/en/dashboard/');
}


}



