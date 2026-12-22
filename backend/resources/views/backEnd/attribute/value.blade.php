@extends('backEnd.layouts.master') 
@section('title','Attribute Value') 
@section('main_content')
<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-sm-12">
            <div class="card-header">
                <h3 class="card-title">Attribute Value</h3>
            </div>
            <!-- /.card-header -->
        </div>
    </div>
    <div class="row my-3">
        <div class="col-8">
            <div class="card">
                <div class="card-body">
                    <table class="table table-responsive-sm table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Sl</th>
                                <th>Value</th>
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
                                <td >
                                    <ul class="action_btn">
                                        <li>
                                            <a class="edit_icon text-white mb-1" href="{{url('editor/attribute-value/edit/'.$value->id)}}" title="Edit"><i class="fa fa-edit"></i> </a>
                                        </li>
                                        <li>
                                            @if($value->status==1)
                                            <form action="{{url('editor/attribute-value/inactive')}}" method="POST">
                                                @csrf
                                                <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                <button type="submit" class="thumbs_down" title="inactive"><i class="fa fa-thumbs-down"></i> </button>
                                            </form>
                                            @else
                                            <form action="{{url('editor/attribute-value/active')}}" method="POST">
                                                @csrf
                                                <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                <button type="submit" class="thumbs_up" title="active"><i class="fa fa-thumbs-up"></i> </button>
                                            </form>
                                            @endif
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
        <div class="col-sm-4">
            <div class="card">
                <div class="card-body">
                    <form action="{{url('/editor/attribute-value/save')}}" method="POST" enctype="multipart/form-data">
                      @csrf
                      <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                              <label>Attribute Name</label>
                              <input type="text" disabled name="name" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" value="{{$attribute->name}}">
                            </div>
                        </div>
                      <!-- /.form-group -->
                        <div class="col-sm-12">
                            <input type="hidden" value="{{$attribute->id}}" name="hidden_id">
                            <div class="form-group">
                              <label>Attribute Value</label>
                              <input type="text" name="name" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" value="{{ old('name') }}">

                              @if ($errors->has('name'))
                              <span class="invalid-feedback" role="alert">
                                <strong>{{ $errors->first('name') }}</strong>
                              </span>
                              @endif
                            </div>
                        </div>
                      <!-- /.form-group -->
                      
                      <div class="col-sm-12 mrt-30">
                          <div class="form-group">
                              <button type="submit" class="btn submit-button">submit</button>
                              <button type="reset" class="btn btn-default">clear</button>
                          </div>
                      </div>
                      <!-- /.form-group -->
                  </div>
                 </form>
              </div>
          </div>
      </div>
  </div>
</section>
@endsection
