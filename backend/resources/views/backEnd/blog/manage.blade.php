@extends('backEnd.layouts.master') 
@section('title','Blog Manage') 
@section('main_content')
<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Manage Blog information</h3>
                    <div class="short_button">
                        <a href="{{url('editor/blog/add')}}"><i class="fa fa-plus"></i>Add</a>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body user-border">
                    <table id="example" class="table table-responsive-sm table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Sl</th>
                                <th>Blog Category</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($show_data as $key=>$value)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$value->name}}</td>
                                <td><img src="{{asset($value->image)}}" class="backend_image" alt="" /></td>
                                <td>{{$value->title}}</td>
                                <td>{{$value->status==1?'Active':'Inactive'}}</td>

                                <td>
                                    <ul class="action_buttons dropdown">
                                        <button class="dropdown-toggle" type="button" data-toggle="dropdown">Action Button <span class="caret"></span></button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                @if($value->status==1)
                                                <form action="{{url('editor/blog/unpublished')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                    <button type="submit" class="thumbs_down text-white" title="unpublish"><i class="fa fa-thumbs-down"></i> Inactive</button>
                                                </form>
                                                @else
                                                <form action="{{url('editor/blog/published')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                    <button type="submit" class="thumbs_up text-white" title="publish"><i class="fa fa-thumbs-up"></i> Active</button>
                                                </form>
                                                @endif
                                            </li>
                                            <li>
                                                <a class="edit_icon text-white" href="{{url('editor/blog/edit/'.$value->id)}}" title="Edit"><i class="fa fa-edit"></i> Edit</a>
                                            </li>
                                            <li>
                                                <form action="{{url('editor/blog/delete')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                    <button type="submit" class="trash_icon text-white" onclick="return confirm('Are you delete this?')" title="delete"><i class="fa fa-trash"></i> Delete</button>
                                                </form>
                                            </li>
                                        </ul>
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
