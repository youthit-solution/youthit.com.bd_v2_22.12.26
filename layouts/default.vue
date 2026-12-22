<template>
    <div @click="searchHide()">
        <header>
            <div class="mobile-header-top" id="headerTop">
                <div class="container">
                    <div class="row">
                        <div class="col-2"></div>
                        <div class="col-8">
                            <div class="mlogo" v-for="value in logo" :key="value.id">
                                <nuxt-link to="/">
                                    <img :src="$config.baseURL +value.image" alt="" />
                                    {{logo.value}}
                                </nuxt-link>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="msearch">
                                <button @click="searchShow = !searchShow">
                                    <i v-show="searchShow" class="fa fa-times"></i>
                                    <i v-hide="searchShow" class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mobile-rmenu">
                            <div class="mobile_menu">
                                <a href="#menu"><span></span></a>
                                <div id="page">
                                    <nav id="menu">
                                        <div class="cl-btn">
                                            <a href="#menu">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        </div>
                                        <ul>
                                            <li>
                                                <nuxt-link to="/">Home </nuxt-link>
                                            </li>

                                            <li v-for="category in categories" :key="category.id">
                                                <nuxt-link :to="'/category/'+category.slug">
                                                    {{category.name}}
                                                </nuxt-link>
                                                <ul>
                                                    <li v-for="hsubcategory in category.menusubcategories" :key="hsubcategory.id">
                                                        <nuxt-link :to="'/subcategory/'+hsubcategory.slug">{{hsubcategory.subcategoryName}}</nuxt-link>
                                                        <ul>
                                                            <li v-for="childcategory in hsubcategory.menuchildcategories" :key="childcategory.id">
                                                                <nuxt-link :to="'/childcategory/'+childcategory.slug">{{childcategory.childcategoryName}}</nuxt-link>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li>
                                                <nuxt-link to="/cctv-builder">CCTV Builder </nuxt-link>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="mobile-search main-search" v-show="searchShow">
                                <form @submit.prevent="searchdata()">
                                    <input type="text" name="keyword" v-on:keyup="search()" v-model="searchForm.keyword" class="search_data" placeholder="Search here..." />
                                    <button type="submit"><i class="fa fa-search"></i></button>
                                </form>
                            </div>

                            <div class="search-result">
                                <nav>
                                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                        <button class="nav-link active" id="nav-product" data-toggle="tab" data-target="#nav-product" type="button" role="tab">Products</button>
                                        <button class="nav-link" id="nav-categories" data-toggle="tab" data-target="#nav-categories" type="button" role="tab">Categories</button>
                                    </div>
                                </nav>
                                <div class="tab-content" id="nav-tabContent">
                                    <div class="tab-pane fade show active" id="nav-product" role="tabpanel">
                                        <div class="search-result-inner">
                                            <div class="result-item" v-for="(product,index) in sproducts">
                                                <nuxt-link :to="'/details/'+product.slug">
                                                    <div class="image" v-if="product.image">
                                                        <img :src="$config.baseURL+product.image.image" alt="" />
                                                    </div>
                                                    <div class="image" v-else>
                                                        <img src="/assets/images/no-image.jpg" alt="" />
                                                    </div>
                                                    <div class="sproduct">
                                                        <p class="name">{{product.proName}}</p>
                                                        <p class="price">৳ {{product.proNewprice}}</p>
                                                    </div>
                                                </nuxt-link>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav-categories" role="tabpanel">
                                        <div class="search-result-inner">
                                            <div class="result-item cat" v-for="(category,index) in scategories">
                                                <nuxt-link :to="'/category/'+category.slug">
                                                    <div class="image">
                                                        <img :src="$config.baseURL+category.image" alt="" />
                                                    </div>
                                                    <div class="sproduct">
                                                        <p class="name">{{category.name}}</p>
                                                    </div>
                                                </nuxt-link>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile header top End -->

            <!-- mobile header end -->
            <section class="mlogo-cart">
                <div class="mobile-menu-container">
                    <div class="mobile-menu-grid">
                        <div class="mobile-menu-item">
                            <div class="m-menu">
                                <nuxt-link to="/">
                                    <p><i class="fa fa-home"></i></p>
                                    <p class="mobile-item-title">Home</p>
                                </nuxt-link>
                            </div>
                        </div>

                        <div class="mobile-menu-item">
                            <div class="m-menu">
                                <nuxt-link to="/checkout/">
                                    <p><i class="fa fa-shopping-basket"></i></p>
                                    <p class="mobile-item-title">Cart</p>
                                    <span>{{cartItemCount}}</span>
                                </nuxt-link>
                            </div>
                        </div>

                        <div class="mobile-menu-item cart-menu-item">
                            <nuxt-link to="/pc-builder">
                                <p class="mobile-cart-icon">
                                    <i class="">
                                        <img src="~/assets/images/pcbuildr-01.png" alt="" />
                                    </i>
                                </p>
                                <p class="mobile-item-title">Pc Builder</p>
                            </nuxt-link>
                        </div>
                        <div class="mobile-menu-item">
                            <div class="m-menu">
                                <nuxt-link to="/wishlist/">
                                    <p><i class="fa fa-heart"></i></p>
                                    <p class="mobile-item-title">Wishlist</p>
                                    <span>{{wishlistCount}}</span>
                                </nuxt-link>
                            </div>
                        </div>

                        <div class="mobile-menu-item">
                            <div class="m-menu">
                                <div v-if="isLoggedIn">
                                    <nuxt-link to="/customer/account">
                                        <p><i class="far fa-user"></i></p>
                                        <p class="mobile-item-title">Account</p>
                                    </nuxt-link>
                                </div>
                                <div v-else>
                                    <nuxt-link to="/customer/login/">
                                        <p><i class="far fa-user"></i></p>
                                        <p class="mobile-item-title">Account</p>
                                    </nuxt-link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="topbar">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="topwidget-num">
                                <a href="tel:+88 01401 400 800">
                                    <i class="fa fa-phone-alt call"></i>
                                    +88 01401 400 800
                                </a>
                                <a href="mailto:info@youthit.com.bd">
                                    <i class="fa fa-envelope"></i>
                                    info@youthit.com.bd
                                </a>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="topwidget-midd">
                                <nuxt-link to="/">
                                    <p>YOUTH <span>IT</span></p>
                                </nuxt-link>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="topwidget-right">
                                <ul>
                                    <li v-for="(value,index) in socialicons" class="social_icon">
                                        <a :href="value.link" :class="value.name" target="_blank">
                                            <i :class="value.icon"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Topbar End -->

            <header class="header-section" id="myHeader">
                <div class="main-header">
                    <div class="container">
                        <div class="head-flex">
                            <div class="head-item logo">
                                <nuxt-link to="/" v-for="value in logo" :key="value.id">
                                    <img :src="$config.baseURL +value.image" alt="" />
                                </nuxt-link>
                            </div>
                            <!--col end-->
                            <div class="head-item search">
                                <form @submit.prevent="searchdata()">
                                    <input type="text" name="keyword" v-on:keyup="search()" v-model="searchForm.keyword" class="search_data" placeholder="Search here..." />
                                    <button type="submit"><i class="fa fa-search"></i></button>
                                </form>
                                <div class="search-result">
                                    <nav>
                                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                            <button class="nav-link active" id="nav-product-lg" data-toggle="tab" data-target="#nav-product-lg" type="button" role="tab">Products</button>
                                            <button class="nav-link" id="nav-categories-lg" data-toggle="tab" data-target="#nav-categories-lg" type="button" role="tab">Categories</button>
                                        </div>
                                    </nav>
                                    <div class="tab-content" id="nav-tabContent">
                                        <div class="tab-pane fade show active" id="nav-product-lg" role="tabpanel">
                                            <div class="search-result-inner">
                                                <div class="result-item" v-for="(product,index) in sproducts">
                                                    <nuxt-link :to="'/details/'+product.slug">
                                                        <div class="image" v-if="product.image">
                                                            <img :src="$config.baseURL+product.image.image" alt="" />
                                                        </div>
                                                        <div class="image" v-else>
                                                            <img src="assets/images/no-image.jpg" alt="" />
                                                        </div>
                                                        <div class="sproduct">
                                                            <p class="name">{{product.proName}}</p>
                                                            <p class="price">৳ {{product.proNewprice}}</p>
                                                        </div>
                                                    </nuxt-link>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="nav-categories-lg" role="tabpanel">
                                            <div class="search-result-inner">
                                                <div class="result-item cat" v-for="(category,index) in scategories">
                                                    <nuxt-link :to="'/category/'+category.slug">
                                                        <div class="image">
                                                            <img :src="$config.baseURL+category.image" alt="" />
                                                        </div>
                                                        <div class="sproduct">
                                                            <p class="name">{{category.name}}</p>
                                                        </div>
                                                    </nuxt-link>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="comp_area">
                                <div class="compare_inner">
                                    <div class="comp_btn">
                                        <ul>
                                            <li class="logdropdown">
                                                <nuxt-link to="/customer/account/">
                                                    <i class="fa fa-user-alt"></i>
                                                </nuxt-link>

                                                <ul class="logsubmenu" v-if="isLoggedIn">
                                                    <li>
                                                        <nuxt-link to="/customer/account/">My Account</nuxt-link>
                                                    </li>
                                                </ul>

                                                <ul class="logsubmenu" v-else>
                                                    <li>
                                                        <nuxt-link to="/customer/login/">Login</nuxt-link>
                                                    </li>
                                                    <li>
                                                        <nuxt-link to="/customer/register/">Register</nuxt-link>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="pcbuild_btn">
                                    <nuxt-link to="/pc-builder" class="">
                                        <p>
                                            <span>PC Builder</span>
                                            <small>Make Your Computer</small>
                                        </p>
                                        <img src="~/assets/images/pcbuildr-01.png" alt="" />
                                    </nuxt-link>
                                </div>
                                <div class="pcbuild_btn">
                                    <nuxt-link to="/cctv-builder" class="">
                                        <p>
                                            <span>CCTV Builder</span>
                                            <small>Make Your CCTV</small>
                                        </p>
                                        <img src="~/assets/images/cctvlogo.jpeg" alt="" class="cctvImg" />
                                    </nuxt-link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- main header end -->
                <fixed-header :threshold="140">
                    <nav class="main-nav" id="mainNav">
                        <div class="container">
                            <ul class="nav-ul-main" v-if="categories.length > 0">
                                <li class="cat-li-item">
                                    <nuxt-link to="/" class="cat-link">
                                        <i class="fa fa-home"></i>
                                    </nuxt-link>
                                </li>
                                <li class="cat-li-item" v-for="(category,index) in categories" :key="category.id" v-bind:class="{ 'right-child': index > 6 }">
                                    <nuxt-link :to="'/category/'+category.slug" class="cat-link">
                                        {{category.name}}
                                    </nuxt-link>
                                    <ul class="dropdown sub-menu-drop" v-if="category.menusubcategories.length > 0">
                                        <li class="sub-li-item" v-for="hsubcategory in category.menusubcategories" :key="hsubcategory.id">
                                            <nuxt-link :to="'/subcategory/'+hsubcategory.slug" class="sub-link">
                                                {{hsubcategory.subcategoryName}}
                                                <i v-if="hsubcategory.menuchildcategories.length > 0" class="fa fa-caret-right"></i>
                                            </nuxt-link>
                                            <ul class="dropdown child-menu-drop" v-if="hsubcategory.menuchildcategories.length > 0">
                                                <li class="child-li-item" v-for="childcategory in hsubcategory.menuchildcategories" :key="childcategory.id">
                                                    <nuxt-link :to="'/childcategory/'+childcategory.slug +'/' + childcategory.id" class="child-link">
                                                        {{childcategory.childcategoryName}}
                                                    </nuxt-link>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li class="cat-li-item">
                                    <nuxt-link to="/contact" class="cat-link"> Contact Us</nuxt-link>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </fixed-header>
            </header>
            <!--main header area end-->
        </header>

        <Nuxt keep-alive />

        <footer>
            <footer class="desktop_footer">
                <div class="footer-top-area">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-12 col-12">
                                <div class="footer-widget">
                                    <div class="widget">
                                        <div v-for="(value,index) in contact" class="contact-us">
                                            <h3>Support</h3>
                                            <a target="_self" :href="'tel:' + value.phone" class="footer-big-button phone">
                                                <span class="contact-icon">
                                                    <i class="fa fa-phone-alt"></i>
                                                </span>
                                                <div>
                                                    <p>10AM - 9PM</p>
                                                    <h5>
                                                        {{ value.phone }}
                                                    </h5>
                                                </div>
                                            </a>
                                            <a target="_self" :href="'mailto:' + value.email" class="footer-big-button email">
                                                <span class="contact-icon">
                                                    <i class="fa fa-envelope"></i>
                                                </span>
                                                <div>
                                                    <p>10AM - 9PM</p>
                                                    <h5>
                                                        {{ value.email }}
                                                    </h5>
                                                </div>
                                            </a>
                                        </div>

                                        <div class="payment-accept d-block">
                                            <span>Pay For</span>
                                            <img src="~/assets/images/bkash-nagad-rocket-all.jpg" alt="" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- footer-widget end -->
                            <div class="col-lg-3 col-md-3 col-sm-6 col-6 pl-5">
                                <div class="footer-widget">
                                    <h3>Customer Service</h3>
                                    <ul class="footer-contact">
                                        <li v-for="(value,index) in footermenuleft">
                                            <i class="fa fa-angle-double-right"></i>
                                            <nuxt-link :to="'/morepage/'+value.slug" class="gray">{{value.pagename}}</nuxt-link>
                                        </li>
                                        <li>
                                            <i class="fa fa-angle-double-right"></i>
                                            <nuxt-link to="/contact" class="gray">Contact Us</nuxt-link>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- footer-widget start -->
                            <div class="col-lg-3 col-md-3 col-sm-6 col-6">
                                <div class="footer-widget">
                                    <h3>Facebook Page</h3>
                                    <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fyouthit.com.bd%2F&tabs=timeline&width=340&height=500&small_header=true&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" width="315" height="230" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-6">
                                <div class="footer-widget">
                                    <h3>contact us</h3>
                                    <ul class="footer-contact nospace" v-for="(value,index) in contact">
                                        <li>
                                            <p class="gray">{{value.address}}</p>
                                        </li>
                                        <li>
                                            <i class="fa fa-envelope gray"></i>
                                            <a :href="'mailto:'+value.email" class="gray">{{value.email}}</a>
                                        </li>
                                        <li>
                                            <i class="fa fa-phone-alt gray"></i>
                                            <a :href="'tel:'+value.phone" class="gray">{{value.phone}}</a>
                                        </li>
                                    </ul>
                                    <p class="my-3">Follow Us</p>

                                    <div class="social my-3 d-block">
                                        <a :href="value.link" v-for="(value,index) in socialicons" target="_blank" :class="value.name"><i :class="value.icon"></i></a>
                                    </div>
                                </div>
                            </div>
                            <!-- footer-widget start -->
                        </div>
                    </div>
                </div>
            </footer>
            <!--footer end-->
            <section class="mobile-footer">
                <div class="container">
                    <div class="row">
                        <div class="container my-4">
                            <!--Accordion wrapper-->
                            <div class="accordion md-accordion" id="accordionEx" role="tablist" aria-multiselectable="true">
                                <!-- Accordion card -->

                                <div class="card">
                                    <!-- Card header -->
                                    <div class="card-header custmon-card-head" role="tab" id="headingThree4">
                                        <a class="collapsed" data-toggle="collapse" data-parent="#accordionEx" href="#collapseThree4" aria-expanded="false" aria-controls="collapseThree4">
                                            <h5 class="mb-0 collaps-title">Support<i class="fa fa-angle-down rotate-icon"></i></h5>
                                        </a>
                                    </div>

                                    <!-- Card body -->
                                    <div id="collapseThree4" class="collapse show" role="tabpanel" aria-labelledby="headingThree4" data-parent="#accordionEx">
                                        <div class="card-body">
                                            <div class="col-lg-3 col-md-3 col-sm-6 col-12">
                                                <div class="footer-widget collapse-content">
                                                    <div class="widget">
                                                        <div class="row">
                                                            <div class="col-sm-12 col-12">
                                                                <div v-for="(value,index) in contact" class="contact-us">
                                                                    <a target="_self" :href="'tel:' + value.phone" class="footer-big-button phone">
                                                                        <span class="contact-icon">
                                                                            <i class="fa fa-phone-alt"></i>
                                                                        </span>
                                                                        <div>
                                                                            <p>10AM - 9PM</p>
                                                                            <h5>
                                                                                {{ value.phone }}
                                                                            </h5>
                                                                        </div>
                                                                    </a>
                                                                    <a target="_self" :href="'mailto:' + value.email" class="footer-big-button email">
                                                                        <span class="contact-icon">
                                                                            <i class="fa fa-envelope"></i>
                                                                        </span>
                                                                        <div>
                                                                            <p>10AM - 9PM</p>
                                                                            <h5>
                                                                                {{ value.email }}
                                                                            </h5>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="social my-3 d-block text-center">
                                                            <a v-for="(value,index) in socialicons" :href="value.link" target="_blank" :class="value.name"> <i :class="value.icon"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Accordion card -->

                                <div class="card">
                                    <div class="card-header custmon-card-head" role="tab" id="headingTwo2">
                                        <a class="collapsed" data-toggle="collapse" data-parent="#accordionEx" href="#collapseTwo2" aria-expanded="false" aria-controls="collapseTwo2">
                                            <h5 class="mb-0 collaps-title">About Us <i class="fa fa-angle-down rotate-icon"></i></h5>
                                        </a>
                                    </div>
                                    <div id="collapseTwo2" class="collapse" role="tabpanel" aria-labelledby="headingTwo2" data-parent="#accordionEx">
                                        <div class="card-body">
                                            <div class="col-lg-3 col-md-3 col-sm-6 col-12">
                                                <div class="footer-widget collapse-content">
                                                    <ul class="footer-contact">
                                                        <li v-for="(value,index) in footermenuleft">
                                                            <nuxt-link to="">{{value.pagename}}</nuxt-link>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header custmon-card-head" role="tab" id="headingThree3">
                                        <a class="collapsed" data-toggle="collapse" data-parent="#accordionEx" href="#collapseThree3" aria-expanded="false" aria-controls="collapseThree3">
                                            <h5 class="mb-0 collaps-title">Customer Service <i class="fa fa-angle-down rotate-icon"></i></h5>
                                        </a>
                                    </div>

                                    <div id="collapseThree3" class="collapse" role="tabpanel" aria-labelledby="headingThree3" data-parent="#accordionEx">
                                        <div class="card-body">
                                            <div class="col-lg-3 col-md-3 col-sm-6 col-12">
                                                <div class="footer-widget collapse-content">
                                                    <ul class="footer-contact">
                                                        <li v-for="(value,index) in footermenuright"><nuxt-link to="">{{value.pagename}}</nuxt-link></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion card -->

                                <div class="card">
                                    <!-- Card header -->
                                    <div class="card-header custmon-card-head" role="tab" id="headingOne1">
                                        <a data-toggle="collapse" data-parent="#accordionEx" href="#collapseOne1" aria-expanded="true" aria-controls="collapseOne1">
                                            <h5 class="mb-0 collaps-title">Contact Us <i class="fa fa-angle-down rotate-icon"></i></h5>
                                        </a>
                                    </div>
                                    <!-- Card body -->
                                    <div id="collapseOne1" class="collapse" role="tabpanel" aria-labelledby="headingOne1" data-parent="#accordionEx">
                                        <div class="card-body">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                                <div class="footer-widget collapse-content">
                                                    <ul class="footer-contact nospace" v-for="(value,index) in contact">
                                                        <li>
                                                            <p>{{value.address}}</p>
                                                        </li>
                                                        <li>
                                                            <i class="fa fa-envelope"></i>
                                                            <a :href="'mailto:'+value.email">{{value.email}}</a>
                                                        </li>
                                                        <li>
                                                            <i class="fa fa-phone-alt"></i>
                                                            <a :href="'tel:'+value.phone">{{value.phone}}</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card End -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <div class="footer-bottom-area">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="copyright">
                                <p style="color: #fff;">Copyright © Youth IT All rights reserved. Developed By <a href="" target="_blank">Websolution IT</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- cart sidenav toggle -->
            <div class="toggle-area">
                <div class="cart-toggle">
                    <nuxt-link to="/wishlist">
                        <i class="fa fa-heart"></i>
                        <span>{{wishlistCount}}</span>
                    </nuxt-link>
                </div>

                <div class="cart-toggle" @click="showCart()">
                    <i class="fa fa-shopping-basket"></i>
                    <span>{{cartItemCount}}</span>
                </div>

                <div class="cart-toggle">
                    <nuxt-link to="/compare">
                        <i class="fa fa-plus-square"></i>
                        <span>{{compareCount}}</span>
                    </nuxt-link>
                </div>
            </div>
            <!-- cart sidenav -->

            <div class="cart-sidebar-box" :class="{showcart}">
                <div class="cart-title">
                    <nuxt-link to="">
                        your cart
                    </nuxt-link>
                    <div class="cart-dismiss" @click="closeCart()">
                        <img src="~/assets/images/x.svg" />
                    </div>
                </div>

                <div class="cart-content">
                    <div class="active-cart" v-if="cartItemCount > 0">
                        <div class="cart-item" v-for="item in cart" :key="item.product.id">
                            <div class="cart-image">
                                <img :src="$config.baseURL +item.product.image.image" alt="" />
                            </div>
                            <div class="cart-info">
                                <div class="item-name">
                                    <nuxt-link :to="'/details/' + item.product.slug">{{item.product.proName.substring(0,70)+".."}}</nuxt-link>
                                </div>
                                <span class="item-amount">{{item.product.proNewprice}}৳</span>
                                <i class="fa fa-times"></i>
                                <span>{{ item.quantity }}</span>
                                <span class="equal">=</span>
                                <span class="total">{{item.product.proNewprice*item.quantity}}৳</span>
                            </div>
                            <div class="cart-remove">
                                <i class="fa fa-trash" @click="RemoveToCart(item.product)"></i>
                            </div>
                        </div>
                    </div>

                    <div class="empty-cart" v-else>
                        <p>Your Shopping Cart is Empty!</p>
                    </div>
                </div>

                <div class="cart-footer">
                    <div class="promotion-code">
                        <form action="" class="promotion-form">
                            <input type="text" placeholder="Enter Coupon Code" />
                            <div class="promotion-submit">
                                <button type="submit">
                                    Apply
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="total">
                        <div class="title">Sub Total</div>
                        <div class="amount">{{cartTotalPrice}}৳</div>
                    </div>
                    <div class="total">
                        <div class="title">Total</div>
                        <div class="amount">{{(cartTotalPrice-discount)+Number(shippingfee)}}৳</div>
                    </div>
                    <div class="checkout-box" v-if="cartItemCount >= 1">
                        <nuxt-link to="/checkout/"> <span @click="closeCart()">Checkout</span></nuxt-link>
                    </div>
                    <div v-else>
                        <span class="nothing-checkout">nothing yet to checkout</span>
                    </div>
                </div>
            </div>
            <!-- cart sidenav -->
        </footer>
        <div class="scrolltop" style="display: block;" @click="scrollToTop()">
            <div class="scroll icon">
                <i class="fa fa-angle-up"></i>
            </div>
        </div>
    </div>
