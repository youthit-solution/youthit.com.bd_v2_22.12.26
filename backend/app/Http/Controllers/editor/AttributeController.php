<?php

namespace App\Http\Controllers\editor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\AttributeValue;
use App\Attribute;
use Toastr;
class AttributeController extends Controller
{
    public function index(){
        return view('backEnd.attribute.add');
    }
    public function store(Request $request){
        $this->validate($request,[
            'name'=>'required',
            'status'=>'required',
        ]);

        $store_data            = new Attribute();
        $store_data->name      = $request->name;
        $store_data->slug      = strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '',preg_replace('/\s+/', '-', $request->name)));
        $store_data->status    = $request->status;
        $store_data->save();
        Toastr::success('message', 'Attribute add successfully!');
        return redirect('/editor/attribute/manage');
    }
    public function manage(){
        $show_data = Attribute::orderBy('id','DESC')->get();
        return view('backEnd.attribute.manage',['show_data'=>$show_data]);
    }
    public function edit($id){
        $edit_data =   Attribute::find($id);
        return view('backEnd.attribute.edit',[
            'edit_data'=>$edit_data
        ]);
    }

    public function update(Request $request){
        $update_data           =   Attribute::find($request->hidden_id);
        $update_data->name              =    $request->name;
        $update_data->slug              =    strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '',preg_replace('/\s+/', '-', $request->name)));
        $update_data->status            =    $request->status;
        $update_data->save();
        Toastr::success('message', 'Attribute Update successfully!');
        return redirect('editor/attribute/manage');
    }
    public function inactive(Request $request){
        $Unpublished_data           =   Attribute::find($request->hidden_id);
        $Unpublished_data->status   =   0;
        $Unpublished_data->save();
        Toastr::success('message', 'Attribute inactive successfully!');
        return redirect('editor/attribute/manage');   
    }
    public function active(Request $request){
        $published_data         =   Attribute::find($request->hidden_id);
        $published_data->status =   1;
        $published_data->save();
        Toastr::success('message', 'Attribute active successfully!');
        return redirect('editor/attribute/manage');   
    }
    public function attrinactive(Request $request){
        $Unpublished_data           =   AttributeValue::find($request->hidden_id);
        $Unpublished_data->status   =   0;
        $Unpublished_data->save();
        Toastr::success('message', 'Attribute value inactive successfully!');
        return redirect()->back();   
    }
    public function attractive(Request $request){
        $published_data         =   AttributeValue::find($request->hidden_id);
        $published_data->status =   1;
        $published_data->save();
        Toastr::success('message', 'Attribute value active successfully!');
        return redirect()->back();   
    }
    public function value($id){
        $attribute = Attribute::find($id);
        $show_data = AttributeValue::where('attribute_id',$id)->orderBy('name','ASC')->get();
        return view('backEnd.attribute.value',compact('show_data','attribute'));
    }
    public function valuesave(Request $request){
        $this->validate($request,[
            'name'=>'required',
        ]);
        $store_data                 = new AttributeValue();
        $store_data->name           = $request->name;
        $store_data->attribute_id   = $request->hidden_id;
        $store_data->save();
        Toastr::success('message', 'Attribute value add successfully!');
        return redirect()->back();
    }
    
    public function valueedit($id){
        $attribute_value = AttributeValue::find($id);
        $attribute       = Attribute::find($attribute_value->attribute_id);
        $show_data = AttributeValue::where('attribute_id',$attribute_value->attribute_id)->get();
        return view('backEnd.attribute.valueedit',compact('attribute_value','show_data','attribute'));
    }
    public function valueupdate(Request $request){
        $update_data            = AttributeValue::find($request->hidden_id);
        $update_data->name      = $request->name;
        $update_data->save();
        Toastr::success('message', 'Attribute value add successfully!');
        return redirect()->back();
    }
}
