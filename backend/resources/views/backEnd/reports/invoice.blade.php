@extends('backEnd.layouts.master')
@section('title','Order Manage')
@section('main_content')
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>A simple, clean, and responsive HTML invoice template</title>
    
    <style>
      @page { size: auto;  margin: 0mm; }
       
    .invoice-box {
        max-width: 950px;
        margin: auto;
        border: 1px solid #eee;
        background: #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, .15);
        font-size: 16px;
        line-height: 24px;
        font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
        color: #555;
        position: relative;
        overflow: hidden;
    }
    
    .invoice-box table {
        width: 100%;
        line-height: inherit;
        text-align: left;
    }
    .table td, .table th {
        padding: 8px 10px;
    }
    @media only screen and (max-width: 600px) {
        .invoice-box table tr.top table td {
            width: 100%;
            display: block;
            text-align: center;
        }
        
        .invoice-box table tr.information table td {
            width: 100%;
            display: block;
            text-align: center;
        }
    }
    /** RTL **/
    .rtl {
        direction: rtl;
        font-family: Tahoma, 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
    }
    .rtl table {
        text-align: right;
    }
    
    .rtl table tr td:nth-child(2) {
        text-align: left;
    }
    .paidbar {
        display: inline-block;
        position: absolute;
        right: -53px;
        top: 39px;
        background: #08c437;
        transform: rotate(49deg);
        width: 220px;
        text-align: center;
        color: #fff;
        padding: 7px;
    }
    .paidbar h4 {
        margin: 0;
        text-transform: uppercase;
    }
    </style>
</head>

<body>
<div style="width:100%;text-align-center">
       <button onclick="myFunction()" style="color: #fff;border: 0;padding: 6px 12px;background: green;border-radius: 5px;margin: 0 auto;
    margin-bottom: 0px;text-align: center;display: block;margin-bottom: 15px;cursor: pointer;" class="no-print"><i class="fa fa-print"></i></button>
