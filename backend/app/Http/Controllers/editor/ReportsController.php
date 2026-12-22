<?php
namespace App\Http\Controllers\editor;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use App\Orderdetails;
use App\Prescription;
use App\Customermessage;
use App\Comment;
use App\Order;
use App\Guestorder;
use App\Customerapply;
use App\Sellwithus;
use App\Ordertype;
use App\Product;
use App\Customer;
use App\Payment;
use App\Ordernote;
use App\Seller;
use DB;
use Mail;
use Carbon\Carbon;
class ReportsController extends Controller
{
    public function ordermanage($slug, Request $request)
    {
        if (!empty($slug)) {
            $status = Ordertype::where('slug', $slug)->first()->id;
        } else {
            $status = $request->status;          
        }

        if ($status && $request->start && $request->end) {
            $show_data = DB::table('orders')
                ->join('customers', 'orders.customerId', '=', 'customers.id')
                ->join('payments', 'orders.orderIdPrimary', '=', 'payments.orderId')
                ->join('shippings', 'orders.shippingId', '=', 'shippings.shippingPrimariId')
                ->select('orders.*', 'customers.fullName', 'customers.phoneNumber', 'customers.email', 'payments.paymentType', 'shippings.shippingfee')
                ->orderBy('orderIdPrimary', 'DESC')
                ->where('orderStatus', $status)
                ->whereBetween('orders.created_at', [$request->start, $request->end])
                ->get();
        } elseif ($status == null && $request->start && $request->end) {
            $show_data = DB::table('orders')
                ->join('customers', 'orders.customerId', '=', 'customers.id')
                ->join('payments', 'orders.orderIdPrimary', '=', 'payments.orderId')
                ->select('orders.*', 'customers.fullName', 'customers.phoneNumber', 'customers.email', 'payments.paymentType')
                ->orderBy('orderIdPrimary', 'DESC')
                ->whereBetween('orders.created_at', [$request->start, $request->end])
                ->get();
        } else {
            $show_data = DB::table('orders')
                ->join('customers', 'orders.customerId', '=', 'customers.id')
                ->join('payments', 'orders.orderIdPrimary', '=', 'payments.orderId')
                ->join('shippings', 'orders.shippingId', '=', 'shippings.shippingPrimariId')
                ->where('orders.orderStatus', $status)
                ->select('orders.*', 'customers.fullName', 'customers.phoneNumber', 'customers.email', 'payments.paymentType', 'shippings.shippingfee')
                ->orderBy('orderIdPrimary', 'DESC')
                ->get();
            // return $show_data;
            $status = 1;
        }
        // return $show_data;
        return view('backEnd.reports.ordermanage', compact('show_data', 'status'));
    }
    public function ordercancel()
    {
        $show_data = DB::table('orders')
            ->join('customers', 'orders.customerId', '=', 'customers.id')
            ->select('orders.*', 'customers.fullName', 'customers.phoneNumber')
            ->where('cancelRequest', 1)
            ->orderBy('orderIdPrimary', 'DESC')
            ->get();
        return view('backEnd.reports.ordercancel', compact('show_data'));
    }
    public function orderFilter(Request $request)
    {
        // return $request->all();
        $show_data = DB::table('orders')
            ->join('customers', 'orders.customerId', '=', 'customers.id')
            ->where('orders.orderStatus', $status)
            ->whereDate('orders.created_at', '<=', $request->enddate)
            ->whereDate('orders.created_at', '>=', $request->startdate)
            ->select('orders.*', 'customers.fullName', 'customers.phoneNumber')
            ->orderBy('orders.orderIdPrimary', 'DESC')
            ->get();
        return view('backEnd.reports.filterorders', compact('show_data'));
    }
    public function stock()
    {
        $show_data = Product::where('status', 1)
            ->with('category', 'subcat', 'childcat', 'image', 'colors', 'sizes', 'brand')
            ->where('proQuantity', '>', 1)
            ->get();
        return view('backEnd.inventory.stock', compact('show_data'));
    }
    public function stockout()
    {
        $show_data = Product::where('status', 1)
            ->with('category', 'subcat', 'childcat', 'image', 'colors', 'sizes', 'brand')
            ->where('proQuantity', '=', 0)
            ->get();
        return view('backEnd.inventory.stockout', compact('show_data'));
    }
    public function stockwarning()
    {
        $show_data = Product::where('status', 1)
            ->with('category', 'subcat', 'childcat', 'image', 'colors', 'sizes', 'brand')
            ->where('proQuantity', '<', 6)
            ->get();
        // return $show_data;
        return view('backEnd.inventory.stockwarning', compact('show_data'));
    }
    public function details($shippingId, $customerId, $orderIdPrimary)
    {
        
        $orderInfo = Order::where('orderIdPrimary', $orderIdPrimary)
            ->with('customer', 'payment')
            ->first();
        $paymentmethod = DB::table('payments')
            ->join('orders', 'payments.orderId', '=', 'orders.orderIdPrimary')
            ->where('payments.orderId', $orderIdPrimary)
            ->select('payments.*', 'orders.orderIdPrimary')
            ->first();

        $shippingInfo = DB::table('shippings')
            ->join('orders', 'shippings.shippingPrimariId', '=', 'orders.shippingId')
            ->where('shippings.shippingPrimariId', $shippingId)
            ->select('shippings.*', 'orders.*')
            ->first();
        
        $orderDetails = Orderdetails::where('orderId', $orderIdPrimary)
            ->with('productinvoice')
            ->get();
        $billingInfo = Customer::where('id', $customerId)->first();
        // return $shippingInfo;
        return view('backEnd.reports.invoice', compact('orderInfo', 'shippingInfo', 'paymentmethod', 'orderDetails', 'billingInfo'));
    }

