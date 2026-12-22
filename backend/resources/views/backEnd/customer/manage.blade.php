@extends('backEnd.layouts.master')
@section('title', 'Customer Manage')
@section('main_content')
<!-- main content -->
<section>
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title">Manage Customer Information</h3>
					</div>
					<!-- card body -->
					<div class="card-body table-responsive">
						<table id="example" class="table table-bordered table-striped">
							<thead>
								<tr>
									<th style="white-space: nowrap;">Customer Name</th>
									<th style="white-space: nowrap;">Mobile No</th>
									<th style="white-space: nowrap;">Email</th>
									<th style="white-space: nowrap;">Billing Address</th>
									<th style="white-space: nowrap;">Shipping Address</th>
									<th style="white-space: nowrap;">Action</th>
								</tr>
							</thead>
							<!-- tbody -->
							<tbody>
								@foreach($show_data as $key=>$value)
								<tr>
									<td>{{ $value->fullName }}</td>
									<td>{{ $value->phoneNumber }}</td>
									<td>{{ $value->email }}</td>
									<td>{{ $value->address }}</td>
									<td>{{ $value->address }}</td>
									<td>
                        					<ul class="action_btn">
                        						<li>
                        							<a class="btn btn-info" href="{{url('admin/customer/view/'.$value->id)}}">
                        								<i class="fa fa-eye"></i>
                        							</a>
                        						</li>
                          						<li>
	                        						@if($value->status==1)
	                        						<form action="{{url('/admin/customer/inactive')}}" method="POST">
													@csrf
														<input type="hidden" name="hidden_id" value="{{$value->id}}">
														<button type="submit" class="thumbs_down" title="published"><i class="fa fa-thumbs-down"></i></button>
													</form>
													@else
													<form action="{{url('/admin/customer/active')}}" method="POST">
													@csrf
														<input type="hidden" name="hidden_id" value="{{$value->id}}">
														<button type="submit" class="thumbs_up" title="unpublished"><i class="fa fa-thumbs-up"></i></button> 
													</form>
													@endif
												</li>
												<li>
													<a class="edit_icon" href="{{url('/admin/customer/edit/'.$value->id)}}" title="Edit"><i class="fa fa-edit"></i></a>
												</li>
											</ul>
										</ul>
									</td>
								</tr>
								@endforeach
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- main content -->
@endsection