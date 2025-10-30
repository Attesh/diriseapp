<?php



namespace App\Http\Controllers\admin;



use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\Blogs;

// use App\Models\BlogsCategory;
// use App\Models\BlogsTags;
// use App\Models\BlogComments;

use Auth;



class BlogController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index(Request $request)

    {

       

        $d['title'] = "Blogs";

        $d['buton_name'] = "ADD NEW";

         $pagination=10;

        if(isset($_GET['paginate'])){

            $pagination=$_GET['paginate'];

        }

           $q=Blogs::orderBy('id', 'DESC');

            if($request->search){

                $q->where('blogs.title', 'like', "%$request->search%");  

            }

             $d['blogs']=$q->paginate($pagination)->withQueryString();

        

        return view('admin/blog/index',$d);

    }



    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create()

    {

        $d['title'] = "Blog Create";
        $d['blog'] = Blogs::all();
        return view('admin/blog/add',$d);

    }



    /**

     * Store a newly created resource in storage.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return \Illuminate\Http\Response

     */

    public function store(Request $request)

    {

        $Blogs = Blogs::updateOrCreate(

            [

                'id' => $request->id

            ],

            [
            'title' => $request->title ?? '',
            'content' => $request->content ?? '',
            'type' => $request->type ?? '',

        ]);

        if($request->hasfile('blog_image'))

        {

            $file = $request->file('blog_image');

            $extention = $file->getClientOriginalExtension();

            $filename = time().'.'.$extention;

            $file->move('blog-image/', $filename);

            Blogs::where('id',$Blogs->id)->update([

                'blog_image' => $filename

            ]);

        }

        if($request->hasfile('blog_video'))

        {

            $file = $request->file('blog_video');

            $extention = $file->getClientOriginalExtension();

            $filename = time().'.'.$extention;

            $file->move('blog-video/', $filename);

            Blogs::where('id',$Blogs->id)->update([

                'blog_video' => $filename

            ]);

        }

        

        if($request->id)
            {
                $sussus = 'Blog Updated Successfully';
            }
            else
            {
                $sussus='Blog Added Successfully';
            }
            //return redirect()->route('dashboard.permissions.index')->with(['sussus'=>$sussus]);

            return redirect('/dashboard/blogs')->with(['sussus'=>$sussus]);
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

        

        $d['title'] = "Blog Create";

        $d['blogs']=Blogs::findorfail($id);
       
        return view('admin/blog/add',$d);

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
       
        $tax = Blogs::findOrFail($id);

        $tax->delete();
        if($tax)
        {
            $delete ='Blog Delete Successfully';
        }
        return redirect('/dashboard/blogs')->with(['delete'=>$delete]);
        //return back();

    }

}

