<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Product;
use App\Cart;
use App\Wishlist;
use App\Compare;
use DB;
use Response;
class ShoppingCartController extends Controller
{

 
    // Shopping Cart
    public function cartshow(Request $request)
    {
       $customer_id = $request->header('customerid');
       return Cart::with('product','product.image')
            ->where('customer_id',$customer_id) 
            ->orderBy('created_at', 'desc')
            ->get();
    }
    public function detailscart(Request $request)
    {
        $customer_id = $request->header('customerid');
        $item = Cart::where(['product_id'=>$request->product_id,
            'customer_id'=>$customer_id]);
        if ($item->count()) {
            $item->increment('quantity');
            $item = $item->first();
        } else {
            $item = Cart::forceCreate([
                'product_id'    => $request->product_id,
                'product_size'  => $request->product_size,
                'product_color' => $request->product_color,
                'product_brand' => $request->product_brand,
                'customer_id'   => $customer_id,
                'quantity'      => $request->quantity?$request->quantity:1,
            ]);
        }
        return response()->json([
            'status' => 'success',
            'quantity' => $item->quantity,
            'product' => $item->product
        ],200);
    }
    public function cartstore(Request $request)
    {
        $customer_id = $request->header('customerid');
        $item = Cart::where(['product_id'=>$request->product_id,
            'customer_id'=>$customer_id]);
        if ($item->count()) {
            return response()->json([
                'status' => 'exist'
            ]);
        }
        elseif ($item->count()) {
            $item->increment('quantity');
            $item = $item->first();
        } else {
            $item = Cart::forceCreate([
                'product_id'    => $request->product_id,
                'product_size'  => $request->product_size,
                'product_color' => $request->product_color,
                'product_brand' => $request->product_brand,
                'customer_id'   => $customer_id,
                'quantity'      => $request->quantity?$request->quantity:1,
            ]);
        }
        return response()->json([
            'status' => 'success',
            'quantity' => $item->quantity,
            'product' => $item->product
        ]);
    }
    public function cartincrement(Request $request, $product_id)
    {
        $customer_id = $request->header('customerid');
        
        $item = Cart::where(['product_id'=>$product_id,'customer_id'=>$customer_id]);
        if ($item->count()) {
            $item->increment('quantity');
            $item = $item->first();
        }
        return response()->json([
            'quantity' => $item->quantity,
            'product' => $item->product
        ]);
    }
    public function cartdecrement(Request $request, $product_id)
    {
        $customer_id = $request->header('customerid');
        $item = Cart::where(['product_id'=>$product_id,'customer_id'=>$customer_id]);
        if ($item->count()) {
            $item->decrement('quantity');
            $item = $item->first();
        }
        return response()->json([
            'quantity' => $item->quantity,
            'product' => $item->product
        ]);
    }
    public function cartdestroy(Request $request, $product_id)
    {
        $customer_id = $request->header('customerid');
        $item = Cart::where(['product_id'=>$product_id,'customer_id'=>$customer_id])->delete();
        return response(['status'=>'success','message'=>'cart item delete']);
    }
    
    // Wishlist  manage
    public function wishshow()
    {
        return Wishlist::with('product')
                ->orderBy('created_at', 'desc')
                ->get();
    }
    public function wishstore(Request $request)
    { 
        
        $customer_id = $request->header('customerid');
        $item = Wishlist::where('product_id', $request->product_id);
        if ($item->count()) {
            return response()->json([
                'status' => 'exist'
            ]);
        } else {
            $item = Wishlist::forceCreate([
                'customer_id' => $customer_id,
                'product_id' => $request->product_id,
                'quantity' => 1,
            ]);
        }
        return response()->json([
            'status' => 'success',
            'quantity' => $item->quantity,
            'product' => $item->product
        ]);
    }
    public function wishdestroy($productId)
    {
        $item = Wishlist::where('product_id', $productId)->delete();
        return response(null, 200);
    }
    

     // Compare  manage
    public function compareshow()
    {
        return Compare::with('product','product.image')
                ->orderBy('created_at', 'desc')
                ->get();
    }
    public function comparestore(Request $request)
    {
        $item = Compare::where('product_id', $request->product_id);
        if ($item->count()) {
            $item->increment('quantity');
            $item = $item->first();
        }else{
            $item = Compare::forceCreate([
                'product_id' => $request->product_id,
                'quantity' => 1,
            ]);
        }
        return response()->json([
            'quantity' => $item->quantity,
            'product' => $item->product
        ]);
    }
    public function comparedestroy($productId)
    {
        $item = Compare::where('product_id', $productId)->delete();
        return response(null, 200);
    }

}
