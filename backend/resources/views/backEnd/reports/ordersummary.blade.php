@extends('backEnd.layouts.master') 
@section('title','Order Summary Report') 
@section('main_content')

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Order Summary Report</h3>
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
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">All</option>
                                        @foreach($ordertypes as $orderstatus)
                                        <option value="{{$orderstatus->id}}" class="form-control">{{ $orderstatus->name }}</option>
                                        @endforeach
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
                        <table class="table table-responsive-sm table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Order Date</th>
                                    <th>Total Order Quantity</th>
                                    <th>Total Amount</th>
                                    <th>Order Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($show_data == "")
                                <tr>
                                    <td colspan="8">Submit date or status to see data</td>
                                </tr>
                                @else
                                @foreach($show_data as $key=>$value)
                                <tr>
                                    <td>
                                        <p><strong>Date: </strong> {{ date('F d, Y', strtotime($value->created_at)) }}</p>
                                        <p><strong>Time: </strong> {{ date('h:i:s a', strtotime($value->created_at)) }}</p>
                                    </td>
                                    
                                    <td>
                                        {{ $value->totalqty->sum('productQuantity') }}
                                    </td>
                                    <td style="white-space: nowrap;">BDT {{ $value->orderTotal }}</td>
                                    <td>
                                        @foreach($ordertypes as $orderstatus) @if($orderstatus->id == $value->orderStatus) {{ $orderstatus->name }} @endif @endforeach
                                    </td>

                                @php $total +=$value->orderTotal; @endphp
                                </tr>
                                @endforeach
                                @endif
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" style="text-align: right;">
                                        <strong>Total</strong>
                                    </td>
                                    <td>
                                        <strong>{{ $total }} BDT</strong>
                                    </td>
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
