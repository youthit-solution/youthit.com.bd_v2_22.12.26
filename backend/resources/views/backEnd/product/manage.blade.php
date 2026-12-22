@extends('backEnd.layouts.master') 
@section('title','Product Manage') 
@section('main_content')

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- ===== TAB NAVIGATION (Inside Card) ===== -->
                    <div class="card-body" style="padding-bottom: 0;">
                        <div class="tab-nav-container">
                            <a href="{{url('editor/product/manage')}}" class="tab-nav-item active">
                                <i class="fa fa-list"></i> All Products
                            </a>
                            <a href="{{url('editor/product/add')}}" class="tab-nav-item add-tab">
                                <i class="fa fa-plus"></i> Add New
                            </a>
                        </div>
                    </div>

                    <div class="card-body table-responsive" style="padding-top: 16px;">
                        <table id="example" class="table table-bordered table-striped custom-table">
                            <thead>
                                @php $totalproprice = 0; @endphp
                                <tr>
                                    <th class="sl-header">SL</th>
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>Sub Category</th>
                                    <th>Child Category</th>
                                    <th>Image</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th class="action-header">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($show_data as $key=>$value)
                                <tr>
                                    <td class="sl-col">{{$loop->iteration}}</td>
                                    <td class="product-name-col">{{substr($value->proName,0,25)}}@if(strlen($value->proName) > 25)...@endif</td>
                                    <td><span class="category-badge">{{$value->category?$value->category->name:'none'}}</span></td>
                                    <td><span class="subcategory-badge">{{$value->subcat?$value->subcat->subcategoryName:'none'}}</span></td>
                                    <td><span class="childcategory-badge">{{$value->childcat?$value->childcat->childcategoryName:'none'}}</span></td>
                                    <td class="image-col">
                                        <img src="{{asset($value->image ? $value->image->image : '')}}" alt="" class="product-thumb" />
                                    </td>
                                    <td class="qty-col">{{$value->proQuantity}}</td>
                                    <td>
                                        <span class="old-price-col">৳{{$value->proOldprice}}</span>
                                        <span class="new-price-col">৳{{$value->proNewprice}}</span>
                                    </td>
                                    <td class="status-col">
                                        @if($value->status==1)
                                        <span class="status-badge active">
                                            <i class="fa fa-circle" style="font-size: 8px; margin-right: 4px;"></i> Active
                                        </span>
                                        @else
                                        <span class="status-badge inactive">
                                            <i class="fa fa-circle" style="font-size: 8px; margin-right: 4px;"></i> Inactive
                                        </span>
                                        @endif
                                    </td>
                                    <td class="action-col">
                                        <div class="action-group">
                                            @if($value->status==1)
                                            <form action="{{url('editor/product/inactive')}}" method="POST" style="display: inline-block;">
                                                @csrf
                                                <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                <button type="submit" class="action-btn status-btn inactive-btn" title="Inactivate">
                                                    <i class="fa fa-thumbs-down"></i>
                                                </button>
                                            </form>
                                            @else
                                            <form action="{{url('editor/product/active')}}" method="POST" style="display: inline-block;">
                                                @csrf
                                                <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                <button type="submit" class="action-btn status-btn active-btn" title="Activate">
                                                    <i class="fa fa-thumbs-up"></i>
                                                </button>
                                            </form>
                                            @endif
                                            <a class="action-btn edit-btn" href="{{url('editor/product/edit/'.$value->id)}}" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{url('editor/product/delete')}}" method="POST" style="display: inline-block;">
                                                @csrf
                                                <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                                <button type="submit" onclick="return confirm('Are you sure you want to delete this product?')" class="action-btn delete-btn" title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @php $totalproprice += $value->proNewprice * $value->proQuantity @endphp 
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
    </div>
    <!--container-fluid-->
</section>
<!-- /.content -->

