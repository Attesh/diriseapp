<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\Homepage;
use App\Models\WantToSell;

use App\Models\PageMeta;
use App\Models\WantToSellMeta;

class WantToSellController extends Controller
{
    // public function store(Request $request)
    // {
    //     $d["title"] = "Want To Sell";
    //     $content = [];
    //     $thumbbanner = [];
    //     $thumb_mob_banner = [];
    //     $thumb = [];
    //     if ($request->input("title")) {
    //         $slider_image = $request->title;
    //         $loop = count($slider_image);
    //         $banner = $request->banner;
    //         $bottom_banner = $request->categorybanner_img;
        
    //         if ($slider_image) {
    //             for ($i = 0; $i < $loop; $i++) {
    //                 // Save only the title field entered by admin
    //                 $thumb[$i]["title"] = $slider_image[$i]["title"];
    //                 $thumb[$i]["url"] = $slider_image[$i]["url"];
    //                 // $thumb[$i]["slider_alt"] = $slider_image[$i]["slider_alt"];
    //             }
    //         }
    //     }
        

    //     $content["content"] = $request->input("content");

    //     $content["slider"] = $thumb;

    //     $homepage = WantToSell::updateOrCreate(
    //         [
    //             "id" => $request->id,
    //         ],

    //         [
    //             // "title" => $request->input("title"),

    //             "content" => json_encode($content),
    //         ]
    //     );

    //     $metaarray = [
    //         "Pagemeta_title" => $request->input("page_title"),

    //         "Pagemeta_details" => $request->input("page_details"),

    //         "new_product_url" => $request->input("new_product_url"),

    //         "best_seller_url" => $request->input("best_seller_url"),
    //     ];

    //     foreach ($metaarray as $key => $vl) {
    //         if (!empty($vl)) {
    //             $homepage = WantToSellMeta::where(
    //                 "page_id",
    //                 "=",
    //                 $request->id
    //             )->updateOrCreate(
    //                 [
    //                     "page_id" => $request->id,

    //                     "key" => $key,
    //                 ],
    //                 [
    //                     "value" => $vl,
    //                 ]
    //             );
    //         }
    //     }

    //     if ($request->id) {
    //         $sussus = "Want To Sell Updated Successfully";
    //     } else {
    //         $sussus = "Want To Sell Added Successfully";
    //     }
    //     return redirect("dashboard/want-to-sell/1/edit")->with([
    //         "sussus" => $sussus,
    //     ]);

    //     //return redirect('dashboard/homepage/1/edit');
    // }

    public function store(Request $request)
    {
        // Initialize an array to store the content data
        $content = [];
    
        // Process slider images
        $sliderImages = $request->input('slider_image');
        $slider = [];
        if ($sliderImages) {
            foreach ($sliderImages as $index => $image) {
                $title = isset($image['title']) ? $image['title'] : '';
                $url = isset($image['url']) ? $image['url'] : '';
                
                $logoPath = 'img/slider/'; // Default path for logo
                
                if ($request->hasFile('slider_image.' . $index . '.logo')) {
                    $logo = $request->file('slider_image.' . $index . '.logo');
                    $logoFileName = uniqid('logo_') . '.' . $logo->getClientOriginalExtension();
                    $logo->move(public_path('img/slider/'), $logoFileName);
                    $logoPath = $logoFileName;
                } else {
                    if (isset($image['logo'])) {
                        $logoPath = $image['logo'];
                    }
                }
                
                $slider[] = [
                    'title' => $title,
                    'url' => $url,
                    'logo' => $logoPath,
                ];
            }
            

            // foreach ($sliderImages as $image) {
            //     $logoPath = 'img/slider/';
            //     if ($request->hasFile('slider_image.' . $image . '.logo')) {
            //         return 'helo';
            //         $logo = $request->file('slider_image.' . $image . '.logo');
            //         // Generate a unique filename for the logo
            //         $logoFileName = uniqid('logo_') . '.' . $logo->getClientOriginalExtension();
            //         // Store the logo file in the specified directory
            //         $logo->move(public_path('img/slider/'), $logoFileName);
            //         // Update the logo path
            //         $logoPath = 'img/slider/' . $logoFileName;
            //     }

            //     $slider[] = [
            //         'title' => $image['title'],
            //         'url' => $image['url'],
            //         'logo' =>  $logoPath,
            //     ];
            // }
        }
    
        // Populate the content array with slider data
        $content['slider'] = $slider;

        // return $content;
        $feesCharges = $request->input('slider_charges');
        $fee = [];
    
        if ($feesCharges) {
            foreach ($feesCharges as $charge) {
                $fee[] = [
                    'fees' => $charge['fees'],
                    'fees_for' => $charge['fees_for'],
                    'fees_title' => $charge['fees_title'],
                    'fees_content' => $charge['fees_content'],
                ];
            }
        }
        $content['slider_fees'] = $fee;
    
        // Update or create the WantToSell instance
        WantToSell::updateOrCreate(
            ['id' => $request->input('id')],
            ['content' => json_encode($content)]
        );
    
        // Redirect back with success message
        if ($request->input('id')) {
            $message = 'Want To Sell Updated Successfully';
        } else {
            $message = 'Want To Sell Added Successfully';
        }
        return redirect("dashboard/want-to-sell/1/edit")->with([
            "sussus" => $message,
        ]);
        // return redirect()->route('dashboard.want-to-sell.edit', ['id' => 1])->with('success', $message);
    }

    // public function store(Request $request)
    // {
    //     // Retrieve the title
    //     $title = $request->input("title") ?? NULL;
        
    //     // Retrieve the content
    //     $content = $request->input("content") ?? NULL;

    //     // Retrieve the slider images
    //     $slider_images = $request->input("slider_image");

    //     // Process and save the slider images
    //     $thumbs = [];
    //     if (!empty($slider_images)) {
    //         foreach ($slider_images as $image) {
    //             $thumbs[] = [
    //                 "title" => $image["title"],
    //                 "url" => $image["url"]
    //             ];
    //         }
    //     }
    //     // Prepare the content array
    //     $content_data = [
    //         "content" => $content,
    //         "slider" => $thumbs
    //     ];

    //     // Update or create the WantToSell instance
    //     $wantToSell = WantToSell::updateOrCreate(
    //         ["id" => $request->id],
    //         ["content" => json_encode($content_data)]
    //     );

    //     // Handle meta data update or creation
    //     // (Please ensure this part is properly configured based on your requirements)

    //     // Redirect back with success message

    //     if ($request->id) {
    //         $sussus = "Want To Sell Updated Successfully";
    //     } else {
    //         $sussus = "Want To Sell Added Successfully";
    //     }
    //     return redirect("dashboard/want-to-sell/1/edit")->with([
    //         "sussus" => $sussus,
    //     ]);
    //     // return redirect()->route('dashboard.want-to-sell.edit', ['id' => 1])->with('success', 'Want To Sell added successfully.');
    // }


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
        $d["homepage"] = WantToSell::findorfail($id);

        $homepage_content = WantToSell::findorfail($id);

        $d["homepage_content"] = json_decode($homepage_content);

        $page_id = $id;

        $d["title"] = "Want To Sell";

        $d["setting"] = WantToSellMeta::where("page_id", "=", $id)->first();

        $d["data"] = $this->getPageMeta($page_id);

        return view("admin/want-to-sell/add", $d);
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

    public function uploadImage($file, $type)
    {
        //

        // $name = time().'.'.$file->extension();

        $name = uniqid() . $file->getClientOriginalName();

        $file->move("img/slider", $name);

        return $name;
    }

    public function destroy($id)
    {
        //
    }
}