    public function adminmessage(Request $request)
    {
        $this->validate($request, [
            'message' => 'required',
        ]);
        $conversion = new Adminmessage();
        $conversion->message = $request->message;
        $conversion->prescription_id = $request->prescriptionId;
        $conversion->admin = $request->admin;
        $conversion->save();
        Toastr::success('Message send successfully', 'success');
        return redirect()->back();
    }

    public function comment()
    {
        $comments = DB::table('comments')
            ->join('customers', 'comments.customer_id', '=', 'customers.id')
            ->join('products', 'comments.product_id', '=', 'products.id')
            ->where('comments.status', 0)
            ->select('comments.*', 'customers.fullName', 'products.id as product_id')
            ->get();
        return view('backEnd.reports.comment', compact('comments'));
    }

    public function commentAnswer($id)
    {
        $acomments = DB::table('comments')
            ->join('customers', 'comments.customer_id', '=', 'customers.id')
            ->join('products', 'comments.product_id', '=', 'products.id')
            ->where('comments.id', $id)
            ->select('comments.*', 'customers.fullName', 'products.id as product_id')
            ->first();
        return view('backEnd.reports.answer', compact('acomments'));
    }

    public function sendAnswer(Request $request)
    {
        $update_data = Comment::find($request->hidden_id);
        $update_data->answer = $request->answer;
        $update_data->admin_id = $request->admin_id;
        $update_data->status = 1;
        $update_data->save();
        Toastr::success('message', 'Your message send successfully!');
        return redirect('editor/comment/unread');
    }
    public function allComments()
    {
        $allComments = DB::table('comments')
            ->join('customers', 'comments.customer_id', '=', 'customers.id')
            ->join('products', 'comments.product_id', '=', 'products.id')
            ->join('users', 'comments.admin_id', '=', 'users.id')
            ->select('comments.*', 'customers.fullName', 'products.id as product_id', 'users.name')
            ->get();
        return view('backEnd.reports.allcomment', compact('allComments'));
    }
    public function deleteComment(Request $request)
    {
        $delete_data = Comment::find($request->hidden_id);
        $delete_data->delete();
        Toastr::success('message', 'Comment delete successfully!');
        return redirect('/editor/comment/all');
    }

