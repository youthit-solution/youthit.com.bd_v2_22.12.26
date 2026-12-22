<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Customer;

class CustomerManageController extends Controller
{
    public function manage() {
        $show_data = Customer::all();
        return view('backEnd.customer.manage', compact('show_data'));
    }

    public function view($id) {
        $show_view = Customer::find($id);
        return view('backEnd.customer.view', compact('show_view'));
    }

    public function edit($id) {
        $edit_data = Customer::find($id);
        // return $edit_data;
        return view('backEnd.customer.edit', compact('edit_data'));
    }

    public function update(Request $request) {
        $update_data = Customer::find($request->hidden_id);

        $update_image = $request->file('image');
        if($update_image) {
            $file = $request->file('image');
            $name = time() . '-' . $file->getClientOriginalName();
            $uploadPath = 'public/uploads/customer/';
            $file->move($uploadPath, $name);
             $fileUrl = $uploadPath . $name;
        } else {
            $fileUrl = $update_data->image;
        }

        $update_data->fullName      = $request->fullName;
        $update_data->address       = $request->address;
        $update_data->email         = $request->email;
        $update_data->image         = $fileUrl;
        $update_data->phoneNumber   = $request->phoneNumber;
        $update_data->fullName      = $request->fullName;
        $update_data->status        = $request->status;
        // return $update_data;
        $update_data->save();

        return redirect('admin/customer/manage');
    }

    public function active(Request $request) {
        $activate_data = Customer::find($request->hidden_id);
        $activate_data->status = 1;
        $activate_data->save();
        return redirect('admin/customer/manage');
    }

    public function inactive(Request $request) {
        $inactivate_data = Customer::find($request->hidden_id);
        $inactivate_data->status = 0;
        $inactivate_data->save();
        return redirect('admin/customer/manage');
    }
}
