@extends('backEnd.layouts.master') 
@section('title','Footer page category manage') 
@section('main_content')
<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Manage Sub category information</h3>
          <div class="short_button">
            <a href="{{url('editor/createpage/create')}}"><i class="fa fa-plus"></i>Add</a>
          </div>
        </div>
        <!-- /.card-header -->
        <div class="card-body user-border">
          <table id="example1" class="table table-responsive-sm table-bordered table-striped">
            <thead>
              <tr>
                <th>Sl</th>
                <th>Page Name</th>
                <th>Title</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($show_data as $key=>$value)
              <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$value->pagename}}</td>
                <td>{{$value->title}}</td>
                <td>{{$value->status==1?'Active':'Inactive'}}</td>
                <td>
                    <ul class="action_btn">
                      <li>
                        @if($value->status==1)
                        <form action="{{url('editor/createpage/inactive')}}" method="POST">
                          @csrf
                          <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                          <button type="submit" class="thumbs_down" title="published"><i class="fa fa-thumbs-down"></i></button>
                        </form>
                        @else
                        <form action="{{url('editor/createpage/active')}}" method="POST">
                          @csrf
                          <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                          <button type="submit" class="thumbs_up" title="unpublished"><i class="fa fa-thumbs-up"></i></button>
                        </form>
                        @endif
                      </li>
                      <li>
                        <a class="edit_icon" href="{{url('editor/createpage/edit/'.$value->id)}}" title="Edit"><i class="fa fa-edit"></i></a>
                      </li>
                      <li>
                        <form action="{{url('editor/createpage/delete')}}" method="POST">
                          @csrf
                          <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                          <button class="trash_icon" id="delete" title="delete"><i class="fa fa-trash" onclick="return confirm('Are you sure to delete this?')"></i></button>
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
