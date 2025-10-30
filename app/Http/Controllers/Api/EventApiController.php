<?php

namespace App\Http\Controllers\Api;
use App\Http\Resources\Admin\CategoryCollection;
use App\Http\Resources\Admin\ProductResource;
// use Helper\ResponseBuilder;
use App\Helper\ResponseBuilder;
use App\Http\Controllers\Controller;
use App\Http\Traits\CurrencyTrait;
use App\Models\Event;
use Validator;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Auth;
use DB;


class EventApiController extends Controller
{
    use CurrencyTrait;
   

    public function create()
    {
    }
      public function show($id)
    {

    }
    public function edit($id)
    {

    }
    public function update(Request $request, $id)
    {

    }
    public function destroy($id)
    {

    }
 
    public function Addevent(Request $request)
    {
        if (Auth::guard('api')->check()) {
            $user = Auth::guard('api')->user();
        }
        $user_id = $user->id;
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'date' =>'required|date_format:Y-m-d',
           
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }
        $data = Event::create([
            'title'      => $request->title,
            'description' => $request->description ,
            'date'   => $request->date,
            'user_id' => $user_id,
            
        ]);
        
        return response()->json(['status' => true, 'message' => "sucessful.", "data" => $data], 200);
    }


    public function getevents()
    {
        $user_id = Auth::guard('api')->user();
        $event=Event::where('user_id',$user_id->id)->get();
       
        return response()->json(['status' => true, 'message' => "event List",'data' => $event], 200);
    }

    public function Deleteevent(Request $request)
    {
        $user_id = auth()->guard('api')->user();
        
        $validator = Validator::make($request->all(), [
            'event_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => implode("", $validator->errors()->all())], 200);
        }
         if (!empty($user_id)) {
            $userid = $user_id->id;
            $data = Event::where([['user_id', $userid], ['id', $request->event_id]])->first();
            if (empty($data)) {
                return response()->json(['status' => false, 'message' => "data not found"], 200);
            }
            $data->delete();

            return response()->json(['status' => true, 'message' => "Successfully remove from events"], 200);

    }
}
    
}