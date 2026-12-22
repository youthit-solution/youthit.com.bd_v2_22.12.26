@extends('backEnd.layouts.master') 
@section('title','Area Manage') 
@section('main_content')
<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Manage Area information</h3>
                    <div class="short_button">
                        <a href="{{url('admin/area/add')}}"><i class="fa fa-plus"></i>Add</a>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <table id="example" class="table table-responsive-sm table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Sl</th>
                                <th>Distirct</th>
                                <th>Area</th>
                                <th>Shipping Fee</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($show_data as $key=>$value)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$value->name}}</td>
                                <td>{{$value->area}}</td>
                                <td>{{$value->shippingfee}}</td>
                                <td>{{$value->status==1?'Active':'Inactive'}}</td>
                                <td>
                                        <ul class="action_btn">
                                            <li>
                                                @if($value->status==1)
                                                <form action="{{url('admin/area/inactive')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                    <button type="submit" class="thumbs_down text-white" title="unpublish"><i class="fa fa-thumbs-down"></i></button>
                                                </form>
                                                @else
                                                <form action="{{url('admin/area/active')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                    <button type="submit" class="thumbs_up text-white" title="publish"><i class="fa fa-thumbs-up"></i></button>
                                                </form>
                                                @endif
                                            </li>
                                            <li>
                                                <a class="edit_icon text-white" href="{{url('admin/area/edit/'.$value->id)}}" title="Edit"><i class="fa fa-edit"></i></a>
                                            </li>
                                            <li>
                                                <form action="{{url('admin/area/delete')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                    <button type="submit" class="trash_icon text-white" title="delete"><i class="fa fa-trash"></i></button>
                                                </form>
                                            </li>
                                        </ul>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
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
