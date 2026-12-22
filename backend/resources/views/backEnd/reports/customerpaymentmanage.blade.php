@extends('backEnd.layouts.master') 
@section('title','Customer Payment Manage') 
@section('main_content')
<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Customer Payment Information</h3>
                    <div class="short_button"></div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    @php $total = 0; @endphp
                    <div class="table-responsive">
                        <table id="example" class="table table-responsive-sm table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="white-space: nowrap;">SL</th>
                                    <th style="white-space: nowrap;">Order No</th>
                                    <th style="white-space: nowrap;">Order Date</th>
                                    <th style="white-space: nowrap;">Customer Name</th>
                                    <th style="white-space: nowrap;">Mobile No</th>
                                    <th style="white-space: nowrap;">Email</th>
                                    <th style="white-space: nowrap;">Total Taka</th>
                                    <th style="white-space: nowrap;">Receiver Account No</th>
                                    <th style="white-space: nowrap;">Payment Method</th>
                                    <th style="white-space: nowrap;">Transaction No</th>
                                    <th style="white-space: nowrap;">Sender Account No</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($show_data as $key=>$value)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>#{{$value->trackingId}}</td>
                                    <td style="white-space: nowrap;">
                                        <p><strong>Date: </strong> {{date('F d, Y', strtotime($value->created_at))}}</p>
                                        <p><strong>Time: </strong> {{date('h:i:s a', strtotime($value->created_at))}}</p>
                                    </td>
                                    <td>{{$value->fullName}}</td>
                                    <td>{{$value->phoneNumber}}</td>
                                    <td>{{$value->email}}</td>
                                    <td style="white-space: nowrap;">BDT {{$value->orderTotal}}</td>
                                    <td>{{$value->email}}</td>
                                    <td style="text-transform: uppercase;">{{$value->paymentType}}</td>
                                    <td>
                                    	@if($value->paymentType == 'cod')
                                    		N/A
                                    	@else
                                    		{{$value->transectionId}}
                                    	@endif
                                    </td>
                                    <td>
                                    	@if($value->paymentType == 'cod')
                                    		N/A
                                    	@else
                                    		{{ $value->senderId }}</td>
                                    	@endif

                                    <td style="text-transform: capitalize;">
                                        {{ $value->paymentStatus }}
                                    </td>
                                    <td>
                                        <ul class="action_buttons dropdown">
                                            <button class=" dropdown-toggle" type="button" data-toggle="dropdown">Action Button <span class="caret"></span></button>
                                            <ul class="dropdown-menu">
                                                @if($value->paymentStatus == "pending")
                                                <div style="display: none;"></div>
                                                @else
                                                <li>
                                                    <form action="{{url('editor/payment/status/pending')}}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="hidden_id" value="{{$value->orderId}}">
                                                        <button type="submit" class="thumbs_up" title="On Hold"><i class="fa fa-thumbs-down"></i> On Hold</button> 
                                                    </form>
                                                </li>
                                                @endif

                                                @if($value->paymentStatus == "in-review")
                                                <div style="display: none;"></div>
                                                @else
                                                <li>
                                                    <form action="{{url('editor/payment/status/in-review')}}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="hidden_id" value="{{$value->orderId}}">
                                                        <button type="submit" class="thumbs_up" title="In Review"><i class="fa fa-thumbs-down"></i> In Review</button> 
                                                    </form>
                                                </li>
                                                @endif

                                                @if($value->paymentStatus == "paid")
                                                <div style="display: none;"></div>
                                                @else
                                                <li>
                                                    <form action="{{url('editor/payment/status/approved')}}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="hidden_id" value="{{$value->orderId}}">
                                                        <button type="submit" class="thumbs_up" title="Approved"><i class="fa fa-thumbs-up"></i> Approved</button> 
                                                    </form>
                                                </li>
                                                @endif

                                                @if($value->paymentStatus == "rejected")
                                                <div style="display: none;"></div>
                                                @else
                                                <li>
                                                    <form action="{{url('editor/payment/status/rejected')}}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="hidden_id" value="{{$value->orderId}}">
                                                        <button type="submit" class="thumbs_up" title="Reject"><i class="fa fa-thumbs-down"></i> Reject</button> 
                                                    </form>
                                                </li>
                                                @endif
                                            </ul>
                                        </ul>
                                    </td>
                                    @php 
                                        $total +=$value->orderTotal; 
                                    @endphp
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td style="text-align: right;" colspan="5">
                                        <strong>Total</strong>
                                    </td>
                                    <td>
                                        <strong>{{ $total }} BDT</strong>
                                    </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
</section>
<!-- /.content -->
@endsection
