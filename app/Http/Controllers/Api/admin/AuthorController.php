<?php

namespace App\Http\Controllers\Admin;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Controllers\Controller;
use App\Models\BlogsCategory;
use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Category;
use App\Models\User;
use App\Models\Author;
use App\Models\Role;

use Gate;
use Auth;
use DB;


class AuthorController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('user_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "Author";
        $buton_name = "Add New";
        $pagination = 10;
        if (isset($_GET['paginate'])) {
            $pagination = $_GET['paginate'];
        }
        $q = User::select('*')->orderBy('id', 'DESC')->whereHas('roles', function ($q) {
            $q->where('id', '=', 13);

        });
        if ($request->search) {
            $q->where('id', 'like', "%$request->search%");
            $q->Orwhere('name', 'like', "%$request->search%");
            $q->Orwhere('email', 'like', "%$request->search%");

        }
        $users = $q->paginate($pagination)->withQueryString();
        return view('admin.author.index', compact('users', 'title', 'buton_name'));
        //return view('admin.author.index');
    }

    public function create()
    {
        abort_if(Gate::denies('role_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $roles = Role::all()->pluck('title', 'id');
        $d['cat'] = Category::all();
        //$d['vendor'] = User::join('role_user', 'role_user.user_id', '=', 'users.id')->where('role_user.role_id','=',3)->get();
        //dd( $d['cat']);

        $title = ' Roles';

        return view('admin.author.create', $d, compact('title', 'roles'));
        //return view('admin.author.create');
        // abort_if(Gate::denies('user_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        //  $category = Category::where('parent_id',false)->get();

        //  $permissions = Role::all()->pluck('title', 'id');

        //  $title = "author Add";

        //  $roles = Role::all()->pluck('title', 'id');

        //  return view('admin.author.create', compact('roles','title','permissions'));


    }

    public function store(Request $request)
    {


        //dd($request->all());

        $author = User::updateOrCreate(
            ['id' => $request->id],
            [

                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'cat_id' => $request->category ?? '',
                'description' => $request->description,
                'category_image' => $request->category_image,
                'profile_image' => $request->profile_image,



            ]
        );
        // $author->category()->sync($request->input('category'));
        // DB::table('user_user_category')->insert([
        //     'user_vendor_category_id'   =>  $request->input('category'),
        //     'user_id'   =>  $author->id,
        // ]);
        //dd($author);
        if ($request->profile_image) {
            $file = $request->profile_image;
            $destinationPath = 'user-profile';
            $name1 = time() . '-' . $file->getClientOriginalName();
            $file->move($destinationPath, $name1);
            $author->profile_image = $name1 ?? '';
            $author->save();
        }
        if ($request->category_image) {
            $file = $request->category_image;
            $destinationPath = 'user-profile';
            $name = time() . '-' . $file->getClientOriginalName();
            $file->move($destinationPath, $name);
            $author->category_image = $name ?? '';
            $author->save();
        }
        $author->roles()->sync($request->input('role'));
        if ($request->id) {
            $sussus = 'Author Updated Successfully';
        } else {
            $sussus = 'Author Added Successfully';
        }
        return redirect()->route('dashboard.author.index')->with(['sussus' => $sussus]);




    }

    public function edit($id)
    {

        //return$id;
        abort_if(Gate::denies('user_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "Author Edit";
        $roles = Role::all()->pluck('title', 'id');
        //$d['blogcat']=BlogsCategory::findorfail($id);
        // dd($roles);
        //dd($roles);
        //$category = Category::where('parent_id',false)->get();
        $user = User::findOrFail($id);
        // dd($user);
        $user->load('roles');
        return view('admin.author.create', compact('roles', 'user', 'title'));



        // abort_if(Gate::denies('user_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        //  $title = 'Roles';

        // $role = Role::findOrFail($id);

        // $role->load('permissions');

        //  $permissions = Permission::all()->pluck('title', 'id');

        // return view('admin.author.create', compact('role','title','permissions'));
    }

    public function update(UpdateRoleRequest $request, Role $role)
    {


    }

    public function show(Role $role)
    {
        // abort_if(Gate::denies('role_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        // $role->load('permissions');

        // return view('admin.roles.show', compact('role'));
    }

    public function destroy($id)
    {
        //echo"helloo";
        // abort_if(Gate::denies('role_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        // $role = Role::findOrFail($id);

        // $role->delete();
        // if($role)
        // {
        //     $delete ='Role Delete Successfully';
        // }
        // return redirect()->route('dashboard.roles.index')->with(['delete'=>$delete]);
        //return back();
        abort_if(Gate::denies('user_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $user = User::findOrFail($id);
        $user_role = DB::table('role_user')->where('user_id', $id)->delete();
        $user->delete();
        if ($user) {
            $delete = 'Author Delete Successfully';
        }
        return redirect()->route('dashboard.author.index')->with(['delete' => $delete]);

    }

    public function massDestroy(MassDestroyRoleRequest $request)
    {
        // Role::whereIn('id', request('ids'))->delete();

        // return response(null, Response::HTTP_NO_CONTENT);

    }
}
