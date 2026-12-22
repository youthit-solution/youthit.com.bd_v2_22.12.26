<?php

namespace App\Http\Controllers\editor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;
use App\Attribute;
use App\Category;
use App\AttributeCategory;
use App\Subcategory;
use DB;

class SubCategoryController extends Controller
{
     public function index(){
     	$category = Category::where('status',1)->get();
        $attributes = Attribute::where('status',1)->get();
    	return view('backEnd.subcategory.add',compact('category','attributes'));
    }
    public function store(Request $request){
    	$this->validate($request,[
            'subcategoryName'=>'required',
            'category_id'=>'required',
    		'status'=>'required',
    	]);
        // image upload
        
        $file = $request->file('image');
        if($file !=NULL){
        $name = time().'-'.$file->getClientOriginalName();
        $uploadPath = 'public/uploads/subcategory/';
        $file->move($uploadPath,$name);
        $fileUrl =$uploadPath.$name;
        }else{
            $fileUrl = NULL;
        }

    	$store_data                    = new Subcategory();
    	$store_data->subcategoryName   = $request->subcategoryName;
        $store_data->slug              = strtolower(str_replace(array(" ","/",), "-", $request->subcategoryName));
    	$store_data->category_id       = $request->category_id;
        $store_data->featured          = $request->featured;        
        $store_data->image             = $fileUrl;
    	$store_data->status            = $request->status;
    	$store_data->save();

        $store_data->attributes()->attach($request->attribute, ['subcategory_id' => $store_data->id]);
    	Toastr::success('message', 'SubCategory add successfully!');
    	return redirect('/editor/subcategory/manage');
    }
    public function manage(){
        $show_data = DB::table('categories')
            ->join('subcategories', 'categories.id', '=', 'subcategories.category_id')
            ->select('subcategories.*', 'categories.name')
            ->orderBy('id','DESC')
            ->get();
    	return view('backEnd.subcategory.manage',['show_data'=>$show_data]);
    }
     public function edit($id){
        $category = Category::where('status',1)->get();
        $edit_data = Subcategory::find($id);
        $attributes =   Attribute::where('status',1)->get();
        $selectattributes =   AttributeCategory::where('subcategory_id',$id)->get();
        return view('backEnd.subcategory.edit',compact('category','edit_data','attributes','selectattributes'));
    }
      public function update(Request $request){

        $update_data                     =   Subcategory::find($request->hidden_id);
        $update_image = $request->file('image');
        if ($update_image) {
            $file = $request->file('image');
            
            $name = time().'-'.$file->getClientOriginalName();
            $uploadPath = 'public/uploads/subcategory/';
            $file->move($uploadPath,$name);
            $fileUrl =$uploadPath.$name;
        }else{
            $fileUrl = $update_data->image;
        }

        $update_data->subcategoryName    =    $request->subcategoryName;
        $update_data->slug               =    strtolower(str_replace(array(" ","/",), "-", $request->subcategoryName));
        $update_data->category_id        =    $request->category_id;
        $update_data->featured           =    $request->featured;        
        $update_data->image              =    $fileUrl;
        $update_data->status             =    $request->status;
        $update_data->save();

        $cattribute = collect($request->attribute)->mapWithKeys(function ($cattribute) use ($request) {
            return [$cattribute => ['subcategory_id' =>$request->hidden_id ]];
        });
        $update_data->attributes()->sync($cattribute);

        Toastr::success('message', 'Subcategory Update successfully!');
        return redirect('editor/subcategory/manage');
    }

    public function inactive(Request $request){
        $unpublish_data = Subcategory::find($request->hidden_id);
        $unpublish_data->status = 0;
        $unpublish_data->save();
        Toastr::success('message', 'Subcategory active successfully!');
        return redirect('/editor/subcategory/manage');
    }

    public function active(Request $request){
        $publishId = Subcategory::find($request->hidden_id);
        $publishId->status=1;
        $publishId->save();
        Toastr::success('message', 'Subcategory active successfully!');
        return redirect('/editor/subcategory/manage');
    }

}
