<?php

namespace App\Http\Controllers\editor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;
use App\Pcbuildercategory;
use App\Category;
use App\Subcategory;
use DB;
class PcbuildercategoryController extends Controller
{
    public function subcategory(Request $request)
    {
        $category = DB::table("subcategories")
            ->where("category_id", $request->category_id)
            ->pluck('subcategoryName', 'id');
        return response()->json($category);
    }
    public function index(){
        return view('backEnd.pcbuildercat.add');
    }
    
    public function store(Request $request){
        $this->validate($request,[
            'name'=>'required',
            'category_id'=>'required',
            'status'=>'required',
        ]);
        // image upload
        $file = $request->file('image');
        $name = time().'-'.$file->getClientOriginalName();
        $uploadPath = 'public/uploads/pc-builder/category/';
        $file->move($uploadPath,$name);
        $fileUrl =$uploadPath.$name;

        $store_data                    = new Pcbuildercategory();
        $store_data->component_name    = $request->name;
        $store_data->slug              = strtolower(str_replace(array(" ","/",), "-", $request->name));
        $store_data->category_id       = $request->category_id;
        $store_data->subcategory_id    = $request->subcategory_id;        
        $store_data->image             = $fileUrl;
        $store_data->type              = $request->type;
        $store_data->status            = $request->status;
        $store_data->save();
        Toastr::success('message', 'Pcbuilder category add successfully!');
        return redirect('/editor/pc-builder/category/manage');
    }
    public function manage(){
        $show_data = Pcbuildercategory::get();
        return view('backEnd.pcbuildercat.manage',compact('show_data'));
    }
     public function edit($id){
        $edit_data = Pcbuildercategory::find($id);
        $category = Category::where('status', 1)->get();
        $categoryId = Pcbuildercategory::find($id)->category_id;
        $subcategory = Subcategory::where('category_id', '=', $categoryId)->get();
        return view('backEnd.pcbuildercat.edit',compact('edit_data','category','subcategory'));
    }
      public function update(Request $request){

        $update_data                     =   Pcbuildercategory::find($request->hidden_id);
        $update_image = $request->file('image');
        if ($update_image) {
            $file = $request->file('image');
            
            $name = time().'-'.$file->getClientOriginalName();
            $uploadPath = 'public/uploads/pc-builder/category/';
            $file->move($uploadPath,$name);
            $fileUrl =$uploadPath.$name;
        }else{
            $fileUrl = $update_data->image;
        }

        $update_data->component_name     =    $request->name;
        $update_data->slug               =    strtolower(str_replace(array(" ","/",), "-", $request->name));
        $update_data->category_id        =    $request->category_id;
        $update_data->subcategory_id     =    $request->subcategory_id;        
        $update_data->type               =    $request->type;
        $update_data->image              =    $fileUrl;
        $update_data->status             =    $request->status;
        $update_data->save();
        Toastr::success('message', 'Pcbuilder category Update successfully!');
        return redirect('editor/pc-builder/category/manage');
    }

    public function inactive(Request $request){
        $unpublish_data = Pcbuildercategory::find($request->hidden_id);
        $unpublish_data->status = 0;
        $unpublish_data->save();
        Toastr::success('message', 'Pcbuilder category active successfully!');
        return redirect('/editor/pc-builder/category/manage');
    }

    public function active(Request $request){
        $publishId = Pcbuildercategory::find($request->hidden_id);
        $publishId->status=1;
        $publishId->save();
        Toastr::success('message', 'Pcbuilder category active successfully!');
        return redirect('/editor/pc-builder/category/manage');
    }
}
