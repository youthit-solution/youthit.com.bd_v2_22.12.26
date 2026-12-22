@extends('backEnd.layouts.master')
@section('title','advertisment Manage')
@section('main_content')
<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Monthly Transaction Summary Report</h3>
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
                                        <option value="1" {{ $filter== 1 ? 'selected' : '' }}>Current Month</option>
			                            <option value="2" {{ $filter == 2 ? 'selected' : '' }}>Last Month</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <label></label>
                                <input class="btn btn-success" value="Submit" type="submit" />
                            </div>
                        </form>
                    </div>
                    @php 
                    $totalordervalue = 0;
                    @endphp
                    <div class="table-responsive">
                        <table class="table table-responsive-sm table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Payment Type</th>
                                    <th>Sender ID</th>
                                    <th>Transaction ID</th>
                                    <th>Payment Status</th>
                                    <th>Order Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($show_data as $key=>$value)
                                <tr>
                                    <td>
                                        <p><strong>Date: </strong> {{ date('F d, Y', strtotime($value->created_at)) }}</p>
                                        <p><strong>Time: </strong> {{ date('h:i:s a', strtotime($value->created_at)) }}</p>
                                    </td>                                    
                                    <td>
                                    	@if($value->paymentType == 'cod')
                                        <b>Cash On Delivery</b>
                                    	@elseif($value->paymentType == 'bkash')
                                        <b>BKash</b>
                                    	@elseif($value->paymentType == 'roket')
                                        <b>Rocket</b>
                                    	@elseif($value->paymentType == 'nagad')
                                        <b>Nagad</b>
                                    	@endif
                                    </td>
                                    <td>                                    	
                                    	@if($value->paymentType == 'cod')
                                    	N/A
                                    	@elseif($value->paymentType == 'bkash' || $value->paymentType == 'roket' || $value->paymentType == 'nagad')
                                        {{ $value->senderId }}
                                    	@else
                                        <b>Not Given</b>
                                    	@endif
                                    </td>
                                    <td>                                    	
                                    	@if($value->paymentType == 'cod')
                                    	N/A
                                    	@elseif($value->paymentType == 'bkash' || $value->paymentType == 'roket' || $value->paymentType == 'nagad')
                                        {{ $value->transectionId }}
                                    	@elseif($value->transectionId == NULL)
                                        <b>Not Given</b>
                                    	@endif
                                    </td>
                                    <td>                                    	
                                    	@if($value->paymentStatus == 'paid')
                                    	Paid
                                    	@elseif($value->paymentStatus == 'unpaid')
                                        Unpaid
                                    	@elseif($value->paymentStatus == 'in-review')
                                        In Review
                                    	@endif
                                    </td>
                                    @php
                                        $ordertotal = $value->order->orderTotal
                                    @endphp
                                    <td>{{$value->order ? $value->order->orderTotal : ''}}</td>
                                </tr>
                                @php
                                    $totalordervalue += $value->order->orderTotal
                                @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" style="text-align: center;">
                                        <strong>Total</strong>
                                    </td>
                                    <td>
                                        <strong>{{ $totalordervalue }} BDT</strong>
                                    </td>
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