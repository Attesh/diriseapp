<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Address;
use App\Models\City;
use App\Models\State;
use App\Models\Country;
use Auth;

class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'address' => 'required|string',
            'phone' => 'required|string',
        ];

        // Create validator instance
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            flash(translate('Address and phone fields are required!'))->error();
            return back();
        }

        $address = new Address;
        if ($request->has('customer_id')) {
            $address->user_id   = $request->customer_id;
        } else {
            $address->user_id   = Auth::user()->id;
        }

        $country = Country::where('name', $request->country_id)->first();

        if (!$country) {
            $country_id = null;
            $state_id = null;
            $city_id = null;
        }else{

            $country_id = $country->id;

            $state = State::where('name', $request->state_id)->first();

            if (!$state) {
                $state = State::create([
                    'name' => $request->state_id,
                    'country_id' => $country_id
                ]);
            }
            $state_id = $state->id;
            $city = City::where('name', $request->city_id)->first();
            if (!$city) {
                $city = City::create([
                    'name' => $request->city_id,
                    'state_id' => $state_id
                ]);
            }
            $city_id = $city->id;
        }


        $address->address       = $request->address;
        $address->country_id    = $country_id;
        $address->state_id      = $state_id;
        $address->city_id       = $city_id;
        $address->longitude     = $request->longitude;
        $address->latitude      = $request->latitude;
        $address->postal_code   = $request->postal_code;
        $address->phone         = $request->phone;
        $address->save();

        flash(translate('Address info Stored successfully'))->success();
        return back();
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

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //$data['address_data'] = Address::findOrFail($id);
        //$data['states'] = State::findOrFail(1);

        $data['address_data'] = Address::with(['country', 'state', 'city'])->findOrFail($id);
        //  $data['cities'] = City::where('state_id', $data['address_data']->state_id);

        $returnHTML = view('frontend.' . get_setting('homepage_select') . '.partials.address_edit_modal', $data)->render();
        return response()->json(array('data' => $data, 'html' => $returnHTML));
        //        return ;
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

        $rules = [
            'address' => 'required|string',
            'phone' => 'required|string',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            flash(translate('Address and phone fields are required!'))->error();
            return back();
        }

        $country = Country::where('name', $request->country_id)->first();

        if (!$country) {
            $country_id = null;
            $state_id = null;
            $city_id = null;
        }else{

            $country_id = $country->id;

            $state = State::where('name', $request->state_id)->first();

            if (!$state) {
                $state = State::create([
                    'name' => $request->state_id,
                    'country_id' => $country_id
                ]);
            }
            $state_id = $state->id;
            $city = City::where('name', $request->city_id)->first();
            if (!$city) {
                $city = City::create([
                    'name' => $request->city_id,
                    'state_id' => $state_id
                ]);
            }
            $city_id = $city->id;
        }

        $address = Address::findOrFail($id);

        $address->address       = $request->address;
        $address->country_id    = $country_id;
        $address->state_id      = $state_id;
        $address->city_id       = $city_id;
        $address->longitude     = $request->longitude;
        $address->latitude      = $request->latitude;
        $address->postal_code   = $request->postal_code;
        $address->phone         = $request->phone;

        $address->save();

        flash(translate('Address info updated successfully'))->success();
        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $address = Address::findOrFail($id);
        if (!$address->set_default) {
            $address->delete();
            return back();
        }
        flash(translate('Default address cannot be deleted'))->warning();
        return back();
    }

    public function getStates(Request $request)
    {
        $states = State::where('status', 1)->where('country_id', $request->country_id)->get();
        $html = '<option value="">' . translate("Select State") . '</option>';

        foreach ($states as $state) {
            $html .= '<option value="' . $state->id . '">' . $state->name . '</option>';
        }

        echo json_encode($html);
    }

    public function getCities(Request $request)
    {
        $cities = City::where('status', 1)->where('state_id', $request->state_id)->get();
        $html = '<option value="">' . translate("Select City") . '</option>';

        foreach ($cities as $row) {
            $html .= '<option value="' . $row->id . '">' . $row->getTranslation('name') . '</option>';
        }

        echo json_encode($html);
    }

    public function set_default($id)
    {
        foreach (Auth::user()->addresses as $key => $address) {
            $address->set_default = 0;
            $address->save();
        }
        $address = Address::findOrFail($id);
        $address->set_default = 1;
        $address->save();

        return back();
    }
}
