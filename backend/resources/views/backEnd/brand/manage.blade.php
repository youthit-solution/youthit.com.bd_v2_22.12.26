@extends('backEnd.layouts.master') 
@section('title','Brand Manage') 
@section('main_content')
<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Brand information</h3>
                    <div class="short_button">
                        <a href="{{url('editor/brand/add')}}"><i class="fa fa-plus"></i>Add</a>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body user-border">
                    <table id="example" class="table table-responsive-sm table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Sl</th>
                                <th>Brand Name</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($show_data as $key=>$value)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$value->brandName}}</td>
                                <td><img src="{{asset($value->image)}}" class="backend_image" alt="" /></td>
                                <td>{{$value->status==1?'Active':'Inactive'}}</td>
                                <td>
                                        <ul class="action_btn">
                                            <li>
                                                @if($value->status==1)
                                                <form action="{{url('editor/brand/inactive')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                    <button type="submit" class="thumbs_down text-white" title="unpublish"><i class="fa fa-thumbs-down"></i></button>
                                                </form>
                                                @else
                                                <form action="{{url('editor/brand/active')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                    <button type="submit" class="thumbs_up text-white" title="publish"><i class="fa fa-thumbs-up"></i></button>
                                                </form>
                                                @endif
                                            </li>
                                            <li>
                                                <a class="edit_icon text-white" href="{{url('editor/brand/edit/'.$value->id)}}" title="Edit"><i class="fa fa-edit"></i></a>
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
