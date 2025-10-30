<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\Homepage;

use App\Models\PageMeta;

class HomepageController extends Controller
{
    public function store(Request $request)
    {
        // dd($request->all());
        $d["title"] = "Homepage";
        $content = [];
        $thumbbanner = [];
        $thumb_mob_banner = [];
        $thumb = [];
        if ($request->has("slider_image")) {
            $slider_image = $request->slider_image ?? $request->dark_slider_image ?? '';
            $loop = count($slider_image);
            $banner = $request->banner;
            $bottom_banner = $request->categorybanner_img;
            if ($slider_image) {
                for ($i = 0; $i < $loop; $i++) {
                    if (!empty($slider_image[$i]["image"])) {
                        $thumb[$i]["image"] = $this->uploadImage(
                            $slider_image[$i]["image"],
                            "image"
                        );
                    } 
                    else {
                        $thumb[$i]["image"] = $slider_image[$i]["image_prev"];
                    }
                    
                    if (!empty($slider_image[$i]["banner_mobile"])) {
                        $thumb[$i]["banner_mobile"] = $this->uploadImage(
                            $slider_image[$i]["banner_mobile"],
                            "banner_mobile"
                        );
                    }
                     else {
                        $thumb[$i]["banner_mobile"] = $slider_image[$i]["banner_mobile_prev"];
                    }
                    //dark mode image

                    if (!empty($slider_image[$i]["dark_image"])) {
                        $thumb[$i]["dark_image"] = $this->uploadImage(
                            $slider_image[$i]["dark_image"],
                            "dark_image"
                        );
                    } 
                    else {
                        $thumb[$i]["dark_image"] = $slider_image[$i]["dark_image_prev"];
                    }
                    
                    if (!empty($slider_image[$i]["dark_banner_mobile"])) {
                        $thumb[$i]["dark_banner_mobile"] = $this->uploadImage(
                            $slider_image[$i]["dark_banner_mobile"],
                            "dark_banner_mobile"
                        );
                    }
                     else {
                        $thumb[$i]["dark_banner_mobile"] = $slider_image[$i]["dark_banner_mobile_prev"];
                    }

                    // if (!empty($slider_image[$i]["banner_mobile"])) {
                    //     $thumb[$i]["banner_mobile"] = $this->uploadImage($slider_image[$i]["banner_mobile"], "banner_mobile");
                    // } elseif (isset($slider_image[$i]["banner_mobile_prev"])) {
                    //     $thumb[$i]["banner_mobile"] = $slider_image[$i]["banner_mobile_prev"];
                    // } else {
                    //     $thumb[$i]["image"] = $this->uploadImage($slider_image[$i]["image"], "image");
                    // }
                    
                    // if (isset($slider_image[$i]["id"])) {
                    //     $thumb[$i]["id"] = $slider_image[$i]["id"];
                    //     $thumb[$i]["slider_alt"] = $slider_image[$i]["slider_alt"];
                    // } else {
                    //     $thumb[$i]["id"] = "";
                    //     $thumb[$i]["slider_alt"] = "";
                    // }
                    $thumb[$i]["id"] = $slider_image[$i]["id"];
                    
                    $thumb[$i]["slider_alt"] = $slider_image[$i]["slider_alt"];
                }
                }
            }
            if ($request->has("banner")) {
            $banner = $request->banner;
            if ($banner) {
                $i = 0;
                foreach ($banner as $k => $file) {
                    if (!empty($banner[$k]["banner_mobile"])) {
                        $name =
                            uniqid() .
                            $banner[$k][
                                "banner_mobile"
                            ]->getClientOriginalName();

                        $banner[$k]["banner_mobile"]->move("img/slider", $name);

                        $thumb[$i]["banner_mobile"] = $name;
                    } else {
                        $thumb[$i]["banner_mobile"] = $file["image_banner"];
                    }
                    $i++;
                }
            }
        }


        if ($request->has("categorybanner_img")) {
            $bottom_banner = $request->categorybanner_img;
            if ($bottom_banner) {
                $i = 0;
                foreach ($bottom_banner as $k => $file) {
                    if (!empty($bottom_banner[$k]["banner_mobile"])) {
                        $name =
                            uniqid() .
                            $bottom_banner[$k][
                                "banner_mobile"
                            ]->getClientOriginalName();

                        $bottom_banner[$k]["banner_mobile"]->move("img/slider", $name);

                        $thumb[$i]["banner_mobile"] = $name;
                    } else {
                        $thumb[$i]["banner_mobile"] = $file["image_banner"];
                    }
                    $i++;
                }
            }
        }

        $thumb_sale = [];

        if ($request->has("sale_image")) {
            $files = $request->sale_image;
            if ($files) {
                $i = 0;
                foreach ($files as $file) {
                    if (!empty($file["image"])) {
                        $name =
                            uniqid() . $file["image"]->getClientOriginalName();

                        $file["image"]->move("img/slider", $name);

                        $thumb_sale[$i]["image"] = $name;
                    } else {
                        $thumb_sale[$i]["image"] = $file["sale_prev"];
                    }

                    if (!empty($file["image_arabic"])) {
                        $name_arab =
                            uniqid() .
                            $file["image_arabic"]->getClientOriginalName();

                        $file["image_arabic"]->move("img/slider", $name_arab);

                        $thumb_sale[$i]["arabic_image"] = $name_arab;
                    } else {
                        $thumb_sale[$i]["arabic_image"] =
                            $file["sale_arabic_prev"];
                    }

                    $thumb_sale[$i]["id"] = $file["id"];

                    $thumb_sale[$i]["sale_alt"] = $file["sale_alt"];

                    $i++;
                }
            }
        }

        $thumb_adv = "";

        if ($request->has("adv_img")) {
            $file = $request->adv_img;

            if ($request->has("adv_img")) {
                $name = uniqid() . $file->getClientOriginalName();

                $file->move("img/slider", $name);

                $thumb_adv = $name;
            }
        } else {
            $thumb_adv = $request->adv_img_prev;
        }

        $arab_thumb_adv = "";

        if ($request->has("arab_adv_img")) {
            if ($request->has("arab_adv_img")) {
                $file = $request->arab_adv_img;

                $arab_adv_name = uniqid() . $file->getClientOriginalName();

                $file->move("img/slider", $arab_adv_name);

                $arab_thumb_adv = $arab_adv_name;
            }
        } else {
            $arab_thumb_adv = $request->arab_adv_img_prev;
        }

        $thumb_banner = "";

        if ($request->has("banner_img")) {
            $file_banner = $request->banner_img;

            if ($request->has("banner_img")) {
                $name1 = uniqid() . $file_banner->getClientOriginalName();

                $file_banner->move("img/slider", $name1);

                $thumb_banner = $name1;
            }
        } else {
            $thumb_banner = $request->banner_img_prev;
        }
        
        // dark banner image
        $thumb_dark_banner = "";

        if ($request->hasFile("dark_banner_img")) {
            $file_banner = $request->dark_banner_img;

            if ($request->hasfile("dark_banner_img")) {
                $name1 = uniqid() . $file_banner->getClientOriginalName();

                $file_banner->move("img/slider", $name1);

                $thumb_dark_banner = $name1;
            }
        } else {
            $thumb_dark_banner = $request->dark_banner_img_prev;
        }


        $thumb_bottom_banner = "";

        if ($request->has("categorybanner_img")) {
            $file_banner = $request->categorybanner_img;

            if ($request->has("categorybanner_img")) {
                $name1 = uniqid() . $file_banner->getClientOriginalName();

                $file_banner->move("img/slider", $name1);

                $thumb_bottom_banner = $name1;
            }
        } else {
            $thumb_bottom_banner = $request->categorybanner_img_prev;
        }

        // dark categorybanner_img

        $thumb_dark_bottom_banner = "";

        if ($request->has("dark_categorybanner_img")) {
            $file_banner = $request->dark_categorybanner_img;

            if ($request->has("dark_categorybanner_img")) {
                $name1 = uniqid() . $file_banner->getClientOriginalName();

                $file_banner->move("img/slider", $name1);

                $thumb_dark_bottom_banner = $name1;
            }
        } else {
            $thumb_dark_bottom_banner = $request->dark_categorybanner_img_prev;
        }


        $arab_thumb_banner = "";

        if ($request->has("arab_banner_img")) {
            $file_banner_arab = $request->arab_banner_img;

            if ($request->has("arab_banner_img")) {
                $name1_arab =
                    uniqid() . $file_banner_arab->getClientOriginalName();

                $file_banner_arab->move("img/slider", $name1_arab);

                $arab_thumb_banner = $name1_arab;
            }
        } else {
            $arab_thumb_banner = $request->arab_banner_img_prev;
        }

        $giftcard_image = "";

        if ($request->has("giftcard_image")) {
            $giftcard_image1 = $request->giftcard_image;

            if ($request->has("giftcard_image")) {
                $name1_gift =
                    uniqid() . $giftcard_image1->getClientOriginalName();

                $giftcard_image1->move("img/slider", $name1_gift);

                $giftcard_image = $name1_gift;
            }
        } else {
            $giftcard_image = $request->prev_arab_giftcard_image;
        }

        $right_side_banner = "";

        if ($request->has("right_side_banner")) {
            $right_side_banner1 = $request->right_side_banner;

            if ($request->has("right_side_banner")) {
                $name1_banner =
                    uniqid() . $right_side_banner1->getClientOriginalName();

                $right_side_banner1->move("img/slider", $name1_banner);

                $right_side_banner = $name1_banner;
            }
        } else {
            $right_side_banner = $request->prev_right_side_banner;
        }

        $arab_giftcard_image = "";

        if ($request->has("arab_giftcard_image")) {
            $arab_gift_img = $request->arab_giftcard_image;

            if ($request->has("arab_giftcard_image")) {
                $name1_gift_aarab =
                    uniqid() . $arab_gift_img->getClientOriginalName();

                $arab_gift_img->move("img/slider", $name1_gift_aarab);

                $arab_giftcard_image = $name1_gift_aarab;
            }
        } else {
            $arab_giftcard_image = $request->prev_arab_giftcard_image;
        }

        $content["content"] = $request->input("content");

        $content["slider"] = $thumb;

        $content["banner_img"] = $thumb_banner;

        $content["dark_banner_img"] = $thumb_dark_banner;

        $content["categorybanner_img"] = $thumb_bottom_banner;

        $content["dark_categorybanner_img"] = $thumb_dark_bottom_banner;

        // $content["arab_banner_img"] = $arab_thumb_banner;

        $content["sale_banner_alt_tag"] = $request->sale_banner_alt_tag;

        $content["category_banner_alt_tag"] = $request->category_banner_alt_tag;

        // $content["adv_alt_tag"] = $request->adv_alt_tag;
        $content["sale_banner_url"] = $request->sale_banner_url;

        $content["category_banner_url"] = $request->category_banner_url;

        $homepage = Homepage::updateOrCreate(
            [
                "id" => $request->id,
            ],

            [
                "title" => $request->input("title"),

                "content" => json_encode($content),
            ]
        );

        $metaarray = [
            "Pagemeta_title" => $request->input("page_title"),

            "Pagemeta_details" => $request->input("page_details"),

            "new_product_url" => $request->input("new_product_url"),

            "best_seller_url" => $request->input("best_seller_url"),
        ];

        foreach ($metaarray as $key => $vl) {
            if (!empty($vl)) {
                $homepage = PageMeta::where(
                    "page_id",
                    "=",
                    $request->id
                )->updateOrCreate(
                    [
                        "page_id" => $request->id,

                        "key" => $key,
                    ],
                    [
                        "value" => $vl,
                    ]
                );
            }
        }

        if ($request->id) {
            $sussus = "Home Page Updated Successfully";
        } else {
            $sussus = "Home Page Added Successfully";
        }
        return redirect("dashboard/homepage/1/edit")->with([
            "sussus" => $sussus,
        ]);

        //return redirect('dashboard/homepage/1/edit');
    }

    /**


     * Display the specified resource.

     * * @param  int  $id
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
        $d["homepage"] = Homepage::findorfail($id);

        $homepage_content = Homepage::findorfail($id);

        $d["homepage_content"] = json_decode($homepage_content);

        $page_id = $id;

        $d["title"] = "Homepage";

        $d["setting"] = PageMeta::where("page_id", "=", $id)->first();

        $d["data"] = $this->getPageMeta($page_id);

        return view("admin/homepage/add", $d);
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

    public function destroy(string $id)
    {
        //

        $home = Homepage::findorfail($id);
        $home->delete();
        return view("admin/homepage/add");
        
    }
}