<style>
    /* ============================================ */
    /* প্রোডাক্ট ম্যানেজ পেইজ - কাস্টম স্টাইল */
    /* ============================================ */

    /* ===== ট্যাব নেভিগেশন ===== */
    .tab-nav-container {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 4px 4px 0 4px;
        border-bottom: 2px solid #e9edf4;
        position: relative;
        margin-bottom: 4px;
    }

    .tab-nav-container::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, #6366f1, #8b5cf6, #6366f1);
        border-radius: 2px;
        opacity: 0.3;
    }

    .tab-nav-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 22px;
        border-radius: 10px 10px 0 0;
        font-size: 14px;
        font-weight: 500;
        color: #64748b;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: transparent;
        border: 1px solid transparent;
        border-bottom: none;
        position: relative;
        margin-bottom: -2px;
    }

    .tab-nav-item i {
        font-size: 15px;
        color: #94a3b8;
        transition: all 0.3s ease;
    }

    .tab-nav-item:hover {
        background: #f1f4f9;
        color: #1e293b;
        text-decoration: none;
    }

    .tab-nav-item:hover i {
        color: #6366f1;
    }

    .tab-nav-item.active {
        background: #eef2ff;
        color: #4f46e5;
        border-color: #c7d2fe #c7d2fe #ffffff;
        border-width: 1px 1px 0 1px;
        border-style: solid;
        box-shadow: 0 -2px 8px rgba(99, 102, 241, 0.08);
    }

    .tab-nav-item.active i {
        color: #4f46e5;
    }

    .tab-nav-item.active::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        right: 0;
        height: 3px;
        background: #ffffff;
        z-index: 1;
    }

    .tab-nav-item.add-tab {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: #ffffff;
        border-color: #6366f1;
        border-radius: 10px 10px 0 0;
        margin-left: auto;
    }

    .tab-nav-item.add-tab i {
        color: #ffffff;
    }

    .tab-nav-item.add-tab:hover {
        background: linear-gradient(135deg, #7c3aed 0%, #6366f1 100%);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .tab-nav-item.add-tab::after {
        display: none;
    }

    /* --- কার্ড --- */
    .card {
        border: none !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.06) !important;
        overflow: hidden !important;
        background: #ffffff !important;
    }

    .card-body {
        padding: 20px 24px !important;
        background: #ffffff !important;
        border-radius: 0 0 12px 12px !important;
        overflow-x: auto !important;
    }

    /* --- টেবিল --- */
    .custom-table {
        border-collapse: separate !important;
        border-spacing: 0 !important;
        border-radius: 12px !important;
        overflow: hidden !important;
        width: 100% !important;
    }

    .custom-table thead {
        background: #eef2ff !important;
    }

    .custom-table thead th {
        padding: 12px 16px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        color: #1e293b !important;
        border-bottom: 2px solid #c7d2fe !important;
        white-space: nowrap;
        background: #eef2ff !important;
        text-align: center !important;
    }

    /* সর্টিং আইকন বাদ */
    .dataTables_wrapper .dataTables_sort_icon,
    .dataTables_wrapper .sorting_1,
    .dataTables_wrapper .sorting_2,
    .dataTables_wrapper .sorting_3,
    table.dataTable thead .sorting,
    table.dataTable thead .sorting_asc,
    table.dataTable thead .sorting_desc {
        background-image: none !important;
    }

    table.dataTable thead .sorting::after,
    table.dataTable thead .sorting_asc::after,
    table.dataTable thead .sorting_desc::after,
    table.dataTable thead .sorting::before,
    table.dataTable thead .sorting_asc::before,
    table.dataTable thead .sorting_desc::before {
        display: none !important;
        content: none !important;
    }

    .sl-header {
        width: 50px !important;
        min-width: 50px !important;
        max-width: 50px !important;
        text-align: center !important;
    }

    .action-header {
        text-align: center !important;
        min-width: 130px !important;
    }

    .custom-table tbody tr {
        transition: all 0.2s ease !important;
        background: #ffffff !important;
    }

    .custom-table tbody tr:hover {
        background: #f8fafc !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04) !important;
    }

    .custom-table tbody td {
        padding: 10px 16px !important;
        vertical-align: middle !important;
        font-size: 13px !important;
        color: #1e293b !important;
        border-bottom: 1px solid #f1f5f9 !important;
        text-align: center !important;
    }

    /* --- কলাম স্টাইল --- */
    .sl-col {
        font-weight: 600;
        color: #6366f1 !important;
        width: 50px !important;
        min-width: 50px !important;
        max-width: 50px !important;
        text-align: center !important;
    }

    .product-name-col {
        font-weight: 500;
        color: #1e293b !important;
        text-align: center !important;
    }

    .image-col {
        text-align: center !important;
    }

    .qty-col {
        text-align: center !important;
        font-weight: 600 !important;
        color: #475569 !important;
    }

    .status-col {
        text-align: center !important;
    }

    .action-col {
        text-align: center !important;
        min-width: 130px !important;
    }

    /* --- ব্যাজ স্টাইল --- */
    .category-badge {
        display: inline-block;
        padding: 3px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
        background: rgba(99, 102, 241, 0.08);
        color: #6366f1;
        border: 1px solid rgba(99, 102, 241, 0.1);
        white-space: nowrap;
    }

    .subcategory-badge {
        display: inline-block;
        padding: 3px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
        background: rgba(59, 130, 246, 0.08);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.1);
        white-space: nowrap;
    }

    .childcategory-badge {
        display: inline-block;
        padding: 3px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
        background: rgba(236, 72, 153, 0.08);
        color: #ec4899;
        border: 1px solid rgba(236, 72, 153, 0.1);
        white-space: nowrap;
    }

    /* --- প্রোডাক্ট থাম্ব --- */
    .product-thumb {
        width: 50px !important;
        height: 50px !important;
        border-radius: 8px !important;
        object-fit: cover !important;
        border: 2px solid #e2e8f0 !important;
        transition: all 0.3s ease !important;
        background: #f8fafc !important;
    }

    .product-thumb:hover {
        transform: scale(1.1) !important;
        border-color: #6366f1 !important;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.2) !important;
    }

    /* --- প্রাইস --- */
    .old-price-col {
        color: #94a3b8 !important;
        text-decoration: line-through !important;
        font-size: 12px !important;
        margin-right: 6px !important;
    }

    .new-price-col {
        font-weight: 700 !important;
        color: #22c55e !important;
        font-size: 14px !important;
    }

    /* --- স্ট্যাটাস ব্যাজ --- */
    .status-badge {
        display: inline-flex !important;
        align-items: center !important;
        padding: 3px 14px !important;
        border-radius: 20px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        gap: 4px !important;
        white-space: nowrap !important;
    }

    .status-badge.active {
        background: rgba(34, 197, 94, 0.10) !important;
        color: #16a34a !important;
        border: 1px solid rgba(34, 197, 94, 0.15) !important;
    }

    .status-badge.active i {
        color: #22c55e !important;
    }

    .status-badge.inactive {
        background: rgba(239, 68, 68, 0.08) !important;
        color: #dc2626 !important;
        border: 1px solid rgba(239, 68, 68, 0.10) !important;
    }

    .status-badge.inactive i {
        color: #ef4444 !important;
    }

    /* --- অ্যাকশন গ্রুপ --- */
    .action-group {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 4px !important;
    }

    .action-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 32px !important;
        height: 32px !important;
        border-radius: 8px !important;
        border: none !important;
        cursor: pointer !important;
        transition: all 0.3s ease !important;
        font-size: 13px !important;
        text-decoration: none !important;
        background: transparent !important;
    }

    .action-btn i {
        font-size: 13px !important;
    }

    .action-btn:hover {
        transform: translateY(-2px) !important;
    }

    .status-btn.inactive-btn {
        background: rgba(239, 68, 68, 0.06) !important;
        color: #ef4444 !important;
    }

    .status-btn.inactive-btn:hover {
        background: rgba(239, 68, 68, 0.12) !important;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15) !important;
        color: #dc2626 !important;
    }

    .status-btn.active-btn {
        background: rgba(34, 197, 94, 0.06) !important;
        color: #22c55e !important;
    }

    .status-btn.active-btn:hover {
        background: rgba(34, 197, 94, 0.12) !important;
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.15) !important;
        color: #16a34a !important;
    }

    .edit-btn {
        background: rgba(59, 130, 246, 0.06) !important;
        color: #3b82f6 !important;
    }

    .edit-btn:hover {
        background: rgba(59, 130, 246, 0.12) !important;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15) !important;
        color: #2563eb !important;
    }

    .delete-btn {
        background: rgba(239, 68, 68, 0.06) !important;
        color: #ef4444 !important;
    }

    .delete-btn:hover {
        background: rgba(239, 68, 68, 0.12) !important;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15) !important;
        color: #dc2626 !important;
    }

    .custom-table tbody tr:nth-child(even) {
        background: #fafbfc !important;
    }

    .custom-table tbody tr:nth-child(even):hover {
        background: #f1f5f9 !important;
    }

    /* --- ডাটা টেবিল --- */
    .dataTables_wrapper .dataTables_filter input {
        border-radius: 8px !important;
        border: 1px solid #e2e8f0 !important;
        padding: 8px 16px !important;
        font-size: 14px !important;
        outline: none !important;
        transition: all 0.3s ease !important;
        background: #f8fafc !important;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #6366f1 !important;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
        background: #ffffff !important;
    }

    .dataTables_wrapper .dataTables_length select {
        border-radius: 8px !important;
        border: 1px solid #e2e8f0 !important;
        padding: 6px 12px !important;
        background: #f8fafc !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 8px !important;
        border: 1px solid #e2e8f0 !important;
        padding: 6px 14px !important;
        margin: 0 3px !important;
        background: #ffffff !important;
        color: #475569 !important;
        transition: all 0.3s ease !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #6366f1 !important;
        color: #ffffff !important;
        border-color: #6366f1 !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #6366f1 !important;
        color: #ffffff !important;
        border-color: #6366f1 !important;
    }

    /* --- রেসপন্সিভ --- */
    @media (max-width: 992px) {
        .tab-nav-container { gap: 6px; padding: 6px 2px 2px 2px; }
        .tab-nav-item { font-size: 12px; padding: 6px 14px; }
    }

    @media (max-width: 768px) {
        .tab-nav-container { flex-wrap: wrap; padding: 4px 2px; }
        .tab-nav-item { font-size: 11px; padding: 5px 10px; }
        .tab-nav-item i { font-size: 12px; }
        .custom-table thead th { font-size: 10px !important; padding: 8px 8px !important; }
        .custom-table tbody td { font-size: 11px !important; padding: 8px 10px !important; }
        .action-btn { width: 28px !important; height: 28px !important; font-size: 11px !important; }
        .product-thumb { width: 40px !important; height: 40px !important; }
        .sl-col { width: 35px !important; min-width: 35px !important; max-width: 35px !important; }
        .sl-header { width: 35px !important; min-width: 35px !important; max-width: 35px !important; }
        .category-badge, .subcategory-badge, .childcategory-badge { font-size: 9px !important; padding: 2px 8px !important; }
        .status-badge { font-size: 9px !important; padding: 2px 8px !important; }
        .old-price-col { font-size: 10px !important; }
        .new-price-col { font-size: 12px !important; }
    }

    @media (max-width: 576px) {
        .card-body { padding: 10px !important; }
        .tab-nav-container { padding: 4px 2px; gap: 4px; }
        .tab-nav-item { font-size: 10px; padding: 4px 8px; gap: 4px; }
        .tab-nav-item i { font-size: 10px; }
        .tab-nav-item.add-tab { margin-left: 0; }
        .custom-table thead th { font-size: 9px !important; padding: 6px 4px !important; letter-spacing: 0 !important; }
        .custom-table tbody td { font-size: 10px !important; padding: 6px 4px !important; }
        .action-btn { width: 24px !important; height: 24px !important; font-size: 9px !important; }
        .product-thumb { width: 32px !important; height: 32px !important; }
    }
</style>

@endsection