<?php

namespace App\Http\Controllers\editor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\CctvbuilderCategory;
use App\Category;
use App\Subcategory;
use Toastr;
use DB;
class CctvbuildercategoryController extends Controller
{
    public function subcategory(Request $request)
    {
        $category = DB::table("subcategories")
            ->where("category_id", $request->category_id)
            ->pluck('subcategoryName', 'id');
        return response()->json($category);
    }
    public function index(){
        return view('backEnd.cctvbuildercat.add');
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
        $uploadPath = 'public/uploads/cctv-builder/category/';
        $file->move($uploadPath,$name);
        $fileUrl =$uploadPath.$name;

        $store_data                    = new CctvbuilderCategory();
        $store_data->component_name    = $request->name;
        $store_data->slug              = strtolower(str_replace(array(" ","/",), "-", $request->name));
        $store_data->category_id       = $request->category_id;
        $store_data->subcategory_id    = $request->subcategory_id;        
        $store_data->image             = $fileUrl;
        $store_data->type              = $request->type;
        $store_data->status            = $request->status;
        $store_data->save();
        Toastr::success('message', 'Cctvbuilder category add successfully!');
        return redirect('/editor/cctv-builder/category/manage');
    }
    public function manage(){
        $show_data = CctvbuilderCategory::get();
        return view('backEnd.cctvbuildercat.manage',compact('show_data'));
    }
     public function edit($id){
        $edit_data = CctvbuilderCategory::find($id);
        $category = Category::where('status', 1)->get();
        $categoryId = CctvbuilderCategory::find($id)->category_id;
        $subcategory = Subcategory::where('category_id', '=', $categoryId)->get();
        return view('backEnd.cctvbuildercat.edit',compact('edit_data','category','subcategory'));
    }
      public function update(Request $request){

        $update_data                     =   CctvbuilderCategory::find($request->hidden_id);
        $update_image = $request->file('image');
        if ($update_image) {
            $file = $request->file('image');
            
            $name = time().'-'.$file->getClientOriginalName();
            $uploadPath = 'public/uploads/cctv-builder/category/';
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
        Toastr::success('message', 'Cctvbuilder category Update successfully!');
        return redirect('editor/cctv-builder/category/manage');
    }

    public function inactive(Request $request){
        $unpublish_data = CctvbuilderCategory::find($request->hidden_id);
        $unpublish_data->status = 0;
        $unpublish_data->save();
        Toastr::success('message', 'Cctvbuilder category active successfully!');
        return redirect('/editor/cctv-builder/category/manage');
    }

    public function active(Request $request){
        $publishId = CctvbuilderCategory::find($request->hidden_id);
        $publishId->status=1;
        $publishId->save();
        Toastr::success('message', 'Cctvbuilder category active successfully!');
        return redirect('/editor/cctv-builder/category/manage');
    }
}
