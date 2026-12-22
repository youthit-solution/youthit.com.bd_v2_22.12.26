<?php

namespace App\Http\Controllers\editor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\Unit;

class UnitController extends Controller
{
    public function index(){
        return view('backEnd.unit.add');
    }
    public function store(Request $request){
        $this->validate($request,[
            'unit' => 'required',
            'status' => 'required',
        ]);
        $store_data               =  new Unit();
        $store_data->unit         =  $request->unit;
        $store_data->slug      = strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '',preg_replace('/\s+/', '-', $request->unit)));
        $store_data->status       =  $request->status;
        $store_data->save();
        Toastr::success('message', 'Unit add successfully!');
        return redirect('/editor/product-unit/manage');
    }
    public function manage(){
        $show_data = Unit::all();
        return view('backEnd.unit.manage', ['show_data'=>$show_data]);
    }
    public function edit($id){
        $edit_data =   Unit::find($id);
        return view('backEnd.unit.edit',[
            'edit_data' => $edit_data
        ]);
    }

    public function update(Request $request){
        $update_data              =    Unit::find($request->hidden_id);
        $update_data->unit        =    $request->unit;
        $update_data->slug      = strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '',preg_replace('/\s+/', '-', $request->unit)));
        $update_data->status      =    $request->status;
        $update_data->save();
        Toastr::success('message', 'Unit Update successfully!');
        return redirect('editor/product-unit/manage');
    } 
    public function inactive(Request $request){
        $unpublish_data = Unit::find($request->hidden_id);
        $unpublish_data->status = 0;
        $unpublish_data->save();
        Toastr::success('message', 'Unit unpublished successfully!');
        return redirect('/editor/product-unit/manage');
    }

    public function active(Request $request){
        $publishId = Unit::find($request->hidden_id);
        $publishId->status = 1;
        $publishId->save();
        Toastr::success('message', 'Unit published successfully!');
        return redirect('/editor/product-unit/manage');
    }
     public function destroy(Request $request){
        $deleteId = Unit::find($request->hidden_id);
        $deleteId->delete();
        Toastr::success('message', 'Unit deleted successfully!');
        return redirect('/editor/product-unit/manage');
    }
}
