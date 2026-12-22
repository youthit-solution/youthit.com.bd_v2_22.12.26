{{-- ==================== manage.blade.php (Complete with Tabs Inside Card, No Title) ==================== --}}
@extends('backEnd.layouts.master') 
@section('title','Category Manage') 
@section('main_content')
<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <!-- ===== TAB NAVIGATION (Inside Card) ===== -->
                <div class="card-body" style="padding-bottom: 0;">
                    <div class="tab-nav-container">
                        <a href="{{url('editor/category/manage')}}" class="tab-nav-item active">
                            <i class="fa fa-list"></i> Category
                        </a>
                        <a href="{{url('editor/subcategory/manage')}}" class="tab-nav-item">
                            <i class="fa fa-sitemap"></i> Subcategory
                        </a>
                        <a href="{{url('editor/childcategory/manage')}}" class="tab-nav-item">
                            <i class="fa fa-child"></i> Child Category
                        </a>
                        <a href="{{url('editor/category/add')}}" class="tab-nav-item add-tab">
                            <i class="fa fa-plus"></i> Add New
                        </a>
                    </div>
                </div>

                <div class="card-body table-responsive" style="padding-top: 16px;">
                    <table id="example" class="table table-bordered table-striped custom-table">
                        <thead>
                            <tr>
                                <th class="sl-header">SL</th>
                                <th>Category Name</th>
                                <th class="featured-header">Featured</th>
                                <th>Image</th>
                                <th class="status-header">Status</th>
                                <th class="action-header">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($show_data as $key=>$value)
                            <tr>
                                <td class="sl-col">{{ $key + 1 }}</td>
                                <td class="category-name-col">{{$value->name}}</td>
                                <td class="featured-col">
                                    @if($value->featured == 1)
                                    <span class="featured-badge featured-yes">
                                        <i class="fa fa-star" style="font-size: 10px; margin-right: 4px;"></i> Featured
                                    </span>
                                    @else
                                    <span class="featured-badge featured-no">
                                        <i class="fa fa-star-o" style="font-size: 10px; margin-right: 4px;"></i> No
                                    </span>
                                    @endif
                                </td>
                                <td class="image-col">
                                    <img src="{{asset($value->image)}}" alt="" class="category-thumb" />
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
                                        <form action="{{url('editor/category/inactive')}}" method="POST" style="display: inline-block;">
                                            @csrf
                                            <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                            <button type="submit" class="action-btn status-btn inactive-btn" title="Inactivate">
                                                <i class="fa fa-thumbs-down"></i>
                                            </button>
                                        </form>
                                        @else
                                        <form action="{{url('editor/category/active')}}" method="POST" style="display: inline-block;">
                                            @csrf
                                            <input type="hidden" name="hidden_id" value="{{$value->id}}" />
                                            <button type="submit" class="action-btn status-btn active-btn" title="Activate">
                                                <i class="fa fa-thumbs-up"></i>
                                            </button>
                                        </form>
                                        @endif
                                        <a class="action-btn edit-btn" href="{{url('editor/category/edit/'.$value->id)}}" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a class="action-btn sort-btn" href="{{url('editor/category/menu-sort/'.$value->id)}}" title="Menu Sort">
                                            <i class="fa fa-sort-amount-asc"></i>
                                        </a>
                                    </div>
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

