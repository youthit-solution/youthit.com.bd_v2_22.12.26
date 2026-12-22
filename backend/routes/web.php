<?php

Auth::routes();
Route::get('/cc', function () {
    $exitCode = Artisan::call('config:clear');
    $exitCode = Artisan::call('cache:clear');
    $exitCode = Artisan::call('route:clear');
    $exitCode = Artisan::call('view:clear');
    return '<h1>Clear Config cleared</h1>';
});


Route::group(['namespace' => 'frontEnd'], function () {
    Route::get('/{any?}', 'frontEndController@index')->where('any', '^(?!superadmin|admin|editor|author|ajax-product-subcategory|ajax-product-childsubcategory|ajax-product-brand|password|bkash).*$');
});
Route::group(['namespace' => 'frontEnd'], function () {
    Route::get('/', 'frontEndController@index');
});

// Bkash User
Route::get('bkash/checkout-url/pay','CheckoutURLController@pay')->name('url-pay');
Route::any('bkash/checkout-url/create','CheckoutURLController@create')->name('url-create');
Route::get('bkash/checkout-url/callback','CheckoutURLController@callback')->name('url-callback');

// ajax route
Route::get('/ajax-product-subcategory', 'editor\ProductController@getSubcategory');
Route::get('/ajax-product-childsubcategory', 'editor\ProductController@getChildcategory');
Route::get('/ajax-product-brand', 'editor\ProductController@getBrand');

// ========= Admin Panel Route ========
Route::get('/proimage/remove', 'editor\ProductController@destroyoldimage');
Route::group(['as' => 'superadmin.', 'prefix' => 'superadmin', 'namespace' => 'superadmin', 'middleware' => ['auth', 'superadmin']], function () {
    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
    // panel user route==
    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
    Route::get('/user/add', 'userController@add_user');
    Route::post('/user/save', 'userController@save_user');
    Route::get('/user/edit/{id}', 'userController@edit_user');
    Route::post('/user/update', 'userController@update_user');
    Route::get('/user/manage', 'userController@manage_user');
    Route::post('/user/inactive', 'userController@inactive_user');
    Route::post('/user/active', 'userController@active_user');
    Route::post('/user/delete', 'userController@destroy_user');

    // Seller route
    Route::get('/seller/add', 'SellerController@index');
    Route::post('/seller/save', 'SellerController@store');
    Route::get('/seller/manage', 'SellerController@manage');
    Route::get('/seller/edit/{id}', 'SellerController@edit');
    Route::post('/seller/update', 'SellerController@update');
    Route::post('/seller/inactive', 'SellerController@inactive');
    Route::post('/seller/active', 'SellerController@active');
    Route::post('/seller/delete', 'SellerController@destroy');

    
    // seller option
    Route::get('seller/view/{slug}/{shopcode}/','SellerController@sellerview');
    Route::post('seller/bulk-option','SellerController@bulkseller');
    Route::get('seller/product/view/{id}','SellerController@sellerproduct');
    Route::post('seller/product/bulk-option','SellerController@productbulkoption');

    Route::post('/seller/informaion/update','SellerController@sellerinfoupdate');
    Route::get('seller/account/{shopcode}','SellerController@selleraccount'); 
    Route::post('seller/payment/bulk-option','SellerController@bulkpayment');
});