    public function orderstatus($id, $status)
    {
        $order_id = Order::where('orderIdPrimary', $id)->first();
        $ordertype = Ordertype::find($status);
        if( $order_id->orderStatus == $status ) {
            // return "ok";
        } else {          
            $note = new Ordernote();
            $note->orderId = $id;
            $note->note = "Your order has been $ordertype->name";
            // return $note;
            $note->save();
        }
        $published_data = Order::where('orderIdPrimary', $id)->update(['orderStatus' => $status]);

        if ($status == 2) {
            $orderInfo = Order::where('orderIdPrimary', $id)->first();
            $findcustomer = Customer::find($orderInfo->customerId);
            // return $findcustomer;
            // return $orderInfo->trackingId;
            
            $apikey = "CuoaXr0y8egaQPATBYDhVA6j6889yrPa/5mfZcTH0s0=";
            $clientid = "b178add3-9ffb-448d-a81b-34e60a12b136";
            $senderid = "Youth IT";
            $senderid = urlencode($senderid);
            $message = "Dear Customer,Your Order #$orderInfo->trackingId Accepted. Hotline 01401 400 800. Thanks Youth IT";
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
            
            if ($findcustomer->email != null) {
                $data = $findcustomer->toArray();
                $send = Mail::send('frontEnd.emails.orderaccept', $data, function ($textmsg) use ($data) {
                    $textmsg->to($data['email']);
                    $textmsg->subject('Order Accept Successfully');
                });
            }
        } elseif ($status == 3) {
            $orderInfo = Order::where('orderIdPrimary', $id)->first();
            $findcustomer = Customer::find($orderInfo->customerId);

            
            $apikey = "CuoaXr0y8egaQPATBYDhVA6j6889yrPa/5mfZcTH0s0=";
            $clientid = "b178add3-9ffb-448d-a81b-34e60a12b136";
            $senderid = "Youth IT";
            $senderid = urlencode($senderid);
            $message = "Dear Customer, Your Order #$orderInfo->trackingId Processing. Hotline 01401 400 800. Thanks Youth IT";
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

            if ($findcustomer->email != null) {
                $data = $findcustomer->toArray();
                $send = Mail::send('frontEnd.emails.orderpicked', $data, function ($textmsg) use ($data) {
                    $textmsg->to($data['email']);
                    $textmsg->subject('Order in Process Successfully');
                });
            }
        } elseif ($status == 4) {
            $orderInfo = Order::where('orderIdPrimary', $id)->first();
            $findcustomer = Customer::find($orderInfo->customerId);

            $apikey = "CuoaXr0y8egaQPATBYDhVA6j6889yrPa/5mfZcTH0s0=";
            $clientid = "b178add3-9ffb-448d-a81b-34e60a12b136";
            $senderid = "Youth IT";
            $senderid = urlencode($senderid);
            $message = "Dear Customer, Your Order #$orderInfo->trackingId Picked. Hotline 01401 400 800. Thanks Youth IT";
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

            if ($findcustomer->email != null) {
                $data = $findcustomer->toArray();
                $send = Mail::send('frontEnd.emails.orderpicked', $data, function ($textmsg) use ($data) {
                    $textmsg->to($data['email']);
                    $textmsg->subject('Order Picked Successfully');
                });
            }
        } elseif ($status == 5) {
            $orderInfo = Order::where('orderIdPrimary', $id)->first();
            $findcustomer = Customer::find($orderInfo->customerId);

            $apikey = "CuoaXr0y8egaQPATBYDhVA6j6889yrPa/5mfZcTH0s0=";
            $clientid = "b178add3-9ffb-448d-a81b-34e60a12b136";
            $senderid = "Youth IT";
            $senderid = urlencode($senderid);
            $message = "Dear Customer, Your Order #$orderInfo->trackingId In Courier. Hotline 01401 400 800. Thanks Youth IT";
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

            if ($findcustomer->email != null) {
                $data = $findcustomer->toArray();
                $send = Mail::send('frontEnd.emails.orderpicked', $data, function ($textmsg) use ($data) {
                    $textmsg->to($data['email']);
                    $textmsg->subject('Order In Courier Successfully');
                });
            }
        } elseif ($status == 6) {
            $paymentStatus = Payment::where('orderId', $id)->update(['paymentStatus' => 'paid']);
            $orderDetails = orderDetails::where('orderId', $id)->get();
            //  return $orderDetails;
            foreach ($orderDetails as $orderDetail) {
                $product = Product::find($orderDetail->ProductId);
                $product->proQuantity = $product->proQuantity - $orderDetail->productQuantity;
                $product->save();

                // seller payment calculate
                $orderDetailsUpdate = Orderdetails::where('orderDetails',$orderDetail->orderDetails)->update(['paystatus' => 1]);
            }

            $orderInfo = Order::where('orderIdPrimary', $id)->first();
            $findcustomer = Customer::find($orderInfo->customerId);

            $apikey = "CuoaXr0y8egaQPATBYDhVA6j6889yrPa/5mfZcTH0s0=";
            $clientid = "b178add3-9ffb-448d-a81b-34e60a12b136";
            $senderid = "Youth IT";
            $senderid = urlencode($senderid);
            $message = "Dear Customer, Your Order #$orderInfo->trackingId Deliverd. Hotline 01401 400 800. Thanks Youth IT";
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

            if ($findcustomer->email != null) {
                $data = $findcustomer->toArray();
                $send = Mail::send('frontEnd.emails.orderdeliverd', $data, function ($textmsg) use ($data) {
                    $textmsg->to($data['email']);
                    $textmsg->subject('Order Delivered Successfully');
                });
            }
        } elseif ($status == 7) {
            $orderInfo = Order::where('orderIdPrimary', $id)->first();
            $paymentStatus = Order::where('orderIdPrimary', $id)->update(['cancelRequest' => 0]);
            $findcustomer = Customer::find($orderInfo->customerId);
            
            $apikey = "CuoaXr0y8egaQPATBYDhVA6j6889yrPa/5mfZcTH0s0=";
            $clientid = "b178add3-9ffb-448d-a81b-34e60a12b136";
            $senderid = "Youth IT";
            $senderid = urlencode($senderid);
            $message = "Dear Customer, Your Order #$orderInfo->trackingId Cancelled. Hotline 01401 400 800. Thanks Youth IT";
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

       
            if ($findcustomer->email != null) {
                $data = $findcustomer->toArray();
                $send = Mail::send('frontEnd.emails.orderpicked', $data, function ($textmsg) use ($data) {
                    $textmsg->to($data['email']);
                    $textmsg->subject('Order Cancelled Successfully');
                });
            }
        } elseif ($status == 8) {
            $orderInfo = Order::where('orderIdPrimary', $id)->first();
            $findcustomer = Customer::find($orderInfo->customerId);

           
            
            $apikey = "CuoaXr0y8egaQPATBYDhVA6j6889yrPa/5mfZcTH0s0=";
            $clientid = "b178add3-9ffb-448d-a81b-34e60a12b136";
            $senderid = "Youth IT";
            $senderid = urlencode($senderid);
            $message = "Dear Customer, Your Order #$orderInfo->trackingId Returned. Hotline 01401 400 800. Thanks Youth IT0 800";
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

            if ($findcustomer->email != null) {
                $data = $findcustomer->toArray();
                $send = Mail::send('frontEnd.emails.orderpicked', $data, function ($textmsg) use ($data) {
                    $textmsg->to($data['email']);
                    $textmsg->subject('Order Returned Successfully');
                });
            }
        }
        Toastr::success('message', 'Order status change successfully!');
        return redirect()->back();
    }



