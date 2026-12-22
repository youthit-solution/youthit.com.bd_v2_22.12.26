@extends('backEnd.layouts.master')
@section('title','Stock')
@section('main_content')
 <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
            <h3 class="card-title">Manage Stock</h3>
      			<div class="short_button">
              <a href="{{url('editor/product/stock-out')}}"><i class="fa fa-plus"></i>Stock Out</a>
      			</div>
          </div>
          <!-- /.card-header -->
            <div class="card-body user-border table-responsive">
              <table id="example" class="table  table-responsive-sm table-bordered table-striped">
                @php 
                    $totalproprice = 0;
                  @endphp
                <thead>
                <tr>
                  <th>Sl</th>
                  <th>Product Name</th>
                  <th>Category</th>
                  <th>Sub Category</th>
                  <th>Child Category</th>
                  <th>Image</th>
                  <th>Quantity</th>
                  <th>Old Price</th>
                  <th>New Price</th>
                  <th>Size</th>
                  <th>Color</th>
                  <th>Brand</th>
                  <th>Availability</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                	@foreach($show_data as $key=>$value)
                <tr>
                  <td>{{$loop->iteration}}</td>
                  <td>{{substr($value->proName,0,25)}}</td>
                  <td>{{$value->category?$value->category->name:'none'}}</td>
                  <td>{{$value->subcat?$value->subcat->subcategoryName:'none'}}</td>
                  <td>{{$value->childcat?$value->childcat->childcategoryName:'none'}}</td>
                  <td>
                    <img src="{{asset($value->image?$value->image->image:'')}}" alt="" class="small_image">
                  </td>
                  <td> {{$value->proQuantity}}</td>
                  <td> {{$value->proOldprice}}</td>
                  <td> {{$value->proNewprice}}</td>
                  <td style="white-space: nowrap;">
                    @if($value->sizes != '')
                      @foreach($value->sizes as $size) <span class="size-pill">{{$size->sizeName}}</span> @endforeach
                    @else
                      none
                    @endif
                  </td>
                  <td style="white-space: nowrap;">@foreach($value->colors as $color) <span class="color-pill {{$color->colorName}}" style="background-color: {{$color->color}};">{{$color->colorName}}</span> @endforeach</td>
                  <td>{{$value->brand ? $value->brand->brandName : ''}}</td>
                  <td>{{$value->proQuantity > 0 ? 'In Stock' : 'Out of Stock'}}</td>
                  <td> {{$value->status==1?'Active':'Inactive'}}</td>
                  <td>
                        <ul class="action_btn">
                            <li>
                              @if($value->status==1)
                              <form action="{{url('editor/product/inactive')}}" method="POST">
                                @csrf
                                <input type="hidden" name="hidden_id" value="{{$value->id}}">
                                <button type="submit" class="thumbs_up" title="unpublished"><i class="fa fa-thumbs-up"></i></button> 
                              </form>
                              @else
                                <form action="{{url('editor/product/active')}}" method="POST">
                                  @csrf
                                  <input type="hidden" name="hidden_id" value="{{$value->id}}">
                                  <button type="submit" class="thumbs_down" title="published"><i class="fa fa-thumbs-down"></i></button>
                                </form>
                              @endif
                             </li>
                            <li>
                          <li>
                        <a class="edit_icon" href="{{url('editor/product/edit/'.$value->id)}}" title="Edit"><i class="fa fa-edit"></i></a>
                      </li>
                      <li>
                        <form action="{{url('editor/product/delete')}}" method="POST">
                            @csrf
                            <input type="hidden" name="hidden_id" value="{{$value->id}}">
                            <button class="trash_icon"  id="delete" title="delete"><i class="fa fa-trash"></i></button>
                          </form></li>
                        </ul>
                  </td>
                  @php 
                    $totalproprice += $value->proNewprice * $value->proQuantity
                  @endphp
                </tr>
                @endforeach
                </tbody>
                <tfoot>
                  <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><strong>Total</strong></td>
                    <td><strong>{{$show_data->sum('proQuantity')}} Pcs</strong></td>
                    <td></td>
                    <td style="white-space: nowrap;"><strong>{{ $totalproprice }} Tk</strong></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                  </tr>
                </tfoot>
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