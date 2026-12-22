@extends('backEnd.layouts.master') 
@section('title','PC Builder Category') 
@section('main_content')
<section class="content">
    <div class="container-fluid">
        <div class="card card-default">
            <div class="card-header">
                <h3 class="card-title">Edit PC Builder Category</h3>
                <div class="short_button">
                    <a href="{{url('/editor/pc-builder/category/manage')}}"><i class="fa fa-cogs"></i>Manage</a>
                </div>
            </div>
            <!--card-header -->
            <div id="form_body" class="card-body">
                <div class="row">
                    <div class="col-sm-2"></div>
                    <div class="col-md-8">
                        <div class="custom-bg">
                            <form action="{{url('/editor/pc-builder/category/update')}}" method="POST" enctype="multipart/form-data" name="editForm">
                                @csrf
                                <div class="row">
                                    <input type="hidden" name="hidden_id" value="{{$edit_data->id}}" />
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                          <label>Name</label>
                                          <input type="text" name="name" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" value="{{ $edit_data->component_name}}">

                                          @if ($errors->has('name'))
                                          <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('name') }}</strong>
                                          </span>
                                          @endif
                                        </div>
                                    </div>
                                  <!-- /.form-group -->
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="title">Category <span>*</span></label>
                                            <select class="form-control select2{{ $errors->has('category_id') ? ' is-invalid' : '' }}" value="{{ old('category_id') }}" id="pcbuildercat" name="category_id">
                                                <option value="">Select..</option>
                                                @foreach($categories as $key=>$value)
                                                <option value="{{$value->id}}" required>{{$value->name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('category_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('category_id') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    <!-- /.form-group -->
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="title">Subcategory</label>
                                            <select name="subcategory_id" id="pcSubcategory" class="subcategory_id form-control {{ $errors->has('subcategory_id') ? ' is-invalid' : '' }}" value="{{ $edit_data->subcategory_id }}"> 
                                            @foreach($subcategory as $key=>$value)
                                                <option value="{{$value->id}}">{{$value->subcategoryName}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('subcategory_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('subcategory_id') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    <!-- /.form-group -->
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="title">Component Type</label>
                                            <select name="type" id="pcSubcategory" class="type form-control {{ $errors->has('type') ? ' is-invalid' : '' }}" value="{{ old('type') }}"> 
                                            <option value="1">Core Component</option>
                                            <option value="2">Peripherals & Others</option>
                                            </select>
                                            @if ($errors->has('type'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('type') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    <!-- /.form-group -->
                                    <div class="col-sm-12">
                                      <div class="form-group">  
                                        <label for="image">Image</label>
                                        <input type="file" name="image" id="image" class="form-control{{ $errors->has('image') ? ' is-invalid' : '' }}" value="{{ old('image') }}" accept="image/*">
                                        <img src="{{asset($edit_data->image)}}" alt="" class="responsive_image">
                                         @if ($errors->has('image'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('image') }}</strong>
                                        </span>
                                        @endif
                                      </div>
                                    </div>
                                  <!-- /.form-group -->
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="status">Publication Status</label>
                                            <div class="box-body pub-stat display-inline">
                                                <input class="form-control{{ $errors->has('status') ? ' is-invalid' : '' }}" type="radio" id="active" name="status" value="1" />
                                                <label for="active">Active</label>
                                                @if ($errors->has('status'))
                                                <span class="invalid-feedback">
                                                    <strong>{{ $errors->first('status') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                            <div class="box-body pub-stat display-inline">
                                                <input class="form-control{{ $errors->has('status') ? ' is-invalid' : '' }}" type="radio" name="status" value="0" id="inactive" />
                                                <label for="inactive">Inactive</label>
                                                @if ($errors->has('status'))
                                                <span class="invalid-feedback">
                                                    <strong>{{ $errors->first('status') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                            @if ($errors->has('status'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('status') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-sm-12 mrt-10">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary">submit</button>
                                            <button type="reset" class="btn btn-default">clear</button>
                                        </div>
                                    </div>
                                    <!-- /.form-group -->
                                </div>
                                <!-- /.col -->
                            </form>
                        </div>
                        <!--card-body-->
                    </div>
                    <!--card-->
                </div>
                <!--container-fluid-->
                <!-- /.content -->
            </div>
        </div>
    </div>
</section>

<script type="text/javascript">
    document.forms['editForm'].elements['category_id'].value={{$edit_data->category_id}};
    document.forms['editForm'].elements['subcategory_id'].value={{$edit_data->subcategory_id}};
    document.forms['editForm'].elements['status'].value={{$edit_data->status}};
</script>
 @endsection