    public function orderlist($status)
    {
        $ordertype = Ordertype::find($status);
        $show_data = DB::table('orders')
            ->join('customers', 'orders.customerId', '=', 'customers.id')
            ->select('orders.*', 'customers.fullName', 'customers.phoneNumber')
            ->where('orderStatus', $status)
            ->orderBy('orderIdPrimary', 'DESC')
            ->get();
        return view('backEnd.reports.orderlist', compact('show_data', 'ordertype'));
    }

    public function destroy(Request $request)
    {
        $deleteId = Customerapply::find($request->hidden_id);
        $deleteId->delete();
        Toastr::success('message', 'reports  delete successfully!');
        return redirect('/editor/register/manage');
    }

    public function customerlist()
    {
        $show_data = Customer::orderBy('id', 'DESC')->get();
        return view('backEnd.reports.customerlist', compact('show_data'));
    }

    public function customerpaymanage()
    {
        $show_data = DB::table('orders')
            ->join('customers', 'orders.customerId', '=', 'customers.id')
            ->join('payments', 'orders.orderIdPrimary', '=', 'payments.orderId')
            ->select('orders.*', 'customers.fullName', 'customers.phoneNumber', 'customers.email', 'payments.orderId', 'payments.paymentType', 'payments.senderId', 'payments.transectionId', 'payments.paymentStatus')
            ->orderBy('orderIdPrimary', 'DESC')
            ->get();
        return view('backEnd.reports.customerpaymentmanage', compact('show_data'));
    }


