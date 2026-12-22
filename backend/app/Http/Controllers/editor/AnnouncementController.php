<?php

namespace App\Http\Controllers\editor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Announcement;
use Brian2694\Toastr\Facades\Toastr;

class AnnouncementController extends Controller
{
    public function index()
    {
        return view('backEnd.announcement.add');
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'announcement'=>'required',
        ]);

        $store_data = new Announcement();
        $store_data->announcement = $request->announcement;
        $store_data->status = $request->status;
        $store_data->save();
        Toastr::success('message', 'Announcement added successfully!!!');
        return redirect('/editor/announcement/manage');
    }
    public function manage()
    {
        $show_datas = Announcement::all();
        return view('backEnd.announcement.manage', [
            'show_datas'=> $show_datas,
        ]);
    }

    public function edit($id)
    {
        $edit_data = Announcement::find($id);
        return view('backEnd.announcement.edit', [
            'edit_data'=> $edit_data,
        ]);
    }

    public function update(Request $request){

        $this->validate($request,[
            'announcement'=>'required',           
        ]);
        $update_data = Announcement::find($request->hidden_id);
        $update_data->announcement  = $request->announcement;
        $update_data->status  = $request->status;
        $update_data->save();
        Toastr::success('message', 'Announcement  update successfully!');
        return redirect('/editor/announcement/manage');
    }

    public function destroy(Request $request){
        $deleteId = Announcement::find($request->hidden_id);
        $deleteId->delete();
        Toastr::success('message', 'Announcement  delete successfully!');
        return redirect('/editor/announcement/manage');
    }

    public function unpublished(Request $request){
        $unpublish_data = Announcement::find($request->hidden_id);
        $unpublish_data->status=0;
        $unpublish_data->save();
        Toastr::success('message', 'Announcement  uppublished successfully!');
        return redirect('/editor/announcement/manage');
    }

    public function published(Request $request){
        $publishId = Announcement::find($request->hidden_id);
        $publishId->status=1;
        $publishId->save();
        Toastr::success('message', 'Announcement  uppublished successfully!');
        return redirect('/editor/announcement/manage');
    }

}
