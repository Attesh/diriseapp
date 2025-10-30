<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\Withdrow;

use App\Models\Setting;

use App\Models\User;

use App\Models\Product;

use App\Models\VendorEarnings;


use App\Models\OrderedProducts;

use Illuminate\Support\Carbon;

use Redirect;

use Auth;







class WithdrowController extends Controller



{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function index(Request $request)
    {

        $d['title'] = "Withdrow Requests";
        if (Auth::user()->roles->first()->title == 'Admin') {
            $earning = Withdrow::orderBy('id', 'DESC')->where('status', 'requested');
        } else {
            $earning = Withdrow::where('vendor_id', Auth::user()->id)->orderBy('id', 'DESC')->where('status', 'requested');
        }
        $pagination = 10;
        if (isset($_GET['paginate'])) {
            $pagination = $_GET['paginate'];
        }
        if ($request->search) {
         $earning->where('status', 'like', "%$request->search%");
        }

        $vendor_earning = $earning->paginate($pagination)->withQueryString();

        foreach ($vendor_earning as $key => $val) {
            $vendor = User::where('id', $val->user_id)->first();
            $product = Product::where('id', $val->product_id)->first();
            $vendor_earning[$key]['vendor'] = isset($vendor->name) ? $vendor->first_name : '';
            $vendor_earning[$key]['product'] = isset($product->pname) ? $product->pname : '';
        }

        $d['vendor_earning'] = $vendor_earning;
        return view('admin/withdrow/index', $d);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {

        $d['title'] = "Request Withdrow";
        $d['min_withdrwal_limit'] = Setting::where('id', 66)->first();
        $d['max_withdrwal_limit'] = Setting::where('id', 67)->first();
        $d['withdrwal_threshould'] = Setting::where('id', 68)->first();
        $authUser = Auth::user();
        $d['authUser'] = $authUser;

        if ($authUser->vendor_wallet >= $d['min_withdrwal_limit']->value) {
            return view('admin/withdrow/add', $d);
        } else {
            return view('admin/withdrow/show', $d);
        }
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {   
       $request->validate(
        [
            'amount' => 'required'
        ]
       ); 
       $vendor =  VendorEarnings::where('vendor_id',Auth::user()->id)->where('payment_status','success')->sum('amount');
       $vendorWithdrawl = Withdrow::where('vendor_id',Auth::user()->id)->where('status',true)->sum('amount');
       $netBalance = ($vendor ?? 0) - ($vendorWithdrawl ?? 0);
       if($netBalance < $request->amount){
        return redirect()->back()->with('error', 'Withdrawal amount to be less than or equal to earning balance');
       }
        $page = Withdrow::create([
            'vendor_id'     => Auth::user()->id,
            'amount'     => $request->input('amount'),
            'status'     => 0,
            'method'     => $request->input('method'),
        ]);

        return redirect('/dashboard/withdrow');
    }


    public function withdrowreq(Request $request)
    {
        VendorEarnings::where('id', $request->withdrowid)->update([
            'withdrawal_status' => 'requested'
        ]);
        return redirect('/dashboard/vendor-earning-list');
    }







    /**



     * Display the specified resource.



     *



     * @param  int  $id



     * @return \Illuminate\Http\Response



     */



    public function show($id)



    {



        //



    }



    public function vendorEarninglist(Request $request)

    {

        $d['title'] = "Vendor Earning";

        if (Auth::user()->roles->first()->title == 'Admin') {

            $earning = VendorEarnings::orderBy('id', 'DESC');
        } else {

            $earning = VendorEarnings::where('vendor_id', Auth::user()->id)->orderBy('id', 'DESC');
        }

        $pagination = 10;

        if (isset($_GET['paginate'])) {

            $pagination = $_GET['paginate'];
        }
        if ($request->search) {
            $earning->where('id', 'like', "%$request->search%")->orWhere('order_id', 'like', "%$request->search%");
            $earning->orWhere('withdrawal_status', 'like', "%$request->search%");
        }
        $vendor_earning = $earning->paginate($pagination)->withQueryString();

        foreach ($vendor_earning as $key => $val) {

            $vendor = User::where('id', $val->vendor_id)->first();

            $product = Product::where('id', $val->product_id)->first();

            $Order = OrderedProducts::where('order_id', $val->order_id)->where('product_id', $val->product_id)->first();
            if (!empty($Order)) {
                $date = Carbon::parse($Order->created_at);

                $now = Carbon::now();

                $diff = $date->diffInDays($now);



                if (($Order->status == "delivered") && ($diff >= 30)) {

                    $vendor_earning[$key]['can_withdrow'] = true;
                } else {

                    $vendor_earning[$key]['can_withdrow'] = false;
                }

                $vendor_earning[$key]['vendor'] = isset($vendor) ? $vendor->name : $vendor->email;

                $vendor_earning[$key]['product'] =isset($product->pname) ? $product->pname : '';
            }
        }



        $d['vendor_earning'] = $vendor_earning;



        return view('admin/withdrow/vendor-earning', $d);
    }







    /**



     * Show the form for editing the specified resource.



     *



     * @param  int  $id



     * @return \Illuminate\Http\Response



     */



    public function edit($id)



    {





        $d['title'] = "Request Withdrow";



        $d['min_withdrwal_limit'] = Setting::where('id', 66)->first();



        $d['max_withdrwal_limit'] = Setting::where('id', 67)->first();



        $d['withdrwal_threshould'] = Setting::where('id', 68)->first();



        $authUser = Auth::user();



        $d['authUser'] = $authUser;



        if ($authUser->vendor_wallet >= $d['min_withdrwal_limit']->value) {







            return view('admin/withdrow/add', $d);
        } else {







            return view('admin/withdrow/show', $d);
        }
    }







    /**



     * Update the specified resource in storage.



     *



     * @param  \Illuminate\Http\Request  $request



     * @param  int  $id



     * @return \Illuminate\Http\Response



     */



    public function update(Request $request, $id)



    {



        //



    }


    // public function approve(Request $request)
    // {

    //     Withdrow::where('id', $request->id)->update([

    //         'status' => 1

    //     ]);
    //     Withdrow::where('id', $request->id)->first();

    //     $info = [
    //         '{status}' =>  "approved",
    //     ];
    //     return Redirect::back()->with('status', 'Withdrow Request Approved');
    // }



    public function approve(Request $request)
    {
        Withdrow::where('id', $request->id)->update([

            'status' => 1,

            // 'note' => $request->comment

        ]);
        return Redirect::back()->with('status', 'Withdrow Request Approved');
    }



    public function reject(Request $request)
    {
        Withdrow::where('id', $request->id)->update([

            'status' => 2,

            // 'note' => $request->comments

        ]);
        return Redirect::back()->with('status', 'Withdrow Request Rejected');
    }







    /**



     * Remove the specified resource from storage.



     *



     * @param  int  $id



     * @return \Illuminate\Http\Response



     */



    public function destroy($id)



    {



        $tax = Withdrow::findOrFail($id);



        $tax->delete();



        return back();
    }
}