Route::group(['as' => 'admin.', 'prefix' => 'admin', 'namespace' => 'admin', 'middleware' => ['auth', 'admin']], function () {
    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
    Route::get('reports/summary', 'DashboardController@reportsummaery');

    // District route
    Route::get('/district/add', 'DistrictController@index');
    Route::post('/district/save', 'DistrictController@store');
    Route::get('/district/manage', 'DistrictController@manage');
    Route::get('/district/edit/{id}', 'DistrictController@edit');
    Route::post('/district/update', 'DistrictController@update');
    Route::post('/district/inactive', 'DistrictController@inactive');
    Route::post('/district/active', 'DistrictController@active');
    Route::post('/district/delete', 'DistrictController@destroy');
    Route::post('/district/delete', 'DistrictController@destroy');

    // Area route
    Route::get('/area/add', 'AreaController@index');
    Route::post('/area/save', 'AreaController@store');
    Route::get('/area/manage', 'AreaController@manage');
    Route::get('/area/edit/{id}', 'AreaController@edit');
    Route::post('/area/update', 'AreaController@update');
    Route::post('/area/inactive', 'AreaController@inactive');
    Route::post('/area/active', 'AreaController@active');
    Route::post('/area/delete', 'AreaController@destroy');

    // couponcode route
    Route::get('couponcode/add', 'CouponcodeController@index');
    Route::post('couponcode/save', 'CouponcodeController@store');
    Route::get('couponcode/manage', 'CouponcodeController@manage');
    Route::get('/couponcode/edit/{id}', 'CouponcodeController@edit');
    Route::post('/couponcode/update', 'CouponcodeController@update');
    Route::post('/couponcode/inactive/', 'CouponcodeController@inactive');
    Route::post('/couponcode/active', 'CouponcodeController@active');
    Route::post('/couponcode/delete', 'CouponcodeController@destroy');

    // expence-category route
    Route::get('/expence-category/add', 'ExpencecategoryController@add');
    Route::post('/expence-category/save', 'ExpencecategoryController@store');
    Route::get('/expence-category/manage', 'ExpencecategoryController@manage');
    Route::get('/expence-category/edit/{id}', 'ExpencecategoryController@edit');
    Route::post('/expence-category/update', 'ExpencecategoryController@update');
    Route::post('/expence-category/inactive', 'ExpencecategoryController@inactive');
    Route::post('/expence-category/active', 'ExpencecategoryController@active');
    Route::post('/expence-category/delete', 'ExpencecategoryController@destroy');

    // expence route
    Route::get('/expence/add', 'ExpenceController@add');
    Route::post('/expence/save', 'ExpenceController@store');
    Route::get('/expence/manage', 'ExpenceController@manage');
    Route::get('/expence/edit/{id}', 'ExpenceController@edit');
    Route::post('/expence/update', 'ExpenceController@update');
    Route::post('/expence/inactive', 'ExpenceController@inactive');
    Route::post('/expence/active', 'ExpenceController@active');
    Route::post('/expence/delete', 'ExpenceController@destroy');
    Route::get('/expence/reports', 'ExpenceController@expencereports');
    Route::post('/expence/reports/filter', 'ExpenceController@expencefilter');

    // customer manage controller
    Route::get('/customer/manage', 'CustomerManageController@manage');
    Route::get('/customer/view/{id}', 'CustomerManageController@view');
    Route::get('/customer/edit/{id}', 'CustomerManageController@edit');
    Route::post('/customer/update', 'CustomerManageController@update');
    Route::post('/customer/active', 'CustomerManageController@active');
    Route::post('/customer/inactive', 'CustomerManageController@inactive');
});

