{{-- ==================== menusort.blade.php (Complete) ==================== --}}
@extends('backEnd.layouts.master')
@section('title','Category Sort')
@section('main_content')
<section class="content">
  <div class="container-fluid">
    <div class="card">
      <!-- ===== TAB NAVIGATION (Inside Card) ===== -->
      <div class="card-body" style="padding-bottom: 0;">
        <div class="tab-nav-container">
            <a href="{{url('/editor/category/manage')}}" class="tab-nav-item">
                <i class="fa fa-list"></i> Category
            </a>
            <a href="{{url('/editor/subcategory/manage')}}" class="tab-nav-item">
                <i class="fa fa-sitemap"></i> Subcategory
            </a>
            <a href="{{url('/editor/childcategory/manage')}}" class="tab-nav-item">
                <i class="fa fa-child"></i> Child Category
            </a>
            <a href="{{url('/editor/category/add')}}" class="tab-nav-item">
                <i class="fa fa-plus"></i> Add Category
            </a>
            <a href="{{url('/editor/category/menu-sort/'.$change_level->id)}}" class="tab-nav-item active">
                <i class="fa fa-sort-amount-asc"></i> Menu Sort
            </a>
            <a href="{{url('/editor/category/manage')}}" class="tab-nav-item manage-tab">
                <i class="fa fa-cogs"></i> Manage Category
            </a>
        </div>
      </div>

      <div id="form_body" class="card-body" style="padding-top: 16px;">
        <div class="row justify-content-center">
          <div class="col-lg-8 col-md-10 col-sm-12">
            <div class="form-container">
              <form action="{{url('/editor/category/menu-sort-update')}}" method="POST" enctype="multipart/form-data" name="editForm">
                @csrf
                <div class="row">
                  <input type="hidden" value="{{$change_level->id}}" name="hidden_id">

                  <div class="col-sm-12">
                    <div class="form-group">
                      <label class="form-label">Category Name <span class="text-danger">*</span></label>
                      <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $change_level->name) }}" placeholder="Enter category name" readonly style="background: #f1f4f9 !important; cursor: not-allowed; opacity: 0.8;">
                      @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>

                  <div class="col-sm-12">
                    <div class="form-group">
                      <label class="form-label">Sort Level <span class="text-danger">*</span></label>
                      <div class="input-with-icon">
                        <i class="fa fa-sort-numeric-asc input-icon"></i>
                        <input type="number" name="level" class="form-control @error('level') is-invalid @enderror" value="{{ old('level', $change_level->level) }}" placeholder="Enter sort level (e.g., 1, 2, 3...)" min="1">
                      </div>
                      <small class="form-text text-muted">
                        <i class="fa fa-info-circle"></i> Lower number = higher position in menu
                      </small>
                      @error('level')
                        <span class="invalid-feedback">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>

                  <div class="col-sm-12">
                    <div class="form-group">
                      <label class="form-label">Publication Status</label>
                      <div class="status-radio-group">
                        <div class="status-radio">
                          <input type="radio" id="active" name="status" value="1">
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

                  <div class="col-sm-12">
                    <div class="form-group btn-group-container">
                      <button type="submit" class="btn btn-submit">
                        <i class="fa fa-save"></i> Update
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
  <!--container-fluid-->
  <script type="text/javascript">
    document.forms['editForm'].elements['status'].value="{{$change_level->status}}"
  </script>
</section>
<!-- /.content -->

<style>
/* ============================================ */
/* মেনু সর্ট পেইজ - সম্পূর্ণ ডিজাইন */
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

/* Manage Tab - ডান পাশে */
.tab-nav-item.manage-tab {
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    color: #ffffff;
    border-color: #6366f1;
    border-radius: 10px 10px 0 0;
    margin-left: auto;
}

.tab-nav-item.manage-tab i {
    color: #ffffff;
}

.tab-nav-item.manage-tab:hover {
    background: linear-gradient(135deg, #7c3aed 0%, #6366f1 100%);
    color: #ffffff;
    transform: translateY(-1px);
}

.tab-nav-item.manage-tab::after {
    display: none;
}

/* ===== Card ===== */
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

/* ===== Form Container ===== */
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

/* ===== Form Control ===== */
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

.form-control[readonly] {
    background: #f1f4f9 !important;
    cursor: not-allowed;
    opacity: 0.8;
}

.invalid-feedback {
    font-size: 12px !important;
    color: #ef4444 !important;
    margin-top: 4px !important;
    display: block !important;
}

/* ===== Input with Icon ===== */
.input-with-icon {
    position: relative;
}

.input-with-icon .input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 14px;
}

.input-with-icon .form-control {
    padding-left: 40px !important;
}

/* ===== Form Text ===== */
.form-text {
    font-size: 12px;
    color: #94a3b8;
    margin-top: 6px;
    display: block;
}

.form-text i {
    color: #6366f1;
    margin-right: 4px;
}

/* ===== Status Radio Group ===== */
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

/* ===== Button Group ===== */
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

/* ============================================ */
/* ===== রেসপন্সিভ ===== */
/* ============================================ */

@media (max-width: 992px) {
    .tab-nav-container {
        gap: 6px;
        padding: 6px 2px 2px 2px;
    }
    .tab-nav-item {
        font-size: 12px;
        padding: 6px 14px;
    }
    .tab-nav-item.manage-tab {
        margin-left: 0;
    }
    .form-container {
        padding: 25px;
    }
}

@media (max-width: 768px) {
    .form-container {
        padding: 20px;
    }
    .tab-nav-item {
        font-size: 11px;
        padding: 5px 10px;
    }
    .tab-nav-item i {
        font-size: 12px;
    }
    .btn-submit, .btn-clear {
        padding: 10px 24px !important;
        font-size: 13px !important;
    }
}

@media (max-width: 576px) {
    .form-container {
        padding: 15px;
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
    .tab-nav-item.manage-tab {
        margin-left: 0;
        width: 100%;
        justify-content: center;
        border-radius: 8px;
    }
    .btn-submit, .btn-clear {
        padding: 8px 18px !important;
        font-size: 12px !important;
        width: 100% !important;
        justify-content: center !important;
    }
    .btn-group-container {
        flex-direction: column;
    }
    .status-radio-group {
        flex-direction: column;
        gap: 8px;
    }
    .form-label {
        font-size: 13px !important;
    }
    .form-control {
        font-size: 13px !important;
        padding: 8px 12px !important;
    }
    .input-with-icon .input-icon {
        left: 10px;
        font-size: 12px;
    }
    .input-with-icon .form-control {
        padding-left: 32px !important;
    }
}
</style>
@endsection