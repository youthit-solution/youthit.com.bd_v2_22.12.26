<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Util\BkashCredential;
use Illuminate\Http\Request;
use App\Area;
use App\Payment;
use App\Order;
use Session;
use Toastr;
use Illuminate\Support\Str;

class CheckoutURLController extends Controller
{
    private $base_url;
    private $app_key;
    private $app_secret;
    private $username;
    private $password;

    public function __construct()
    {
        // $this->base_url = 'https://tokenized.sandbox.bka.sh/v1.2.0-beta';
        // $this->app_key = '4f6o0cjiki2rfm34kfdadl1eqq'; // bKash Merchant API APP KEY
        // $this->app_secret = '2is7hdktrekvrbljjh44ll3d9l1dtjo4pasmjvs5vl5qr3fug4b'; // bKash Merchant API APP SECRET
        // $this->username = 'sandboxTokenizedUser02'; // bKash Merchant API USERNAME
        // $this->password = 'sandboxTokenizedUser02@12345'; // bKash Merchant API PASSWORD
        
        $this->base_url = 'https://tokenized.pay.bka.sh/v1.2.0-beta';
        $this->app_key = 'mqqCxcArQgsBgBt8zTe0BEGFtc'; // bKash Merchant API APP KEY
        $this->app_secret = 'j1DjhapLbIzKI2qwnA2NK9IHbTUmoMYUx6CVKGIJemd5tTlld9zp'; // bKash Merchant API APP SECRET
        $this->username = '01401400800'; // bKash Merchant API USERNAME
        $this->password = 'rYgY9.%>S0e'; // bKash Merchant API PASSWORD
        
        
        
        
    }

    public function authHeaders(){
        return array(
            'Content-Type:application/json',
            'Authorization:' .Session::get('bkash_token'),
            'X-APP-Key:'.$this->app_key
        );
    }
         
    public function curlWithBody($url,$header,$method,$body_data_json){
        $curl = curl_init($this->base_url.$url);
        curl_setopt($curl,CURLOPT_HTTPHEADER, $header);
        curl_setopt($curl,CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl,CURLOPT_POSTFIELDS, $body_data_json);
        curl_setopt($curl,CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($curl, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }

    public function grant()
    {
        $header = array(
                'Content-Type:application/json',
                'username:'.$this->username,
                'password:'.$this->password
                );
        $header_data_json=json_encode($header);

        $body_data = array('app_key'=> $this->app_key, 'app_secret'=>$this->app_secret);
        $body_data_json=json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/token/grant',$header,'POST',$body_data_json);
        
        $token = json_decode($response)->id_token;

        return $token;
    }

    public function create(Request $request)
    {     
         $orderInfo = Order::where('orderIdPrimary',$request->orderId)->first();
        //  dd($orderInfo);
         $amount = $orderInfo->orderTotal;
         $orderId = $orderInfo->trackingId;
        // dd(Session::get('payment_amount'));
        
        Session::forget('bkash_token');
        $token = $this->grant();
        Session::put('bkash_token', $token);

        $header =$this->authHeaders();

        $body_data = array(
            'mode' => '0011',
            'payerReference' => ' ',
            'callbackURL' => 'https://youthit.com.bd/backend/bkash/checkout-url/callback?orderId='.$orderId,
            'amount' => $amount,
            'currency' => 'BDT',
            'intent' => 'sale',
            'merchantInvoiceNumber' => "Inv".Str::random(10)
        );
        $body_data_json=json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/create',$header,'POST',$body_data_json);
        
        //dd($response);
        
        Session::forget('paymentID');
        Session::put('paymentID', json_decode($response)->paymentID);
        
        return redirect((json_decode($response)->bkashURL));
        
    }

    public function execute($paymentID)
    {

        $header =$this->authHeaders();

        $body_data = array(
            'paymentID' => $paymentID
        );
        $body_data_json=json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/execute',$header,'POST',$body_data_json);
        
        return $response;
    }

    public function query($paymentID)
    {

        $header =$this->authHeaders();

        $body_data = array(
            'paymentID' => $paymentID,
        );
        $body_data_json=json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/payment/status',$header,'POST',$body_data_json);
        return $response;
    }

    public function callback(Request $request)
    {
        $allRequest = $request->all();
        // dd($allRequest);
        if(isset($allRequest['status']) && $allRequest['status'] == 'failure'){
            Toastr::error('Opps, Your bkash payment failed', 'Failed!');
            return redirect()->away('https://youthit.com.bd/customer/orders');
            
        }else if(isset($allRequest['status']) && $allRequest['status'] == 'cancel'){
            Toastr::error('Opps, Your bkash payment cancelld', 'Cancelled!');
            return redirect()->away('https://youthit.com.bd/customer/orders');
        }else{
            $response = $this->execute($allRequest['paymentID']);
            $arr = json_decode($response,true);
            if(array_key_exists("statusCode",$arr) && $arr['statusCode'] != '0000'){
                Toastr::error('Opps, Your bkash payment failed', 'Failed!');
                return $arr['statusMessage'];
               // return redirect('/customer/order');
            }else if(array_key_exists("message",$arr)){
                sleep(1);
                $queryResponse = $this->query($allRequest['paymentID']);
                return redirect()->away('https://youthit.com.bd/customer/orders');
            }
            $queryResponse = $this->query($allRequest['paymentID']);
            $order = Order::where('trackingId',$allRequest['orderId'])->select('orderIdPrimary')->first();
            $payment = Payment::where('orderId',$order->orderIdPrimary)->first();
            $payment->transectionId = $allRequest['paymentID'];
            $payment->paymentStatus = 'paid';
            $payment->save();
            Toastr::success('Thanks, Your bkash payment successfully done', 'Success!');
            return redirect()->away('https://youthit.com.bd/customer/orders');
        }
    }
 
    public function getRefund(Request $request)
    {
        return view('CheckoutURL.refund');
    }

    public function refund(Request $request)
    {
        Session::forget('bkash_token');
        $token = $this->grant();
        Session::put('bkash_token', $token);

        $header =$this->authHeaders();

        $body_data = array(
            'paymentID' => $request->paymentID,
            'amount' =>  $request->amount,
            'trxID' => $request->trxID,
            'sku' => 'sku',
            'reason' => 'Quality issue'
        );
     
        $body_data_json=json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/payment/refund',$header,'POST',$body_data_json);
        // your database operation
        return view('CheckoutURL.refund')->with([
            'response' => $response,
        ]);
    }

    
    public function getRefundStatus(Request $request)
    {
        return view('CheckoutURL.refund-status');
    }

    public function refundStatus(Request $request)
    {     
        Session::forget('bkash_token');  
        $token = $this->grant();
        Session::put('bkash_token', $token);

        $header =$this->authHeaders();

        $body_data = array(
            'paymentID' => $request->paymentID,
            'trxID' => $request->trxID,
        );
        $body_data_json = json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/payment/refund',$header,'POST',$body_data_json);
                
        return view('CheckoutURL.refund-status')->with([
            'response' => $response,
        ]);
    }
    
}