<style>
    /* ============================================ */
    /* ক্যাটাগরি ম্যানেজ পেইজ - কাস্টম স্টাইল */
    /* ============================================ */

    /* ============================================ */
    /* ===== ট্যাব নেভিগেশন (কার্ডের ভিতরে) ===== */
    /* ============================================ */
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

    /* --- কার্ড বডি --- */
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

    /* সর্টিং আইকন সম্পূর্ণ বাদ */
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

    .custom-table thead th.sorting::after,
    .custom-table thead th.sorting_asc::after,
    .custom-table thead th.sorting_desc::after,
    .custom-table thead th.sorting::before,
    .custom-table thead th.sorting_asc::before,
    .custom-table thead th.sorting_desc::before {
        display: none !important;
        content: none !important;
    }

    .sl-header {
        width: 50px !important;
        min-width: 50px !important;
        max-width: 50px !important;
        text-align: center !important;
    }

    .featured-header {
        text-align: center !important;
        min-width: 100px !important;
    }

    .status-header {
        text-align: center !important;
        min-width: 90px !important;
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

    .sl-col {
        font-weight: 600;
        color: #6366f1 !important;
        width: 50px !important;
        min-width: 50px !important;
        max-width: 50px !important;
        text-align: center !important;
    }

    .category-name-col {
        font-weight: 500;
        color: #1e293b !important;
        text-align: center !important;
    }

    .featured-col {
        text-align: center !important;
    }

    .image-col {
        text-align: center !important;
    }

    .status-col {
        text-align: center !important;
    }

    .action-col {
        text-align: center !important;
        min-width: 130px !important;
    }

    /* --- ক্যাটাগরি থাম্ব --- */
    .category-thumb {
        width: 45px !important;
        height: 45px !important;
        border-radius: 8px !important;
        object-fit: cover !important;
        border: 2px solid #e2e8f0 !important;
        transition: all 0.3s ease !important;
        background: #f8fafc !important;
    }

    .category-thumb:hover {
        transform: scale(1.1) !important;
        border-color: #6366f1 !important;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.2) !important;
    }

    /* --- ফিচার্ড ব্যাজ --- */
    .featured-badge {
        display: inline-flex !important;
        align-items: center !important;
        padding: 3px 14px !important;
        border-radius: 20px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        gap: 4px !important;
        white-space: nowrap !important;
    }

    .featured-badge.featured-yes {
        background: rgba(251, 191, 36, 0.12) !important;
        color: #d97706 !important;
        border: 1px solid rgba(251, 191, 36, 0.2) !important;
    }

    .featured-badge.featured-yes i {
        color: #f59e0b !important;
    }

    .featured-badge.featured-no {
        background: rgba(148, 163, 184, 0.08) !important;
        color: #94a3b8 !important;
        border: 1px solid rgba(148, 163, 184, 0.15) !important;
    }

    .featured-badge.featured-no i {
        color: #94a3b8 !important;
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

    .sort-btn {
        background: rgba(139, 92, 246, 0.06) !important;
        color: #7c3aed !important;
    }

    .sort-btn:hover {
        background: rgba(139, 92, 246, 0.12) !important;
        box-shadow: 0 4px 12px rgba(139, 92, 246, 0.15) !important;
        color: #6d28d9 !important;
    }

    .custom-table tbody tr:nth-child(even) {
        background: #fafbfc !important;
    }

    .custom-table tbody tr:nth-child(even):hover {
        background: #f1f5f9 !important;
    }

    /* --- ডাটা টেবিল কাস্টম --- */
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
        .tab-nav-container {
            gap: 6px;
            padding: 6px 2px 2px 2px;
        }
        .tab-nav-item {
            font-size: 12px;
            padding: 6px 14px;
        }
    }

    @media (max-width: 768px) {
        .tab-nav-container {
            flex-wrap: wrap;
            padding: 4px 2px;
        }
        .tab-nav-item {
            font-size: 11px;
            padding: 5px 10px;
        }
        .tab-nav-item i {
            font-size: 12px;
        }
        .custom-table thead th {
            font-size: 10px !important;
            padding: 8px 8px !important;
        }
        .custom-table tbody td {
            font-size: 11px !important;
            padding: 8px 10px !important;
        }
        .action-btn {
            width: 28px !important;
            height: 28px !important;
            font-size: 11px !important;
        }
        .category-thumb {
            width: 35px !important;
            height: 35px !important;
        }
        .sl-col {
            width: 35px !important;
            min-width: 35px !important;
            max-width: 35px !important;
        }
        .sl-header {
            width: 35px !important;
            min-width: 35px !important;
            max-width: 35px !important;
        }
        .featured-badge,
        .status-badge {
            font-size: 9px !important;
            padding: 2px 8px !important;
        }
    }

    @media (max-width: 576px) {
        .card-body {
            padding: 10px !important;
        }
        .tab-nav-container {
            padding: 4px 2px;
            gap: 4px;
        }
        .tab-nav-item {
            font-size: 10px;
            padding: 4px 8px;
            gap: 4px;
        }
        .tab-nav-item i {
            font-size: 10px;
        }
        .tab-nav-item.add-tab {
            margin-left: 0;
        }
        .custom-table thead th {
            font-size: 9px !important;
            padding: 6px 4px !important;
            letter-spacing: 0 !important;
        }
        .custom-table tbody td {
            font-size: 10px !important;
            padding: 6px 4px !important;
        }
        .action-btn {
            width: 24px !important;
            height: 24px !important;
            font-size: 9px !important;
        }
        .category-thumb {
            width: 28px !important;
            height: 28px !important;
        }
    }
</style>

@endsection