    public function paymentDetails(Request $request)
    {
        $filter = $request->filter; 
        if ($filter == 1 && $request->start && $request->end) {
            $show_data = Order::orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->with('customer', 'payment')
                ->get();

        } elseif ($filter == 1) {
            $show_data = Order::orderBy('created_at', 'DESC')
                ->get();
            $filter = 1;
        } elseif ($filter == 2 && $request->start && $request->end) {
            $show_data = Order::whereHas('payment', function($query) {
                    $query->where('paymentType', 'bkash');
                })
                ->orderBy('created_at', 'DESC')
                ->with('customer', 'payment')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 2;
            // return $show_data;
        } elseif ($filter == 2) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where('paymentType', 'bkash');
            })
                ->orderBy('created_at', 'DESC')
                ->with('customer', 'payment')
                ->get();
            $filter = 1;
        } elseif ($filter == 3 && $request->start && $request->end) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where('paymentType', 'roket');
            })
                ->orderBy('created_at', 'DESC')
                ->with('customer', 'payment')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 1;
        } elseif ($filter == 3) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where('paymentType', 'roket');
            })
                ->orderBy('created_at', 'DESC')
                ->with('customer', 'payment')
                ->get();
           $filter = 3;
        } elseif ($filter == 4 && $request->start && $request->end) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where('paymentType', 'nagad');
            })
                ->orderBy('created_at', 'DESC')
                ->with('customer', 'payment')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 4;
           
        } elseif ($filter == 4) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where('paymentType', 'nagad');
            })
                ->orderBy('created_at', 'DESC')
                ->with('customer', 'payment')
                ->get();
            $filter = 4;
           
        } elseif ($filter == 5 && $request->start && $request->end) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where('paymentType', 'cod');
            })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->with('customer', 'payment')
                ->get();
            $filter = 5;
           
        } elseif ($filter == 5) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where('paymentType', 'cod');
            })
                ->orderBy('created_at', 'DESC')
                ->with('customer', 'payment')
                ->get();
            $filter = 5;
           
        } elseif ($filter == null && $request->start && $request->end) {
            $show_data = Order::orderBy('created_at', 'DESC')
                ->with('customer', 'payment')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 1;
           
        } else {
            $show_data = Order::orderBy('created_at','DESC')
                ->with('customer', 'payment')
                ->get();
            // return $show_data;
        }
        return view('backEnd.reports.customerpaymentdetails', compact('show_data', 'filter'));
    }

    public function paymentSummary(Request $request)
    {
        $filter = $request->filter; 
        if ($filter == 1 && $request->start && $request->end) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where('paymentStatus', 'paid');
            })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 1;
        } elseif ($filter == 1 && $request->start == null && $request->end == null) {
            $show_data = Order::whereHas('payment', function($query){
                $query->where('paymentStatus', 'paid');
            })
                ->orderBy('created_at', 'DESC')
                ->get();
            $filter = 1;
            return $show_data;
        } elseif ($filter == 2 && $request->start && $request->end) {
            $show_data = Order::whereHas('payment', function($query) {
                    $query->where(['paymentType'=> 'bkash', 'paymentStatus'=> 'paid']);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 2;
            // return $show_data;
        } elseif ($filter == 2 && $request->start == null && $request->end == null) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where(['paymentType'=> 'bkash', 'paymentStatus'=> 'paid']);
            })
                ->orderBy('created_at', 'DESC')
                ->get();
            $filter = 2;
        } elseif ($filter == 3 && $request->start && $request->end) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where(['paymentType'=> 'roket', 'paymentStatus'=> 'paid']);
            })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 1;
        } elseif ($filter == 3 && $request->start == null && $request->end == null) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where(['paymentType'=> 'roket', 'paymentStatus'=> 'paid']);
            })
                ->orderBy('created_at', 'DESC')
                ->get();
           $filter = 3;
        } elseif ($filter == 4 && $request->start && $request->end) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where(['paymentType'=> 'nagad', 'paymentStatus'=> 'paid']);
            })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 4;
           
        } elseif ($filter == 4 && $request->start == null && $request->end == null) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where(['paymentType'=> 'nagad', 'paymentStatus'=> 'paid']);
            })
                ->orderBy('created_at', 'DESC')
                ->get();
            $filter = 4;
           
        } elseif ($filter == 5 && $request->start && $request->end) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where(['paymentType'=> 'cod', 'paymentStatus'=> 'paid']);
            })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 5;
           
        } elseif ($filter == 5 && $request->start == null && $request->end == null) {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where(['paymentType'=> 'cod', 'paymentStatus'=> 'paid']);
            })
                ->orderBy('created_at', 'DESC')
                ->get();
            $filter = 5;
           
        } elseif ($filter == null && $request->start && $request->end) {
            $show_data = Order::orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 1;
           
        } else {
            $show_data = Order::whereHas('payment', function($query) {
                $query->where('paymentStatus', 'paid');
            })
                ->orderBy('created_at','DESC')
                ->with('payment')
                ->get();
            // return $show_data;
        }
        return view('backEnd.reports.customerpaymentsummary', compact('show_data', 'filter'));
    }

    public function paymentinreview(Request $request)
    {
        $update_pending = Payment::find($request->hidden_id);
        $update_pending->paymentStatus = 'in-review';
        $update_pending->save();
        Toastr::success('message', 'Payment status Pending updated successfully!');
        return redirect('/editor/order/customer/manage');
    }
    public function paymentpending(Request $request)
    {
        $update_pending = Payment::find($request->hidden_id);
        $update_pending->paymentStatus = 'pending';
        $update_pending->save();
        Toastr::success('message', 'Payment status Pending updated successfully!');
        return redirect('/editor/order/customer/manage');
    }

    public function paymentapproved(Request $request)
    {
        $update_approved = Payment::find($request->hidden_id);
        $update_approved->paymentStatus = 'paid';
        $update_approved->save();
        Toastr::success('message', 'Payment status Paid updated successfully!');
        return redirect('/editor/order/customer/manage');
    }

    public function paymentrejected(Request $request)
    {
        $update_approved = Payment::find($request->hidden_id);
        $update_approved->paymentStatus = 'rejected';
        $update_approved->save();
        Toastr::success('message', 'Payment status Rejected updated successfully!');
        return redirect('/editor/order/customer/manage');
    }
    public function detailsReport(Request $request)
    {
        $status = $request->status; 
        if ($status && $request->start && $request->end) {
            $show_data = Order::where('orderStatus', $status)
                ->with('customer', 'orderdetails')
                ->orderBy('orderIdPrimary', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();

        } elseif ($status == null && $request->start && $request->end) {
            $show_data = Order::with('customer', 'orderdetails')
                ->orderBy('orderIdPrimary', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
        } else {
            $show_data = "";
            // return $show_data;
        }
        return view('backEnd.reports.orderdetails', compact('show_data'));
    }
    public function summaryReport(Request $request)
    {
        $status = $request->status; 
        if ($status && $request->start && $request->end) {
            $show_data = Order::where('orderStatus', $status)
                ->with('orderdetails')
                ->orderBy('orderIdPrimary', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            // return $show_data;

        } elseif ($status == null && $request->start && $request->end) {
            $show_data = Order::with('orderdetails')
                ->orderBy('orderIdPrimary', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            // return $show_data;
        } else {
            $show_data = "";
            // return $show_data;
        }
        return view('backEnd.reports.ordersummary', compact('show_data'));
    }
    public function saleDetailReport(Request $request)
    {
        $filter = $request->filter; 
        if ($filter == 1 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            // return $show_data;

        } elseif ($filter == 1) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->get();
            $filter = 1;
            // return $show_data;
        }elseif ($filter == 2 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereDate('created_at', Carbon::today())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 2) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereDate('created_at', Carbon::today())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 3 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereDate('created_at', Carbon::yesterday())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 3) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereDate('created_at', Carbon::yesterday())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 4 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereMonth('created_at', Carbon::now()->month)
                ->get();
            $filter = 1;
            // return $show_data;
        }  elseif ($filter == 4) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereMonth('created_at', Carbon::now()->month)
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 5 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereDate('created_at', Carbon::now()->subMonth())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 5) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereDate('created_at', Carbon::now()->subMonth())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 6 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereYear('created_at', Carbon::now()->year)
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 6) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereYear('created_at', Carbon::now()->year)
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 7 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereYear('created_at', Carbon::now()->subYear())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 7) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereYear('created_at', Carbon::now()->subYear())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == null && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 1;
            // return $show_data;
        } else {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
            ->orderBy('created_at','DESC')
            ->get();
            // return $delivered;
        }
        return view('backEnd.reports.saledetails', compact('show_data', 'filter'));
    }
    public function saleSummaryReport(Request $request)
    {
        $filter = $request->filter; 
        if ($filter == 1 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            // return $show_data;

        } elseif ($filter == 1) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 2 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereDate('created_at', Carbon::today())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 2) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereDate('created_at', Carbon::today())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 3 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereDate('created_at', Carbon::yesterday())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 3) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereDate('created_at', Carbon::yesterday())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 4 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereMonth('created_at', Carbon::now()->month)
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 4) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereMonth('created_at', Carbon::now()->month)
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 5 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereDate('created_at', Carbon::now()->subMonth())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 5) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereDate('created_at', Carbon::now()->subMonth())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 6 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereYear('created_at', Carbon::now()->year)
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 6) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereYear('created_at', Carbon::now()->year)
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 7 && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereYear('created_at', Carbon::now()->subYear())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 7) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->whereYear('created_at', Carbon::now()->subYear())
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == null && $request->start && $request->end) {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
                ->orderBy('created_at', 'DESC')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 1;
            // return $show_data;
        } else {
            $show_data = Orderdetails::whereHas('order', function($query) {
                    $query->where('orderStatus',6);
                })
            ->orderBy('created_at','DESC')
            ->get();
            // return $delivered;
            // return $show_data;
        }
        return view('backEnd.reports.salesummary', compact('show_data', 'filter'));
    }
    public function transactionMonthlySummary(Request $request)
    {
        $filter = $request->filter; 
        if ($filter == 1 && $request->start && $request->end) {
            $show_data = Payment::where('paymentStatus', 'paid')
                ->orderBy('created_at', 'DESC')
                ->with('order')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 1;
            // return $show_data;

        } elseif ($filter == 1 && $request->start == '' && $request->end == '') {
            $show_data = Payment::where('paymentStatus', 'paid')
                ->orderBy('created_at', 'DESC')
                ->with('order')
                ->whereMonth('created_at', Carbon::now()->month)
                ->get();
            $filter = 1;
            // return $show_data;
        } elseif ($filter == 2 && $request->start && $request->end) {
            $show_data = Payment::where('paymentStatus', 'paid')
                ->orderBy('created_at', 'DESC')
                ->with('order')
                ->whereBetween('created_at', [$request->start, $request->end])
                ->get();
            $filter = 2;
            // return $show_data;
        } elseif ($filter == 2 && $request->start == '' && $request->end == '') {
            $show_data = Payment::where('paymentStatus', 'paid')
                ->orderBy('created_at', 'DESC')
                ->with('order')
                ->whereDate('created_at', Carbon::now()->subMonth())
                ->get();
            $filter = 2;
            return $show_data;
        } else {
            $show_data = Payment::where('paymentStatus', 'paid')
            ->orderBy('created_at','DESC')
            ->with('order')
            ->whereDate('created_at', Carbon::now()->subMonth())
            ->get();
            // return $show_data;
            // return 'ok';
        }
        return view('backEnd.reports.transactionmonthlysummary', compact('show_data', 'filter'));
    }

}