</div>
    <p class="no-print" style="margin-bottom:10px;text-align: center;">আপনি যদি পিডিএফ আকারে ইনভয়েসটি ডাউনলোড করতে চান তাহলে প্রিন্ট এ  ক্লিক করে  Save As PDF এ সেভ করুন </p>
    <div class="invoice-box" id="printDivone">
        <div style="background-color: #eee;padding: 30px">
            <table>
                <tr style="display: flex;justify-content: space-between;">
                    <td class="title">
                        @foreach($mainlogo as $logo)
                        <img src="{{asset($logo->image)}}" style="max-width: 100%;height:70px;display:block !important;print-color-adjust: exact !important;margin-bottom: 14px;margin-top: 25px;">
                        @endforeach
                    </td>
                    <td style=" margin-top: 50px; margin-right: 80px; ">
                        <div>
                            <?php echo DNS2D::getBarcodeHTML(url('/').'/track/parcel/'.$orderInfo->trackingId, 'QRCODE',2,2); ?>
                        </div>
                    </td>
                </tr>
            </table>
            <table style="margin-top:30px;">
                <tr style="display: flex;justify-content: space-between;">
                    <td style="width: 50%;">
                        <h4>Youth IT</h4>
                        @foreach($contactinfoes as $key=>$value)
                        <p style="max-width: 300px">{{$value->address}}</p>
                        <p>Email: {{$value->email}}</p>
                        <p>Phone: {{$value->phone}}</p>
                        @endforeach
                    </td>
                    <td>
                        <p>Order No : <strong>{{$orderInfo->trackingId}}</strong></p>
                        <p>Order Date : {{date('d-F-Y', strtotime($shippingInfo->created_at))}}</p>
                        <p>Payment Type : {{$paymentmethod->paymentType}}</p>
                        <p>Payment Status : {{$paymentmethod->paymentStatus}}</p>

                    </td>
                </tr>
            </table>
        </div>
        <div style="padding: 30px">
            <table>
                <tr style="display: flex;justify-content: space-between;">
                    <td style="padding:30px 0; width: 50%">
                        Shipping Address :<br>
                        @if($shippingInfo !=NULL) 
                        <strong>{{$shippingInfo->name}}</strong> <br>
                        {{$shippingInfo->address}}<br>
                        Phone : {{$shippingInfo->phone}}<br>
                        @endif
                    </td>
                    <td style="padding:30px 0">
                        Billing Address :<br>
                        @if($billingInfo !=NULL) 
                        <strong>{{$billingInfo->fullName}}</strong> <br>
                        {{$billingInfo->address}}<br>
                        Phone : {{$billingInfo->phoneNumber}}<br>
                        @endif
                    </td>
                    
                    <td>
                        
                    </td>
                </tr>
            </table>
            <table class="table table-bordered" style="border: none">
                <thead>
                    <tr style="text-align: center;">
                        <td style="background: #eee !important;border-color: #fff !important;border-width: 2px;border-style: solid;">Photo</td>
                        <td style="background: #eee !important;border-color: #fff !important;border-width: 2px;border-style: solid;">Product Name</td>
                        <td style="background: #eee !important;border-color: #fff !important;border-width: 2px;border-style: solid;">Delivery Type</td>
                        <td style="background: #eee !important;border-color: #fff !important;border-width: 2px;border-style: solid;">Quantity</td>
                        <td style="background: #eee !important;border-color: #fff !important;border-width: 2px;border-style: solid;">Unit Price</td>
                        <td style="background: #eee !important;border-color: #fff !important;border-width: 2px;border-style: solid;">Product Code</td>
                        <td style="background: #eee !important;border-color: #fff !important;border-width: 2px;border-style: solid;">Price</td>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $subtotal = 0;
                    @endphp
                 @foreach($orderDetails as $key=>$value)
                    <tr style="border: 1px solid #ddd !important">

                        <td><img style="height: 40px; width: 40px;" src="{{ asset($value->productinvoice->image->image)}}"></td>
                        <td style="border: 1px solid #ddd !important">{{$value->productName}} 
                        </td>
                        <td>{{ $value->productinvoice->homedelivery ? "Home Delivery": "Not Specified"}}</td>
                        <td>{{ $value->productQuantity }}</td>
                        <td>BDT {{ $value->productPrice }}</td>
                        <td>RS{{ $value->productinvoice->proCode ? $value->productinvoice->proCode : $value->ProductId }}</td>
                        <td>{{$value->productPrice}} x {{$value->productQuantity}} = BDT {{$value->productPrice*$value->productQuantity}} /-</td>
                    </tr>
                    @php
                        $subtotal += $value->productPrice*$value->productQuantity;
                    @endphp
                    @endforeach
                </tbody>
            </table>
            <table style="width: 50%; float: right;">
                <tbody>
                    
                    <tr style="">
                        <td style="text-align: left;border: none;padding-left: 30px;"><strong>Sub Total</strong></td>
                        <td style="text-align: right;border: none;padding-right: 30px"><strong>BDT {{$subtotal}} /-</strong></td>
                    </tr>
                    <tr style="border: none;">
                        <td style="text-align: left;border: none;padding-left: 30px;"><strong>Shipping Fee</strong></td>
                        <td style="text-align: right;border: none;padding-right: 30px"><strong>BDT {{$shippingInfo->shippingfee}} /-</strong></td>
                    </tr>
                    <tr style="border: none;">
                        <td style="text-align: left;border: none;padding-left: 30px;"><strong>Discount</strong></td>
                        <td style="text-align: right;border: none;padding-right: 30px"><strong>BDT {{$orderInfo->discount}} /-</strong></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #000">
                        <td style="text-align: left;border: none;padding-left: 30px;"><strong>Grand Total</strong></td>
                        <td style="text-align: right;border: none;padding-right: 30px"><strong>BDT {{$orderInfo->orderTotal}} /-</strong></td>
                    </tr>
                </tbody>
            <table>
                <tr>
                    <td  style="padding-top: 35px;padding-bottom: 20px;"><h4>Transactions</h4></td>
                </tr>
            </table>
            <table class="table table-bordered" style="border: 2px solid #ddd !important">
                <thead>
                    <tr>
                        <td style="background: #eee !important">Payment Type</td>
                        <td style="background: #eee !important">Sender Number</td>
                        <td style="background: #eee !important">Transaction ID</td>
                        <td style="background: #eee !important">Payment Status</td>
                    </tr>
                </thead>
                <tbody style="border: 2px solid #ddd !important">
                    <tr style="border: 2px solid #ddd !important">
                        <td style="border: 2px solid #ddd !important">{{$paymentmethod->paymentType}}</td>
                        <td style="border: 2px solid #ddd !important">{{$paymentmethod->senderId}}</td>
                        <td style="border: 2px solid #ddd !important">{{$paymentmethod->transectionId}}</td>
                        <td style="border: 2px solid #ddd !important">{{$paymentmethod->paymentStatus}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="paidbar">
            <h4>{{$paymentmethod->paymentStatus}}</h4>
        </div>
    </div>
    <script>
        function myFunction() {
            window.print();
        }
    </script>
</body>
</html>
@endsection
