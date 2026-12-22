<?php

namespace App\Http\Controllers\editor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\Storage;

class StorageController extends Controller
{
    public function index(){
        return view('backEnd.storage.add');
    }
    public function store(Request $request){
        $this->validate($request,[
            'storage' => 'required',
            'status' => 'required',
        ]);
        $store_data               =  new Storage();
        $store_data->storage      =  $request->storage;
        $store_data->status       =  $request->status;
        $store_data->save();
        Toastr::success('message', 'Storage add successfully!');
        return redirect('/editor/product-storage/manage');
    }
    public function manage(){
        $show_data = Storage::all();
        return view('backEnd.storage.manage', ['show_data'=>$show_data]);
    }
    public function edit($id){
        $edit_data =   Storage::find($id);
        return view('backEnd.storage.edit',[
            'edit_data' => $edit_data
        ]);
    }

    public function update(Request $request){
        $update_data              =    Storage::find($request->hidden_id);
        $update_data->storage     =    $request->storage;
        $update_data->status      =    $request->status;
        $update_data->save();
        Toastr::success('message', 'Storage Update successfully!');
        return redirect('editor/product-storage/manage');
    } 
    public function inactive(Request $request){
        $unpublish_data = Storage::find($request->hidden_id);
        $unpublish_data->status = 0;
        $unpublish_data->save();
        Toastr::success('message', 'Storage unpublished successfully!');
        return redirect('/editor/product-storage/manage');
    }

    public function active(Request $request){
        $publishId = Storage::find($request->hidden_id);
        $publishId->status = 1;
        $publishId->save();
        Toastr::success('message', 'Storage published successfully!');
        return redirect('/editor/product-storage/manage');
    }
     public function destroy(Request $request){
        $deleteId = Storage::find($request->hidden_id);
        $deleteId->delete();
        Toastr::success('message', 'Storage deleted successfully!');
        return redirect('/editor/product-storage/manage');
    }
}
