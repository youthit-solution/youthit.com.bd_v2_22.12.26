<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Product;
use App\Pcbuilder;
use App\Cart;
use DB;
use Response;
class PcbuilderController extends Controller
{
    // Shopping Cart
    public function cartshow(Request $request)
    {
        $customer_id = $request->header('customerid');
        
        return Pcbuilder::with('product', 'product.image')
            ->where('customer_id', $customer_id)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function cartstore(Request $request)
    {
        
        $customer_id = $request->header('customerid');
        $item = Pcbuilder::where(['component_id' => $request->component_id, 'customer_id' => $customer_id]);
        $price = Product::select('proNewprice')->find($request->product_id)->proNewprice;
        if ($item->count()) {
            $item = $item->first();
            $item->delete();

            $item = Pcbuilder::forceCreate([
                'product_id' => $request->product_id,
                'product_size' => $request->product_size,
                'product_color' => $request->product_color,
                'component_id' => $request->component_id,
                'customer_id' => $customer_id,
                'price' => $price,
                'quantity' => $request->quantity ? $request->quantity : 1,
            ]);
        } else {
            $item = Pcbuilder::forceCreate([
                'product_id' => $request->product_id,
                'product_size' => $request->product_size,
                'product_color' => $request->product_color,
                'component_id' => $request->component_id,
                'customer_id' => $customer_id,
                'price' => $price,
                'quantity' => $request->quantity ? $request->quantity : 1,
            ]);
        }
        return response()->json([
            'quantity' => $item->quantity,
            'product' => $item->product,
        ]);
    }
    public function cartdestroy(Request $request, $product_id)
    {
        
        $customer_id = $request->header('customerid');
        // return $customer_id;
        $item = Pcbuilder::where(['id' => $product_id, 'customer_id' => $customer_id])->delete();
       
        
        return response(['status' => 'success', 'message' => 'cart item delete']);
    }
    public function addtocart(Request $request)
    {
        
        $customer_id = $request->header('customerid');
        $items = Pcbuilder::where('customer_id', $customer_id)->get();
        
        foreach ($items as $item) {
            $store_data = new Cart();
            $store_data->product_id = $item->product_id;
            $store_data->product_size = $item->product_size;
            $store_data->product_color = $item->product_color;
            $store_data->customer_id = $item->customer_id;
            $store_data->quantity = $item->quantity;
            $store_data->save();

            $itemdelete = Pcbuilder::where(['id' => $item->id, 'customer_id' => $item->customer_id])->delete();
        }
        return response(['status' => 'success', 'message' => 'all product added in cart']);
    }
}
