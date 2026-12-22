<?php

namespace App\Http\Controllers\editor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;
use App\Subcategory;
use App\Childcategory;
use App\Attribute;
use App\AttributeCategory;
use DB;
class ChildCategoryController extends Controller
{
    public function index(){
     	$subcategory = Subcategory::where('status',1)->get();
        $attributes  = Attribute::where('status',1)->get();
    	return view('backEnd.childcategory.add',compact('subcategory','attributes'));
    }
    public function store(Request $request){
    	$this->validate($request,[
            'childcategoryName'=>'required',
            'subcategory_id'=>'required',
    		'status'=>'required',
    	]);

        // image upload
        
        $file = $request->file('image');
        if($file !=NULL){
        $name = time().'-'.$file->getClientOriginalName();
        $uploadPath = 'public/uploads/childcategory/';
        $file->move($uploadPath,$name);
        $fileUrl =$uploadPath.$name;
        }else{
            $fileUrl = NULL;
        }

    	$store_data                      =  new Childcategory();
    	$store_data->childcategoryName   =  $request->childcategoryName;
        $store_data->slug                =  strtolower(str_replace(array(" ","/",), "-", $request->childcategoryName));
    	$store_data->subcategory_id      =  $request->subcategory_id;      
        $store_data->image               =  $fileUrl;
        $store_data->featured            =  $request->featured;
    	$store_data->status              =  $request->status;
    	$store_data->save();

        $store_data->attributes()->attach($request->attribute, ['childcategory_id' => $store_data->id]);

    	Toastr::success('message', 'child category add successfully!');
    	return redirect('/editor/childcategory/manage');
    }
    public function manage(){
        $show_data = DB::table('childcategories')
            ->join('subcategories', 'childcategories.subcategory_id', '=', 'subcategories.id')
            ->select('childcategories.*', 'subcategories.subcategoryName')
            ->orderBy('id','DESC')
            ->get();
    	return view('backEnd.childcategory.manage',['show_data'=>$show_data]);
    }
    public function edit($id){
        $subcategory = Subcategory::where('status',1)->get();
        $edit_data = Childcategory::find($id);
        $attributes =   Attribute::where('status',1)->get();
        $selectattributes =   AttributeCategory::where('childcategory_id',$id)->get();
        return view('backEnd.childcategory.edit',compact('subcategory','edit_data','attributes','selectattributes'));
    }
    public function update(Request $request){
        $update_data                     =   Childcategory::find($request->hidden_id);

        $update_image = $request->file('image');
        if ($update_image) {
            $file = $request->file('image');
            
            $name = time().'-'.$file->getClientOriginalName();
            $uploadPath = 'public/uploads/childcategory/';
            $file->move($uploadPath,$name);
            $fileUrl =$uploadPath.$name;
        }else{
            $fileUrl = $update_data->image;
        }

        $update_data->childcategoryName  =    $request->childcategoryName;
        $update_data->slug               =    strtolower(str_replace(array(" ","/",), "-", $request->childcategoryName));
        $update_data->subcategory_id     =    $request->subcategory_id;
        $update_data->featured           =    $request->featured;     
        $update_data->image              =    $fileUrl;
        $update_data->status             =    $request->status;
        $update_data->save();

        $cattribute = collect($request->attribute)->mapWithKeys(function ($cattribute) use ($request) {
            return [$cattribute => ['childcategory_id' =>$request->hidden_id ]];
        });
        $update_data->attributes()->sync($cattribute);
        Toastr::success('message', 'Child Category Update successfully!');
        return redirect('editor/childcategory/manage');
    }

    public function inactive(Request $request){
        $unpublish_data = Childcategory::find($request->hidden_id);
        $unpublish_data->status=0;
        $unpublish_data->save();
        Toastr::success('message', 'child category active successfully!');
        return redirect('/editor/childcategory/manage');
    }

    public function active(Request $request){
        $publishId = Childcategory::find($request->hidden_id);
        $publishId->status=1;
        $publishId->save();
        Toastr::success('message', 'Child category active successfully!');
        return redirect('/editor/childcategory/manage');
    }

}
