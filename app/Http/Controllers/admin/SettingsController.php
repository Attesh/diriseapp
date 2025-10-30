<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\State;
use App\Models\ShippingMethod;
use App\Models\City;
use App\Models\CityPrice;
use Auth;

class SettingsController extends Controller
{
    public function index()
    {
        if(Auth::user()->roles->first()->title=='Vendor'){
            return redirect()->to(url('dashboard/vendorsetting'));
        }
        $d["title"] = "Web-settings";
        $d["setting"] = Setting::pluck("value", "name");
        $ship_method = ShippingMethod::all();
        $title = [];
        foreach ($ship_method as $val) {
            $title[] = $val->title;
        }
        $d["arr"] = implode(",", $title);
        $d["ship_meth_1"] = ShippingMethod::where("id", 1)->first();
        $d["ship_meth_2"] = ShippingMethod::where("id", 2)->first();
        $d["ship_meth_3"] = ShippingMethod::where("id", 3)->first();
        $data = [];
        $statedata = [];
        $state = State::where('country_id',117)->get();
        foreach($state as $s_key => $s_val){
            $statedata[$s_key]['state_id'] = $s_val->state_id;
            $statedata[$s_key]['state_name'] = $s_val->state_name;
            $city =  City::where("state_id", $s_val->state_id)->get();
            $citydata = [];
            foreach($city as $c_key => $c_val){
                $citydata[$c_key]['city_id'] = $c_val->city_id;
                $citydata[$c_key]['city_name'] = $c_val->city_name;
            }
            $statedata[$s_key]['city'] = $citydata;
        }

        $d['statedata'] = $statedata;
        $d['state'] = $state;
        return view("admin.site-setting", $d);
    }

    public function create()
    {

    }

