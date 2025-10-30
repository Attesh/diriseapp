<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyRoleRequest;
use App\Models\BlogsCategory;
use App\Models\LegalDocument;
use App\Models\ProductSponsor;
use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Category;
use App\Models\User;
use App\Models\Author;
use App\Models\Role;
use Illuminate\Support\Facades\File;
use Gate;
use Auth;
use DB;




class LegalDocumentController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('legal_document_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $title = "Legal-Documents";
        $buton_name = "Add New";
        $pagination=10;
        if(isset($_GET['paginate'])){
        $pagination=$_GET['paginate'];
       }
       $q = LegalDocument::select('*')->orderBy('id','DESC'); 
        if($request->search){
            $q->where('title', 'like', "%$request->search%");
                // ->orWhere('sponsor_type', 'like', "%$request->search%");
        }
        $users=$q->paginate($pagination)->withQueryString();
        // $vendor_type=VenderCategory::pluck('name')->first();
        return view('admin.legal-document.index', compact('users','buton_name'));       
    }

    public function create()
    {
        abort_if(Gate::denies('legal_document_add'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $legalDocument['document']=LegalDocument::all();
        return view('admin.legal-document.add',$legalDocument);

    }

    public function store(Request $request)
    {
        // $user = Auth::user();
       
        $rules = [
            'title' => 'required',
            'description' => 'required',
        ];
    
        if (!$request->id) {
            $rules['file'] = 'required|mimes:jpeg,bmp,png,gif,svg,pdf';
        } else {
            $rules['file'] = 'mimes:jpeg,bmp,png,gif,svg,pdf';
        }
        
        $request->validate($rules);    
       
        $data = [
            'title'   => $request->title,
            'description' => $request->description,
        ];
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = $file->getClientOriginalName();
            $name = $file->move('legal-document',$filename);
            $data['file'] = $filename;
        }
        $legalDocument = LegalDocument::updateOrCreate(
            ['id'=>$request->id],$data);

        $sussus = $request->id ? 'Legel Document Updated Successfully' : 'Legal Document Added Successfully';

        return redirect()->route('dashboard.legal-document.index')->with(['sussus'=>$sussus]);
    }

    public function edit($id)
    {
        abort_if(Gate::denies('legal_document_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $name = "Legal Document Edit";
        $user = LegalDocument::findOrFail($id); 
        return view('admin.legal-document.add',compact('name','user'));
        
    }


    public function show($id)
    {
        abort_if(Gate::denies('legal_document_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $userId = Auth::user()->id;
        $user['user'] = LegalDocument::where('id',$id)->first();
        if(!$user['user']) {
            return redirect()->back()->with('error', 'Invalid User');
        }
        return view('admin.legal-document.show',$user);
    }

    public function destroy($id)
    {
        
        abort_if(Gate::denies('legal_document_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $user = LegalDocument::findOrFail($id);
        $user->delete();
        if($user)
        {
            $delete ='Legal Document Delete Successfully';
        }
        return redirect()->route('dashboard.legal-document.index')->with(['delete'=>$delete]);

    }

 
}
