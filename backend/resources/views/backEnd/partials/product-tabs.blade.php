<!-- Product Tabs Navigation -->
<style>
    .product-tabs {
        background: #ffffff;
        border-radius: 12px;
        padding: 0.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        border: 1px solid #e8ecf1;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.3rem;
    }

    .product-tabs .tab-btn {
        padding: 0.5rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #64748b;
        background: transparent;
        border: none;
        cursor: pointer;
    }

    .product-tabs .tab-btn i {
        font-size: 0.9rem;
    }

    .product-tabs .tab-btn:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .product-tabs .tab-btn.active {
        background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
    }

    .product-tabs .tab-btn.active i {
        color: #ffffff;
    }

    .product-tabs .tab-divider {
        width: 1px;
        height: 30px;
        background: #e2e8f0;
        margin: 0 0.2rem;
    }

    .product-tabs .tab-badge {
        background: #eff6ff;
        color: #2563eb;
        font-size: 0.65rem;
        font-weight: 700;
        padding: 0.15rem 0.6rem;
        border-radius: 50px;
        margin-left: 0.3rem;
    }

    .product-tabs .tab-btn.active .tab-badge {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }

    @media (max-width: 768px) {
        .product-tabs {
            flex-direction: column;
            align-items: stretch;
            padding: 0.5rem;
        }
        .product-tabs .tab-btn {
            justify-content: center;
            padding: 0.6rem 1rem;
        }
        .product-tabs .tab-divider {
            display: none;
        }
    }
</style>

<div class="product-tabs">
    <!-- Product List / Manage -->
    <a href="{{ url('/editor/product/manage') }}" 
       class="tab-btn {{ Request::routeIs('product.manage') || Request::is('*product/manage*') ? 'active' : '' }}">
        <i class="fa fa-list"></i> Product List
        <span class="tab-badge">{{ $totalProducts ?? 0 }}</span>
    </a>

    <span class="tab-divider"></span>

    <!-- Add Product -->
    <a href="{{ url('/editor/product/add') }}" 
       class="tab-btn {{ Request::routeIs('product.add') || Request::is('*product/add*') ? 'active' : '' }}">
        <i class="fa fa-plus-circle"></i> Add Product
    </a>

    <!-- Edit Product (শুধুমাত্র edit পেইজে দেখাবে) -->
    @if(Request::is('*product/edit*') || Request::routeIs('product.edit'))
        <span class="tab-divider"></span>
        <a href="{{ url('/editor/product/edit/'.Request::segment(4)) }}" 
           class="tab-btn active">
            <i class="fa fa-edit"></i> Edit Product
        </a>
    @endif
</div>