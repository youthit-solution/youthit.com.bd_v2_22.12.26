@extends('backEnd.layouts.master') 
@section('title','Product Add') 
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
                            <a href="{{url('editor/product/manage')}}" class="tab-nav-item">
                                <i class="fa fa-list"></i> All Products
                            </a>
                            <a href="{{url('editor/product/add')}}" class="tab-nav-item active">
                                <i class="fa fa-plus"></i> Add New
                            </a>
                        </div>
                    </div>

                    <div id="form_body" class="card-body" style="padding-top: 16px;">
                        <div class="row justify-content-center">
                            <div class="col-lg-10 col-md-12 col-sm-12">
                                <div class="form-container">
                                    <form action="{{url('/editor/product/save')}}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <!-- ====== PRODUCT INFORMATION ====== -->
                                            <div class="col-sm-12">
                                                <h4 class="product-section-title"><i class="fa fa-info-circle" style="color:#2563eb;margin-right:8px;"></i>Product Information</h4>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                                    <input type="text" name="proName" class="form-control @error('proName') is-invalid @enderror" value="{{ old('proName') }}" placeholder="Enter product name">
                                                    @error('proName')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Category <span class="text-danger">*</span></label>
                                                    <select class="form-control select2 @error('proCategory') is-invalid @enderror" id="proCategory" name="proCategory">
                                                        <option value="">- Select Category -</option>
                                                        @foreach($categories as $key=>$value)
                                                        <option value="{{$value->id}}">{{$value->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('proCategory')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Subcategory <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                                    <select name="proSubcategory" id="proSubcategory" class="form-control select2 @error('proSubcategory') is-invalid @enderror">
                                                        <option value="">- Select Subcategory -</option>
                                                    </select>
                                                    @error('proSubcategory')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Child Category <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                                    <select name="proChildcategory" id="proChildcategory" class="form-control select2 @error('proChildcategory') is-invalid @enderror">
                                                        <option value="">- Select Child Category -</option>
                                                    </select>
                                                    @error('proChildcategory')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">PC Builder <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                                    <select name="proPcbuilder" id="proPcbuilder" class="form-control select2">
                                                        <option value="">- Select PC Builder -</option>
                                                        @foreach($pcbuilders as $key=>$value)
                                                        <option value="{{$value->id}}">{{$value->component_name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">CCTV Builder <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                                    <select name="proCctvbuilder" id="proCctvbuilder" class="form-control select2">
                                                        <option value="">- Select CCTV Builder -</option>
                                                        @foreach($cctvbuilders as $key=>$value)
                                                        <option value="{{$value->id}}">{{$value->component_name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Product Code <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                                    <input type="text" name="proCode" class="form-control @error('proCode') is-invalid @enderror" value="{{ old('proCode') }}" placeholder="Enter product code">
                                                    @error('proCode')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <div class="custom-checkbox">
                                                        <input type="checkbox" id="featured" value="1" name="featured" @error('featured') is-invalid @enderror>
                                                        <label for="featured">Featured Product <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                                    </div>
                                                    @error('featured')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <div class="custom-checkbox">
                                                        <input type="checkbox" id="topSell" value="1" name="topSell" @error('topSell') is-invalid @enderror>
                                                        <label for="topSell">New Arrival Product <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                                    </div>
                                                    @error('topSell')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- ====== PRICE + STOCK ====== -->
                                            <div class="col-sm-12">
                                                <h4 class="product-section-title" style="margin-top:1rem;"><i class="fa fa-tag" style="color:#2563eb;margin-right:8px;"></i>Price &amp; Stock</h4>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Purchase Price <span class="text-danger">*</span></label>
                                                    <input type="number" name="proPurchaseprice" class="form-control @error('proPurchaseprice') is-invalid @enderror" value="{{ old('proPurchaseprice') }}" placeholder="Enter purchase price" step="0.01">
                                                    @error('proPurchaseprice')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Old Price <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                                    <input type="number" name="proOldprice" class="form-control @error('proOldprice') is-invalid @enderror" value="{{ old('proOldprice') }}" placeholder="Enter old price" step="0.01">
                                                    @error('proOldprice')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">New Price (Sale) <span class="text-danger">*</span></label>
                                                    <input type="number" name="proNewprice" class="form-control @error('proNewprice') is-invalid @enderror" value="{{ old('proNewprice') }}" placeholder="Enter new price" step="0.01">
                                                    @error('proNewprice')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Product Quantity <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                                    <input type="number" name="proQuantity" class="form-control @error('proQuantity') is-invalid @enderror" value="{{ old('proQuantity') }}" min="1" placeholder="Enter quantity">
                                                    @error('proQuantity')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Availability <span class="text-danger">*</span></label>
                                                    <select class="form-control select2 @error('availability') is-invalid @enderror" id="availability" name="availability">
                                                        <option value="">- Select Availability -</option>
                                                        <option value="1">In Stock</option>
                                                        <option value="2">Out of Stock</option>
                                                        <option value="3">Upcoming</option>
                                                        <option value="4">New Arrival</option>
                                                    </select>
                                                    @error('availability')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- ====== IMAGE ====== -->
                                            <div class="col-sm-12">
                                                <h4 class="product-section-title" style="margin-top:1rem;"><i class="fa fa-image" style="color:#2563eb;margin-right:8px;"></i>Product Images</h4>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Upload Images <span style="color:#94a3b8;font-weight:400;">(Multiple)</span></label>
                                                    <div style="width: 100%;">
                                                        <div class="clone hide" style="display: none;">
                                                            <div class="control-group input-group">
                                                                <input type="file" name="image[]" class="form-control" />
                                                                <div class="input-group-btn">
                                                                    <button class="btn btn-danger" type="button"><i class="fa fa-trash"></i> Remove</button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="input-group control-group increment">
                                                            <input type="file" name="image[]" class="form-control" />
                                                            <div class="input-group-btn">
                                                                <button class="btn btn-success" type="button"><i class="fa fa-plus"></i> Add More</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- ====== ATTRIBUTES ====== -->
                                            <div class="col-sm-12">
                                                <h4 class="product-section-title" style="margin-top:1rem;"><i class="fa fa-cogs" style="color:#2563eb;margin-right:8px;"></i>Product Attributes</h4>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Product Attribute <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                                    <select name="choice_attributes" id="choice_attributes" class="form-control select2 @error('choice_attributes') is-invalid @enderror">
                                                        <option value="">- Select Attribute -</option>
                                                        @foreach($attributes as $key=>$value)
                                                        <option value="{{$value->id}}">{{$value->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('choice_attributes')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <p style="color:#64748b;font-size:0.85rem;margin-top:-0.5rem;margin-bottom:1rem;">
                                                    <i class="fa fa-info-circle" style="color:#2563eb;"></i> Choose the attribute of this product and then input values of each attribute
                                                </p>
                                                <div class="customer_choice_options" id="customer_choice_options"></div>
                                            </div>

                                            <!-- ====== DESCRIPTION ====== -->
                                            <div class="col-sm-12">
                                                <h4 class="product-section-title" style="margin-top:1rem;"><i class="fa fa-file-text" style="color:#2563eb;margin-right:8px;"></i>Product Description</h4>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Short Description <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                                    <textarea name="shortDescription" class="summernote form-control @error('shortDescription') is-invalid @enderror">{{ old('shortDescription') }}</textarea>
                                                    @error('shortDescription')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Specification <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                                    <textarea name="specification" class="summernote form-control @error('specification') is-invalid @enderror">{{ old('specification') }}</textarea>
                                                    @error('specification')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Description <span style="color:#94a3b8;font-weight:400;">(Optional)</span></label>
                                                    <textarea name="proDescription" class="summernote form-control @error('proDescription') is-invalid @enderror">{{ old('proDescription') }}</textarea>
                                                    @error('proDescription')
                                                        <span class="invalid-feedback">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- ====== STATUS ====== -->
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label">Publication Status <span class="text-danger">*</span></label>
                                                    <div class="status-radio-group">
                                                        <div class="status-radio">
                                                            <input type="radio" id="active" name="status" value="1" checked>
                                                            <label for="active"><span class="status-dot active-dot"></span> Active</label>
                                                        </div>
                                                        <div class="status-radio">
                                                            <input type="radio" id="inactive" name="status" value="0">
                                                            <label for="inactive"><span class="status-dot inactive-dot"></span> Inactive</label>
                                                        </div>
                                                    </div>
                                                    @error('status')
                                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- ====== SUBMIT ====== -->
                                            <div class="col-sm-12">
                                                <div class="form-group btn-group-container">
                                                    <button type="submit" class="btn btn-submit">
                                                        <i class="fa fa-save"></i> Submit
                                                    </button>
                                                    <button type="reset" class="btn btn-clear">
                                                        <i class="fa fa-undo"></i> Clear
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--card-body-->
                </div>
                <!--card-->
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
    /* প্রোডাক্ট অ্যাড পেইজ - সম্পূর্ণ ডিজাইন */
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

    /* ===== কার্ড ===== */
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
    }

    /* ===== ফর্ম ===== */
    .form-container {
        background: #ffffff;
        padding: 30px 35px;
        border-radius: 12px;
        border: 1px solid #e9edf4;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        font-size: 14px;
        color: #1e293b;
        margin-bottom: 6px;
        display: block;
    }

    .text-danger {
        color: #ef4444 !important;
    }

    .form-control {
        border-radius: 10px !important;
        border: 1.5px solid #e2e8f0 !important;
        padding: 10px 16px !important;
        font-size: 14px !important;
        transition: all 0.3s ease !important;
        background: #fafbfc !important;
        color: #1e293b !important;
        width: 100% !important;
    }

    .form-control:focus {
        border-color: #6366f1 !important;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
        background: #ffffff !important;
    }

    .form-control.is-invalid {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
    }

    .invalid-feedback {
        font-size: 12px !important;
        color: #ef4444 !important;
        margin-top: 4px !important;
        display: block !important;
    }

    /* ===== সিলেক্ট2 কাস্টম ===== */
    .select2-container--default .select2-selection--single {
        border-radius: 10px !important;
        border: 1.5px solid #e2e8f0 !important;
        padding: 6px 12px !important;
        min-height: 46px !important;
        background: #fafbfc !important;
        transition: all 0.3s ease !important;
        height: auto !important;
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #6366f1 !important;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
        background: #ffffff !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b !important;
        line-height: 28px !important;
        padding-left: 0 !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
    }

    .select2-dropdown {
        border-radius: 10px !important;
        border: 1.5px solid #e2e8f0 !important;
        overflow: hidden !important;
    }

    .select2-search--dropdown .select2-search__field {
        border-radius: 6px !important;
        border: 1.5px solid #e2e8f0 !important;
        padding: 6px 12px !important;
        font-size: 0.85rem !important;
    }

    .select2-results__option {
        padding: 8px 12px !important;
        font-size: 0.85rem !important;
    }

    .select2-results__option--highlighted {
        background: #eef2ff !important;
        color: #4f46e5 !important;
    }

    /* ===== সেকশন টাইটেল ===== */
    .product-section-title {
        font-size: 1rem !important;
        font-weight: 700 !important;
        color: #0f172a !important;
        margin: 1.5rem 0 1rem 0 !important;
        padding-bottom: 0.5rem !important;
        border-bottom: 2px solid #f1f5f9 !important;
        position: relative !important;
        display: inline-block !important;
    }

    .product-section-title::after {
        content: '' !important;
        position: absolute !important;
        bottom: -2px !important;
        left: 0 !important;
        width: 40px !important;
        height: 2px !important;
        background: linear-gradient(90deg, #2563eb, #7c3aed) !important;
        border-radius: 2px !important;
    }

    /* ===== চেকবক্স ===== */
    .custom-checkbox {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .custom-checkbox input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #6366f1;
        cursor: pointer;
        border-radius: 4px;
    }

    .custom-checkbox label {
        font-size: 14px;
        color: #475569;
        cursor: pointer;
        margin: 0;
    }

    /* ===== ইমেজ আপলোড ===== */
    .input-group {
        display: flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        margin-bottom: 0.6rem !important;
        width: 100% !important;
    }

    .input-group .form-control {
        flex: 1 !important;
    }

    .input-group-btn .btn {
        border-radius: 10px !important;
        padding: 0.5rem 1rem !important;
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        border: none !important;
        transition: all 0.2s ease !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.3rem !important;
    }

    .btn-success {
        background: #059669 !important;
        color: #ffffff !important;
    }

    .btn-success:hover {
        background: #047857 !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3) !important;
    }

    .btn-danger {
        background: #ef4444 !important;
        color: #ffffff !important;
    }

    .btn-danger:hover {
        background: #dc2626 !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3) !important;
    }

    .clone.hide {
        display: none !important;
    }

    /* ===== স্ট্যাটাস রেডিও ===== */
    .status-radio-group {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .status-radio {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .status-radio input[type="radio"] {
        width: 16px;
        height: 16px;
        accent-color: #6366f1;
        cursor: pointer;
    }

    .status-radio label {
        font-size: 14px;
        color: #475569;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0;
    }

    .status-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .status-dot.active-dot {
        background: #22c55e;
    }

    .status-dot.inactive-dot {
        background: #ef4444;
    }

    /* ===== সামারনোট ===== */
    .note-editor.note-frame {
        border-radius: 10px !important;
        border: 1.5px solid #e2e8f0 !important;
        overflow: hidden !important;
    }

    .note-editor.note-frame .note-toolbar {
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 8px 12px !important;
    }

    .note-editor.note-frame .note-editing-area .note-editable {
        background: #ffffff !important;
        min-height: 120px !important;
        cursor: text !important;
    }

    .note-editor.note-frame .note-editing-area .note-editable:focus {
        outline: none !important;
    }

    /* ===== বাটন ===== */
    .btn-group-container {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .btn-submit {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%) !important;
        color: #ffffff !important;
        padding: 12px 32px !important;
        border-radius: 10px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        border: none !important;
        transition: all 0.3s ease !important;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3) !important;
    }

    .btn-submit:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 25px rgba(99, 102, 241, 0.4) !important;
        color: #ffffff !important;
        background: linear-gradient(135deg, #7c3aed 0%, #6366f1 100%) !important;
    }

    .btn-clear {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        background: #f1f4f9 !important;
        color: #475569 !important;
        padding: 12px 32px !important;
        border-radius: 10px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        border: 1.5px solid #e2e8f0 !important;
        transition: all 0.3s ease !important;
    }

    .btn-clear:hover {
        background: #e2e8f0 !important;
        color: #1e293b !important;
        transform: translateY(-2px) !important;
    }

    /* ===== রেসপন্সিভ ===== */
    @media (max-width: 992px) {
        .tab-nav-container { gap: 6px; padding: 6px 2px 2px 2px; }
        .tab-nav-item { font-size: 12px; padding: 6px 14px; }
        .form-container { padding: 25px; }
    }

    @media (max-width: 768px) {
        .form-container { padding: 20px; }
        .tab-nav-item { font-size: 11px; padding: 5px 10px; }
        .tab-nav-item i { font-size: 12px; }
        .btn-submit, .btn-clear { padding: 10px 24px !important; font-size: 13px !important; }
        .select2-container--default .select2-selection--single { min-height: 38px !important; padding: 4px 8px !important; }
        .input-group { flex-wrap: wrap !important; }
        .input-group .form-control { min-width: 100% !important; }
        .status-radio-group { flex-direction: column !important; gap: 8px !important; }
        .btn-group-container { flex-direction: column; }
        .btn-submit, .btn-clear { width: 100% !important; justify-content: center !important; }
    }

    @media (max-width: 576px) {
        .form-container { padding: 15px; }
        .tab-nav-container { padding: 4px 2px; gap: 4px; }
        .tab-nav-item { font-size: 10px; padding: 4px 8px; gap: 4px; }
        .tab-nav-item i { font-size: 10px; }
        .form-label { font-size: 13px !important; }
        .form-control { font-size: 13px !important; padding: 8px 12px !important; }
        .select2-container--default .select2-selection--single { min-height: 36px !important; padding: 2px 6px !important; }
    }
</style>

@endsection