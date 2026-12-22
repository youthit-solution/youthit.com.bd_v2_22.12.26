@extends('backEnd.layouts.master')
@section('title','Stock Out')
@section('main_content')
 <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
            <h3 class="card-title">Manage Stock Out</h3>
            <div class="short_button">
              <a href="{{url('editor/product/stock')}}"><i class="fa fa-plus"></i>Stock</a>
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
                  <th style="white-space: nowrap;">Product Name</th>
                  <th style="white-space: nowrap;">Category</th>
                  <th style="white-space: nowrap;">Sub Category</th>
                  <th style="white-space: nowrap;">Child Category</th>
                  <th style="white-space: nowrap;">Image</th>
                  <th style="white-space: nowrap;">Quantity</th>
                  <th style="white-space: nowrap;">Old Price</th>
                  <th style="white-space: nowrap;">New Price</th>
                  <th style="white-space: nowrap;">Size</th>
                  <th style="white-space: nowrap;">Color</th>
                  <th style="white-space: nowrap;">Brand</th>
                  <th style="white-space: nowrap;">Availability (qty)</th>
                  <th style="white-space: nowrap;">Status</th>
                  <th style="white-space: nowrap;">Action</th>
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
                  <td>
                    @if($value->proQuantity < 6)
                    <span class="btn btn-danger text-light">
                      Stock Shortage ({{$value->proQuantity}})
                    </span>
                    @endif
                  </td>
                  <td> {{$value->status==1?'Active':'Inactive'}}</td>
                  <td>
                        <ul class="action_btn">
                            <li>
                              @if($value->status==1)
                              <form action="{{url('editor/product/inactive')}}" method="POST">
                                @csrf
                                <input type="hidden" name="hidden_id" value="{{$value->id}}">
                                <button type="submit" class="thumbs_up" title="unpublished"><i class="fa fa-thumbs-up"></i> Active</button> 
                              </form>
                              @else
                                <form action="{{url('editor/product/active')}}" method="POST">
                                  @csrf
                                  <input type="hidden" name="hidden_id" value="{{$value->id}}">
                                  <button type="submit" class="thumbs_down" title="published"><i class="fa fa-thumbs-down"></i> Inactive</button>
                                </form>
                              @endif
                             </li>
                            <li>
                          <li>
                        <a class="edit_icon" href="{{url('editor/product/edit/'.$value->id)}}" title="Edit"><i class="fa fa-edit"></i> Edit</a>
                      </li>
                      <li>
                        <form action="{{url('editor/product/delete')}}" method="POST">
                            @csrf
                            <input type="hidden" name="hidden_id" value="{{$value->id}}">
                            <button class="trash_icon"  id="delete" title="delete"><i class="fa fa-trash"></i> Delete</button>
                          </form></li>
                        </ul>
                  </td>
                </tr>
                @php 
                  $totalproprice += $value->proNewprice * $value->proQuantity
                @endphp
                @endforeach
                </tbody>
                <tfoot>
                  <tr>
                    <td colspan="6" style="text-align: right;"><strong>Total</strong></td>
                    <td><strong>{{$show_data->sum('proQuantity')}} Pcs</strong></td>
                    <td><b>{{ $totalproprice }}</b> BDT</td>
                    <td></td>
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