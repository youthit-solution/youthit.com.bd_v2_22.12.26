@extends('backEnd.layouts.master')
@section('title','Dashboard')
@section('main_content')

<style>
    /* ============================================
       DASHBOARD REDESIGN - COMPACT & CLEAN
    ============================================ */

    /* --- Report Cards - Compact Design --- */
    .report-card-wrapper {
        margin-bottom: 16px;
    }

    .report-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 14px 16px 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        border: 1px solid #f0f1f5;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        height: 100%;
        min-height: 80px;
        display: flex;
        align-items: center;
    }

    /* Left colored bar */
    .report-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        border-radius: 0 4px 4px 0;
    }

    .report-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(124, 58, 237, 0.07);
        border-color: rgba(124, 58, 237, 0.1);
    }

    .report-card a {
        text-decoration: none;
        display: flex;
        align-items: center;
        width: 100%;
        gap: 14px;
        position: relative;
        z-index: 1;
    }

    /* Card icon - small & clean */
    .report-card .card-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #ffffff;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .report-card:hover .card-icon {
        transform: scale(1.05);
    }

    .report-card .card-icon i {
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.05));
    }

    /* Content area */
    .report-card .card-content {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-width: 0;
    }

    .report-card .card-title {
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        letter-spacing: 0.3px;
        margin: 0;
        white-space: nowrap;
    }

    .report-card .card-count {
        font-size: 22px;
        font-weight: 800;
        color: #1a1a2e;
        line-height: 1;
        display: flex;
        align-items: baseline;
        gap: 4px;
        white-space: nowrap;
    }

    .report-card .card-count small {
        font-size: 11px;
        font-weight: 500;
        color: #9ca3af;
    }

    /* Color variants - left bar only */
    .card-purple::before { background: linear-gradient(180deg, #7c3aed, #a855f7); }
    .card-purple .card-icon { background: linear-gradient(135deg, #7c3aed, #a855f7); }

    .card-blue::before { background: linear-gradient(180deg, #3b82f6, #60a5fa); }
    .card-blue .card-icon { background: linear-gradient(135deg, #3b82f6, #60a5fa); }

    .card-green::before { background: linear-gradient(180deg, #22c55e, #4ade80); }
    .card-green .card-icon { background: linear-gradient(135deg, #22c55e, #4ade80); }

    .card-orange::before { background: linear-gradient(180deg, #f59e0b, #fbbf24); }
    .card-orange .card-icon { background: linear-gradient(135deg, #f59e0b, #fbbf24); }

    .card-red::before { background: linear-gradient(180deg, #ef4444, #f87171); }
    .card-red .card-icon { background: linear-gradient(135deg, #ef4444, #f87171); }

    .card-pink::before { background: linear-gradient(180deg, #ec4899, #f472b6); }
    .card-pink .card-icon { background: linear-gradient(135deg, #ec4899, #f472b6); }

    .card-cyan::before { background: linear-gradient(180deg, #06b6d4, #22d3ee); }
    .card-cyan .card-icon { background: linear-gradient(135deg, #06b6d4, #22d3ee); }

    .card-teal::before { background: linear-gradient(180deg, #14b8a6, #2dd4bf); }
    .card-teal .card-icon { background: linear-gradient(135deg, #14b8a6, #2dd4bf); }

    .card-indigo::before { background: linear-gradient(180deg, #6366f1, #818cf8); }
    .card-indigo .card-icon { background: linear-gradient(135deg, #6366f1, #818cf8); }

    /* --- Chart Card --- */
    .chart-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #f0f1f5;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        overflow: hidden;
    }

    .chart-card .card-header {
        background: #fafbfc;
        border-bottom: 1px solid #f0f1f5;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .chart-card .card-header h3 {
        font-size: 14px;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .chart-card .card-header h3 i {
        color: #7c3aed;
    }

    .chart-card .card-header .badge-total {
        font-size: 11px;
        font-weight: 600;
        color: #6b7280;
        background: #f3f4f6;
        padding: 3px 12px;
        border-radius: 20px;
    }

    .chart-card .card-body {
        padding: 18px;
    }

    .pie-chart-box {
        max-width: 280px;
        margin: 0 auto;
        padding: 5px;
    }

    /* --- Today Reports Card --- */
    .today-reports-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #f0f1f5;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        overflow: hidden;
        height: 100%;
    }

    .today-reports-card .card-header {
        background: #fafbfc;
        border-bottom: 1px solid #f0f1f5;
        padding: 14px 20px;
    }

    .today-reports-card .card-header h3 {
        font-size: 14px;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .today-reports-card .card-header h3 i {
        color: #7c3aed;
    }

    .today-reports-card .card-body {
        padding: 14px 18px;
    }

    /* --- Info Box - Compact --- */
    .info-box {
        display: flex;
        align-items: center;
        padding: 10px 14px;
        background: #f8f9fc;
        border-radius: 10px;
        margin-bottom: 8px;
        transition: all 0.3s ease;
        border: 1px solid transparent;
        position: relative;
        overflow: hidden;
    }

    .info-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 3px;
        height: 100%;
        border-radius: 0 3px 3px 0;
    }

    .info-box:last-child {
        margin-bottom: 0;
    }

    .info-box:hover {
        background: #ffffff;
        border-color: #e8ebf2;
        transform: translateX(3px);
    }

    .info-box .info-box-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        color: #ffffff;
        flex-shrink: 0;
        margin-right: 12px;
    }

    .info-box .info-box-content {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .info-box .info-box-text {
        font-size: 11px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin: 0;
    }

    .info-box .info-box-number {
        font-size: 18px;
        font-weight: 800;
        color: #1a1a2e;
        display: flex;
        align-items: baseline;
        gap: 3px;
    }

    .info-box .info-box-number small {
        font-size: 11px;
        font-weight: 500;
        color: #9ca3af;
    }

    .info-box .info-box-icon.bg-success {
        background: linear-gradient(135deg, #22c55e, #16a34a);
    }
    .info-box .info-box-icon.bg-info {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
    }
    .info-box .info-box-icon.bg-dark {
        background: linear-gradient(135deg, #4b5563, #1f2937);
    }

    .info-box.border-success::before { background: #22c55e; }
    .info-box.border-info::before { background: #3b82f6; }
    .info-box.border-dark::before { background: #4b5563; }

    /* --- Responsive --- */
    @media (max-width: 992px) {
        .report-card .card-count {
            font-size: 18px;
        }
        .report-card {
            min-height: 70px;
            padding: 12px 14px 10px;
        }
    }

    @media (max-width: 768px) {
        .filter-section {
            padding: 14px 16px;
        }
        .filter-section .form-row > div {
            margin-bottom: 10px;
        }
        .filter-section .form-row > div:last-child {
            margin-bottom: 0;
        }
        .report-card {
            padding: 10px 12px 8px;
            min-height: 64px;
            border-radius: 12px;
        }
        .report-card .card-icon {
            width: 32px;
            height: 32px;
            font-size: 13px;
            border-radius: 8px;
        }
        .report-card .card-count {
            font-size: 17px;
        }
        .report-card .card-title {
            font-size: 11px;
        }
        .pie-chart-box {
            max-width: 200px;
        }
        .info-box {
            padding: 8px 12px;
        }
        .info-box .info-box-icon {
            width: 32px;
            height: 32px;
            font-size: 13px;
            margin-right: 10px;
            border-radius: 8px;
        }
        .info-box .info-box-number {
            font-size: 16px;
        }
        .info-box .info-box-text {
            font-size: 10px;
        }
        .chart-card .card-header,
        .today-reports-card .card-header {
            padding: 10px 16px;
        }
        .chart-card .card-header h3,
        .today-reports-card .card-header h3 {
            font-size: 13px;
        }
        .chart-card .card-body {
            padding: 14px;
        }
        .today-reports-card .card-body {
            padding: 10px 14px;
        }
    }

    @media (max-width: 480px) {
        .filter-section {
            padding: 12px 14px;
            border-radius: 12px;
        }
        .filter-section .form-control {
            height: 36px;
            font-size: 12px;
            padding: 6px 10px;
        }
        .filter-section .btn-apply {
            height: 36px;
            padding: 6px 16px;
            font-size: 12px;
            width: 100%;
            justify-content: center;
        }
        .report-card {
            padding: 8px 10px 6px;
            min-height: 56px;
            border-radius: 10px;
        }
        .report-card .card-icon {
            width: 28px;
            height: 28px;
            font-size: 12px;
            border-radius: 6px;
        }
        .report-card a {
            gap: 10px;
        }
        .report-card .card-count {
            font-size: 15px;
        }
        .report-card .card-title {
            font-size: 10px;
        }
        .report-card .card-count small {
            font-size: 9px;
        }
        .pie-chart-box {
            max-width: 160px;
        }
        .info-box {
            padding: 6px 10px;
            border-radius: 8px;
        }
        .info-box .info-box-icon {
            width: 28px;
            height: 28px;
            font-size: 11px;
            margin-right: 8px;
            border-radius: 6px;
        }
        .info-box .info-box-number {
            font-size: 14px;
        }
        .info-box .info-box-number small {
            font-size: 9px;
        }
        .info-box .info-box-text {
            font-size: 9px;
        }
        .chart-card .card-header,
        .today-reports-card .card-header {
            padding: 8px 12px;
        }
        .chart-card .card-header h3,
        .today-reports-card .card-header h3 {
            font-size: 12px;
        }
        .chart-card .card-body {
            padding: 10px;
        }
        .today-reports-card .card-body {
            padding: 8px 10px;
        }
        .chart-card .card-header .badge-total {
            font-size: 9px;
            padding: 2px 8px;
        }
    }
</style>

<section class="content">
    <div class="container-fluid">
        <div class="card" style="border-radius: 20px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.04); overflow: hidden; background: transparent;">
            <div class="card-body" style="padding: 0;">
            

                <!-- ===== REPORT CARDS - COMPACT ===== -->
                <div class="row">
                    @php
                        $colorClasses = ['card-purple', 'card-blue', 'card-green', 'card-orange', 'card-red', 'card-pink', 'card-cyan', 'card-teal', 'card-indigo'];
                        $icons = ['fa-briefcase', 'fa-shopping-cart', 'fa-truck', 'fa-check-circle', 'fa-times-circle', 'fa-clock', 'fa-hourglass-half', 'fa-undo', 'fa-rocket'];
                    @endphp

                    @foreach($ordertypes as $key=>$value)
                        @php
                            $colorIndex = ($value->id - 1) % count($colorClasses);
                            $iconIndex = ($value->id - 1) % count($icons);
                            
                            if($start==NULL){
                                if($query==1){
                                    $ordercount = App\Order::where('orderStatus',$value->id)->count();
                                } elseif($query==2){
                                    $ordercount = App\Order::where('orderStatus',$value->id)->whereDate('created_at', Carbon\Carbon::today())->count();
                                } elseif($query==3){
                                    $ordercount = App\Order::where('orderStatus',$value->id)->whereDate('created_at', Carbon\Carbon::yesterday())->count();
                                } elseif($query==4){
                                    $ordercount = App\Order::where('orderStatus',$value->id)->whereMonth('created_at', Carbon\Carbon::now()->month)->count();
                                } elseif($query==5){
                                    $ordercount = App\Order::where('orderStatus',$value->id)->whereDate('created_at',Carbon\Carbon::now()->subMonth())->count();
                                } elseif($query==6){
                                    $ordercount = App\Order::where('orderStatus',$value->id)->whereYear('created_at', Carbon\Carbon::now()->year)->count();
                                } else {
                                    $ordercount = App\Order::where('orderStatus',$value->id)->whereYear('created_at', Carbon\Carbon::now()->subYear())->count();
                                }
                            } else {
                                if($query==1){
                                    $ordercount = App\Order::where('orderStatus',$value->id)->whereBetween('created_at', [$start, $end])->count();
                                } elseif($query==2){
                                    $ordercount = App\Order::where('orderStatus',$value->id)->whereDate('created_at', Carbon\Carbon::today())->whereBetween('created_at', [$start, $end])->count();
                                } elseif($query==3){
                                    $ordercount = App\Order::where('orderStatus',$value->id)->whereDate('created_at', Carbon\Carbon::yesterday())->whereBetween('created_at', [$start, $end])->count();
                                } elseif($query==4){
                                    $ordercount = App\Order::where('orderStatus',$value->id)->whereMonth('created_at', Carbon\Carbon::now()->month)->whereBetween('created_at', [$start, $end])->count();
                                } elseif($query==5){
                                    $ordercount = App\Order::where('orderStatus',$value->id)->whereDate('created_at',Carbon\Carbon::now()->subMonth())->whereBetween('created_at', [$start, $end])->count();
                                } elseif($query==6){
                                    $ordercount = App\Order::where('orderStatus',$value->id)->whereYear('created_at', Carbon\Carbon::now()->year)->whereBetween('created_at', [$start, $end])->count();
                                } else {
                                    $ordercount = App\Order::where('orderStatus',$value->id)->whereYear('created_at', Carbon\Carbon::now()->subYear())->whereBetween('created_at', [$start, $end])->count();
                                }
                            }
                        @endphp
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 report-card-wrapper">
                            <div class="report-card {{ $colorClasses[$colorIndex] }}">
                                <a href="{{url('editor/order/manage/'.$value->slug)}}">
                                    <div class="card-icon">
                                        <i class="fa {{ $icons[$iconIndex] }}"></i>
                                    </div>
                                    <div class="card-content">
                                        <span class="card-title">{{ $value->name }}</span>
                                        <span class="card-count">
                                            {{ $ordercount }}
                                            <small>order</small>
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <!-- row end -->

                <!-- ===== CHART + TODAY REPORTS ===== -->
                <div class="row" style="margin-top: 20px;">
                    <div class="col-lg-8 col-md-12" style="margin-bottom: 20px;">
                        <div class="chart-card">
                            <div class="card-header">
                                <h3><i class="fa fa-chart-pie"></i> Order Statistics</h3>
                                <span class="badge-total">
                                    <i class="fa fa-shopping-cart"></i> 
                                    Total: {{ array_sum(array_map(function($type) { return App\Order::where('orderStatus',$type->id)->count(); }, $ordertypes->all())) }}
                                </span>
                            </div>
                            <div class="card-body">
                                <div class="pie-chart-box">
                                    <canvas id="myChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12" style="margin-bottom: 20px;">
                        <div class="today-reports-card">
                            <div class="card-header">
                                <h3><i class="fa fa-calendar-day"></i> Today Reports</h3>
                            </div>
                            <div class="card-body">
                                <div class="info-box border-success">
                                    <span class="info-box-icon bg-success">
                                        <i class="fa fa-shopping-bag"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Today Sell</span>
                                        <span class="info-box-number">
                                            {{$todaysalesamount}}
                                            <small>Tk</small>
                                        </span>
                                    </div>
                                </div>
                                <div class="info-box border-info">
                                    <span class="info-box-icon bg-info">
                                        <i class="fa fa-cart-plus"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Stock</span>
                                        <span class="info-box-number">
                                            {{$totalstock}}
                                            <small>Pcs</small>
                                        </span>
                                    </div>
                                </div>
                                <div class="info-box border-dark">
                                    <span class="info-box-icon bg-dark">
                                        <i class="fa fa-list"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Today Expence</span>
                                        <span class="info-box-number">
                                            {{$todayexpence}}
                                            <small>Tk</small>
                                        </span>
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

<script>
    var ctx = document.getElementById('myChart').getContext('2d');
    var chart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: [@foreach($ordertypes as $ordertype)'{{$ordertype->name}}',@endforeach],
            datasets: [{
                label: 'Order Statistics',
                backgroundColor: ['#7c3aed','#3b82f6','#22c55e','#f59e0b','#ef4444','#ec4899','#06b6d4','#14b8a6','#8b5cf6'],
                borderColor: ['#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'],
                borderWidth: 3,
                data: [@foreach($ordertypes as $ordertype)
                    @php
                        $parcelcount = App\Order::where('orderStatus',$ordertype->id)->count();
                    @endphp {{$parcelcount}}, 
                @endforeach]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 14,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: {
                            size: 11,
                            weight: '600',
                            family: 'Inter, sans-serif'
                        },
                        color: '#4a4e62'
                    }
                }
            }
        }
    });
</script>

@endsection