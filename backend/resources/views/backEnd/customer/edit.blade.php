@extends('backEnd.layouts.master')
@section('title', 'Customer Edit')
@section('main_content')
<!-- main content -->
<section>
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title">
							Customer Edit
						</h3>
						<div class="link-away">
							<a href="{{url('admin/customer/manage')}}">
								<i class="fa fa-eye"></i>
								Manage
							</a>
						</div>
					</div>
					<!-- card body -->
					<div class="card-body">
						<div class="container-fluid">
							<div class="row">
								<div class="col-sm-2"></div>
								<div class="col-sm-8">
									<div class="custom-bg">
									<form action="{{url('admin/customer/update')}}" method="POST" enctype="multipart/form-data" name="editForm">
										@csrf
										<div class="row">
											<input type="hidden" value="{{ $edit_data->id }}" name="hidden_id" />
											<div class="col-sm-12">
												<div class="form-group">
													<label for="fullName">Full Name</label>
													<input type="text" name="fullName" id="fullName" class="form-control {{ $errors->has('fullName') ? 'is-invalid' : '' }}" value="{{ $edit_data->fullName }}">
													@if($errors->has('fullName'))
													<span class="invalid-feedback" role="alert">
														<strong>{{ $errors->first('fullName')}}</strong>
													</span>
													@endif
												</div>
											</div>
											<!-- end form control -->
											<div class="col-sm-12">
												<div class="form-group">
													<label for="phoneNumber">Phone Number</label>
													<input type="text" name="phoneNumber" id="phoneNumber" class="form-control {{ $errors->has('phoneNumber') ? 'is-invalid' : '' }}" value="{{ $edit_data->phoneNumber }}">
													@if($errors->has('phoneNumber'))
													<span class="invalid-feedback" role="alert">
														<strong>{{ $errors->first('phoneNumber')}}</strong>
													</span>
													@endif
												</div>
											</div>
											<!-- end form control -->
											<div class="col-sm-12">
												<div class="form-group">
													<label for="address">Billing Address</label>
													<input type="text" name="address" id="address" class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}" value="{{ $edit_data->address }}">
													@if($errors->has('address'))
													<span class="invalid-feedback" role="alert">
														<strong>{{ $errors->first('address')}}</strong>
													</span>
													@endif
												</div>
											</div>
											<!-- end form control -->
											<div class="col-sm-12">
												<div class="form-group">
													<label for="email">Email</label>
													<input type="text" name="email" id="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" value="{{ $edit_data->email }}">
													@if($errors->has('email'))
													<span class="invalid-feedback" role="alert">
														<strong>{{ $errors->first('email')}}</strong>
													</span>
													@endif
												</div>
											</div>
											<!-- end form control -->
											<div class="col-sm-12">
												<div class="form-group">
													<label for="image">Image</label>
													<input type="file" name="image" id="image" class="form-control {{ $errors->has('image') ? 'is-invalid' : '' }}" value="{{ old('image') }}" accept="image/*">
													<img src="{{asset($edit_data->image)}}" alt="" style="height: 60px; width: auto; margin-top: 10px;">
													@if($errors->has('image'))
													<span class="invalid-feedback" role="alert">
														<strong>{{ $errors->first('image')}}</strong>
													</span>
													@endif
												</div>
											</div>
											<!-- end form control -->
											

											<div class="col-sm-12">
												<div class="form-group">
													<label for="status">Publication Status</label>
													<div class="box-body pub-stat display-inline">
														<input type="radio" id="active" name="status" value="1" />
														<label for="active">Active</label>
														@if($errors->first('status'))
														<span>
															<strong>{{ $errors->first('status') }}</strong>
														</span>
														@endif
													</div>
													<div class="box-body pub-stat display-inline">
														<input type="radio" id="inactive" name="status" value="0" />
														<label for="inactive">Inactive</label>
														@if($errors->first('status'))
														<span>
															<strong>{{ $errors->first('status') }}</strong>
														</span>
														@endif
													</div>
												</div>
											</div>
											<!-- submit or clear data -->
											<div class="col-sm-12">
												<div class="form-group">
													<button class="btn btn-primary" type="submit">Submit</button>
													<button class="btn btn-secondary" type="reset">Clear</button>
												</div>
											</div>


										</div>
										
									</form>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection