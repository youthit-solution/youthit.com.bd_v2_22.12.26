@extends('backEnd.layouts.master') 
@section('title','Order Manage') 
@section('main_content')
<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Order information</h3>
                    <div class="short_button"></div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="dashboard-filter">
                        <form class="form-row">
                            <div class="col-sm-3">
                                <div class="from-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">All</option>
                                        @foreach($ordertypes as $orderstatus)
                                        <option value="{{$orderstatus->id}}" class="form-control" >{{$orderstatus->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-3">
                                <label>Start (optional)</label>
                                <input class="form-control mydate" name="start" type="date" value="{{old('mydate')}}" />
                            </div>
                            <div class="col-sm-3">
                                <label>End (optional)</label>
                                <input class="form-control mydate" name="end" type="date" value="{{old('end')}}" />
                            </div>
                            <div class="col-sm-3">
                                <label></label>
                                <input class="btn btn-success" value="Apply" type="submit" />
                            </div>
                        </form>
                    </div>
                    @php $total = 0; @endphp
                    <div class="table-responsive">
                        <table id="example" class="table table-responsive-sm table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="white-space: nowrap;">SL No</th>
                                    <th style="white-space: nowrap;">Order No</th>
                                    <th style="white-space: nowrap;">Order Date</th>
                                    <th style="white-space: nowrap;">Customer Name</th>
                                    <th style="white-space: nowrap;">Mobile No</th>
                                    <th style="white-space: nowrap;">Email</th>
                                    <th style="white-space: nowrap;">Product Description</th>
                                    <th style="white-space: nowrap;">Coupon</th>
                                    <th style="white-space: nowrap;">Discount</th>
                                    <th style="white-space: nowrap;">Delivery Charge</th>
                                    <th style="white-space: nowrap;">Payment Method</th>
                                    <th style="white-space: nowrap;">Total Taka</th>
                                    <th style="white-space: nowrap;">Status</th>
                                    <th style="white-space: nowrap;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($show_data as $key=>$value)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>#{{$value->trackingId}}</td>
                                    <td>
                                        <p style="white-space: nowrap;"><strong>Date: </strong> {{date('F d, Y', strtotime($value->created_at))}}</p>
                                        <p style="white-space: nowrap;"><strong>Time: </strong> {{date('h:i:s a', strtotime($value->created_at))}}</p>
                                    </td>
                                    <td>{{$value->fullName}}</td>
                                    <td>{{$value->phoneNumber}}</td>
                                    <td>{{$value->email}}</td>
                                    <td>
                                        <a class="btn btn-info d-block" target="_blank" href="{{url('editor/order/details/'.$value->shippingId.'/'.$value->customerId.'/'.$value->orderIdPrimary)}}"><i class="fa fa-eye"></i></a>
                                    </td>
                                    <td>{{ $value->coupon}}</td>
                                    <td>{{$value->discount}}</td>
                                    <td>{{$value->shippingfee}}</td>
                                    <td style="text-transform: uppercase;">{{$value->paymentType}}</td>
                                    <td style="white-space: nowrap;">BDT {{$value->orderTotal}}</td>
                                    <td>@foreach($ordertypes as $orderstatus) @if($orderstatus->id == $value->orderStatus) {{$orderstatus->name}} @endif @endforeach</td>
                                    <td>
                                        <ul class="action_buttons dropdown">
                                            <button class="dropdown-toggle" type="button" data-toggle="dropdown">Action Button</button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="text-dark" target="_blank" href="{{url('editor/order/details/'.$value->shippingId.'/'.$value->customerId.'/'.$value->orderIdPrimary)}}"> <i class="fa fa-eye"></i> Details View </a>
                                                </li>
                                                @foreach($ordertypes as $orderstatus)
                                                <li>
                                                    <a href="{{url('editor/order/status/'.$value->orderIdPrimary.'/'.$orderstatus->id)}}" class="text-dark" onclick="return confirm('are you want change status?')">
                                                        @if($orderstatus->id == $value->orderStatus) <i class="fa fa-check"></i> @endif {{$orderstatus->name}}
                                                    </a>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </ul>
                                    </td>
                                    @php $total +=$value->orderTotal; @endphp
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="11" style="text-align: right;">
                                        <strong>Total</strong>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <strong>{{$total}} BDT</strong>
                                    </td>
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
