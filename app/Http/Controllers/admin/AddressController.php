<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;
use App\Models\VendorSetting;
use Illuminate\Support\Facades\Http;
use App\Models\Setting;
use App\Models\Role;
use App\Models\User;
use App\Models\State;
use App\Models\Country;
use App\Models\Address;
use App\Models\VenderCategory;
use App\Models\City;
use App\Models\ShippingMethod;
use App\Models\VendorShipping;
use App\Models\VendorProfile;
use App\Models\CityPriceVendor;
use App\Models\VendorAvailability;
use App\Models\UserPlanInventory;
use App\Models\UserCategory;
use App\Models\VenderSubcategory;
use Auth;
use Hash;
use Redirect;
use Validator;
use App\Models\Mails;
use App\Mail\OrderMail;
use Mail;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ImportVendor;
use App\Helper\Helper;
use Gate;
use Symfony\Component\HttpFoundation\Response;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $title = "Address";
        $buton_name = "Add New";
        $pagination = 10;
        if ($request->has('paginate')) {
            $pagination = $request->paginate;
        }

        // $q = Address::select('id', 'first_name', 'last_name', 'country_id', 'state_id', 'city_id')
        $q = Address::select('id', 'town', 'zip_code', 'country_id', 'state_id', 'city_id')
                ->where('user_id', Auth::user()->id)
                ->orderBy('id', 'DESC');

        if ($request->search) {
            $searchTerm = $request->search;
            $q->where(function ($query) use ($searchTerm) {
                $query->where('first_name', 'like', "%$searchTerm%")
                    ->orWhere('last_name', 'like', "%$searchTerm%")
                    ->orWhere('email', 'like', "%$searchTerm%")
                    ->orWhere('phone', 'like', "%$searchTerm%");
            });
        }

        $users = $q->paginate($pagination)->withQueryString();

        return view('admin.address.index', compact('users', 'buton_name'));
    }


    public function create()
    {
        // $data['address']=Address::all();
         $data['title'] = "Add Address";
        
        $data['cities'] = City::pluck('city_name', 'city_id');
        $data['countries'] = Country::pluck('name', 'id');
        
        $data['states'] = State::pluck('state_name', 'state_id');
        // dd($data['states']);
        return view('admin.address.add', $data);
    }

    
    
    
    
    public function store(Request $request)
    {
        $user = Auth::user();
        // return $request->all();
       
        $request->validate([
         
            // 'phone' => 'required|min:6|max:14',
            // 'address' => 'required|string|max:255',
            'town' => 'required|string|max:255',
            'state_id' => 'required',
            'country_id' => 'required',
          
            'zip_code' => 'required',
        ]);

        

        $countryName = Country::where('id',$request->country_id)->value('name');
        $stateName = State::where('state_id',$request->state_id)->value('state_name');
        $cityName = City::where('city_id',$request->city_id)->value('city_name');

        // Prepare the data to be saved
        $data = [
            'user_id' => $user->id,
            // 'first_name' => $request->input('first_name'),
            // 'last_name' => $request->input('last_name'),
            // 'email' => $request->input('email'),
            // 'phone' => $request->input('phone'),
            // 'address' => $request->input('address'),
            'zip_code'      => $request->input('zip_code'),
            'country_id'    => $request->input('country_id'),
            'state_id'      => $request->input('state_id'),
            'city_id'       => $request->input('city_id'),
            'country'       => $countryName,
            'state'         => $stateName,
            'city'          => $cityName,
            'town'          => $request->input('town'),
            'instruction'   => $request->input('instruction'),
        ];

        // Create or update the Address record
        $address =  Address::updateOrCreate(['id' => $request->input('id')], $data);

        // Redirect back with success message
        $message = $request->input('id') ? 'Address updated successfully' : 'Address added successfully';
        return redirect()->route('dashboard.address.index')->with('success', $message);
    }



    public function edit($id)
    {
        $data['name'] = "Address Edit";
        // $data['address']=Address::all();
        $data['user'] = Address::findOrFail($id); 
        $data['cities'] = City::pluck('city_name', 'city_id');
        $data['countries'] = Country::pluck('name', 'id')->toArray();
        $data['states'] = State::pluck('state_name', 'state_id');



        
        $data['selected_state_id'] = $data['user']->state_id;
        $data['selected_city_id'] = $data['user']->city_id;
        
        return view('admin.address.add',$data);


    }

    public function show($id)
    {
        $userId = Auth::user()->id;
        $data['data'] = Address::where('id',$id)->first();
        // dd($data);
        if(!$data['data']) {
            return redirect()->back()->with('error', 'Invalid User');
        }
         
        return view('admin.address.show',$data);
    }



    public function destroy($id)
    {
        $user = Address::findOrFail($id);
        $user->delete();
        if($user)
        {
            $delete ='Address Delete Successfully';
        }
        return redirect()->route('dashboard.address.index')->with(['delete'=>$delete]);
    }


  
   

    public function getStates($countryId)
    {
        $states = State::where('country_id', $countryId)->pluck('state_name', 'state_id');
        return response()->json($states);
    }
    
    public function getCities($stateId)
    {
        $cities = City::where('state_id', $stateId)->pluck('city_name', 'city_id');
        return response()->json($cities);
    }

}
