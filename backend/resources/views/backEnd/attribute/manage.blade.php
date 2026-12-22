@extends('backEnd.layouts.master') 
@section('title','Attribute Manage') 
@section('main_content')
<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Manage Attribute</h3>
                    <div class="short_button">
                        <a href="{{url('editor/attribute/add')}}"><i class="fa fa-plus"></i>Add</a>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <table id="example" class="table table-responsive-sm table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Sl</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($show_data as $key=>$value)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$value->name}}</td>
                                <td>{{$value->status==1?'Active':'Inactive'}}</td>
                                <td class="action_btn">
                                   
                                        <ul>
                                            <li>
                                                @if($value->status==1)
                                                <form action="{{url('editor/attribute/inactive')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                    <button type="submit" class="thumbs_down text-white" title="unpublish"><i class="fa fa-thumbs-down"></i> </button>
                                                </form>
                                                @else
                                                <form action="{{url('editor/attribute/active')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                    <button type="submit" class="thumbs_up text-white" title="publish"><i class="fa fa-thumbs-up"></i> </button>
                                                </form>
                                                @endif
                                            </li>
                                            <li>
                                                <a class="edit_icon text-white mb-1" href="{{url('editor/attribute/edit/'.$value->id)}}" title="Edit"><i class="fa fa-edit"></i> </a>
                                            </li>
                                            <li>
                                                <a class="edit_icon text-white mb-1" href="{{url('editor/attribute/'.$value->id)}}" title="Attribute Value"><i class="fa fa-cog"></i> </a>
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
