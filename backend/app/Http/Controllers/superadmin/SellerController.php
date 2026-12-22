<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;
use App\Seller;
use App\Product;
use App\Orderdetails;
use File;
use DB;

class SellerController extends Controller
{
    public function index()
    {
        return view('backEnd.seller.add');
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'sellerName' => 'required',
            'shopName' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'status' => 'required',
        ]);

        // image01 upload
        $image = $request->file('image');
        if ($image) {
            $name = time() . '-' . $image->getClientOriginalName();
            $uploadpath = 'public/uploads/seller/';
            $image->move($uploadpath, $name);
            $imageUrl = $uploadpath . $name;
        } else {
            $imageUrl = null;
        }

        $store_data = new Seller();
        $store_data->sellerName = $request->sellerName;
        $store_data->slug = Str::slug($request->get('sellerName'));
        $store_data->shopName = $request->shopName;
        $store_data->shopcode = rand(111111, 999999);
        $store_data->phone = $request->phone;
        $store_data->email = $request->email;
        $store_data->address = $request->address;
        $store_data->ratting = $request->ratting;
        $store_data->website = $request->website;
        $store_data->shopName = $request->shopName;
        $store_data->image = $imageUrl;
        $store_data->status = $request->status;
        $store_data->save();
        Toastr::success('message', 'Seller add successfully!');
        return redirect('/superadmin/seller/manage');
    }
    public function manage()
    {
        $sellers = Seller::get();
        // return $sellers;
        return view('backEnd.seller.seller', compact('sellers'));
    }
    public function sellerproduct($id)
    {
        $products = DB::table('products')
            ->where('products.seller_id', $id)
            ->orderBy('id', 'DESC')
            ->get();
        $seller = Seller::where('id', $id)
            ->select('shopName')
            ->first();
        // return $products;
        // return $seller;
        return view('backEnd.seller.sellerproduct', compact('products', 'seller'));
    }
    public function edit($id)
    {
        $edit_data = Seller::find($id);
        return view('backEnd.seller.edit', compact('edit_data'));
    }
    public function update(Request $request)
    {
        $update_data = Seller::find($request->hidden_id);
        $image = $request->file('image');
        if ($image) {
            $image = $request->file('image');
            File::delete(public_path() . 'public/upload/seller', $update_data->image);
            $name = time() . '-' . $image->getClientOriginalName();
            $uploadpath = 'public/uploads/seller/';
            $image->move($uploadpath, $name);
            $update_fileUrl = $uploadpath . $name;
        } else {
            $update_fileUrl = $update_data->image;
        }

        $update_data->sellerName = $request->sellerName;
        $update_data->slug = Str::slug($request->get('shopName'));
        $update_data->shopName = $request->shopName;
        // $update_data->shopcode       =  rand(111111,999999);
        $update_data->phone = $request->phone;
        $update_data->email = $request->email;
        $update_data->address = $request->address;
        $update_data->ratting = $request->ratting;
        $update_data->website = $request->website;
        $update_data->image = $update_fileUrl;
        $update_data->status = $request->status;
        $update_data->save();
        Toastr::success('message', 'Seller Update successfully!');
        return redirect('superadmin/seller/manage');
    }

    public function sellerview($slug, $shopcode)
    {
        $sellerinfo = Seller::where(['shopcode' => $shopcode])->first();
        $allproducts = Product::where('seller_id', $sellerinfo->id)->get();
        $pendingorders = DB::table('orderdetails')
            ->where('orderdetails.seller_id', $sellerinfo->id)
            ->where('paystatus', 0)
            ->get();
        $payableorders = DB::table('orderdetails')
            ->where('orderdetails.seller_id', $sellerinfo->id)
            ->where('paystatus', 1)
            ->get();
        $paidorders = DB::table('orderdetails')
            ->where('orderdetails.seller_id', $sellerinfo->id)
            ->where('paystatus', 2)
            ->get();
        // return $payableorders;
        $orderamount = DB::table('orderdetails')
            ->where('orderdetails.seller_id', $sellerinfo->id)
            ->sum('proOrderTotal');
        $payableamount = DB::table('orderdetails')
            ->where('orderdetails.seller_id', $sellerinfo->id)
            ->where('orderdetails.paystatus', 1)
            ->sum('proOrderTotal');
        $paidamount = DB::table('orderdetails')
            ->where('orderdetails.seller_id', $sellerinfo->id)
            ->where('orderdetails.paystatus', 2)
            ->sum('proOrderTotal');
        return view('backEnd.seller.sellerview', compact('sellerinfo', 'allproducts', 'pendingorders', 'payableorders', 'orderamount', 'payableamount', 'paidamount', 'paidorders'));
    }

    public function sellerinfoupdate(Request $request)
    {
        $this->validate($request, [
            'shopName' => 'required',
            'phone' => 'required',
            'email' => 'required',
        ]);
        $update_seller = Seller::where('id', $request->hidden_id)->first();

        $update_shopbanner = $request->file('shopbanner');
        if ($update_shopbanner) {
            $file2 = $request->file('shopbanner');
            File::delete(public_path() . 'public/uploads/shopbanner', $update_seller->shopbanner);
            $name2 = time() . '-' . $file2->getClientOriginalName();
            $uploadPath2 = 'public/uploads/shopbanner/';
            $file2->move($uploadPath2, $name2);
            $fileUrl2 = $uploadPath2 . $name2;
        } else {
            $fileUrl2 = $update_seller->shopbanner;
        }

        $update_seller->email = $request->email;
        $update_seller->shopName = $request->shopName;
        $update_seller->slug = strtolower(preg_replace('/\s+/u', '-', trim($request->shopName)));
        $update_seller->sellerName = $request->sellerName;
        $update_seller->shopbanner = $fileUrl2;
        $update_seller->phone = $request->phone;
        $update_seller->sellerphone2 = $request->sellerphone2;
        $update_seller->address = $request->address;
        $update_seller->status = $request->status;
        $update_seller->publishproduct = $request->publishproduct;
        $update_seller->commisiontype = $request->commisiontype;
        $update_seller->commision = $request->commision;
        $update_seller->featurevandor = $request->featurevandor;
        $update_seller->save();
        Toastr::success('message', 'Seller Info Update successfully!');
        return redirect()->back();
    }

    public function bulkpayment(Request $request)
    {
        $status = $request->status;
        return $status;
        if ($status == 0) {
            $details_id = $request->bulk_id;
            foreach ($details_id as $detail_id) {
                $pay_inactive = Orderdetails::find($detail_id);
                $pay_inactive->paystatus = 0;
                $pay_inactive->save();
            }
            Toastr::success('message', 'Order Detail Payment Inactive Successfully!');
            return redirect()->back();
        } elseif ($status == 1) {
            $details_id = $request->bulk_id;
            foreach ($details_id as $detail_id) {
                $pay_pending = Orderdetails::find($detail_id);
                $pay_pending->paystatus = 1;
                $pay_pending->save();
            }
            Toastr::success('message', 'Order Detail Payment Payable Successfully!');
            return redirect()->back();
        } elseif ($status == 2) {
            $details_id = $request->bulk_id;
            foreach ($details_id as $detail_id) {
                $paid_payment = Orderdetails::find($detail_id);
                $paid_payment->paystatus = 2;
                $paid_payment->save();
            }
            Toastr::success('message', 'Order Detail Payment Paid Successfully!');
            return redirect()->back();
        }
    }

    public function productbulkoption(Request $request)
    {
        $selectption = $request->selectptions;
        if ($selectption == 0) {
            $products_id = $request->products_id;
            foreach ($products_id as $product_id) {
                $product_inactive = Product::find($product_id);
                $product_inactive->status = 0;
                $product_inactive->save();
            }
            Toastr::success('message', 'Products inactive successfully!');
            return redirect()->back();
        } elseif ($selectption == 1) {
            $products_id = $request->products_id;
            foreach ($products_id as $product_id) {
                $product_active = Product::find($product_id);
                $product_active->status = 1;
                $product_active->save();
            }
            Toastr::success('message', 'Products active successfully!');
            return redirect()->back();
        } elseif ($selectption == 2) {
            $products_id = $request->products_id;
            foreach ($products_id as $product_id) {
                $productInfo = Product::where('id', $product_id)->first();
                Cart::instance('bulkproducts')->add(['id' => $productInfo->id, 'name' => $productInfo->productname, 'qty' => '1', 'price' => '100']);
            }
            return view('backEnd.productmanage.productbulkedit');
        }
    }

    public function inactive(Request $request)
    {
        $unpublish_data = Seller::find($request->hidden_id);
        $unpublish_data->status = 0;
        $unpublish_data->save();
        Toastr::success('message', 'Seller active successfully!');
        return redirect('/superadmin/seller/manage');
    }

    public function active(Request $request)
    {
        $publishId = Seller::find($request->hidden_id);
        $publishId->status = 1;
        $publishId->save();
        Toastr::success('message', 'Seller active successfully!');
        return redirect('/superadmin/seller/manage');
    }
    public function destroy(Request $request)
    {
        $delete_data = Seller::find($request->hidden_id);
        File::delete(public_path() . 'public/uploads/seller', $delete_data->image);
        $delete_data->delete();
        Toastr::success('message', 'Seller  delete successfully!');
        return redirect('/superadmin/seller/manage');
    }
}
