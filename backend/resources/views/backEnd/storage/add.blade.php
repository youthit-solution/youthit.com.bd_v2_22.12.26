@extends('backEnd.layouts.master') 
@section('title','Storage Add') 
@section('main_content')
<section class="content">
    <div class="container-fluid">
        <div class="card card-default">
            <div class="card-header">
                <h3 class="card-title">Add Storage information</h3>
                <div class="short_button">
                    <a href="{{url('/editor/product-storage/manage')}}"><i class="fa fa-cogs"></i>Manage</a>
                </div>
            </div>
            <!--card-header -->
            <div id="form_body" class="card-body">
                <div class="row">
                    <div class="col-sm-2"></div>
                    <div class="col-md-8">
                        <div class="custom-bg">
                            <form action="{{url('/editor/product-storage/save')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label>Storage Name</label>
                                            <input type="text" name="storage" class="form-control{{ $errors->has('storage') ? ' is-invalid' : '' }}" value="{{ old('storage') }}" />

                                            @if ($errors->has('storage'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('storage') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    <!-- /.form-group -->

                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="status">Select Status</label>
                                            <ul>
                                                <li>
                                                    <input type="radio" id="active" class="{{ $errors->has('status') ? ' is-invalid' : '' }}" value="1" name="status" />
                                                    <label for="active">Active</label>
                                                </li>

                                                <li>
                                                    <input type="radio" id="inactive" class="{{ $errors->has('status') ? ' is-invalid' : '' }}" value="2" name="status" />
                                                    <label for="inactive">Inactive</label>
                                                </li>
                                            </ul>
                                            @if ($errors->has('status'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('status') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <button type="submit" class="btn submit-button">submit</button>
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
@endsection
