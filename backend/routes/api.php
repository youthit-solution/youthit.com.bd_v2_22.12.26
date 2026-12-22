<?php
use Illuminate\Http\Request;

Route::group(['namespace' => 'Api', 'prefix' => 'v1', 'middleware' => 'api'], function () {
    // Frontend route
    Route::get('/', 'FrontEndController@index');
    Route::get('/siteinfo', 'FrontEndController@siteinfo');
    Route::get('/visitor-counter', 'FrontEndController@visitorcounter');

    Route::get('/popup/details/{id}', 'FrontEndController@pdetails');

    Route::any('/category/{slug}', 'FrontEndController@category');
    Route::get('/brands', 'FrontEndController@brands');
    Route::get('/subcategory/{slug}', 'FrontEndController@subcategory');
    Route::get('/products/{slug}/{id}', 'FrontEndController@products');
    Route::get('/offer', 'FrontEndController@offerproduct');
    Route::get('/contact-us', 'FrontEndController@contact');
    Route::get('/about-company', 'FrontEndController@aboutcompany');
    Route::get('all-category', 'FrontEndController@allcategory');
    Route::get('menu-category', 'FrontEndController@menucategory');
    Route::get('/all-cat-only', 'FrontEndController@allcatonly');
    Route::get('category-list', 'FrontEndController@categorylist');
    Route::get('/home-featured-subcategory', 'FrontEndController@homeFeatSub');
    Route::get('/home-featured-childcategory', 'FrontEndController@homeFeatChild');
    Route::get('mobile-category', 'FrontEndController@mobilecategory');
    Route::get('/details/{slug}', 'FrontEndController@details');
    Route::get('/product-details/{slug}/{id}', 'FrontEndController@prodetails');
    Route::get('/product-reviews/{slug}', 'FrontEndController@proreview');
    Route::get('/product-comments/{slug}', 'FrontEndController@procomment');
    Route::get('/more-info/{slug}', 'FrontEndController@moreinfo');
    Route::get('/blog', 'FrontEndController@blog');
    Route::get('/latest/blog', 'FrontEndController@latestblog');
    Route::get('/blog/category', 'FrontEndController@blogcategories');
    Route::get('/blog-category/{slug}', 'FrontEndController@blogcategory');
    Route::get('/blog/details/{id}/{slug}', 'FrontEndController@blogdetails');
    Route::post('/customer/order-track', 'FrontEndController@orderTrack');
    Route::get('/districts', 'FrontEndController@districts');
    Route::get('/areas/{district_id}', 'FrontEndController@areas');
    Route::get('/shippingfee/{area_id}', 'FrontEndController@shippingfee');
    Route::get('/more/{slug}', 'FrontEndController@morepage');
    Route::get('/live-search', 'FrontEndController@livesearch');
    Route::get('/search/{keyword}', 'FrontEndController@search');
    Route::get('/logo', 'FrontEndController@logo');
    Route::get('/coupon', 'FrontEndController@coupon');
    Route::get('/allshops', 'FrontEndController@allshops');
    Route::get('/shopspro/{slug}', 'FrontEndController@shopspro');
    Route::get('/product-reviews/{id}', 'FrontEndController@proreview');
    Route::get('/product-comments/{id}', 'FrontEndController@procomment');
    Route::get('/product-colors/{id}', 'FrontEndController@procolor');
    Route::get('/product-sizes/{id}', 'FrontEndController@prosize');
    Route::get('/banner-right-ads', 'FrontEndController@bannerRight');
    Route::get('/top-sell-ads', 'FrontEndController@topSellAds');
    Route::get('/pc-builder/', 'FrontEndController@pcbuilder');
    Route::get('/pcbuilder/{id}', 'FrontEndController@pcbuilderitem');
    Route::get('/cctv-builder/', 'FrontEndController@cctvbuilder');
    Route::get('/cctvbuilder/{id}', 'FrontEndController@cctvbuilderitem');

    // contact us page
    Route::post('/contact-data/save', 'FrontEndController@contactDataSave');

    // cart manage
    Route::post('add-to-cart', 'ShoppingCartController@detailscart');
    Route::post('/cart', 'ShoppingCartController@cartstore');
    Route::get('/cart', 'ShoppingCartController@cartshow');
    Route::post('/cart/increment/{product_id}', 'ShoppingCartController@cartincrement');
    Route::post('/cart/decrement/{product_id}', 'ShoppingCartController@cartdecrement');
    Route::post('/cart/delete/{product_id}', 'ShoppingCartController@cartdestroy');

    Route::post('/wishlist', 'ShoppingCartController@wishstore');
    Route::get('/wishlist', 'ShoppingCartController@wishshow');
    Route::delete('/wishlist/delete/{productId}', 'ShoppingCartController@wishdestroy');

    Route::post('/compare', 'ShoppingCartController@comparestore');
    Route::get('/compare', 'ShoppingCartController@compareshow');
    Route::delete('/compare/delete/{productId}', 'ShoppingCartController@comparedestroy');

    // pcbuilder manage
    Route::post('/add-to-pcbuilder', 'PcbuilderController@cartstore');
    Route::get('/pcbuilder/cart', 'PcbuilderController@cartshow');
    Route::post('/pcbuilder/delete/{product_id}', 'PcbuilderController@cartdestroy');
    Route::post('/pcbuilder/add-to-cart/', 'PcbuilderController@addtocart');

    // cctvbuilder manage
    Route::post('/add-to-cctvbuilder', 'CctvbuilderController@cartstore');
    Route::get('/cctvbuilder/cart', 'CctvbuilderController@cartshow');
    Route::post('/cctvbuilder/increment/{item_id}', 'CctvbuilderController@cctvbuilderincrement');
    Route::post('/cctvbuilder/decrement/{item_id}', 'CctvbuilderController@cctvbuilderdecrement');
    Route::post('/cctvbuilder/delete/{product_id}', 'CctvbuilderController@cartdestroy');
    Route::post('/cctvbuilder/add-to-cart/', 'CctvbuilderController@addtocart');

    // Customer route
    Route::post('/customer/login', 'CustomerController@login');
    Route::post('/customer/register', 'CustomerController@register');
    Route::post('/customer/verified', 'CustomerController@verify');
    Route::put('/customer/resend/verify', 'CustomerController@resendverify');
    Route::post('/customer/forget-password', 'CustomerController@forgetpassword');
    Route::post('/customer/forget-password/reset', 'CustomerController@fpassreset');
    Route::post('track/order', 'CustomerController@trackOrder');
    Route::get('track/order/result/{trackId}', 'CustomerController@trackResult');
    Route::get('/customer/order/note/{id}', 'CustomerController@ordernote');
    Route::post('customer/coupon-apply', 'CustomerController@couponapply');
});
// customer panel api routes
Route::group(['namespace' => 'Api', 'prefix' => 'v1', 'middleware' => 'auth:customer'], function () {
    Route::get('/customer/account', 'CustomerController@account');
    Route::get('/customer/profile/edit', 'CustomerController@editprofile');
    Route::post('/customer/profile/update', 'CustomerController@profileUpdate');
    Route::post('/customer/order/save', 'CustomerController@orderSave');
    Route::get('/customer/order', 'CustomerController@myorder');
    Route::get('/customer/order/invoice/{order_id}', 'CustomerController@orderInvoice');
    Route::post('/customer/product/review', 'CustomerController@customerReview');
    Route::post('/customer/product/comment', 'CustomerController@customerComment');
    Route::post('/customer/logout', 'CustomerController@logout');
    Route::post('/customer/password/change', 'CustomerController@passwordchange');
    Route::get('/customer/transaction', 'CustomerController@transaction');
    Route::post('/pcbuilder/save-pc/', 'CustomerController@savepc');
    Route::get('/customer/save-pcinfo', 'CustomerController@savepcinfo');
    Route::get('/customer/pc-builder', 'CustomerController@pcbuilder');
    Route::post('/customer/save-pc-cart', 'CustomerController@savepctocart');
    Route::post('/customer/save-pc-remove', 'CustomerController@savepctoremove');
    Route::post('/cctvbuilder/save-cctv', 'CustomerController@savecctv');
    Route::get('/customer/save-cctvinfo', 'CustomerController@savecctvinfo');
    Route::get('/customer/cctv-builder', 'CustomerController@cctvbuilder');
    Route::post('/customer/save-cctv-cart', 'CustomerController@savecctvtocart');
    Route::post('/customer/save-cctv-remove', 'CustomerController@savecctvtoremove');
});
