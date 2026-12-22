@extends('backEnd.layouts.master') 
@section('title','Logo Manage') 
@section('main_content')
<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Manage logo information</h3>
                    <div class="short_button">
                        <a href="{{url('editor/logo/add')}}"><i class="fa fa-plus"></i>Add</a>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body user-border">
                    <table id="example" class="table table-responsive-sm table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Sl</th>
                                <th>Image</th>
                                <th>Position</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($show_data as $key=>$value)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td><img src="{{asset($value->image)}}" alt="" style="height: 70px; width: auto; border-radius: 10px; display: block; margin: 0 auto;" /></td>
                                <td>{{$value->position == 1 ? 'Header Logo' : 'Footer Logo'}}</td>
                                <td>
                                    Time: {{date('H:i:s a', strtotime($value->created_at)) }} <br />
                                    Date: {{ date('F d, Y', strtotime($value->created_at)) }}
                                </td>
                                <td>{{$value->status==1?'Active':'Inactive'}}</td>
                                <td>
                                        <ul class="action_btn">
                                            <li>
                                                @if($value->status==1)
                                                <form action="{{url('editor/logo/inactive')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                    <button type="submit" class="thumbs_down text-white" title="published"><i class="fa fa-thumbs-down"></i></button>
                                                </form>
                                                @else
                                                <form action="{{url('editor/logo/active')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                    <button type="submit" class="thumbs_up text-white" title="unpublished"><i class="fa fa-thumbs-up"></i></button>
                                                </form>
                                                @endif
                                            </li>
                                            <li>
                                                <a class="edit_icon" href="{{url('editor/logo/edit/'.$value->id)}}" title="Edit"><i class="fa fa-edit text-white"></i></a>
                                            </li>
                                            <li>
                                                <form action="{{url('editor/logo/delete')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                    <button type="submit" class="trash_icon text-white" onclick="return confirm('Are you delete this?')" title="delete"><i class="fa fa-trash"></i> </button>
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
