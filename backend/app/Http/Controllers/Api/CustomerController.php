<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Customer;
use App\Cart;
use Carbon\Carbon;
use App\Shipping;
use App\Area;
use App\Order;
use App\Payment;
use App\Orderdetails;
use App\Ordernote;
use App\Review;
use App\Comment;
use App\Pcbuilder;
use App\Savepc;
use App\SavepcDetails;
use App\Savecctv;
use App\SavecctvDetails;
use App\Cctvbuilder;
use App\Couponcode;
use App\Contact;
use Mail;
use DB;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:customer', ['except' => ['login', 'register', 'verify', 'resendverify', 'forgetpassword', 'fpassreset', 'trackOrder', 'trackResult','couponapply']]);
    }
    public function register(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'fullName' => 'required',
            'email' => 'required|email|unique:customers',
            'phoneNumber' => 'required|numeric|digits:11|unique:customers',
            'password' => 'required|same:confirmed',
            'confirmed' => 'required',
           
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'=>'validationfail',
                'errors'=>'validation_error',
                'message'=>$validator->errors()
            ]);
        }
        

        if ($validator->fails()) {
            return response()->json(
                [
                    "error" => 'validation_error',
                    "message" => $validator->errors(),
                ],
                200
            );
        }

        $verifyToken = rand(1111, 9999);
        $store_data = new Customer();
        $store_data->fullName = $request->fullName;
        $store_data->phoneNumber = $request->phoneNumber;
        $store_data->email = $request->email;
        $store_data->verifyToken = $verifyToken;
        $store_data->status = 1;
        $store_data->password = bcrypt(request('password'));
        $store_data->save();

        
        $apikey = "CuoaXr0y8egaQPATBYDhVA6j6889yrPa/5mfZcTH0s0=";
        $clientid = "b178add3-9ffb-448d-a81b-34e60a12b136";
        $senderid = "Youth IT";
        $senderid = urlencode($senderid);
        $message = "Dear $request->fullName, Your account verify OTP $verifyToken. Thanks for using Youth IT.";
        $msg_type = ""; // true or false for unicode message
        $message = urlencode($message);
        $mobilenumbers = "88$request->phoneNumber";
        $url = "https://api.smsq.global/api/v2/SendSMS?ApiKey=$apikey&ClientId=$clientid&SenderId=$senderid&Message=$message&MobileNumbers=$mobilenumbers&Is_Unicode=$msg_type";
        $ch = curl_init();
        curl_setopt ($ch, CURLOPT_URL, $url);
        curl_setopt ($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt ($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_NOBODY, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);


          // customer id put
          $customerId= $request->header('verifyphone');
          
           if($request->email !=NULL){
               $data = array(
                     'email'       => $request->email,
                     'verifyToken' => $verifyToken,
                    );
                $send = Mail::send('frontEnd.emails.register', $data, function($textmsg) use ($data){
                  $textmsg->to($data['email']);
                  $textmsg->subject('Your Verify Code Send Successfully');
                });
            }
          
        //   if($store_data->email !=NULL){
        //       $data=$store_data->toArray();
        //          $send = Mail::send('frontEnd.emails.register', $data, function($textmsg) use ($data){
        //           $textmsg->to($data['email']);
        //           $textmsg->subject('Account Create Successfully');
        //          });
        //   }
          
        return response()->json(['status' => 'success', 'verifyphone' => $request->phoneNumber, 'initpass' => $request->password]);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phoneNumber' => 'required|numeric|digits:11',
            'password' => 'required',
           
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'=>'validationfail',
                'errors'=>'validation_error',
                'message'=>$validator->errors()
            ]);
        }
        $credentials = request(['phoneNumber', 'password']);
        if ($token = Auth::guard('customer')->attempt($credentials)) {
            return response()->json(['status' => 'success', 'token' => $token]);
        }
        return response()->json(['status' => 'Error']);
    }

    public function account()
    {
        $customer = Auth::guard('customer')->user();
        $shippingfee = Area::where('id',$customer->area_id)->first();
        if($shippingfee){
            $shippingfee = $shippingfee->shippingfee;
        }else{
            $shippingfee = 0;
        }
        $areas = Area::where('district_id', $customer->district_id)->get();
        return response()->json(['status' => 'success', 'customer' => $customer, 'areas' => $areas, 'shippingfee'=>$shippingfee]);
    }
    public function editprofile()
    {
        $customer = Auth::guard('customer')->user();
        $areas = Area::where('district_id', $customer->district_id)->get();
        return response()->json(['status' => 'success', 'customer' => $customer, 'areas' => $areas]);
    }
    public function profileUpdate(Request $request)
    {
        $update = Customer::find(Auth::guard('customer')->user()->id);
        $update_image = $request->file('image');
        if ($update_image) {
            $file = $request->file('image');
            $name = time() . '-' . $file->getClientOriginalName();
            $uploadPath = 'public/uploads/customer/';
            $file->move($uploadPath, $name);
            $fileUrl = $uploadPath . $name;
        } else {
            $fileUrl = $update->image;
        }
        $update->fullName = $request->fullName;
        $update->phoneNumber = $request->phoneNumber;
        $update->email = $request->email;
        $update->district_id = $request->district_id;
        $update->area_id = $request->area_id;
        $update->address = $request->address;
        $update->image = $fileUrl;
        $update->save();
        return response()->json(['status' => 'success', 'update' => $update]);
    }

    public function verify(Request $request)
    {
        $this->validate($request, [
            'verifyPin' => 'required',
        ]);
        $customerphone = $request->header('verifyphone');
        $password = $request->header('initpass');
        $verified = Customer::where('phoneNumber', $customerphone)->first();
        $verifydbtoken = $verified->verifyToken;
        $verifyformtoken = $request->verifyPin;
        if ($verifydbtoken == $verifyformtoken) {
            $verified->verifyToken = 1;
            $verified->status = 1;
            $verified->save();
            $credentials = ['phoneNumber' => $customerphone, 'password' => $password];
            try {
                if (!($token = Auth::guard('customer')->attempt($credentials))) {
                    return response()->json(
                        [
                            'error' => 'Invalid Credentials',
                        ],
                        401
                    );
                }
            } catch (JWTException $e) {
                return response()->json(
                    [
                        'error' => 'Could not create token',
                    ],
                    500
                );
            }
            return response()->json(
                [
                    'status' => 'success',
                    'token' => $token,
                ],
                200
            );
        }
    }

    public function resendverify(Request $request)
    {
        $customerphone = $request->header('verifyphone');
        $findcustomer = Customer::where('phoneNumber', $customerphone)->orWhere('email', $customerphone)->first();
        $verifyToken = rand(1111, 9999);
        $findcustomer->verifyToken = $verifyToken;
        $findcustomer->save();
        
        $apikey = "CuoaXr0y8egaQPATBYDhVA6j6889yrPa/5mfZcTH0s0=";
        $clientid = "b178add3-9ffb-448d-a81b-34e60a12b136";
        $senderid = "Youth IT";
        $senderid = urlencode($senderid);
        $message = "Dear $findcustomer->fullName, Your verify OTP Code: $verifyToken . Thanks for using Youth IT.";
        $msg_type = ""; // true or false for unicode message
        $message = urlencode($message);
        $mobilenumbers = "88$findcustomer->phoneNumber";
        $url = "https://api.smsq.global/api/v2/SendSMS?ApiKey=$apikey&ClientId=$clientid&SenderId=$senderid&Message=$message&MobileNumbers=$mobilenumbers&Is_Unicode=$msg_type";
        $ch = curl_init();
        curl_setopt ($ch, CURLOPT_URL, $url);
        curl_setopt ($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt ($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_NOBODY, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        
        if($findcustomer->email !=NULL){
               $data = array(
                     'email'       => $request->email,
                     'verifyToken' => $verifyToken,
                    );
                $send = Mail::send('frontEnd.emails.register', $data, function($textmsg) use ($data){
                  $textmsg->to($data['email']);
                  $textmsg->subject('Your Verify Code Send Successfully');
                });
            }

        return response()->json(['status' => 'success']);
    }

    public function forgetpassword(Request $request)
    {
        $this->validate($request, [
            'phoneNumber' => 'required',
        ]);
        $checkCustomer = Customer::where('phoneNumber', $request->phoneNumber)->first();
        if ($checkCustomer) {
            $passResetToken = rand(1111, 9999);
            $checkCustomer->passResetToken = $passResetToken;
            $checkCustomer->save();

            $apikey = "CuoaXr0y8egaQPATBYDhVA6j6889yrPa/5mfZcTH0s0=";
            $clientid = "b178add3-9ffb-448d-a81b-34e60a12b136";
            $senderid = "Youth IT";
            $senderid = urlencode($senderid);
            $message = "Dear $checkCustomer->fullName, Your forgot OTP $passResetToken . Thanks for using Youth IT.";
            $msg_type = ""; // true or false for unicode message
            $message = urlencode($message);
            $mobilenumbers = "88$request->phoneNumber";
            $url = "https://api.smsq.global/api/v2/SendSMS?ApiKey=$apikey&ClientId=$clientid&SenderId=$senderid&Message=$message&MobileNumbers=$mobilenumbers&Is_Unicode=$msg_type";
            $ch = curl_init();
            curl_setopt ($ch, CURLOPT_URL, $url);
            curl_setopt ($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, 5);
            curl_setopt ($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_NOBODY, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
        
            $customerphone = $checkCustomer->phoneNumber;
            return response()->json(['status' => 'success', 'customerphone' => $customerphone]);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    public function passwordchange(Request $request)
    {
        $this->validate($request, [
            'old_password' => 'required',
            'new_password' => 'required',
        ]);

        $user = Customer::find(Auth::guard('customer')->user()->id);
        $hashPass = $user->password;
        if (Hash::check($request->old_password, $hashPass)) {
            $user
                ->fill([
                    'password' => Hash::make($request->new_password),
                ])
                ->save();

            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    public function fpassreset(Request $request)
    {
        $this->validate($request, [
            'token' => 'required',
            'password' => 'required',
        ]);
        $customerphone = $request->header('customerphone');
        $customerInfo = Customer::where('phoneNumber', $customerphone)->first();
        if ($customerInfo->passResetToken == $request->token) {
            $customerInfo->password = bcrypt(request('password'));
            $customerInfo->passResetToken = null;
            $customerInfo->save();

            $credentials = ['phoneNumber' => $customerphone, 'password' => $request->password];
            try {
                if (!($token = Auth::guard('customer')->attempt($credentials))) {
                    return response()->json(
                        [
                            'error' => 'Invalid Credentials',
                        ],
                        401
                    );
                }
            } catch (JWTException $e) {
                return response()->json(
                    [
                        'error' => 'Could not create token',
                    ],
                    500
                );
            }
            return response()->json(
                [
                    'status' => 'success',
                    'token' => $token,
                ],
                200
            );
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    public function transaction()
    {
        $transactioninfo = Order::where('customerId', Auth::guard('customer')->user()->id)
            ->with('customer', 'payment', 'ordertype')
            ->get();

        return response()->json(['status' => 'success', 'transactioninfo' => $transactioninfo]);
    }

    public function logout()
    {
        Auth::guard('customer')->logout();
        return response()->json(['status' => 'success']);
    }

    public function orderSave(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'fullName' => 'required',
            'phoneNumber' => 'required|numeric|digits:11',
            'paymentType' => 'required',
            'district' => 'required',
            'area' => 'required',
            'address' => 'required',
           
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status'=>'validationfail',
                'errors'=>'validation_error',
                'message'=>$validator->errors()
            ]);
        }
        

        if ($validator->fails()) {
            return response()->json(
                [
                    "error" => 'validation_error',
                    "message" => $validator->errors(),
                ],
                200
            );
        }
        
        
       
        
        $customer_id = $request->header('customerid');
        $productcarts = Cart::with('product')
            ->where('customer_id', $customer_id)
            ->get();
        $subtotal = Cart::with('product')
            ->where('customer_id', $customer_id)
            ->get()
            ->sum(function ($total) {
                return $total->product->proNewprice * $total->quantity;
            });
        // return $subtotal;
        $discount = $request->header('discount');
        if ($productcarts != null) {
            $shippingfee = Area::find($request->area)->shippingfee;
            $area = Area::find($request->area);
            
            $shipping               = new Shipping();
            $shipping->name         = $request->fullName;
            $shipping->phone        = $request->phoneNumber;
            $shipping->address      = $request->address;
            $shipping->district     = $request->district;
            $shipping->shippingfee  = $shippingfee;
            $shipping->area         = $area->area;
            $shipping->note         = $request->note;
            $shipping->customerId   = Auth::guard('customer')->user()->id;
            $shipping->save();

            //which transection id
            $order             = new Order();
            $order->customerId = Auth::guard('customer')->user()->id;
            $order->shippingId = $shipping->id;
            $order->orderTotal = ($subtotal+$shippingfee) - $discount;
            $order->discount   = $discount;
            $order->trackingId = "Y" . rand(1111, 9999);
            $order->created_at = Carbon::now();
            $order->save();

            $payment                = new Payment();
            $payment->orderId       = $order->orderIdPrimary;
            $payment->paymentType   = $request->paymentType;
            $payment->transectionId = $request->transectionId;
            $payment->paymentStatus = 'pending';
            $payment->save();


            foreach ($productcarts as $cartitem) {
                $orderDetails                   = new Orderdetails();
                $orderDetails->orderId          = $order->orderIdPrimary;
                $orderDetails->ProductId        = $cartitem->product_id;
                $orderDetails->productName      = $cartitem->product->proName;
                $orderDetails->image            = $cartitem->product->image->image;
                $orderDetails->productPrice     = $cartitem->product->proNewprice;
                $orderDetails->productSize      = $cartitem->product_size ? $cartitem->product_size : '';
                $orderDetails->productColor     = $cartitem->product_color ? $cartitem->product_color : '';
                $orderDetails->productBrand     = $cartitem->product->brand ? $cartitem->product->brand->brandName : '';
                $orderDetails->proPurchaseprice = $cartitem->product->proPurchaseprice;
                $orderDetails->productQuantity  = $cartitem->quantity;
                
                $orderDetails->proOrderTotal    = $cartitem->product->proNewprice * $cartitem->quantity;
                $orderDetails->created_at       = Carbon::now();
                $orderDetails->save();
                // cart delete
                Cart::where(['customer_id' => $customer_id, 'product_id' => $cartitem->product_id])->delete();
            }

            $note           = new Ordernote();
            $note->orderId  = $order->orderIdPrimary;
            $note->note     = 'Your order placed successfully!';
            $note->save();
            
            $apikey = "CuoaXr0y8egaQPATBYDhVA6j6889yrPa/5mfZcTH0s0=";
            $clientid = "b178add3-9ffb-448d-a81b-34e60a12b136";
            $senderid = "Youth IT";
            $senderid = urlencode($senderid);
            $message = "Dear $request->fullName, Your order has been placed. Your order Tracking ID #$order->trackingId . Thanks for using Youth IT.";
            $msg_type = ""; // true or false for unicode message
            $message = urlencode($message);
            $mobilenumbers = "88$request->phoneNumber";
            $url = "https://api.smsq.global/api/v2/SendSMS?ApiKey=$apikey&ClientId=$clientid&SenderId=$senderid&Message=$message&MobileNumbers=$mobilenumbers&Is_Unicode=$msg_type";
            $ch = curl_init();
            curl_setopt ($ch, CURLOPT_URL, $url);
            curl_setopt ($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, 5);
            curl_setopt ($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_NOBODY, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            
            $findcustomer = Customer::find(Auth::guard('customer')->user()->id);
            if($findcustomer->email !=NULL){
               $data = array(
                     'email'         => $findcustomer->email,
                     'order_id'    => $order->orderIdPrimary,
                    );;
                $send = Mail::send('frontEnd.emails.order', $data, function($textmsg) use ($data){
                  $textmsg->to($data['email']);
                  $textmsg->subject('Order Place Successfully');
                });
            }
            
            return response()->json(['status' => 'success','order'=>$order,'payment'=>$request->paymentType]);
        } else {
            return response()->json(['status' => 'error']);
        }
    }

    public function myorder()
    {
        $orders = Order::where('customerId', Auth::guard('customer')->user()->id)
        ->latest()
        ->with('ordertype', 'payment', 'orderdetails')
        ->withCount('orderdetails')
        ->get();
        return response()->json(['status' => 'success', 'orders' => $orders]);
    }
    public function ordernote($id)
    {
        $notes = Ordernote::where('orderId', $id)->get();
        return response()->json(['status' => 'success', 'notes' => $notes]);
    }
    public function couponapply(Request $request)
    {
        $findcoupon = Couponcode::where('couponcode', $request->couponcode)->first();
        if ($findcoupon == null) {
            return response()->json(['status' => 'invalid', 'message' => 'Opps! Your enter coupon code not valid']);
        } else {
            $cartamount = $request->cartamount;
            $currentdata = date('Y-m-d');
            $expairdate = $findcoupon->expairdate;
            if ($currentdata <= $expairdate) {
                $cartamount = $request->header('cartamount');
                if ($cartamount >= $findcoupon->buyammount) {
                    if ($cartamount >= $findcoupon->buyammount) {
                        if ($findcoupon->offertype == 1) {
                            $discountammount = ($cartamount * $findcoupon->amount) / 100;
                            return response()->json(['status' => 'success', 'message' => 'Success! Your coupon code accepted', 'amount' => $discountammount, 'couponcode' => $findcoupon->couponcode]);
                        } else {
                            $discountammount = $findcoupon->amount;
                            return response()->json(['status' => 'success', 'message' => 'Success! Your coupon code accepted', 'amount' => $discountammount, 'couponcode' => $findcoupon->couponcode]);
                        }
                    }
                } else {
                    return response()->json(['status' => 'lowamount', 'message' => 'Opps!  Your total shopping amount not available for offer']);
                }
            } else {
                return response()->json(['status' => 'expaire', 'message' => 'Opps! Sorry your promo code date expaire']);
            }
        }
    }
    public function orderInvoice($order_id)
    {
        $orderInfo = Order::where(['orderIdPrimary' => $order_id, 'customerId' => Auth::guard('customer')->user()->id])
            ->with('ordertype', 'customer', 'orderdetails', 'payment', 'shipping', 'orderdetails.image', 'orderdetails.productinvoice', 'shipping.district')
            ->first();
        $contactInfo = Contact::where('status', 1)->limit(1)->get();
        if ($orderInfo != null) {
            return response()->json(compact('orderInfo', 'contactInfo'), 200);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Invalid order id'], 422);
        }
    }
    public function customerReview(Request $request)
    {
        $this->validate($request, [
            'review' => 'required',
        ]);

        $review = new Review();
        $review->product_id = $request->product_id;
        $review->ratting = $request->ratting;
        $review->review = $request->review;
        $review->customer_id = Auth::guard('customer')->user()->id;
        $review->created_at = Carbon::now();
        $review->save();
        
        $reviews = Review::where(['product_id'=>$request->product_id])->with('rcustomer')->get();
        return response()->json(['status' => 'success', 'reviews' => $reviews]);
    }
    public function customerComment(Request $request)
    {
        $this->validate($request, [
            'comment' => 'required',
        ]);

        $comment = new Comment();
        $comment->product_id = $request->product_id;
        $comment->comment = $request->comment;
        $comment->customer_id = Auth::guard('customer')->user()->id;
        $comment->created_at = Carbon::now();
        $comment->save();
        $comments = Comment::where(['product_id'=>$request->product_id])->with('customer')->get();
        return response()->json(['status' => 'success', 'comments' => $comments]);
    }

    public function trackOrder(Request $request)
    {
        $this->validate($request, [
            'trackId' => 'required',
            'phoneNumber' => 'required',
        ]);
        $orderinfo = Order::where([ 'trackingId' => $request->trackId])
            ->first();
        
        if ($orderinfo) {
            return response()->json(['status' => 'success', 'orderinfo' => $orderinfo]);
        } else {
            return response()->json(['status' => 'error'], 402);
        }
    }
    public function trackResult($trackId)
    {
        $orderinfo = Order::with('ordernotes')
            ->where('trackingId', $trackId)
            ->first();
        if ($orderinfo) {
            return response()->json(['status' => 'success', 'orderinfo' => $orderinfo]);
        } else {
            return response()->json(['status' => 'error'], 402);
        }
    }
    public function savepc(Request $request){
        
         $save_pc = new Savepc();
         $save_pc->customer_id = Auth::guard('customer')->user()->id;
         $save_pc->save();
         
         $customer_id = $request->header('customerid');
         $items = Pcbuilder::where('customer_id',$customer_id)->with('pccategory')->get();
         foreach($items as $item){
                $store_data = new SavepcDetails();
                $store_data->savepc_id      = $save_pc->id;
                $store_data->component_id   = $item->component_id;
                $store_data->product_id     = $item->product_id;
                $store_data->product_size   = $item->product_size;
                $store_data->product_color  = $item->product_color;
                $store_data->type           = $item->pccategory->type;
                $store_data->customer_id    = Auth::guard('customer')->user()->id;
                $store_data->quantity       = $item->quantity;
                $store_data->price          = $item->price;
                $store_data->save();
                
                $itemdelete = Pcbuilder::where(['id'=>$item->id,'customer_id'=>$item->customer_id])->delete();
         }
         return response(['status'=>'success','message'=>'all product added in cart']);
    }
    public function savepcinfo(){
        $pclists = Savepc::where('customer_id',Auth::guard('customer')->user()->id)->with('coresavepc','perisavepc','coresavepc.product','perisavepc.product','coresavepc.component','perisavepc.component')->get();
        return response()->json(['status'=>'success','pclists'=>$pclists]);
    }
    public function pcbuilder(Request $request){
        $corecomponents = Pcbuildercategory::where(['type'=>1,'status'=>1])->get();
        $peripheralscomponents = Pcbuildercategory::where(['type'=>2,'status'=>1])->get();
        $customer_id = $request->header('customerid');
        return response()->json(compact('corecomponents','peripheralscomponents'));
    }
    public function savepctocart(Request $request){
         $customer_id = $request->header('customerid');
         $items = SavepcDetails::where('savepc_id',$request->savepc_id)->get();
         foreach($items as $item){
                $store_data = new Cart();
                $store_data->product_id     = $item->product_id;
                $store_data->product_size   = $item->product_size;
                $store_data->product_color  = $item->product_color;
                $store_data->customer_id    = $customer_id;
                $store_data->quantity       = $item->quantity;
                $store_data->save();
         }
         return response(['status'=>'success','message'=>'Products remove from save pc']);
    }
    public function savepctoremove(Request $request){
         $customer_id = $request->header('customerid');
         $savepc_details = Savepc::where(['id'=>$request->savepc_id])->delete();
         $items = SavepcDetails::where('savepc_id',$request->savepc_id)->get();
         foreach($items as $item){
                $item_delete = SavepcDetails::where(['id'=>$item->id,'customer_id'=>$item->customer_id])->delete();
         }
         return response(['status'=>'success','message'=>'all product added in cart']);
    }
    
    public function savecctv(Request $request){
        
         $save_pc = new Savecctv();
         $save_pc->customer_id = Auth::guard('customer')->user()->id;
         $save_pc->save();
         
         $customer_id = $request->header('customerid');
         $items = Cctvbuilder::where('customer_id',$customer_id)->with('pccategory')->get();
         foreach($items as $item){
                $store_data = new SavecctvDetails();
                $store_data->savecctv_id      = $save_pc->id;
                $store_data->component_id   = $item->component_id;
                $store_data->product_id     = $item->product_id;
                $store_data->product_size   = $item->product_size;
                $store_data->product_color  = $item->product_color;
                $store_data->type           = $item->pccategory->type;
                $store_data->customer_id    = Auth::guard('customer')->user()->id;
                $store_data->quantity       = $item->quantity;
                $store_data->price          = $item->price;
                $store_data->save();
                
                $itemdelete = Cctvbuilder::where(['id'=>$item->id,'customer_id'=>$item->customer_id])->delete();
         }
         return response(['status'=>'success','message'=>'all product added in cart']);
    }
    public function savecctvinfo(){
        $cctvlists = Savecctv::where('customer_id',Auth::guard('customer')->user()->id)->with('coresavecctv','perisavecctv','coresavecctv.product','perisavecctv.product','coresavecctv.component','perisavecctv.component')->get();
        return response()->json(['status'=>'success','cctvlists'=>$cctvlists]);
    }
     public function savecctvtocart(Request $request){
         $customer_id = $request->header('customerid');
         $items = SavecctvDetails::where('savecctv_id',$request->savecctv_id)->get();
         foreach($items as $item){
                $store_data = new Cart();
                $store_data->product_id     = $item->product_id;
                $store_data->product_size   = $item->product_size;
                $store_data->product_color  = $item->product_color;
                $store_data->customer_id    = $customer_id;
                $store_data->quantity       = $item->quantity;
                $store_data->save();
         }
         return response(['status'=>'success','message'=>'Products remove from save cctv']);
    }
    public function savecctvtoremove(Request $request){
         $customer_id = $request->header('customerid');
         $savepc_details = Savecctv::where(['id'=>$request->savecctv_id])->delete();
         $items = SavecctvDetails::where('savecctv_id',$request->savecctv_id)->get();
         foreach($items as $item){
                $item_delete = SavecctvDetails::where(['id'=>$item->id,'customer_id'=>$item->customer_id])->delete();
         }
         return response(['status'=>'success','message'=>'all product added in cart']);
    }
    
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' =>
                $this->guard()
                    ->factory()
                    ->getTTL() *
                60 *
                24 *
                365,
        ]);
    }
    public function guard()
    {
        return Auth::guard('customer');
    }
}