</template>

<script>
    import { RemoveToCart } from "~/mixins.js/global";
    import FixedHeader from "vue-fixed-header";
    import Form from "vform";
    export default {
        name: "Default",
        components: {
            RemoveToCart,
            FixedHeader,
        },
        data: () => ({
            searchForm: new Form({
                keyword: "",
            }),
            logo: [],
            customer: {},
            contact: [],
            footermenuleft: [],
            footermenuright: [],
            socialicons: [],
            categories: [],
            sproducts: [],
            scategories: [],
            modalshow: false,
            bgoverlay: false,
            sresult: false,
            searchShow: false,
            showcart: false,
            discount: 0,
            shippingfee: 0,
        }),
        methods: {
            loadData() {
                this.$axios.get("/api/v1/logo").then((response) => {
                    this.logo = response.data.logo;
                });
                this.$axios.get("/api/v1/contact-us").then((response) => {
                    this.contact = response.data.contact;
                    this.socialicons = response.data.socialicons;
                });
                this.$axios.get("/api/v1/about-company").then((response) => {
                    this.footermenuleft = response.data.footermenuleft;
                    this.footermenuright = response.data.footermenuright;
                });
            },
            loadCategory() {
                this.$axios.get("/api/v1/menu-category").then((response) => {
                    this.categories = response.data.categories;
                });
            },
            scrollToTop() {
                window.scrollTo({ top: 0, behavior: "smooth" });
            },
            search() {
                let keyword = this.searchForm.keyword;
                if (keyword) {
                    const response = this.$axios.get("/api/v1/live-search?keyword=" + keyword).then((response) => {
                        this.sproducts = response.data.products;
                        this.scategories = response.data.categories;
                        $(".search-result").show();
                    });
                } else if (keyword == "") {
                    $(".search-result").hide();
                } else {
                    $(".search-result").hide();
                }
            },
           
            searchdata() {
                let keyword = this.searchForm.keyword;
                if (keyword == "") {
                    this.$router.push({ path: "/" });
                    $(".search-result").hide();
                } else {
                    this.$router.push({ path: "/search/" + keyword });
                }
            },
            searchHide(){
                $(".search-result").hide();
                console.log('searchshow hide');
            },
            showCart() {
                this.showcart = true;
            },
            closeCart() {
                this.showcart = false;
            },
        },
        computed: {
            cart() {
                return this.$store.state.cart;
            },
            cartItemCount() {
                return this.$store.getters.cartItemCount;
            },
            wishlistCount() {
                return this.$store.getters.wishlistCount;
            },
            cartTotalPrice() {
                return this.$store.getters.cartTotalPrice;
            },
            compare() {
                return this.$store.state.compare;
            },
            compareCount() {
                return this.$store.getters.compareCount;
            },
            isLoggedIn() {
                return this.$store.state.token;
            },
            openCartToggle() {
                return this.$store.state.cartToggle;
            },
        },
        mounted() {
            this.search();
            this.loadData();
            this.loadCategory();
            this.$store.dispatch("getCartitems");
            this.$store.dispatch("isLoggedIn");
            this.$store.dispatch("Toggleclose");
            // intial customer detect
            if (localStorage.getItem("customerid") === null) {
                let uniqueId = Date.now().toString(36) + Math.random().toString(36).substring(2);
                localStorage.setItem("customerid", uniqueId);
                this.$axios.defaults.headers.common["customerid"] = uniqueId;
            } else {
                this.$axios.defaults.headers.common["customerid"] = localStorage.getItem("customerid");
            }
            // mobile menu
            var menu = new MmenuLight(document.querySelector("#menu"), "all");
            var navigator = menu.navigation({
                selectedClass: "Selected",
                slidingSubmenus: true,
                theme: "dark",
                title: "",
            });
            var drawer = menu.offcanvas({
                position: "left",
            });
            //  Open the menu.
            document.querySelector('a[href="#menu"]').addEventListener("click", (evnt) => {
                evnt.preventDefault();
                drawer.open();
            });
            document.querySelector('.cl-btn a[href="#menu"]').addEventListener("click", (evnt) => {
                evnt.preventDefault();
                drawer.close();
            });
            // fixed category navigation menu toggle
        },

        mixins: [RemoveToCart],
    };
</script>
