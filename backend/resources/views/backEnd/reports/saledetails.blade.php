@extends('backEnd.layouts.master') 
@section('title','Sales Details Report') 
@section('main_content')

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Sales Details Report</h3>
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
			                            <option value="2" {{ $filter == 2 ? 'selected' : '' }}>Today</option>
			                            <option value="3" {{ $filter == 3 ? 'selected' : '' }}>Yesterday</option>
			                            <option value="4" {{ $filter == 4 ? 'selected' : '' }}>Current Month</option>
			                            <option value="5" {{ $filter == 5 ? 'selected' : '' }}>Last Month</option>
			                            <option value="6" {{ $filter == 6 ? 'selected' : '' }}>Current Year</option>
			                            <option value="7" {{ $filter == 7 ? 'selected' : '' }}>Last Year</option>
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
                    $totalproductprice = 0;
                    @endphp
                    <div class="table-responsive">
                        <table class="table table-responsive-sm table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Product Name</th>
                                    <th>Category / Sub Category / Child Category</th>
                                    <th>Quantity</th>
                                    <th>Product Price</th>
                                    <th>Size</th>
                                    <th>Color</th>
                                    <th>Brand</th>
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
                                        <b>{{ $value->productName }}</b>
                                    </td>
                                    <td>{{$value->product->category?$value->product->category->name:'no Category'}} / {{$value->product->subcat?$value->product->subcat->subcategoryName:'no Sub Category'}} / {{$value->product->childcat ? $value->product->childcat->childcategoryName:'no Child Category'}} </td>
                                    <td>{{ $value->productQuantity }}</td>
                                    <td>
                                        @php
                                        $productsubtotal = $value->productPrice * $value->productQuantity
                                        @endphp
                                        BDT 
                                        <b>{{ $productsubtotal }}</b></td>
                                    <td>{{ $value->productSize ? $value->productSize : 'None Selected'}}</td>
                                    <td>{{ $value->productColor ? $value->productColor : 'None Selected' }}</td>
                                    <td>{{ $value->productBrand ? $value->productBrand : 'None Selected'}}</td>
                                </tr>
                                @php
                                    $totalproductprice += $value->productPrice * $value->productQuantity
                                @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" style="text-align: right;">
                                        <strong>Total</strong>
                                    </td>
                                    <td></td>
                                    <td>
                                        
                                        <strong>{{ $totalproductprice }} BDT</strong>
                                    </td>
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
