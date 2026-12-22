<!-- head section -->
<!DOCTYPE html>
<html lang="en">
  <meta http-equiv="content-type" content="text/html;charset=utf-8" />
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    
    <link rel="icon" type="image/png" sizes="32x32" href="{{asset('public/backEnd')}}/images/logo.png" />
    <link rel="icon" rel="apple-touch-icon" sizes="120x120" href="{{asset('public/frontEnd/images/')}}/apple-icon-120x120.png" />
    
    <title>Youth IT || @yield('title','Dashboard')</title>
    <!-- bootstrap css -->
    <link rel="stylesheet" href="{{asset('public/backEnd')}}/plugins/bootstrap/css/bootstrap.min.css" />
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{asset('public/backEnd')}}/plugins/font-awesome/css/font-awesome.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <!-- data tables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/select/1.3.4/css/select.dataTables.min.css" />
    <!-- flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
    <!-- Theme style -->
    <link rel="stylesheet" href="{{asset('public/backEnd')}}/custom/css/custom.css" />
    <!-- toaster -->
    <link rel="stylesheet" href="{{asset('public/backEnd')}}/custom/css/toastr.min.css" />
    <!-- Select2 -->
    <link rel="stylesheet" href="{{asset('public/backEnd/')}}/plugins/select2/select2.min.css" />
    <!-- summernote -->
    <link rel="stylesheet" href="{{asset('public/backEnd/')}}/plugins/summernote/summernote-lite.min.css" />
    <!-- toastr -->
    <link rel="stylesheet" href="{{asset('public/backEnd')}}/css/toastr.min.css" />
    <!-- sweet alert2 -->
    <link rel="stylesheet" href="{{asset('public/frontEnd/')}}/css/zoom.css" />
    <!-- chart js script -->
    <script src="{{asset('public/backEnd')}}/plugins/chart-js/chart.min.js"></script>
    <!-- custom css -->
    <link rel="stylesheet" href="{{asset('public/backEnd')}}/css/custom.css" />
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ======================================== */
        /* গ্লোবাল স্টাইল */
        /* ======================================== */
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 70px;
            --primary-color: #6366f1;
            --primary-light: rgba(99, 102, 241, 0.08);
            --primary-hover: rgba(99, 102, 241, 0.12);
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-light: #94a3b8;
            --bg-main: #f1f5f9;
            --bg-white: #ffffff;
            --border-light: rgba(0, 0, 0, 0.06);
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 4px 20px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 40px rgba(0, 0, 0, 0.08);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Source Sans Pro', sans-serif;
            background: var(--bg-main);
            color: var(--text-primary);
        }

        /* ======================================== */
        /* সাইডবার - লাইট থিম (আপডেটেড) */
        /* ======================================== */
        .main-sidebar {
            background: #ffffff !important;
            border-right: 1px solid rgba(0, 0, 0, 0.06) !important;
            box-shadow: 4px 0 30px rgba(0, 0, 0, 0.04) !important;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), width 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            position: fixed !important;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1050;
            overflow-y: auto;
            width: var(--sidebar-width);
        }

        .main-sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .main-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        .main-sidebar::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 10px;
            opacity: 0.5;
        }

        /* --- ব্র্যান্ড লোগো + X বাটন --- */
        .brand-link {
            background: #ffffff !important;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06) !important;
            padding: 12px 20px !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            transition: var(--transition) !important;
            min-height: 64px;
            text-decoration: none !important;
            position: relative;
        }

        .brand-link .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1;
        }

        .brand-link .brand-image {
            width: 160px !important;
            max-width: 100% !important;
            height: auto !important;
            max-height: 44px !important;
            border-radius: var(--radius-sm) !important;
            border: none !important;
            padding: 0 !important;
            background: transparent !important;
            object-fit: contain !important;
            transition: var(--transition) !important;
            opacity: 1 !important;
        }

        .brand-link:hover .brand-image {
            transform: scale(1.03);
        }

        .brand-link .brand-text {
            display: none !important;
        }

        /* --- X বাটন (শুধুমাত্র মোবাইলে) --- */
        .sidebar-close-btn {
            display: none !important;
            background: rgba(0, 0, 0, 0.05);
            border: none;
            color: #64748b;
            font-size: 20px;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 6px;
            transition: var(--transition);
            line-height: 1;
        }

        .sidebar-close-btn:hover {
            background: rgba(0, 0, 0, 0.1);
            color: #1e293b;
        }

        @media (max-width: 992px) {
            .sidebar-close-btn {
                display: block !important;
            }
            
            .brand-link .brand-logo {
                flex: 1;
                justify-content: center;
            }
            
            .brand-link .brand-image {
                width: 160px !important;
                max-height: 50px !important;
            }
        }

        @media (max-width: 576px) {
            .brand-link .brand-image {
                width: 140px !important;
                max-height: 44px !important;
            }
        }

        @media (max-width: 400px) {
            .brand-link .brand-image {
                width: 120px !important;
                max-height: 38px !important;
            }
        }

        /* --- সাইডবার মেনু --- */
        .nav-sidebar {
            padding: 8px 16px 24px 16px !important;
        }

        .item-header {
            font-size: 10px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 1.2px !important;
            color: white !important;
            padding: 8px 8px 8px 4px !important;
            margin-top: 8px !important;
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            margin-bottom: 6px !important;
            position: relative;
        }

        .item-header:first-of-type {
            margin-top: 0 !important;
            padding-top: 4px !important;
        }

        .item-header::after {
            display: none !important;
        }

        .item-header .header-icon {
            font-size: 12px;
            color: white;
            opacity: 1.0;
        }

        .nav-sidebar .nav-item {
            margin-bottom: 2px !important;
        }

        .nav-sidebar .nav-link {
            border-radius: var(--radius-sm) !important;
            padding: 10px 14px !important;
            color: white !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            transition: var(--transition) !important;
            position: relative !important;
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
        }

        .nav-sidebar .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 0;
            background: orange;
            border-radius: 0 4px 4px 0;
            transition: height 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-sidebar .nav-link:hover::before,
        .nav-sidebar .nav-link.active::before {
            height: 55%;
        }

        .nav-sidebar .nav-link:hover {
            background: white !important;
            color: #1e293b !important;
            transform: translateX(3px);
        }

        .nav-sidebar .nav-link.active {
            background: rgba(99, 102, 241, 0.08) !important;
            color: #6366f1 !important;
            box-shadow: inset 0 0 30px rgba(99, 102, 241, 0.02) !important;
        }

        .nav-sidebar .nav-link.active i {
            color: #6366f1 !important;
        }

        .nav-sidebar .nav-link i {
            color: white !important;
            font-size: 16px !important;
            width: 22px !important;
            text-align: center !important;
            transition: var(--transition) !important;
            flex-shrink: 0;
        }

        .nav-sidebar .nav-link:hover i {
            color: #6366f1 !important;
        }

        .nav-sidebar .nav-link p {
            font-size: 13px !important;
            margin: 0 !important;
            display: flex !important;
            align-items: center !important;
            flex: 1 !important;
            gap: 6px !important;
        }

        .nav-sidebar .nav-link p span {
            background: orange !important;
            color: white !important;
            padding: 1px 10px !important;
            border-radius: 20px !important;
            font-size: 10px !important;
            font-weight: 600 !important;
            min-width: 20px;
            text-align: center;
        }

        .nav-sidebar .nav-link .right {
            color: white !important;
            font-size: 11px !important;
            transition: var(--transition) !important;
        }

        .nav-sidebar .nav-link:hover .right {
            color: #94a3b8 !important;
        }

        .nav-toggle.active .right {
            transform: rotate(-90deg) !important;
        }

        /* --- Dashboard Menu - Special --- */
        .nav-sidebar .nav-link.dashboard-link {
            background: rgba(99, 102, 241, 0.08) !important;
            color: white !important;
            border-left: 3px solid #6366f1 !important;
            border-radius: var(--radius-sm) !important;
            margin-bottom: 8px !important;
            font-weight: 600 !important;
        }

        .nav-sidebar .nav-link.dashboard-link i {
            color: white !important;
        }

        .nav-sidebar .nav-link.dashboard-link:hover {
            background: white !important;
            color: #6366f1 !important;
        }

        /* --- ডিভাইডার বাদ --- */
        .nav-sidebar .item-header {
            border-bottom: none !important;
        }

        /* --- ট্রিভিউ সাবমেনু --- */
        .nav-treeview {
            padding: 4px 0 4px 28px !important;
            background: transparent !important;
            display: none !important;
        }

        .nav-treeview.active {
            display: block !important;
        }

        .nav-treeview .nav-link {
            padding: 7px 12px !important;
            font-size: 12.5px !important;
            color: white !important;
            border-radius: var(--radius-sm) !important;
            position: relative !important;
            gap: 8px !important;
        }

        .nav-treeview .nav-link::before {
            content: '';
            position: absolute;
            left: -12px;
            top: 50%;
            transform: translateY(-50%);
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: white;
            transition: var(--transition);
        }

        .nav-treeview .nav-link:hover::before,
        .nav-treeview .nav-link.active::before {
            background: orange;
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.3);
        }

        .nav-treeview .nav-link:hover {
            background: white !important;
            color: #1e293b !important;
        }

        .nav-treeview .nav-link.active {
            background: white !important;
            color: #6366f1 !important;
        }

        .nav-treeview .nav-link i {
            font-size: 8px !important;
            width: 14px !important;
            color: white !important;
        }

        .nav-treeview .nav-link:hover i,
        .nav-treeview .nav-link.active i {
            color: #6366f1 !important;
        }

        .nav-treeview .nav-link p {
            font-size: 12.5px !important;
        }

        .nav-treeview .nav-link p span {
            font-size: 9px !important;
            padding: 0 8px !important;
        }

        /* --- Collapsed Sidebar --- */
        body.sidebar-collapse .main-sidebar {
            width: var(--sidebar-collapsed-width) !important;
        }

        body.sidebar-collapse .brand-link .brand-image {
            width: 40px !important;
            max-width: 40px !important;
            max-height: 40px !important;
        }

        body.sidebar-collapse .brand-link {
            padding: 14px 0 !important;
            min-height: 60px;
        }

        body.sidebar-collapse .item-header {
            display: none !important;
        }

        body.sidebar-collapse .nav-sidebar .nav-link {
            justify-content: center !important;
            padding: 12px 0 !important;
        }

        body.sidebar-collapse .nav-sidebar .nav-link p {
            display: none !important;
        }

        body.sidebar-collapse .nav-sidebar .nav-link i {
            font-size: 20px !important;
            margin: 0 !important;
        }

        body.sidebar-collapse .nav-sidebar .nav-link .right {
            display: none !important;
        }

        body.sidebar-collapse .nav-sidebar .nav-link::before {
            display: none !important;
        }

        body.sidebar-collapse .nav-sidebar .nav-link.dashboard-link {
            border-left: none !important;
            background: transparent !important;
        }

        body.sidebar-collapse .nav-treeview {
            display: none !important;
        }

        body.sidebar-collapse .sidebar-close-btn {
            display: none !important;
        }

        /* --- Control Sidebar (Right) - Light --- */
        .control-sidebar {
            background: red !important;
            border-left: 1px solid var(--border-light) !important;
            box-shadow: var(--shadow-lg) !important;
            padding: 20px 0 !important;
        }

        .control-sidebar .nav-link {
            border-radius: var(--radius-sm) !important;
            padding: 12px 18px !important;
            color: var(--text-secondary) !important;
            transition: var(--transition) !important;
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
        }

        .control-sidebar .nav-link:hover {
            background: var(--primary-light) !important;
            color: var(--text-primary) !important;
            transform: translateX(-4px);
        }

        .control-sidebar .nav-link img {
            width: 24px !important;
            height: 24px !important;
            opacity: 0.5;
            transition: var(--transition);
        }

        .control-sidebar .nav-link:hover img {
            opacity: 0.8;
        }

        .control-sidebar .nav-link p {
            font-size: 13px !important;
            font-weight: 500 !important;
            margin: 0 !important;
            color: var(--text-secondary) !important;
        }

        .control-sidebar .nav-link:hover p {
            color: var(--text-primary) !important;
        }

        /* ======================================== */
        /* হেডার / ন্যাভবার - ফিক্সড পজিশন */
        /* ======================================== */
        .main-header {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            height: 64px !important;
            background: linear-gradient(90deg, #00CEE5 0%, #4B20DE 100%) !important;
            background-attachment: fixed !important;
            background-size: 200% 200% !important;
            animation: topbarGradientShift 15s ease infinite !important;
            z-index: 999 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 0 25px !important;
            padding-left: calc(var(--sidebar-width) + 25px) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15) !important;
            width: 100% !important;
            margin: 0 !important;
        }

        @keyframes topbarGradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        body.sidebar-collapse .main-header {
            padding-left: calc(var(--sidebar-collapsed-width) + 25px) !important;
        }

        .main-header .navbar-nav {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .main-header .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            padding: 8px 14px !important;
            border-radius: var(--radius-sm) !important;
            transition: var(--transition) !important;
            font-size: 14px !important;
        }

        .main-header .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
        }


        /* ===== হেডারের বাম পাশে Dashboard লেখা ===== */
        .header-left-title {
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.3px;
            margin-left: -8px;
        }
        
        /* মোবাইলে Dashboard লেখা বাদ */
        @media (max-width: 992px) {
            .header-left-title {
                display: none !important;
            }
        }        

        .header-left-title i {
            color: #ffd166;
            font-size: 16px;
        }

        /* মোবাইলে Dashboard লেখা বাদ */
        @media (max-width: 992px) {
            .header-left-title {
                display: none !important;
            }
        }

        /* ===== ভিজিটর কাউন্টার মিডেলে ===== */
        .header-center {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1;
            gap: 15px;
        }

        .header-center .visitor-badge {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            padding: 5px 16px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: all 0.2s ease;
        }

        .header-center .visitor-badge:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-1px);
        }

        .header-center .visitor-badge i {
            color: #ffd166;
            font-size: 13px;
        }

        .header-center .visitor-badge .count {
            color: #ffd166;
            font-weight: 700;
            margin-left: 2px;
        }

        .header-center .visitor-divider {
            width: 1px;
            height: 26px;
            background: rgba(255, 255, 255, 0.2);
        }

        /* --- Visit Site Button with Border --- */
        .main-header .navbar-nav .nav-link.visit-site-btn {
            border: 1.5px solid rgba(255, 255, 255, 0.4) !important;
            background: rgba(255, 255, 255, 0.08) !important;
            color: #ffffff !important;
            transition: var(--transition) !important;
        }

        .main-header .navbar-nav .nav-link.visit-site-btn:hover {
            background: rgba(255, 255, 255, 0.2) !important;
            border-color: rgba(255, 255, 255, 0.7) !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .main-header .navbar-nav .nav-link.visit-site-btn i {
            color: #ffd166 !important;
        }

        /* --- ইউজার প্রোফাইল ড্রপডাউন --- */
        .user-profile-btn {
            display: flex !important;
            align-items: center !important;
            gap: 6px !important;
            padding: 4px 10px 4px 4px !important;
            cursor: pointer !important;
            text-decoration: none !important;
            border: 1.5px solid rgba(255, 255, 255, 0.4) !important;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.08) !important;
            color: #ffffff !important;
            transition: var(--transition) !important;            
        }

        .user-profile-btn:hover {
            background: rgba(255, 255, 255, 0.25) !important;
            border-color: rgba(255, 255, 255, 0.4) !important;
        }

        .user-profile-btn img {
            width: 30px !important;
            height: 30px !important;
            border-radius: 50% !important;
            object-fit: cover !important;
            border: 2px solid rgba(255, 255, 255, 0.4) !important;
        }

        .user-profile-btn .user-name {
            font-size: 12px !important;
            font-weight: 600 !important;
            color: #ffffff !important;
        }

        .user-profile-btn .fa-chevron-down {
            color: rgba(255, 255, 255, 0.6) !important;
            font-size: 10px !important;
            margin-left: 0 !important;
        }

        /* --- ড্রপডাউন মেনু - আইকন কালার ফিক্স --- */
        .user-profile-dropdown .dropdown-item i {
            color: #1a1a2e !important;
            width: 20px !important;
            text-align: center !important;
            transition: var(--transition) !important;
            font-size: 14px !important;
        }

        /* বিশেষ করে fa-key এবং fa-sign-out-alt আইকনের জন্য */
        .user-profile-dropdown .dropdown-item .fa-key,
        .user-profile-dropdown .dropdown-item .fa-sign-out-alt {
            color: #1a1a2e !important;
        }

        .user-profile-dropdown .dropdown-item:hover i {
            color: var(--primary-color) !important;
        }

        .user-profile-dropdown .dropdown-item:hover .fa-key,
        .user-profile-dropdown .dropdown-item:hover .fa-sign-out-alt {
            color: var(--primary-color) !important;
        }

        .user-profile-dropdown .dropdown-item.text-danger i,
        .user-profile-dropdown .dropdown-item.text-danger .fa-sign-out-alt {
            color: #ef4444 !important;
        }

        .user-profile-dropdown .dropdown-item.text-danger:hover i,
        .user-profile-dropdown .dropdown-item.text-danger:hover .fa-sign-out-alt {
            color: #dc2626 !important;
        }

        .user-profile-dropdown .dropdown-item {
            color: var(--text-primary) !important;
            transition: var(--transition) !important;
        }

        .user-profile-dropdown .dropdown-item:hover {
            background: var(--primary-light) !important;
            color: var(--primary-color) !important;
        }

        /* ======================================== */
        /* কন্টেন্ট হেডার - সম্পূর্ণ বাদ */
        /* ======================================== */
        .content-header {
            display: none !important;
        }

        /* ======================================== */
        /* কন্টেন্ট ওয়ারাপার */
        /* ======================================== */
        .content-wrapper {
            margin-left: var(--sidebar-width) !important;
            margin-top: 64px !important;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            background: var(--bg-main) !important;
            min-height: 100vh !important;
            padding: 20px 24px 40px 24px !important;
            cursor: default;
        }

        body.sidebar-collapse .content-wrapper {
            margin-left: var(--sidebar-collapsed-width) !important;
        }

        /* ======================================== */
        /* ফুটার */
        /* ======================================== */
        .main-footer {
            background: var(--bg-white) !important;
            border-top: 1px solid var(--border-light) !important;
            padding: 14px 24px !important;
            font-size: 13px !important;
            color: var(--text-secondary) !important;
            text-align: center !important;
            margin-left: var(--sidebar-width) !important;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        body.sidebar-collapse .main-footer {
            margin-left: var(--sidebar-collapsed-width) !important;
        }

        .main-footer a {
            color: var(--primary-color) !important;
            text-decoration: none !important;
            font-weight: 500 !important;
        }

        .main-footer a:hover {
            text-decoration: underline !important;
        }

        /* ======================================== */
        /* মোবাইল রেসপন্সিভ */
        /* ======================================== */
        @media (max-width: 992px) {
            .main-sidebar {
                transform: translateX(-100%) !important;
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
                width: 280px !important;
                z-index: 1050 !important;
            }

            .main-sidebar.active {
                transform: translateX(0) !important;
            }

            /* ওভারলে */
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.4);
                z-index: 1049;
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            .sidebar-overlay.active {
                display: block;
                opacity: 1;
            }

            .brand-link .brand-image {
                width: 160px !important;
                max-height: 50px !important;
            }

            body.sidebar-collapse .main-sidebar {
                width: 280px !important;
                transform: translateX(-100%) !important;
            }

            body.sidebar-collapse .main-sidebar.active {
                transform: translateX(0) !important;
            }

            body.sidebar-collapse .brand-link .brand-image {
                width: 160px !important;
                max-width: 160px !important;
                max-height: 50px !important;
            }

            body.sidebar-collapse .brand-link {
                padding: 16px 18px !important;
                min-height: 72px;
                justify-content: space-between !important;
            }

            body.sidebar-collapse .item-header {
                display: block !important;
            }

            body.sidebar-collapse .nav-sidebar .nav-link {
                justify-content: flex-start !important;
                padding: 10px 14px !important;
            }

            body.sidebar-collapse .nav-sidebar .nav-link p {
                display: flex !important;
            }

            body.sidebar-collapse .nav-sidebar .nav-link i {
                font-size: 16px !important;
                margin-right: 12px !important;
            }

            body.sidebar-collapse .nav-sidebar .nav-link::before {
                display: block !important;
            }

            body.sidebar-collapse .nav-sidebar .nav-link.dashboard-link {
                border-left: 3px solid #6366f1 !important;
                background: rgba(99, 102, 241, 0.12) !important;
            }

            body.sidebar-collapse .nav-treeview {
                display: block !important;
            }

            .main-header {
                padding-left: 15px !important;
                height: 64px !important;
                padding-right: 10px !important;
            }

            body.sidebar-collapse .main-header {
                padding-left: 15px !important;
            }

            .content-wrapper {
                margin-left: 0 !important;
                margin-top: 64px !important;
                padding: 15px !important;
            }

            body.sidebar-collapse .content-wrapper {
                margin-left: 0 !important;
            }

            .main-footer {
                margin-left: 0 !important;
            }

            body.sidebar-collapse .main-footer {
                margin-left: 0 !important;
            }

            .user-profile-btn .user-name {
                display: none !important;
            }

            .user-profile-btn {
                padding: 4px 8px 4px 4px !important;
                gap: 4px !important;
            }

            .user-profile-btn img {
                width: 28px !important;
                height: 28px !important;
            }

            .user-profile-btn .fa-chevron-down {
                font-size: 9px !important;
            }

            .header-center {
                gap: 10px !important;
            }

            .header-center .visitor-badge {
                font-size: 12px !important;
                padding: 5px 14px !important;
                gap: 6px !important;
            }

            .header-center .visitor-badge i {
                font-size: 12px !important;
            }

            .header-center .visitor-divider {
                height: 22px !important;
            }

            .main-header .navbar-nav .nav-link {
                padding: 8px 12px !important;
                font-size: 14px !important;
            }

            /* মোবাইলে Visit Site - শুধু আইকন */
            .main-header .navbar-nav .nav-link.visit-site-btn span {
                display: none !important;
            }
            .main-header .navbar-nav .nav-link.visit-site-btn {
                padding: 8px 12px !important;
                font-size: 16px !important;
            }

            .navbar-nav.ml-auto {
                gap: 6px !important;
            }
        }

        @media (max-width: 576px) {
            .main-sidebar {
                width: 240px !important;
            }
            body.sidebar-collapse .main-sidebar {
                width: 240px !important;
            }
            .brand-link .brand-image {
                width: 140px !important;
                max-height: 44px !important;
            }
            body.sidebar-collapse .brand-link .brand-image {
                width: 140px !important;
                max-height: 44px !important;
            }
            .content-wrapper {
                padding: 10px !important;
            }
            .main-header {
                padding: 0 10px !important;
                height: 58px !important;
                padding-left: 10px !important;
            }
            .content-wrapper {
                margin-top: 58px !important;
            }

            .header-center .visitor-badge {
                font-size: 10px !important;
                padding: 4px 10px !important;
                gap: 4px !important;
            }

            .header-center .visitor-badge i {
                font-size: 10px !important;
            }

            .header-center .visitor-divider {
                height: 18px !important;
            }

            /* মোবাইলে ভিজিটর কাউন্টার - শুধু আইকন+সংখ্যা */
            .header-center .visitor-badge .label {
                display: none !important;
            }

            .user-profile-btn img {
                width: 24px !important;
                height: 24px !important;
            }

            .user-profile-btn {
                padding: 3px 6px 3px 3px !important;
                gap: 3px !important;
            }

            .user-profile-btn .fa-chevron-down {
                display: none !important;
            }

            .topbar-toggle {
                width: 32px !important;
                height: 32px !important;
                padding: 6px 8px !important;
            }

            .topbar-toggle .hamburger-icon {
                width: 18px !important;
                height: 14px !important;
            }

            .topbar-toggle .hamburger-icon span {
                height: 2.5px !important;
            }

            .main-footer {
                font-size: 10px !important;
                padding: 8px 10px !important;
            }

            .main-footer .fa-heart {
                font-size: 10px !important;
            }

            .profile-dropdown {
                min-width: 160px !important;
                right: -10px !important;
            }

            .profile-dropdown a {
                padding: 8px 12px !important;
                font-size: 12px !important;
            }

            .profile-dropdown .dropdown-header {
                padding: 8px 12px !important;
            }

            .profile-dropdown .dropdown-header .dropdown-name {
                font-size: 12px !important;
            }
            .profile-dropdown .dropdown-header .dropdown-email {
                font-size: 10px !important;
            }

            .main-header .navbar-nav .nav-link.visit-site-btn {
                padding: 6px 10px !important;
                font-size: 14px !important;
            }

            .main-header .navbar-nav .nav-link {
                padding: 6px 10px !important;
                font-size: 13px !important;
            }
        }

        @media (max-width: 400px) {
            .brand-link .brand-image {
                width: 120px !important;
                max-height: 38px !important;
            }
            body.sidebar-collapse .brand-link .brand-image {
                width: 120px !important;
                max-height: 38px !important;
            }

            .header-center .visitor-badge {
                font-size: 8px !important;
                padding: 3px 6px !important;
                gap: 3px !important;
            }

            .header-center .visitor-badge i {
                font-size: 8px !important;
            }

            .header-center .visitor-divider {
                height: 14px !important;
            }

            .main-header {
                padding: 0 6px !important;
                height: 52px !important;
                padding-left: 6px !important;
            }

            .content-wrapper {
                margin-top: 52px !important;
                padding: 5px !important;
            }

            .topbar-toggle {
                width: 28px !important;
                height: 28px !important;
                padding: 4px 6px !important;
            }

            .topbar-toggle .hamburger-icon {
                width: 15px !important;
                height: 12px !important;
            }

            .user-profile-btn img {
                width: 20px !important;
                height: 20px !important;
            }

            .main-header .navbar-nav .nav-link.visit-site-btn {
                padding: 4px 6px !important;
                font-size: 12px !important;
            }

            .main-header .navbar-nav .nav-link {
                padding: 4px 8px !important;
                font-size: 11px !important;
            }
        }

        /* ======================================== */
        /* মেনু ওপেন/ক্লোজ ট্রানজিশন */
        /* ======================================== */
        .nav-treeview {
            overflow: hidden;
            max-height: 0;
            transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.25s ease;
            opacity: 0;
        }

        .nav-treeview.active {
            max-height: 800px;
            opacity: 1;
        }

        /* ======================================== */
        /* কাস্টম স্ক্রলবার */
        /* ======================================== */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-main);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 10px;
            opacity: 0.3;
        }
        ::-webkit-scrollbar-thumb:hover {
            opacity: 0.6;
        }
    </style>

    <!-- jQuery -->
  </head>
  <!-- head section end-->
  <body class="hold-transition sidebar-mini">
    <div class="wrapper">
      <!-- Navbar -->
      <nav id="mainHeader" class="main-header navbar navbar-expand">
        <!-- Left: Toggle Button + Dashboard Title (Desktop Only) -->
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" id="pushMenu" style="cursor: pointer;">
              <i class="fa fa-bars"></i>
            </a>
          </li>
          <li class="nav-item d-none d-md-block">
            <span class="header-left-title">
              Dashboard
            </span>
          </li>
        </ul>

        <!-- Center: Visitor Counters -->
        <div class="header-center">
          <span class="visitor-badge">
            <i class="fas fa-user"></i>
            <span class="label">Today: </span><span class="count">{{$todayvisitor}}</span>
          </span>
          <span class="visitor-divider"></span>
          <span class="visitor-badge">
            <i class="fa fa-users"></i>
            <span class="label">Total: </span><span class="count">{{$totalvisitor}}</span>
          </span>
        </div>
        
        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
          <!-- Visit Site -->
          <li class="nav-item">
            <a class="nav-link visit-site-btn" href="https://youthit.com.bd/" target="_blank"> <i class="fas fa-globe"></i> <span>Visit Site</span> </a>
          </li>

          <!-- ===== USER PROFILE - RIGHT MOST ===== -->
          <li class="nav-item dropdown" style="display: flex; align-items: center;">
            <a class="user-profile-btn" data-toggle="dropdown" href="#" aria-expanded="false">
              <img src="{{asset(auth::user()->image)}}" alt="User" />
              <div class="user-name">{{auth::user()->name}}</div>
              <i class="fa fa-chevron-down"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right user-profile-dropdown">
              <a href="{{url('password/change')}}" class="dropdown-item">
                <i class="fa fa-key" style="color: #000000 !important;"></i> Change Password
              </a>
              <div class="dropdown-divider"></div>
              <a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();" class="dropdown-item text-danger">
                <i class="fa fa-sign-out-alt" style="color: #ef4444 !important;"></i> Logout
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
              </form>
            </div>
          </li>
        </ul>
      </nav>

      <!-- /.navbar -->
      <!-- Main Sidebar Container -->
      <aside id="mainSidebar" class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo + Close Button -->
        <a href="{{url('/superadmin/dashboard')}}" class="brand-link">
          <div class="brand-logo">
            @foreach($mainlogo as $key=>$value)
            <img src="{{asset($value->image)}}" alt="Youth IT Logo" class="brand-image img-circle elevation-3" />
            @endforeach
            <span class="brand-text font-weight-light"><strong>Youth IT</strong></span>
          </div>
          <button class="sidebar-close-btn" id="sidebarCloseBtn" aria-label="Close Sidebar">
            <i class="fa fa-times"></i>
          </button>
        </a>

        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
          <!-- Sidebar Menu -->
          <nav class="mt-2" id="sidebarMenu">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
              
              <!-- ===== DASHBOARD MENU (সবার উপরে) ===== -->
              <li class="nav-item">
                <a href="{{url('/superadmin/dashboard')}}" class="nav-link dashboard-link">
                  <i class="fa fa-tachometer"></i>
                  <p>Dashboard</p>
                </a>
              </li>

              <li class="item-header">
                <span class="header-icon"><i class="fa fa-chart-bar"></i></span>
                Reports
              </li>
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-list-alt"></i>
                  <p>
                    All Reports
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/editor/order/report/details')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Order Details</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/order/report/summary')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Order Summary</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/sales/report/details')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Sales Details</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/sales/report/summary')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Sales Summary</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/customer/payment/details')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Payment Details</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/customer/payment/summary')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Payment Summary</p>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-bar-chart"></i>
                  <p>
                    Order Manage
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  @foreach($ordertypes as $ordertype)
                  <li class="nav-item">
                    <a href="{{url('/editor/order/manage/'.$ordertype->slug)}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>{{$ordertype->name}} @php $products = App\Order::where('orderStatus',$ordertype->id)->count(); @endphp <span>({{$products}})</span></p>
                    </a>
                  </li>
                  @endforeach
                  <li class="nav-item">
                    <a href="{{url('/editor/order/cancel/request')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Cancel Request</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/order/customer/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Customer Payment Manage</p>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- nav item end -->

              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-pie-chart"></i>
                  <p>
                    Inventory
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                 
                  <li class="nav-item">
                    <a href="{{url('/editor/product/stock')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      @php $stock = App\Product::where('status',1)->where('proQuantity','>', 0)->count(); @endphp
                      <p>Stock ({{$stock}})</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/product/stock-warning')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      @php $stockwarn = App\Product::where('status',1)->where('proQuantity','<', 6)->count(); @endphp
                      <p>Stock Warning ({{ $stockwarn }})</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/product/stock-out')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      @php $stockout = App\Product::where('status',1)->where('proQuantity','=', 0)->count(); @endphp
                      <p>Stock Out ({{$stockout}})</p>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- nav item end -->
               <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-money"></i>
                  <p>
                    Expense
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/admin/reports/summary')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>summary</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('editor/transaction/summary/monthly')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Monthly Summary</p>
                    </a>
                  </li>
                  @if(Auth::user()->role_id <= 2)
                  <li class="nav-item">
                    <a href="{{url('/admin/expence-category/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Expence Category</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/admin/expence/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Expence</p>
                    </a>
                  </li>
                  @endif
                </ul>
              </li>
              <!-- nav item end -->
              <li class="item-header">
                <span class="header-icon"><i class="fa fa-cube"></i></span>
                Product Information
              </li>
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-shopping-bag"></i>
                  <p>
                    Product Manage
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/editor/product/add')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Add</p>
                    </a>
                  </li>

                  <li class="nav-item">
                    <a href="{{url('/editor/product/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Manage</p>
                    </a>
                  </li>

                </ul>
              </li>
              <!-- nav item end -->

              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-cubes"></i>
                  <p>
                    Category Manage
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/editor/category/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Category</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/subcategory/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Subcategory</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/childcategory/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Child Category</p>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- nav item end -->
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-paperclip"></i>
                  <p>
                    Product Attribute
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/editor/attribute/add')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Attribute Add</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/attribute/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Attribute Manage</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/pc-builder/category/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Pc Builder</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/cctv-builder/category/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>CCTV Builder</p>
                    </a>
                  </li>
                  
                </ul>
              </li>
              <!-- nav item end -->
              
              <!-- nav item end -->
              @if(Auth::user()->role_id==1)
              <li class="item-header">
                <span class="header-icon"><i class="fa fa-users"></i></span>
                Peoples
              </li>
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-user-secret"></i>
                  <p>
                    User
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/superadmin/user/add')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Add</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/superadmin/user/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- nav item end -->
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-user"></i>
                  <p>
                    Customer
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/admin/customer/add')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Add</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/admin/customer/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- nav item end -->
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-users"></i>
                  <p>
                    Customer List
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  
                  <li class="nav-item">
                    <a href="{{url('/editor/customer/list')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>All Customer</p>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- nav item end -->
              @endif
              <li class="item-header">
                <span class="header-icon"><i class="fa fa-truck"></i></span>
                Shipping & Discount
              </li>
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-map-o"></i>
                  <p>
                    District
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/admin/district/add')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Add</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/admin/district/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- nav item end -->
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-map-marker"></i>
                  <p>
                    Area/Upazila
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/admin/area/add')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Add</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/admin/area/manage')}}" class="nav-link">
                      <i class="fa fa-users nav-icon"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>

              <!-- nav item end -->
               @if(Auth::user()->role_id <= 2)
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-calendar"></i>
                  <p>
                    Coupon Code
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/admin/couponcode/add')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Add</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/admin/couponcode/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- nav item end -->
              @endif

              <li class="item-header">
                <span class="header-icon"><i class="fa fa-globe"></i></span>
                Frontend Manage
              </li>
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-apple"></i>
                  <p>
                    Logo
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/editor/logo/add')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Add</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/logo/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- nav item end -->
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-sliders"></i>
                  <p>
                    Slider
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/editor/slider/add')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Add</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/slider/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>
             
              <!-- nav item end -->
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-file"></i>
                  <p>
                    Create Page
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/editor/pagecategory/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Page Category</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/createpage/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Page Content</p>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- nav item end -->
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-codiepie"></i>
                  <p>
                    Social Icon
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/editor/social-media/add')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Add</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/social-media/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- nav item end -->
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-address-book"></i>
                  <p>
                    Contact Us
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/editor/contactinfo/add')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Add</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/contactinfo/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- nav item end -->
              <li class="nav-item has-treeview">
                <a class="nav-link nav-toggle">
                  <i class="fa fa-microphone"></i>
                  <p>
                    Announcement
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{url('/editor/announcement/add')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Add</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{url('/editor/announcement/manage')}}" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Manage</p>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- nav item end -->
             
              <!-- /.sidebar-menu -->
              <!-- /.sidebar -->
            </ul>
          </nav>
        </div>
      </aside>

      <!-- সাইডবার ওভারলে (শুধুমাত্র মোবাইলে) -->
      <div class="sidebar-overlay" id="sidebarOverlay"></div>

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper" id="contentWrapper">
        <!-- Main content -->
        @yield('main_content')
        <!-- /.content -->
      </div>

      <!-- /.content-wrapper -->
      <footer class="main-footer no-print" id="footer">
        <strong>Developed with <i class="fa fa-heart" style="color: #ef4444;"></i> by <a href="https://websolutionit.com" target="_blank">Websolution IT</a>.</strong>
      </footer>

      <!-- Control Sidebar -->
      <aside
        id="controlSidebar"
        class="control-sidebar control-sidebar-dark right-sidebar"
        style="background: url({{asset('public/backEnd/images/sidebar.jpg')}});background-size: cover;background-position: center;background-repeat: no-repeat;padding: 20px 0"
      >
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <li class="nav-item has-treeview">
              <a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();" class="nav-link">
                <img src="{{asset('public/backEnd/')}}/images/sign-out.png" />
                <p>Logout</p>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                  @csrf
                </form>
              </a>
            </li>
            <!-- nav item end -->
            <li class="nav-item has-treeview">
              <a href="{{url('password/change')}}" class="nav-link">
                <img src="{{asset('public/backEnd/')}}/images/key.png" />
                <p>Change Password</p>
              </a>
            </li>
            <!-- nav item end -->
          </ul>
        </nav>
      </aside>

      <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
      $.widget.bridge("uibutton", $.ui.button);
    </script>
    <!-- Bootstrap 4 -->
    <script src="{{asset('public/backEnd')}}/plugins/jquery/jquery-3.2.1.slim.min.js"></script>
    <script src="{{asset('public/backEnd')}}/plugins/bootstrap/js/popper.min.js"></script>
    <script src="{{asset('public/backEnd')}}/plugins/bootstrap/js/bootstrap.min.js"></script>
    <!-- datatables script-->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="{{asset('public/backEnd')}}/plugins/datatables/jquery.dataTables.js"></script>
    <script src="{{asset('public/backEnd')}}/plugins/datatables/dataTables.bootstrap4.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.3.1/js/dataTables.select.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
    <!-- flatpickr -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
      flatpickr(".mydate", {
        dateFormat: "Y-m-d",
      });
    </script>
    <script>
      jQuery("#My-Button").click(function () {
        if (this.checked == true) {
          this.checked = false;
        } else {
          this.checked = true;
        }
        jQuery(":checkbox").each(function () {
          if (this.checked == true) {
            this.checked = false;
          } else {
            this.checked = true;
          }
        });
      });
    </script>
    <script src="{{asset('public/frontEnd/')}}/js/zoomsl.min.js"></script>
    <!--jqzoom.js js-->
    <script>
      $(document).ready(function () {
        $(".block__pic").imagezoomsl({
          zoomrange: [3, 3],
        });
      });
    </script>
    <!-- AdminLTE for demo purposes -->
    <!-- toastr js -->
    <script src="{{asset('public/backEnd')}}/js/toastr.min.js"></script>
    {!! Toastr::message() !!}

    <script>
      $(document).ready(function () {
        $("#example").DataTable({
          dom: "Bfrtip",
          buttons: [
            {
              extend: "copy",
              text: "Copy",
            },
            {
              extend: "excel",
              text: "Excel",
            },
            {
              extend: "csv",
              text: "Csv",
            },
            {
              extend: "pdfHtml5",
              exportOptions: {
                columns: [0, 1, 2, 3, 4, 5, 6, 7, 8],
              },
            },

            {
              extend: "print",
              text: "Print",
            },
            {
              extend: "print",
              text: "Print all",
              exportOptions: {
                modifier: {
                  selected: null,
                },
              },
            },
          ],
          select: true,
        });

        table.buttons().container().appendTo("#example_wrapper .col-md-6:eq(11)");
      });
    </script>
    <!--camera js-->
    <!-- summernote -->
    <script src="{{asset('public/backEnd/')}}/plugins/summernote/summernote-lite.min.js"></script>
    <script>
      $(".summernote").summernote({
        placeholder: "Enter Your Text Here",
        
      });
    </script>
    <script src="{{asset('public/backEnd/')}}/plugins/select2/select2.min.js"></script>
    <script>
      function select2() {
        $(".select2").select2();
      };
      $(document).ready(function() {
        select2();
      });
    </script>
    <script type="text/javascript">
      $("#proCategory").change(function () {
        var ajaxId = $(this).val();
        if (ajaxId) {
          $.ajax({
            type: "GET",
            url: "{{url('ajax-product-subcategory')}}?category_id=" + ajaxId,
            success: function (res) {
              if (res) {
                $("#proSubcategory").empty();
                $("#proSubcategory").append('<option value="0">Select Subcategory..</option>');
                $.each(res, function (key, value) {
                  $("#proSubcategory").append('<option value="' + key + '">' + value + "</option>");
                });
              } else {
                $("#proSubcategory").empty();
              }
            },
          });
        } else {
          $("#proSubcategory").empty();
          $("#proSubcategory").empty();
        }
      });
      $("#proSubcategory").on("change", function () {
        var ajaxId = $(this).val();
        if (ajaxId) {
          $.ajax({
            type: "GET",
            url: "{{url('ajax-product-childsubcategory')}}?category_id=" + ajaxId,
            success: function (res) {
              if (res) {
                $("#proChildcategory").empty();
                $("#proChildcategory").append('<option value="0">Select Childcategory...</option>');
                $.each(res, function (key, value) {
                  $("#proChildcategory").append('<option value="' + key + '">' + value + "</option>");
                });
              } else {
                $("#proChildcategory").empty();
              }
            },
          });
        } else {
          $("#proChildcategory").empty();
        }
      });
      $("#pcbuildercat").change(function () {
        var ajaxId = $(this).val();
        if (ajaxId) {
          $.ajax({
            type: "GET",
            url: "{{url('editor/ajax-pc-builder-subcategory')}}?category_id=" + ajaxId,
            success: function (res) {
              if (res) {
                $("#pcSubcategory").empty();
                $("#pcSubcategory").append('<option value="1">Select Subcategory..</option>');
                $.each(res, function (key, value) {
                  $("#pcSubcategory").append('<option value="' + key + '">' + value + "</option>");
                });
              } else {
                $("#pcSubcategory").empty();
              }
            },
          });
        } else {
          $("#pcSubcategory").empty();
          $("#pcSubcategory").empty();
        }
      });
      $("#cctvbuildercat").change(function () {
        var ajaxId = $(this).val();
        if (ajaxId) {
          $.ajax({
            type: "GET",
            url: "{{url('editor/ajax-cctv-builder-subcategory')}}?category_id=" + ajaxId,
            success: function (res) {
              if (res) {
                $("#cctvSubcategory").empty();
                $("#cctvSubcategory").append('<option value="1">Select Subcategory..</option>');
                $.each(res, function (key, value) {
                  $("#cctvSubcategory").append('<option value="' + key + '">' + value + "</option>");
                });
              } else {
                $("#cctvSubcategory").empty();
              }
            },
          });
        } else {
          $("#cctvSubcategory").empty();
          $("#cctvSubcategory").empty();
        }
      });
    </script>

    <script type="text/javascript">
      $(document).ready(function () {
        $(".btn-success").click(function () {
          var html = $(".clone").html();
          $(".increment").after(html);
        });

        $("body").on("click", ".btn-danger", function () {
          $(this).parents(".control-group").remove();
        });
      });
    </script>

    <script>
      function toggleFullscreen(elem) {
        elem = elem || document.documentElement;
        if (!document.fullscreenElement && !document.mozFullScreenElement && !document.webkitFullscreenElement && !document.msFullscreenElement) {
          if (elem.requestFullscreen) {
            elem.requestFullscreen();
          } else if (elem.msRequestFullscreen) {
            elem.msRequestFullscreen();
          } else if (elem.mozRequestFullScreen) {
            elem.mozRequestFullScreen();
          } else if (elem.webkitRequestFullscreen) {
            elem.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT);
          }
        } else {
          if (document.exitFullscreen) {
            document.exitFullscreen();
          } else if (document.msExitFullscreen) {
            document.msExitFullscreen();
          } else if (document.mozCancelFullScreen) {
            document.mozCancelFullScreen();
          } else if (document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
          }
        }
      }

      document.getElementById("exampleImage").addEventListener("click", function () {
        toggleFullscreen(this);
      });
    </script>
    <script>
      var currentTab = 0; // Current tab is set to be the first tab (0)
      showTab(currentTab); // Display the current tab

      function showTab(n) {
        // This function will display the specified tab of the form ...
        var x = document.getElementsByClassName("tab");
        x[n].style.display = "block";
        // ... and fix the Previous/Next buttons:
        if (n == 0) {
          document.getElementById("prevBtn").style.display = "none";
        } else {
          document.getElementById("prevBtn").style.display = "inline";
        }
        if (n == x.length - 1) {
          document.getElementById("nextBtn").innerHTML = "Submit";
        } else {
          document.getElementById("nextBtn").innerHTML = "Next";
        }
        // ... and run a function that displays the correct step indicator:
        fixStepIndicator(n);
      }

      function nextPrev(n) {
        // This function will figure out which tab to display
        var x = document.getElementsByClassName("tab");
        // Exit the function if any field in the current tab is invalid:
        if (n == 1 && !validateForm()) return false;
        // Hide the current tab:
        x[currentTab].style.display = "none";
        // Increase or decrease the current tab by 1:
        currentTab = currentTab + n;
        // if you have reached the end of the form... :
        if (currentTab >= x.length) {
          //...the form gets submitted:
          document.getElementById("regForm").submit();
          return false;
        }
        // Otherwise, display the correct tab:
        showTab(currentTab);
      }

      function validateForm() {
        // This function deals with validation of the form fields
        var x,
          y,
          i,
          valid = true;
        x = document.getElementsByClassName("tab");
        y = x[currentTab].getElementsByClassName("emptyclass");
        // A loop that checks every input field in the current tab:
        for (i = 0; i < y.length; i++) {
          // If a field is empty...
          if (y[i].value == "") {
            // add an "invalid" class to the field:
            y[i].className += " invalid";
            // and set the current valid status to false:
            valid = false;
          }
        }
        // If the valid status is true, mark the step as finished and valid:
        if (valid) {
          document.getElementsByClassName("step")[currentTab].className += " finish";
        }
        return valid; // return the valid status
      }

      function fixStepIndicator(n) {
        // This function removes the "active" class of all steps...
        var i,
          x = document.getElementsByClassName("step");
        for (i = 0; i < x.length; i++) {
          x[i].className = x[i].className.replace(" active", "");
        }
        //... and adds the "active" class to the current step:
        x[n].className += " active";
      }
    </script>