    public function store(Request $request)
    {
        $ship = explode(",", $request->ship_method);
        
        $setting["logo"] = "";
        $setting["app_dashbooard_banner"] = "";
        $setting["app_store_banner"] = "";
        $setting["value_banner"] = "";
        $setting["top_banner"] = "";
        $setting["arrival_banner"] = "";
        $setting["arab_value_banner"] = "";
        $setting["arab_top_banner"] = "";
        $setting["arab_arrival_banner"] = "";
        $setting["sale_with_us"] = "";
        $setting["arab_sale_with_us"] = "";
        $setting["all_cat_page_banner"] = "";
        $setting["arab_all_cat_page_banner"] = "";
        $setting["name"] = $request->name;
        $setting["country"] = $request->country;
        $setting["state"] = $request->state;
        $setting["city"] = $request->city;
        $setting["postcode"] = $request->postcode;
        $setting["help_number"] = $request->help_number;
        $setting["email"] = $request->email;
        $setting["pan_number"] = $request->pan_number;
        $setting["cin_number"] = $request->cin_number;
        $setting["gst_number"] = $request->gst_number;
        $setting["url"] = $request->url;
        $setting["address"] = $request->address;
        $setting["hour"] = $request->hour;
        $setting["instagram"] = $request->instagram;
        $setting["twitter"] = $request->twitter;
        $setting["facebook"] = $request->facebook;
        $setting["pinterest"] = $request->pinterest;
        $setting["facebook"] = $request->facebook;
        $setting["normal_price"] = $request->admin_normal_price;
        // $setting["express_price"] = $request->admin_express_price;
        $setting["free_shipping_over"] = $request->free_shipping;
        $setting["express_shipping_over"] = $request->express_shipping;
        $setting["standard_shipping_over"] = $request->standard_shipping;
        $setting["economic_shipping_over"] = $request->economic_shipping;
        $setting["free_shipping_is_applied"] = isset($request->free) && $request->free == "on" ? "on" : "off";

        $setting["express_shipping_is_applied"] = isset($request->express) && $request->express == "on" ? "on" : "off";
        $setting["economic_shipping_is_applied"] = isset($request->economic) && $request->economic == "on" ? "on" : "off";
        $setting["standard_shipping_is_applied"] = isset($request->standard) && $request->standard == "on" ? "on" : "off";
        $setting["normal_shipping_is_applied"] = isset($request->normal) && $request->normal == "on" ? "on" : "off";
        $setting["city_shipping"] = isset($request->city_shipping) && $request->city_shipping == "on" ? "on" : "off";
        // $setting["approval"] = isset($request->approval) && $request->approval =="on" ?  "on" : "off";

       $setting["approval"] = isset($request->approval) && $request->approval == "on" ? "1" : "0";

    //    $setting["approval"] = !empty($request->input('approval')) && ($request->input('approval') == 'on') ? '1' : '0';

        // $setting["vendor_approval"] = isset($request->vendor_approval) && $request->vendor_approval == "on" ? "on" : "off";
        $setting["vendor_approval"] = isset($request->vendor_approval) && $request->vendor_approval == "on" ? "1" : "0";
        // dd($request->all());
        // $setting["vendor_approval"] = isset($request->vendor_approval) ?  1 : 0;
        $setting["value_banner_alt"] = $request->value_banner_alt;
        $setting["value_banner_url"] = $request->value_banner_url;
        $setting["top_banner_alt"] = $request->top_banner_alt;
        $setting["top_banner_url"] = $request->top_banner_url;
        $setting["arrival_banner_alt"] = $request->arrival_banner_alt;
        $setting["arrival_banner_url"] = $request->arrival_banner_url;
        $setting["sale_with_us_alt"] = $request->sale_with_us_alt;
        $setting["sale_with_us_url"] = $request->sale_with_us_url;
        $setting["all_cat_page_banner_alt"] = $request->all_cat_page_banner_alt;
        $setting["all_cat_page_banner_url"] = $request->all_cat_page_banner_url;
        $setting["custom_css"] = $request->custom_css;
        $setting["company_discount"] = $request->company_discount;
        $setting["personal_discount"] = $request->personal_discount;
        $setting["order_commision"] = $request->order_commision;
        $setting["fedex_commision"] = $request->fedex_commision;
        $setting["icarry_commision"] = $request->icarry_commision;
        $setting["support_email"] = $request->support_email;
        $setting["delivery_charges"] = $request->delivery_charges;
        $setting["chatbot_number"] = $request->chatbot_number;

        // dd($setting);
        foreach ($setting as $key => $value) {
            if ($key == "logo" && $request->hasFile('logo')) {
                $image = $request->file('logo');
                $logo = time() . '.' .$image->getClientOriginalExtension();
                $destinationPath = 'images/logo';
                $image->move($destinationPath, $logo);
                Setting::updateOrCreate(
                    [
                        "name" => $key,
                    ],
                    [
                        "value" => $logo,
                    ]
                );

            }
            elseif ($key == "all_cat_page_banner" && $request->hasFile("all_cat_page_banner")) {
                $file = $request->all_cat_page_banner;
                $extension = $file->getClientOriginalExtension();
                $filename = time() . "." . $extension;
                $file->move("images", $filename);
                Setting::updateOrCreate(
                    [
                        "name" => $key,
                    ],
                    [
                        "value" => $filename,
                    ]
                );
            } else {
                if (!empty($value) || $value === 0 || $value === "0") {
                    Setting::updateOrCreate(
                        [
                            "name" => $key,
                        ],
                        [
                            "value" => $value,
                        ]
                    );
                }
            }
        }
        // dd($value); 

        
        // foreach ($setting as $key => $value) {
        //     if ($key == "logo" && $request->hasFile('logo')) {
        //                     $image = $request->file('logo');
        //                     $logo = time() . '.' .$image->getClientOriginalExtension();
        //                     $destinationPath = 'images/logo';
        //                     $image->move($destinationPath, $logo);
        //                     Setting::updateOrCreate(
        //                         [
        //                             "name" => $key,
        //                         ],
        //                         [
        //                             "value" => $logo,
        //                         ]
        //                     );
        //                 }
            
        //     elseif ($key == "all_cat_page_banner" && $request->hasFile("all_cat_page_banner")) {
        //                 $file = $request->all_cat_page_banner;
        //                 $extention = $file->getClientOriginalExtension();
        //                 $filename = time() . "." . $extention;
        //                 $file->move("images", $filename);
        //                 Setting::updateOrCreate(
        //                     [
        //                         "name" => $key,
        //                     ],
        //                     [
        //                         "value" => $filename,
        //                     ]
        //                 );
        //     } else {
        //         if ($value !== null ) {
        //             Setting::updateOrCreate(
        //                 [
        //                     "name" => $key,
        //                 ],
        //                 [
        //                     "value" => $value,
        //                 ]
        //             );
        //         }
        //     }
        // }   // foreach ($setting as $key => $value) {
           

            //     if ($key == "logo" && $request->hasfile('logo')) {
            //         $image = $request->file('logo');
            //         $logo = time() . '.' .$image->getClientOriginalExtension();
            //         $destinationPath = 'images/logo';
            //         $image->move($destinationPath, $logo);
            //         Setting::updateOrCreate(
            //             [
            //                 "name" => $key,
            //             ],
            //             [
            //                 "value" => $logo,
            //             ]
            //         );
            //     }
    
        
            //     if ($key == "all_cat_page_banner" && $request->hasfile("all_cat_page_banner")) {
            //         $file = $request->all_cat_page_banner;
            //         $extention = $file->getClientOriginalExtension();
            //         $filename = time() . "." . $extention;
            //         $file->move("images", $filename);
            //         Setting::updateOrCreate(
            //             [
            //                 "name" => $key,
            //             ],
            //             [
            //                 "value" => $filename,
            //             ]
            //         );
            //     }
    
               
            //     // if (isset($value)) { 
            //     if ($value) {
            //         Setting::updateOrCreate(
            //             [
            //                 "name" => $key,
            //             ],
            //             [
            //                 "value" => $value,
            //             ]
            //         );
            //     }
            // }
            // if ($key == "value_banner" && $request->hasfile("value_banner")) {
            //     $file = $request->value_banner;
            //     $extention = $file->getClientOriginalExtension();
            //     $filename = time() . "." . $extention;
            //     $file->move("images", $filename);
            //     Setting::updateOrCreate(
            //         [
            //             "name" => $key,
            //         ],
            //         [
            //             "value" => $filename,
            //         ]
            //     );
            // }

            // if ($key == "top_banner" && $request->hasfile("top_banner")) {
            //     $file = $request->top_banner;
            //     $extention = $file->getClientOriginalExtension();
            //     $filename = time() . "." . $extention;
            //     $file->move("images", $filename);
            //     Setting::updateOrCreate(
            //         [
            //             "name" => $key,
            //         ],
            //         [
            //             "value" => $filename,
            //         ]
            //     );
            // }

            // if ($key == "arrival_banner" && $request->hasfile("arrival_banner")) {
            //     $file = $request->arrival_banner;
            //     $extention = $file->getClientOriginalExtension();
            //     $filename = time() . "." . $extention;
            //     $file->move("images", $filename);
            //     Setting::updateOrCreate(
            //         [
            //             "name" => $key,
            //         ],
            //         [
            //             "value" => $filename,
            //         ]
            //     );
            // }

            // if ($key == "arab_value_banner" && $request->hasfile("arab_value_banner")) {
            //     $file = $request->arab_value_banner;
            //     $extention = $file->getClientOriginalExtension();
            //     $filename = time() . "." . $extention;
            //     $file->move("images", $filename);
            //     Setting::updateOrCreate(
            //         [
            //             "name" => $key,
            //         ],
            //         [
            //             "value" => $filename,
            //         ]
            //     );
            // }

            // if ($key == "arab_top_banner" && $request->hasfile("arab_top_banner")) {
            //     $file = $request->arab_top_banner;
            //     $extention = $file->getClientOriginalExtension();
            //     $filename = time() . "." . $extention;
            //     $file->move("images", $filename);
            //     Setting::updateOrCreate(
            //         [
            //             "name" => $key,
            //         ],
            //         [
            //             "value" => $filename,
            //         ]
            //     );
            // }

            // if ($key == "arab_arrival_banner" && $request->hasfile("arab_arrival_banner")) {
            //     $file = $request->arab_arrival_banner;
            //     $extention = $file->getClientOriginalExtension();
            //     $filename = time() . "." . $extention;
            //     $file->move("images", $filename);
            //     Setting::updateOrCreate(
            //         [
            //             "name" => $key,
            //         ],
            //         [
            //             "value" => $filename,
            //         ]
            //     );
            // }

            // if ($key == "sale_with_us" && $request->hasfile("sale_with_us")) {
            //     $file = $request->sale_with_us;
            //     $extention = $file->getClientOriginalExtension();
            //     $filename = time() . "." . $extention;
            //     $file->move("images", $filename);
            //     Setting::updateOrCreate(
            //         [
            //             "name" => $key,
            //         ],
            //         [
            //             "value" => $filename,
            //         ]
            //     );
            // }

            // if ($key == "arab_sale_with_us" && $request->hasfile("arab_sale_with_us")) {
            //     $file = $request->arab_sale_with_us;
            //     $extention = $file->getClientOriginalExtension();
            //     $filename = time() . "." . $extention;
            //     $file->move("images", $filename);
            //     Setting::updateOrCreate(
            //         [
            //             "name" => $key,
            //         ],
            //         [
            //             "value" => $filename,
            //         ]

            //     );

            // }

           

            // if ($key == "arab_all_cat_page_banner" && $request->hasfile("arab_all_cat_page_banner")) {
            //     $file = $request->arab_all_cat_page_banner;
            //     $extention = $file->getClientOriginalExtension();
            //     $filename = time() . "." . $extention;
            //     $file->move("images", $filename);
            //     Setting::updateOrCreate(
            //         [
            //             "name" => $key,
            //         ],
            //         [
            //             "value" => $filename,
            //         ]
            //     );
            // }

            // if ($key == "app_dashbooard_banner" && $request->hasfile("app_dashbooard_banner")) {
            //     $multiimage = [];
            //     foreach ($request->file('app_dashbooard_banner') as $image) {
            //         $imageName = uniqid().'.'.$image->getClientOriginalExtension();
            //         $image->move("images", $imageName);
            //         $multiimage[] = $imageName;
            //     }
            //     Setting::updateOrCreate(
            //         [
            //             "name" => $key,
            //         ],
            //         [
            //             "value" => json_encode($multiimage),
            //         ]
            //     );
            // }

            // if ($key == "app_store_banner" && $request->hasfile("app_store_banner")) {
            //     $storeimage = [];
            //     foreach ($request->file('app_store_banner') as $image) {
            //         $imageName = uniqid().'.'.$image->getClientOriginalExtension();
            //         $image->move("images", $imageName);
            //         $storeimage[] = $imageName;
            //     }
            //     Setting::updateOrCreate(
            //         [
            //             "name" => $key,
            //         ],
            //         [
            //             "value" => json_encode($storeimage),
            //         ]
            //     );
            // }
            // if (isset($value)) { 
           
        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function language(Request $request)
    {
        $d["title"] = "Web-settings";
        $d["setting"] = Setting::all();
        return view("admin.site-setting", $d);
    }

    public function currency(Request $request)
    {
        //
    }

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
        //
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



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function destroy($id)
    {
        //
    }

    // public function our_backup_database()
    // {
    //     $mysqlHostName = env('DB_HOST');
    //     $mysqlUserName = env('DB_USERNAME');
    //     $mysqlPassword = env('DB_PASSWORD');
    //     $dbName = env('DB_DATABASE');
    //     $backupName = "full_database_backup.sql";

    //     $connect = new \PDO("mysql:host=$mysqlHostName;dbname=$dbName;charset=utf8", "$mysqlUserName", "$mysqlPassword", array(\PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));

    //     $getAllTablesQuery = "SHOW TABLES";
    //     $statement = $connect->prepare($getAllTablesQuery);
    //     $statement->execute();
    //     $result = $statement->fetchAll();

    //     $output = '';
    //     foreach ($result as $tableRow) {
    //         $tableName = $tableRow[0];
    //         $showTableQuery = "SHOW CREATE TABLE $tableName";
    //         $statement = $connect->prepare($showTableQuery);
    //         $statement->execute();
    //         $showTableResult = $statement->fetchAll();

    //         foreach ($showTableResult as $showTableRow) {
    //             $output .= "\n\n" . $showTableRow["Create Table"] . ";\n\n";
    //         }

    //         $selectQuery = "SELECT * FROM $tableName";
    //         $statement = $connect->prepare($selectQuery);
    //         $statement->execute();
    //         $totalRows = $statement->rowCount();

    //         for ($count = 0; $count < $totalRows; $count++) {
    //             $singleResult = $statement->fetch(\PDO::FETCH_ASSOC);
    //             $tableColumnArray = array_keys($singleResult);
    //             $tableValueArray = array_values($singleResult);
    //             $output .= "\nINSERT INTO $tableName (";
    //             $output .= implode(", ", $tableColumnArray) . ") VALUES (";
    //             $output .= "'" . implode("','", $tableValueArray) . "');\n";
    //         }
    //     }

    //     $fileHandle = fopen($backupName, 'w+');
    //     fwrite($fileHandle, $output);
    //     fclose($fileHandle);

    //     header('Content-Description: File Transfer');
    //     header('Content-Type: application/octet-stream');
    //     header('Content-Disposition: attachment; filename=' . basename($backupName));
    //     header('Content-Transfer-Encoding: binary');
    //     header('Expires: 0');
    //     header('Cache-Control: must-revalidate');
    //     header('Pragma: public');
    //     header('Content-Length: ' . filesize($backupName));
    //     ob_clean();
    //     flush();
    //     readfile($backupName);
    //     unlink($backupName);
    // }

}