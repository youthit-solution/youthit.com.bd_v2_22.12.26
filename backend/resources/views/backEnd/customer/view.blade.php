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
						<h3 class="card-title">Customer Information => {{ $show_view->fullName }}</h3>
						<div class="link-away">
							<a href="{{url('admin/customer/manage')}}">
								<i class="fa fa-eye"></i>
								Manage
							</a>
						</div>
					</div>
					<!-- card body -->
					<div class="card-body">
						<table id="example" class="table table-bordered table-striped">
							<!-- tbody -->
							<tbody>
								<tr>
									<td>Full Name:</td>
									<td>{{ $show_view->fullName }}</td>
								</tr>
								<tr>
									<td>Phone Number:</td>								
									<td>{{ $show_view->phoneNumber }}</td>
								</tr>
								<tr>
									<td>Email:</td>								
									<td>{{ $show_view->email }}</td>
								</tr>
								<tr>
									<td>Address:</td>								
									<td>{{ $show_view->address }}</td>
								</tr>
								<tr>
									<td>Image:</td>								
									<td><img src="{{asset($show_view->image)}}" style="height: 100px; width: auto" /></td>
								</tr>
								<tr>
									<td>Joined Date:</td>
									<td>{{ date('F j, Y, g:i a', strtotime($show_view->created_at)) }} </td>
								</tr>
									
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