Route::group(['as' => 'editor.', 'prefix' => 'editor', 'namespace' => 'editor', 'middleware' => ['auth', 'editor']], function () {
    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');

    Route::get('customer/list', 'ReportsController@customerlist');
    Route::get('seller/list', 'ReportsController@sellerlist');
    // Logo route here
    Route::get('/logo/add', 'LogoController@add');
    Route::post('/logo/save', 'LogoController@store');
    Route::get('/logo/manage', 'LogoController@manage');
    Route::get('/logo/edit/{id}', 'LogoController@edit');
    Route::post('/logo/update', 'LogoController@update');
    Route::post('/logo/inactive', 'LogoController@inactive');
    Route::post('/logo/active', 'LogoController@active');
    Route::post('/logo/delete', 'LogoController@destroy');

    // Logo route here
    Route::get('/slider/add', 'SliderController@add');
    Route::post('/slider/save', 'SliderController@store');
    Route::get('/slider/manage', 'SliderController@manage');
    Route::get('/slider/edit/{id}', 'SliderController@edit');
    Route::post('/slider/update', 'SliderController@update');
    Route::post('/slider/inactive', 'SliderController@inactive');
    Route::post('/slider/active', 'SliderController@active');
    Route::post('/slider/delete', 'SliderController@destroy');

    // category route
    Route::get('category/add', 'CategoryController@index');
    Route::post('category/save', 'CategoryController@store');
    Route::get('category/manage', 'CategoryController@manage');
    Route::get('/category/edit/{id}', 'CategoryController@edit');
    Route::post('/category/update', 'CategoryController@update');
    Route::post('/category/inactive/', 'CategoryController@inactive');
    Route::post('/category/active', 'CategoryController@active');

    Route::get('/category/menu-sort/{id}', 'CategoryController@menusort');
    Route::post('/category/menu-sort-update/', 'CategoryController@menusortupdate');

    // childcategory route
    Route::get('subcategory/add', 'SubCategoryController@index');
    Route::post('subcategory/save', 'SubCategoryController@store');
    Route::get('subcategory/manage', 'SubCategoryController@manage');
    Route::get('subcategory/edit/{id}', 'SubCategoryController@edit');
    Route::post('subcategory/update', 'SubCategoryController@update');
    Route::post('subcategory/inactive', 'SubCategoryController@inactive');
    Route::post('/subcategory/active', 'SubCategoryController@active');

    // subcategory route
    Route::get('childcategory/add', 'ChildCategoryController@index');
    Route::post('childcategory/save', 'ChildCategoryController@store');
    Route::get('childcategory/manage', 'ChildCategoryController@manage');
    Route::get('childcategory/edit/{id}', 'ChildCategoryController@edit');
    Route::post('childcategory/update', 'ChildCategoryController@update');
    Route::post('childcategory/inactive', 'ChildCategoryController@inactive');
    Route::post('/childcategory/active', 'ChildCategoryController@active');

    // Brand route
    Route::get('brand/add', 'BrandController@index');
    Route::post('brand/save', 'BrandController@store');
    Route::get('brand/manage', 'BrandController@manage');
    Route::get('brand/edit/{id}', 'BrandController@edit');
    Route::post('brand/update', 'BrandController@update');
    Route::post('brand/inactive', 'BrandController@inactive');
    Route::post('brand/active', 'BrandController@active');

    // product route here
    Route::post('product/add-more-choice-option', 'ProductController@addchoice');
    Route::get('/product/add', 'ProductController@add');
    Route::post('/product/save', 'ProductController@store');
    Route::get('/product/manage', 'ProductController@manage');
    Route::get('/product/edit/{id}', 'ProductController@edit');
    Route::post('/product/update', 'ProductController@update');
    Route::post('/product/inactive', 'ProductController@inactive');
    Route::post('/product/active', 'ProductController@active');
    Route::post('/product/delete', 'ProductController@destroy');
    Route::get('product/image/delete/{id}', 'ProductController@productimgdel');
    
    // pcbuilder category
    Route::get('pc-builder/category/add', 'PcbuildercategoryController@index');
    Route::post('pc-builder/category/save', 'PcbuildercategoryController@store');
    Route::get('pc-builder/category/manage', 'PcbuildercategoryController@manage');
    Route::get('/pc-builder/category/edit/{id}', 'PcbuildercategoryController@edit');
    Route::post('/pc-builder/category/update', 'PcbuildercategoryController@update');
    Route::post('/pc-builder/category/inactive/', 'PcbuildercategoryController@inactive');
    Route::post('/pc-builder/category/active', 'PcbuildercategoryController@active');
    Route::get('/ajax-pc-builder-subcategory', 'PcbuildercategoryController@subcategory');

    // cctv category
    Route::get('cctv-builder/category/add', 'CctvbuildercategoryController@index');
    Route::post('cctv-builder/category/save', 'CctvbuildercategoryController@store');
    Route::get('cctv-builder/category/manage', 'CctvbuildercategoryController@manage');
    Route::get('/cctv-builder/category/edit/{id}', 'CctvbuildercategoryController@edit');
    Route::post('/cctv-builder/category/update', 'CctvbuildercategoryController@update');
    Route::post('/cctv-builder/category/inactive/', 'CctvbuildercategoryController@inactive');
    Route::post('/cctv-builder/category/active', 'CctvbuildercategoryController@active');
    Route::get('/ajax-cctv-builder-subcategory', 'CctvbuildercategoryController@subcategory');

    // order manage
    Route::get('order/manage/{slug}', 'ReportsController@ordermanage');
    Route::get('order/cancel/request', 'ReportsController@ordercancel');
    Route::get('order/details/{shippingId}/{customerId}/{orderIdPrimary}', 'ReportsController@details');
    Route::get('/product/stock', 'ReportsController@stock');
    Route::get('/product/stock-warning', 'ReportsController@stockwarning');
    Route::get('/product/stock-out', 'ReportsController@stockout');
    Route::get('/order-list/{status}', 'ReportsController@orderlist');
    Route::get('/order/status/{id}/{status}', 'ReportsController@orderstatus');
    Route::post('/order/filter', 'ReportsController@orderFilter');

    // customer payment manage route
    Route::get('/order/customer/manage', 'ReportsController@customerpaymanage');
    Route::post('/payment/status/in-review', 'ReportsController@paymentinreview');
    Route::post('/payment/status/pending', 'ReportsController@paymentpending');
    Route::post('/payment/status/approved', 'ReportsController@paymentapproved');
    Route::post('/payment/status/rejected', 'ReportsController@paymentrejected');

    // payment customer details 
    Route::get('/customer/payment/details', 'ReportsController@paymentDetails');
    Route::get('/customer/payment/summary', 'ReportsController@paymentSummary');

    // order details reports

    Route::get('/order/report/details', 'ReportsController@detailsReport');
    Route::get('/order/report/summary', 'ReportsController@summaryReport');
    // sales details reports
    Route::get('/sales/report/details', 'ReportsController@saleDetailReport');
    Route::get('/sales/report/summary', 'ReportsController@saleSummaryReport');

    // expense summary route
    Route::get('/transaction/summary/monthly', 'ReportsController@transactionMonthlySummary');

    // Social media information
    Route::get('/social-media/add', 'SocialController@index');
    Route::post('/social-media/save', 'SocialController@store');
    Route::get('/social-media/manage', 'SocialController@manage');
    Route::get('/social-media/edit/{id}', 'SocialController@edit');
    Route::post('/social-media/update', 'SocialController@update');
    Route::post('/social-media/unpublished', 'SocialController@unpublished');
    Route::post('/social-media/published', 'SocialController@published');
    Route::post('/social-media/delete', 'SocialController@destroy');

    // Footer Page
    Route::get('/pagecategory/create', 'PagecategoryController@create');
    Route::post('/pagecategory/save', 'PagecategoryController@store');
    Route::get('/pagecategory/manage', 'PagecategoryController@manage');
    Route::get('/pagecategory/edit/{id}', 'PagecategoryController@edit');
    Route::post('/pagecategory/update', 'PagecategoryController@update');
    Route::post('/pagecategory/inactive', 'PagecategoryController@inactive');
    Route::post('/pagecategory/active', 'PagecategoryController@active');

    // Page Design
    Route::get('/createpage/create', 'CreatepageController@create');
    Route::post('/createpage/save', 'CreatepageController@store');
    Route::get('/createpage/manage', 'CreatepageController@manage');
    Route::get('/createpage/edit/{id}', 'CreatepageController@edit');
    Route::post('/createpage/update', 'CreatepageController@update');
    Route::post('/createpage/inactive', 'CreatepageController@inactive');
    Route::post('/createpage/active', 'CreatepageController@active');
    Route::post('/createpage/delete', 'CreatepageController@destroy');

    Route::get('contactinfo/add', 'ContactController@index');
    Route::post('contactinfo/save', 'ContactController@store');
    Route::get('contactinfo/manage', 'ContactController@manage');
    Route::get('contactinfo/edit/{id}', 'ContactController@edit');
    Route::post('contactinfo/update', 'ContactController@update');
    Route::post('contactinfo/unpublished', 'ContactController@unpublished');
    Route::post('contactinfo/published', 'ContactController@published');
    Route::post('contactinfo/delete', 'ContactController@destroy');

    // Registerd
    Route::get('/register/manage', 'reportsController@manage');
    Route::post('/register/delete', 'reportsController@destroy');

    // Advertisement
    Route::get('/adcategory/add', 'adcategoryController@add');
    Route::post('/adcategory/save', 'adcategoryController@store');
    Route::get('/adcategory/manage', 'adcategoryController@manage');
    Route::get('/adcategory/edit/{id}', 'adcategoryController@edit');
    Route::post('/adcategory/update', 'adcategoryController@update');
    Route::post('/adcategory/inactive', 'adcategoryController@inactive');
    Route::post('/adcategory/active', 'adcategoryController@active');
    Route::post('/adcategory/delete', 'adcategoryController@destroy');

    // Advertisement
    Route::get('/advertisment/add', 'advertismentController@add');
    Route::post('/advertisment/save', 'advertismentController@store');
    Route::get('/advertisment/manage', 'advertismentController@manage');
    Route::get('/advertisment/edit/{id}', 'advertismentController@edit');
    Route::post('/advertisment/update', 'advertismentController@update');
    Route::post('/advertisment/inactive', 'advertismentController@inactive');
    Route::post('/advertisment/active', 'advertismentController@active');
    Route::post('/advertisment/delete', 'advertismentController@destroy');

    // Shipping Fee
    Route::get('shippingfee/add', 'ShippingfeeController@index');
    Route::post('shippingfee/save', 'ShippingfeeController@store');
    Route::get('shippingfee/manage', 'ShippingfeeController@manage');
    Route::get('shippingfee/edit/{id}', 'ShippingfeeController@edit');
    Route::post('shippingfee/update', 'ShippingfeeController@update');
    Route::post('shippingfee/inactive', 'ShippingfeeController@inactive');
    Route::post('shippingfee/active', 'ShippingfeeController@active');
    Route::post('shippingfee/delete', 'ShippingfeeController@destroy');

    // announcement routes
    Route::get('announcement/add', 'AnnouncementController@index');
    Route::post('announcement/save', 'AnnouncementController@store');
    Route::get('announcement/manage', 'AnnouncementController@manage');
    Route::get('announcement/edit/{id}', 'AnnouncementController@edit');
    Route::post('announcement/update', 'AnnouncementController@update');
    Route::post('announcement/inactive', 'AnnouncementController@inactive');
    Route::post('announcement/active', 'AnnouncementController@active');
    Route::post('announcement/delete', 'AnnouncementController@delete');

    /* ===== Attribute Manage ====*/
    Route::get('/attribute/add', 'AttributeController@index');
    Route::post('/attribute/save', 'AttributeController@store');
    Route::get('/attribute/manage', 'AttributeController@manage');
    Route::get('/attribute/edit/{id}', 'AttributeController@edit');
    Route::post('/attribute/update', 'AttributeController@update');
    Route::post('/attribute/inactive/', 'AttributeController@inactive');
    Route::post('/attribute/active', 'AttributeController@active');
    Route::post('/attribute/delete', 'AttributeController@destroy');
    Route::get('/attribute/{id}', 'AttributeController@value');
    Route::post('/attribute-value/save', 'AttributeController@valuesave');
    Route::get('/attribute-value/edit/{id}', 'AttributeController@valueedit');
    Route::post('/attribute-value/inactive/', 'AttributeController@attrinactive');
    Route::post('/attribute-value/active', 'AttributeController@attractive');
    Route::post('/attribute-value/update', 'AttributeController@valueupdate');
});

Route::group(['as' => 'author.', 'prefix' => 'author', 'namespace' => 'author', 'middleware' => ['auth', 'author']], function () {
    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
});

// other route
Route::group(['middleware' => ['auth']], function () {
    Route::get('password/change', 'ChangePassController@passwordchange');
    Route::post('password/updated', 'ChangePassController@updated');
});
