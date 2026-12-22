<?php

namespace App\Http\Controllers\editor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;
use App\AttributeCategory;
use App\Attribute;
use App\Category;
class CategoryController extends Controller
{
    public function index(){
        $attributes = Attribute::where('status',1)->get();
    	return view('backEnd.category.add',compact('attributes'));
    }
    public function store(Request $request){
    	$this->validate($request,[
            'name'=>'required',
    		'status'=>'required',
    	]);

        // image upload
        
        $file = $request->file('image');
        if($file != NULL){
        $name = time().'-'.$file->getClientOriginalName();
        $uploadPath = 'public/uploads/category/';
        $file->move($uploadPath,$name);
        $fileUrl =$uploadPath.$name;
        }else{
            $fileUrl = NULL;
        }
        

    	$store_data            = new Category();
    	$store_data->name      = $request->name;
        $store_data->image     = $fileUrl;
        $store_data->slug      = strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '',preg_replace('/\s+/', '-', $request->name)));
        $store_data->frontProduct    = $request->frontProduct;
        $store_data->featured    = $request->featured;
    	$store_data->status    = $request->status;
    	$store_data->save();

        $store_data->attributes()->attach($request->attribute, ['category_id' => $store_data->id]);
        
    	Toastr::success('message', 'Category add successfully!');
    	return redirect('/editor/category/manage');
    }
    public function manage(){
    	$show_data = Category::orderBy('id','DESC')->get();
    	return view('backEnd.category.manage',['show_data'=>$show_data]);
    }
    public function edit($id){
        $edit_data  =   Category::find($id);
        $attributes =   Attribute::where('status',1)->get();
        $selectattributes =   AttributeCategory::where('category_id',$id)->get();
        return view('backEnd.category.edit',compact('edit_data','attributes','selectattributes'));
    }

    public function update(Request $request){
        $update_data           =   Category::find($request->hidden_id);
        $update_image = $request->file('image');
        if ($update_image) {
           $file = $request->file('image');
            
            $name = time().'-'.$file->getClientOriginalName();
            $uploadPath = 'public/uploads/category/';
            $file->move($uploadPath,$name);
            $fileUrl =$uploadPath.$name;
        }else{
            $fileUrl = $update_data->image;
        }

        $update_data->name              =    $request->name;
        $update_data->slug              =    strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '',preg_replace('/\s+/', '-', $request->name)));
        $update_data->image             =    $fileUrl;
        $update_data->frontProduct      =    $request->frontProduct;
        $update_data->featured          =    $request->featured;
        $update_data->status            =    $request->status;
        $update_data->save();

        $cattribute = collect($request->attribute)->mapWithKeys(function ($cattribute) use ($request) {
            return [$cattribute => ['category_id' =>$request->hidden_id ]];
        });
        $update_data->attributes()->sync($cattribute);
        Toastr::success('message', 'Category Update successfully!');
        return redirect('editor/category/manage');
    }
    public function inactive(Request $request){
        $Unpublished_data           =   Category::find($request->hidden_id);
        $Unpublished_data->status   =   0;
        $Unpublished_data->save();
        Toastr::success('message', 'Category inactive successfully!');
        return redirect('editor/category/manage');   
    }
    public function active(Request $request){
        $published_data         =   Category::find($request->hidden_id);
        $published_data->status =   1;
        $published_data->save();
        Toastr::success('message', 'Category active successfully!');
        return redirect('editor/category/manage');   
    }
    public function menusort($id){
        $change_level =   Category::find($id);
        return view('backEnd.category.menusort',compact('change_level'));
    }

    public function menusortupdate(Request $request){

        $update_level           =   Category::find($request->hidden_id);
        $old_level              =   Category::where('level',$request->level)->first();
        $old_level->level       =    $update_level->level;
        $old_level->save();
        $update_level->name     =    $request->name;
        $update_level->slug     =   strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '',preg_replace('/\s+/', '-', $request->name)));
        $update_level->level    =    $request->level;
        $update_level->status   =    $request->status;
        $update_level->save();

        
        Toastr::success('message', 'Category Update successfully!');
        return redirect('editor/category/manage');
    }
   
}