<script>
      var pushMenu = document.getElementById("pushMenu");
      var mainSidebar = document.getElementById("mainSidebar");
      var contentWrapper = document.getElementById("contentWrapper");
      var footer = document.getElementById("footer");
      var sidebarOverlay = document.getElementById("sidebarOverlay");
      var sidebarCloseBtn = document.getElementById("sidebarCloseBtn");

      // সাইডবার বন্ধ করার ফাংশন
      function closeSidebar() {
        if (window.innerWidth <= 992) {
            mainSidebar.classList.remove('active');
            pushMenu.classList.remove('active');
            if (sidebarOverlay) {
                sidebarOverlay.classList.remove('active');
            }
            document.body.style.overflow = '';
        }
      }

      // সাইডবার খোলার ফাংশন
      function openSidebar() {
        if (window.innerWidth <= 992) {
            mainSidebar.classList.add('active');
            pushMenu.classList.add('active');
            if (sidebarOverlay) {
                sidebarOverlay.classList.add('active');
            }
            document.body.style.overflow = 'hidden';
        }
      }

      // সাইডবার টগল ফাংশন
      function toggleSidebar() {
        var isMobile = window.innerWidth <= 992;
        
        if (isMobile) {
            if (mainSidebar.classList.contains('active')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        } else {
            document.body.classList.toggle('sidebar-collapse');
            pushMenu.classList.toggle('active');
        }
      }

      // পুশ মেনু বাটন
      if (pushMenu) {
        pushMenu.onclick = function(e) {
          e.preventDefault();
          toggleSidebar();
        };
      }

      // X বাটন দিয়ে সাইডবার বন্ধ
      if (sidebarCloseBtn) {
        sidebarCloseBtn.onclick = function(e) {
          e.preventDefault();
          e.stopPropagation();
          closeSidebar();
        };
      }

      // ওভারলে ক্লিক করলে সাইডবার বন্ধ
      if (sidebarOverlay) {
        sidebarOverlay.onclick = function() {
          closeSidebar();
        };
      }

      // কন্টেন্টের যে কোন জায়গায় ক্লিক করলে সাইডবার বন্ধ (শুধুমাত্র মোবাইলে)
      if (contentWrapper) {
        contentWrapper.onclick = function(e) {
          if (window.innerWidth <= 992 && mainSidebar.classList.contains('active')) {
            // চেক করি ক্লিকটা সাইডবারের ভেতরে না
            if (!mainSidebar.contains(e.target)) {
              closeSidebar();
            }
          }
        };
      }

      // কন্ট্রোল সাইডবার
      var controlSidebar = document.getElementById("controlSidebar");
      var controlPush = document.getElementById("controlPush");

      if (controlPush) {
        controlPush.onclick = function () {
          controlSidebar.classList.toggle("active");
        };
      }

      if (contentWrapper) {
        // কন্ট্রোল সাইডবার বন্ধ করার জন্য
        contentWrapper.addEventListener('click', function(e) {
          if (controlSidebar && controlSidebar.classList.contains('active')) {
            // চেক করি ক্লিকটা কন্ট্রোল সাইডবারের ভেতরে না
            if (!controlSidebar.contains(e.target)) {
              controlSidebar.classList.remove('active');
            }
          }
        });
      }

      var scrollZero = 0;
      window.addEventListener("scroll", function () {
        if (window.pageYOffset > scrollZero) {
          controlSidebar.classList.add("scroll");
        } else {
          controlSidebar.classList.remove("scroll");
        }
      });

      /*=============== Nav Toggle ===============*/
      const hasTreeView = document.querySelectorAll(".has-treeview");

      hasTreeView.forEach((item) => {
        const navToggle = item.querySelector(".nav-toggle");
        const navTreeView = item.querySelector(".nav-treeview");

        if (navToggle && navTreeView) {
          navToggle.addEventListener("click", function(e) {
            e.preventDefault();
            this.classList.toggle("active");
            navTreeView.classList.toggle("active");
          });
        }
      });

      // মোবাইলে প্রোফাইল ড্রপডাউন
      var adminProfile = document.getElementById('adminProfile');
      if (adminProfile) {
        adminProfile.addEventListener('click', function(e) {
          if (window.innerWidth <= 992) {
            e.preventDefault();
            e.stopPropagation();
            this.classList.toggle('active');
          }
        });
      }

      // ড্রপডাউন বন্ধ করা
      document.addEventListener('click', function(e) {
        var profile = document.getElementById('adminProfile');
        var dropdown = profile ? profile.querySelector('.profile-dropdown') : null;
        
        if (profile && dropdown && !profile.contains(e.target)) {
            profile.classList.remove('active');
        }
      });

      // রেসাইজ হ্যান্ডলার
      function handleResize() {
        if (window.innerWidth > 992) {
          if (mainSidebar.classList.contains('active')) {
            mainSidebar.classList.remove('active');
            pushMenu.classList.remove('active');
            if (sidebarOverlay) {
              sidebarOverlay.classList.remove('active');
            }
            document.body.style.overflow = '';
          }
        }
      }

      window.addEventListener('resize', handleResize);
    </script>

    <script>
    $(function () {
      var url = window.location;
      // for single sidebar menu
      $('ul.nav-sidebar a').filter(function () {
          return this.href == url;
      }).addClass('active');

      // for sidebar menu and treeview
      $('ul.nav-treeview a').filter(function () {
          return this.href == url;
      }).parentsUntil(".nav-sidebar > .nav-treeview")
          .css({'display': 'block'})
          .addClass('menu-open').prev('a')
          .addClass('active');
    });
    </script>
    
    <script type="text/javascript">
     $('#choice_attributes').on('change', function() {
        $('#customer_choice_options').html(null);
        $.each($("#choice_attributes option:selected"), function(){
            add_more_customer_choice_option($(this).val(), $(this).text());
        });
        select2();
    });
     function add_more_customer_choice_option(i, name){
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type:"POST",
             url: "{{url('editor/product/add-more-choice-option')}}",
            data:{
               attribute_id: i
            },
            success: function(data) {
                var obj = JSON.parse(data);
                $('#customer_choice_options').append('\
                <div class="form-group row">\
                    <div class="col-md-4">\
                        <input type="hidden" name="choice_no[]" value="'+i+'">\
                        <input type="text" class="form-control" name="choice[]" value="'+name+'" placeholder="Choice Title" readonly>\
                    </div>\
                    <div class="col-md-8">\
                        <select class="form-control select2" placeholder="Select Attribute Value" multiple  name="choice_options_'+ i +'[]">\
                            '+obj+'\
                        </select>\
                    </div>\
                </div>');
                select2();
           }
       });
    }
</script>
    
  </body>
</html>