@extends('backEnd.layouts.master')
@section('title','User Manage')
@section('main_content')
<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fa fa-users" style="margin-right: 10px; color: #6366f1;"></i> 
                        Manage User Information
                    </h3>
                    <div class="short_button">
                        <a href="{{url('superadmin/user/add')}}" class="btn-add">
                            <i class="fa fa-plus"></i> Add New User
                        </a>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body user-border table-responsive">
                    <table id="example" class="table table-responsive-sm table-bordered table-striped custom-table">
                        <thead>
                            <tr>
                                <th class="sl-header">SL</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th class="role-header">Role</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($show_datas as $key=>$value)
                            <tr>
                                <td class="sl-col">{{$loop->iteration}}</td>
                                <td class="name-col">{{$value->name}}</td>
                                <td class="email-col">{{$value->email}}</td>
                                <td class="phone-col">{{$value->phone}}</td>
                                <td class="role-col">
                                    <span class="role-badge">{{$value->user_role}}</span>
                                </td>
                                <td class="image-col">
                                    <img src="{{asset($value->image)}}" class="backend_image user-avatar" alt="">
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
                                        <form action="{{url('superadmin/user/inactive')}}" method="POST" style="display: inline-block;">
                                            @csrf
                                            <input type="hidden" name="hidden_id" value="{{$value->id}}">
                                            <button type="submit" onclick="return confirm('Inactivate this user?')" class="action-btn status-btn inactive-btn" title="Inactivate">
                                                <i class="fa fa-thumbs-down"></i>
                                            </button>
                                        </form>
                                        @else
                                        <form action="{{url('superadmin/user/active')}}" method="POST" style="display: inline-block;">
                                            @csrf
                                            <input type="hidden" name="hidden_id" value="{{$value->id}}">
                                            <button type="submit" onclick="return confirm('Activate this user?')" class="action-btn status-btn active-btn" title="Activate">
                                                <i class="fa fa-thumbs-up"></i>
                                            </button>
                                        </form>
                                        @endif
                                        <a class="action-btn edit-btn" href="{{url('superadmin/user/edit/'.$value->id)}}" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{url('superadmin/user/delete')}}" method="POST" style="display: inline-block;">
                                            @csrf
                                            <input type="hidden" name="hidden_id" value="{{$value->id}}">
                                            <button type="submit" onclick="return confirm('Are you sure you want to delete this user?')" class="action-btn delete-btn" title="Delete">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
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
    /* ইউজার ম্যানেজ পেইজ - কাস্টম স্টাইল */
    /* ============================================ */
    
    /* --- কার্ড হেডার --- */
    .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%) !important;
        border-bottom: 2px solid #6366f1 !important;
        padding: 18px 24px !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        flex-wrap: wrap;
        gap: 12px;
        border-radius: 12px 12px 0 0 !important;
    }

    .card-title {
        font-size: 18px !important;
        font-weight: 600 !important;
        color: #1e293b !important;
        display: flex;
        align-items: center;
    }

    .card-title i {
        color: #6366f1 !important;
        font-size: 20px;
    }

    /* --- অ্যাড বাটন --- */
    .short_button {
        display: flex;
        align-items: center;
    }

    .btn-add {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%) !important;
        color: #ffffff !important;
        padding: 10px 22px !important;
        border-radius: 10px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        transition: all 0.3s ease !important;
        border: none !important;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3) !important;
    }

    .btn-add:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 25px rgba(99, 102, 241, 0.4) !important;
        color: #ffffff !important;
        text-decoration: none !important;
        background: linear-gradient(135deg, #7c3aed 0%, #6366f1 100%) !important;
    }

    .btn-add i {
        font-size: 14px;
        color: #ffffff;
    }

    /* --- টেবিল --- */
    .custom-table {
        border-collapse: separate !important;
        border-spacing: 0 !important;
        border-radius: 12px !important;
        overflow: hidden !important;
    }

    .custom-table thead {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%) !important;
    }

    .custom-table thead th {
        padding: 14px 16px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        color: white !important;
        border-bottom: 2px solid #e2e8f0 !important;
        white-space: nowrap;
    }

    /* SL হেডার - ছোট */
    .sl-header {
        width: 50px !important;
        min-width: 50px !important;
        max-width: 50px !important;
        text-align: center !important;
    }

    /* Role হেডার */
    .role-header {
        text-align: center !important;
        min-width: 80px !important;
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
        padding: 12px 16px !important;
        vertical-align: middle !important;
        font-size: 14px !important;
        color: #1e293b !important;
        border-bottom: 1px solid #f1f5f9 !important;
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

    .name-col {
        font-weight: 500;
        color: #1e293b !important;
    }

    .email-col {
        color: #475569 !important;
    }

    .phone-col {
        color: #475569 !important;
    }

    .role-col {
        text-align: center !important;
        white-space: nowrap !important;
    }

    .image-col {
        text-align: center !important;
    }

    .status-col {
        text-align: center !important;
    }

    .action-col {
        text-align: center !important;
        min-width: 140px !important;
    }

    /* --- রোল ব্যাজ --- */
    .role-badge {
        display: inline-block;
        padding: 4px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: rgba(99, 102, 241, 0.1);
        color: #6366f1;
        border: 1px solid rgba(99, 102, 241, 0.15);
        white-space: nowrap !important;
    }

    /* --- ইউজার অ্যাভাটার --- */
    .user-avatar {
        width: 40px !important;
        height: 40px !important;
        border-radius: 50% !important;
        object-fit: cover !important;
        border: 2px solid #e2e8f0 !important;
        transition: all 0.3s ease !important;
    }

    .user-avatar:hover {
        transform: scale(1.1) !important;
        border-color: #6366f1 !important;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.2) !important;
    }

    /* --- স্ট্যাটাস ব্যাজ --- */
    .status-badge {
        display: inline-flex !important;
        align-items: center !important;
        padding: 4px 14px !important;
        border-radius: 20px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        gap: 4px !important;
        white-space: nowrap !important;
    }

    .status-badge.active {
        background: rgba(34, 197, 94, 0.12) !important;
        color: #16a34a !important;
        border: 1px solid rgba(34, 197, 94, 0.2) !important;
    }

    .status-badge.active i {
        color: #22c55e !important;
    }

    .status-badge.inactive {
        background: rgba(239, 68, 68, 0.10) !important;
        color: #dc2626 !important;
        border: 1px solid rgba(239, 68, 68, 0.15) !important;
    }

    .status-badge.inactive i {
        color: #ef4444 !important;
    }

    /* --- অ্যাকশন গ্রুপ --- */
    .action-group {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
    }

    .action-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 34px !important;
        height: 34px !important;
        border-radius: 8px !important;
        border: none !important;
        cursor: pointer !important;
        transition: all 0.3s ease !important;
        font-size: 14px !important;
        text-decoration: none !important;
        background: transparent !important;
    }

    .action-btn i {
        font-size: 14px !important;
    }

    .action-btn:hover {
        transform: translateY(-2px) !important;
    }

    /* --- স্ট্যাটাস বাটন --- */
    .status-btn.inactive-btn {
        background: rgba(239, 68, 68, 0.08) !important;
        color: #ef4444 !important;
    }

    .status-btn.inactive-btn:hover {
        background: rgba(239, 68, 68, 0.15) !important;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2) !important;
        color: #dc2626 !important;
    }

    .status-btn.active-btn {
        background: rgba(34, 197, 94, 0.08) !important;
        color: #22c55e !important;
    }

    .status-btn.active-btn:hover {
        background: rgba(34, 197, 94, 0.15) !important;
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.2) !important;
        color: #16a34a !important;
    }

    /* --- এডিট বাটন --- */
    .edit-btn {
        background: rgba(59, 130, 246, 0.08) !important;
        color: #3b82f6 !important;
    }

    .edit-btn:hover {
        background: rgba(59, 130, 246, 0.15) !important;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2) !important;
        color: #2563eb !important;
    }

    /* --- ডিলিট বাটন --- */
    .delete-btn {
        background: rgba(239, 68, 68, 0.08) !important;
        color: #ef4444 !important;
    }

    .delete-btn:hover {
        background: rgba(239, 68, 68, 0.15) !important;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2) !important;
        color: #dc2626 !important;
    }

    /* --- কার্ড বডি --- */
    .card-body {
        padding: 20px 24px !important;
        background: #ffffff !important;
        border-radius: 0 0 12px 12px !important;
    }

    /* --- কার্ড --- */
    .card {
        border: none !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.06) !important;
        overflow: hidden !important;
        background: #ffffff !important;
    }

    /* --- টেবিল স্ট্রাইপ --- */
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

    /* --- tfoot লুকান --- */
    .custom-table tfoot {
        display: none !important;
    }

    /* --- টেবিল রেসপন্সিভ --- */
    @media (max-width: 768px) {
        .card-header {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 12px !important;
        }

        .short_button {
            width: 100% !important;
        }

        .btn-add {
            width: 100% !important;
            justify-content: center !important;
        }

        .action-group {
            flex-wrap: wrap !important;
            gap: 4px !important;
        }

        .action-btn {
            width: 30px !important;
            height: 30px !important;
            font-size: 12px !important;
        }

        .user-avatar {
            width: 32px !important;
            height: 32px !important;
        }

        .role-badge {
            font-size: 10px !important;
            padding: 2px 12px !important;
        }

        .status-badge {
            font-size: 10px !important;
            padding: 2px 10px !important;
        }

        .sl-col {
            width: 40px !important;
            min-width: 40px !important;
            max-width: 40px !important;
        }

        .sl-header {
            width: 40px !important;
            min-width: 40px !important;
            max-width: 40px !important;
        }
    }

    @media (max-width: 576px) {
        .custom-table thead th {
            font-size: 11px !important;
            padding: 8px 10px !important;
        }

        .custom-table tbody td {
            font-size: 12px !important;
            padding: 8px 10px !important;
        }

        .btn-add {
            font-size: 12px !important;
            padding: 8px 16px !important;
        }

        .card-title {
            font-size: 15px !important;
        }

        .action-btn {
            width: 26px !important;
            height: 26px !important;
            font-size: 10px !important;
        }

        .user-avatar {
            width: 28px !important;
            height: 28px !important;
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

        .role-badge {
            font-size: 9px !important;
            padding: 2px 8px !important;
        }

        .status-badge {
            font-size: 9px !important;
            padding: 2px 8px !important;
        }
    }
</style>
@endsection