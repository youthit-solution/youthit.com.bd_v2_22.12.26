@extends('backEnd.layouts.master') 
@section('title','Customer Payment Details Report') 
@section('main_content')
<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Customer Payment Details Reports</h3>
                    <div class="short_button"></div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="dashboard-filter">
                        <form class="form-row">
                            <div class="col-sm-3">
                                <label>From Date </label>
                                <input class="form-control mydate" name="start" type="date" value="{{old('mydate')}}" />
                            </div>
                            <div class="col-sm-3">
                                <label>To Date</label>
                                <input class="form-control mydate" name="end" type="date" value="{{old('end')}}" />
                            </div>
                            <div class="col-sm-3">
                                <div class="from-group">
                                    <label>Select Filter</label>
                                    <select name="filter" class="form-control">
                                        <option value="1" {{ $filter== 1 ? 'selected' : '' }}>All</option>
                                        <option value="2" {{ $filter == 2 ? 'selected' : '' }}>bKash</option>
                                        <option value="3" {{ $filter == 3 ? 'selected' : '' }}>Rocket</option>
                                        <option value="4" {{ $filter == 4 ? 'selected' : '' }}>Nagod</option>
                                        <option value="5" {{ $filter == 5 ? 'selected' : '' }}>Cash On Delivery</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <label></label>
                                <input class="btn btn-success" value="Submit" type="submit" />
                            </div>
                        </form>
                    </div>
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
                                    <th style="white-space: nowrap;">Amount</th>
                                    <th style="white-space: nowrap;">Payment Method</th>
                                    <th style="white-space: nowrap;">Transaction No</th>
                                    <th style="white-space: nowrap;">From Account</th>
                                    <th>Status</th>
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
                                    <td>{{$value->customer ? $value->customer->fullName : ''}}</td>
                                    <td>{{$value->customer ? $value->customer->phoneNumber : ''}}</td>
                                    <td>{{$value->customer ? $value->customer->email : ''}}</td>
                                    <td style="white-space: nowrap;">BDT {{$value->orderTotal}}</td>
                                    <td style="white-space: nowrap">
                                        @if($value->payment->paymentType == 'cod')
                                        <span>Cash On Delivery</span>
                                        @elseif($value->payment->paymentType == 'bkash')
                                        <span>BKash</span>
                                        @elseif($value->payment->paymentType == 'roket')
                                        <span>Rocket</span>
                                        @endif
                                    </td>
                                    <td>
                                    	@if($value->payment->paymentType == 'cod')
                                    		N/A
                                    	@else
                                    		{{$value->payment->transectionId}}
                                    	@endif
                                    </td>
                                    <td>
                                    	@if($value->payment->paymentType == 'cod')
                                    		N/A
                                    	@else
                                    		{{ $value->payment->senderId }}</td>
                                    	@endif

                                    <td style="text-transform: capitalize;">
                                        {{ $value->payment->paymentStatus }}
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
