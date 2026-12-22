<template>
    <div>
        <div class="bg-gray">
            <section class="menuandslider">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12 col-12 col-md-12" v-if="loading">
                            <div id="slider" class="main-slider">
                                <Skeleton height="350" class="w100" />
                            </div>
                        </div>

                        <div class="col-sm-12 col-12 col-md-12" v-else>
                            <div id="slider" class="main-slider">
                                <carousel :autoplay="true" :dots="true" :loop="true" :nav="false" :items="1" v-if="sliders.length > 0">
                                    <div class="slider-item" v-for="slider in sliders" :key="slider.id">
                                        <a :href="slider.burl"target="_blank">
                                            <div class="slider-image">
                                                <img :src="$config.baseURL +slider.image" alt="" />
                                            </div>
                                        </a>
                                    </div>
                                </carousel>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--main slider section end-->
            <!-- disclaimer section -->
            <section class="disclaimer" v-if="loading">
                <div class="container">
                    <Skeleton height="50" class="w100 mar-rad" />
                </div>
            </section>
            <section class="disclaimer" v-else>
                <div class="container">
                    <div class="disclaimer-box">
                        <marquee direction="left" scrollamount="3" v-for="(announce, index) in announcement" v-bind:data="announce" v-bind:key="announce.announcement">
                            {{ announce.announcement }}
                        </marquee>
                    </div>
                </div>
            </section>

            <!-- Feature Section Start -->
            <section>
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="feature_inner">
                                <div class="feature_item">
                                    <div class="feature_img">
                                        <img src="~/assets/images/free-shipping.png" alt="" />
                                    </div>
                                    <div class="feature_text">
                                        <h5>Fast Delivery</h5>
                                        <p>For all orders</p>
                                    </div>
                                </div>
                                <div class="feature_item">
                                    <div class="feature_img">
                                        <img src="~/assets/images/gift-card.png" alt="" />
                                    </div>
                                    <div class="feature_text">
                                        <h5>Return Policy</h5>
                                        <p>If goods have problems</p>
                                    </div>
                                </div>
                                <div class="feature_item">
                                    <div class="feature_img">
                                        <img src="~/assets/images/money-transfer.png" alt="" />
                                    </div>
                                    <div class="feature_text">
                                        <h5>Secure Payment</h5>
                                        <p>100% secure payment</p>
                                    </div>
                                </div>
                                <div class="feature_item">
                                    <div class="feature_img">
                                        <img src="~/assets/images/support.png" alt="" />
                                    </div>
                                    <div class="feature_text">
                                        <h5>24/7 Support</h5>
                                        <p>Dedicated support</p>
                                    </div>
                                </div>
                                <div class="feature_item">
                                    <div class="feature_img">
                                        <img src="~/assets/images/gift-.png" alt="" />
                                    </div>
                                    <div class="feature_text">
                                        <h5>Gift Service</h5>
                                        <p>Support gift service</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Feature Section End -->

            <section class="hbg-product-section">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="category_top">
                                <div class="category-name text-center">
                                    <a>Featured Category</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- row end -->
                    <div class="category-grid" v-if="loading">
                        <div class="category-item" v-for="(category,index) in 16">
                            <div class="cat-item-inner">
                                <nuxt-link to="">
                                    <div class="cat-img">
                                        <Skeleton height="50" class="cats_img r-50" />
                                    </div>
                                    <div class="cat-name">
                                        <h4>
                                            <Skeleton height="20" class="w100 mar-rad" />
                                        </h4>
                                    </div>
                                </nuxt-link>
                            </div>
                        </div>
                    </div>

                    <div class="category-grid" v-else>
                        <div class="category-item" v-for="(category,index) in 16" v-if="loading">
                            <div class="cat-item-inner">
                                <nuxt-link :to="'/category/'+category.slug">
                                    <div class="cat-img">
                                        <Skeleton height="50" class="w100" />
                                    </div>
                                    <div class="cat-name">
                                        <h4>
                                            <Skeleton height="50" class="w100" />
                                        </h4>
                                    </div>
                                </nuxt-link>
                            </div>
                        </div>

                        <div class="category-item" v-for="(category,index) in categorylists">
                            <div class="cat-item-inner">
                                <nuxt-link :to="'/category/'+category.slug">
                                    <div class="cat-img">
                                        <img :src="$config.baseURL +category.image" alt="" />
                                    </div>
                                    <div class="cat-name">
                                        <h4>
                                            {{ category.name.substring(0,18) }}
                                        </h4>
                                    </div>
                                </nuxt-link>
                            </div>
                        </div>

                        <div class="category-item" v-for="(subcat, index) in homefeatsub" :key="index">
                            <div class="cat-item-inner">
                                <nuxt-link :to="'/subcategory/'+subcat.slug">
                                    <div class="cat-img">
                                        <img :src="$config.baseURL +subcat.image" alt="" />
                                    </div>
                                    <div class="cat-name">
                                        <h4>
                                            {{ subcat.subcategoryName.substring(0,18) }}
                                        </h4>
                                    </div>
                                </nuxt-link>
                            </div>
                        </div>
                        <div class="category-item" v-for="(childcat, index) in homefeatchild" :key="index">
                            <div class="cat-item-inner">
                                <nuxt-link :to="'/childcategory/'+childcat.slug">
                                    <div class="cat-img">
                                        <img :src="$config.baseURL +childcat.image" alt="" />
                                    </div>
                                    <div class="cat-name">
                                        <h4>
                                            {{ childcat.childcategoryName.substring(0,18) }}
                                        </h4>
                                    </div>
                                </nuxt-link>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="hbg-product-section">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="category_top">
                                <div class="category-name text-center">
                                    <a>New Arrivals</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- row end -->
                    <div class="topsell-container">
                        <div class="topsell-flex" v-if="loading">
                            <div class="product-item" v-for="(product, index) in 12">
                                <div class="product-inner">
                                    <div class="product-img">
                                        <nuxt-link to="">
                                            <Skeleton height="200" class="w100" />
                                        </nuxt-link>
                                    </div>
                                    <div class="product-info">
                                        <nuxt-link to="">
                                            <Skeleton height="40" class="w100 mar-rad" />
                                        </nuxt-link>
                                        <div class="product-price">
                                            <span class="price-new">
                                                <Skeleton height="10" class="w100 mar-rad mars-top" />
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="topsell-flex" v-else>
                            <div class="product-item" v-for="(product, index) in topsell">
                                <div class="product-inner">
                                    <div class="product-img">
                                        <nuxt-link :to="'/details/'+product.slug">
                                            <img :src="$config.baseURL +product.image.image" alt="" />
                                            <p v-if="product.proOldprice" class="discount">
                                                {{Number(product.proOldprice - product.proNewprice).toLocaleString()}} Tk OFF
                                            </p>
                                        </nuxt-link>
                                        <div class="wishcompare">
                                            <ul>
                                                <li>
                                                    <a @click="AddToCart(product)" class="custtooltip addcartbutton">
                                                        <span class="tooltiptext">Add To Cart</span>
                                                        <div v-html="$feathericons['shopping-bag'].toSvg()"></div>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a @click="viewdetails(product.id)" class="custtooltip">
                                                        <span class="tooltiptext">Quick View</span>
                                                        <div v-html="$feathericons['eye'].toSvg()"></div>
                                                    </a>
                                                </li>

                                                <li>
                                                    <a @click="AddToWishlist(product)" class="custtooltip wishcartbutton">
                                                        <span class="tooltiptext">Wishlist</span>
                                                        <div v-html="$feathericons['heart'].toSvg()"></div>
                                                    </a>
                                                </li>

                                                <li>
                                                    <a @click="AddToCompare(product)" class="comparecartbutton custtooltip">
                                                        <span class="tooltiptext">Compare</span>
                                                        <div v-html="$feathericons['bar-chart'].toSvg()"></div>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name">
                                            <nuxt-link :to="'/details/'+product.slug">
                                                {{product.proName}}
                                            </nuxt-link>
                                        </h4>
                                        <div class="product-price">
                                            <span class="price-new">{{ Number(product.proNewprice).toLocaleString()}} ৳</span>
                                            <span class="price-old" v-if="product.proOldprice">{{Number(product.proOldprice).toLocaleString()}}৳</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="hbg-product-section">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="category_top">
                                <div class="category-name text-center">
                                    <a>Featured Products</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- row end -->
                    <div class="featured-container">
                        <div class="featured-flex" v-if="loading">
                            <div class="product-item" v-for="(product, index) in 12">
                                <div class="product-inner">
                                    <div class="product-img">
                                        <nuxt-link to="">
                                            <Skeleton height="200" class="w100" />
                                        </nuxt-link>
                                    </div>
                                    <div class="product-info">
                                        <nuxt-link to="">
                                            <Skeleton height="40" class="w100 mar-rad" />
                                        </nuxt-link>
                                        <div class="product-price">
                                            <span class="price-new">
                                                <Skeleton height="10" class="w100 mar-rad mars-top" />
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="featured-flex" v-else>
                            <div class="product-item" v-for="(product, index) in featured">
                                <div class="product-inner">
                                    <div class="product-img">
                                        <nuxt-link :to="'/details/'+product.slug">
                                            <img :src="$config.baseURL +product.image.image" alt="" />
                                            <p class="discount" v-if="product.proOldprice">
                                                {{Number(product.proOldprice - product.proNewprice).toLocaleString()}} Tk OFF
                                            </p>
                                        </nuxt-link>
                                        <div class="wishcompare">
                                            <ul>
                                                <li>
                                                    <a @click="AddToCart(product)" class="custtooltip addcartbutton">
                                                        <span class="tooltiptext">Add To Cart</span>
                                                        <div v-html="$feathericons['shopping-bag'].toSvg()"></div>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a @click="viewdetails(product.id)" class="custtooltip">
                                                        <span class="tooltiptext">Quick View</span>
                                                        <div v-html="$feathericons['eye'].toSvg()"></div>
                                                    </a>
                                                </li>

                                                <li>
                                                    <a @click="AddToWishlist(product)" class="custtooltip wishcartbutton">
                                                        <span class="tooltiptext">Wishlist</span>
                                                        <div v-html="$feathericons['heart'].toSvg()"></div>
                                                    </a>
                                                </li>

                                                <li>
                                                    <a class="comparecartbutton custtooltip">
                                                        <span class="tooltiptext">Compare</span>
                                                        <div v-html="$feathericons['bar-chart'].toSvg()"></div>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name">
                                            <nuxt-link :to="'/details/'+product.slug">
                                                {{product.proName}}
                                            </nuxt-link>
                                        </h4>
                                        <div class="product-price">
                                            <span class="price-new">{{Number(product.proNewprice).toLocaleString()}}৳</span>
                                            <span class="price-old" v-if="product.proOldprice">{{Number(product.proOldprice).toLocaleString()}}৳</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- all product end -->

            <section class="modal-section" v-show="isModalopen">
                <div class="product-details modal-product" :class="{'show': isModalopen}">
                    <div class="container">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="pro-details-bg modal-pro-details-bg">
                                    <!-- product details section -->
                                    <div class="product-details">
                                        <div class="container">
                                            <div class="row light_bg">
                                                <div class="col-lg-5 col-md-5 col-sm-12">
                                                    <div class="productdetails-slider" v-if="images.length > 0">
                                                        <div class="card-carousel">
                                                            <div class="dslider-big">
                                                                <img :src="$config.baseURL +currentImage" @click="zoomactive" />
                                                                <div class="actions">
                                                                    <span @click="prevImage" class="prev">
                                                                        <i class="fas fa-chevron-left"></i>
                                                                    </span>
                                                                    <span @click="nextImage" class="next">
                                                                        <i class="fas fa-chevron-right"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div class="dslider-thumb" v-bind:class="{ 'hide-carousel-nav': images.length < 6 }">
                                                                <carousel :autoplay="false" :margin="5" :items="5" :nav="false" :loop="false" :dots="false" v-if="images.length > 0">
                                                                    <template slot="prev">
                                                                        <span class="prev thumb-prev"><i class="fa fa-angle-left"></i></span>
                                                                    </template>
                                                                    <template slot="next">
                                                                        <span class="next thumb-next"><i class="fa fa-angle-right"></i></span>
                                                                    </template>
                                                                    <div v-for="(image, index) in  images" :key="image.id" :class="['thumbnail-image', (activeImage == index) ? 'active' : '']" @click="activateImage(index)">
                                                                        <img :src="$config.baseURL +image.image" />
                                                                    </div>
                                                                </carousel>
                                                            </div>
                                                        </div>

                                                        <div class="nuxtgallary">
                                                            <LightGallery :images="galimages" :index="zoonindex" :disable-scroll="true" @close="zoonindex = null" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-7 col-md-7 col-sm-12">
                                                    <div class="productdetails-info">
                                                        <p class="dproduct-name">{{details.proName}}</p>
                                                        <div class="pro-code">
                                                            <p>
                                                                Product Code:
                                                                <span v-if="details.proCode"> {{ details.proCode }} </span>
                                                                <span v-else>{{details.id}}</span>
                                                            </p>

                                                            <p>
                                                                <span>Brand:</span>
                                                                <span v-if="details.brand">{{ details.brand.brandName }}</span>
                                                                <span v-else>N/A</span>
                                                            </p>
                                                        </div>
                                                        <div class="share-box">
                                                            <div class="share-flex">
                                                                <div class="share-title">Availability: <span v-if="details.proQuantity > 0">In Stock</span> <span v-else>Stock Out</span></div>
                                                            </div>
                                                        </div>
                                                        <div class="pro-price">
                                                            <p v-if="details.proNewprice">
                                                                <strong>৳ {{Number( details.proNewprice).toLocaleString() }}</strong> <span v-if="details.proOldprice">{{ Number(details.proOldprice).toLocaleString() }} ৳</span>
                                                            </p>
                                                        </div>

                                                        <div class="product-short-desc" v-html="details.shortDescription">
                                                            {{details.shortDescription}}
                                                        </div>

                                                        <div class="details-quantity-area">
                                                            <form @submit.prevent="addtocart" class="dbform details-page-form" v-if="details.proQuantity > 0">
                                                                <input type="hidden" name="product_id" :value="productForm.product_id=details.id" />
                                                                <p class="cstitle quantity-title">
                                                                    <strong>Quantity :</strong>
                                                                </p>
                                                                <div class="quantity-part">
                                                                    <div class="quantity-part-input">
                                                                        <span class="input-group-btn">
                                                                            <a v-bind:disabled="quantity < 1" id="quantity-left" v-on:click="decrement">
                                                                                <i class="fa fa-minus"></i>
                                                                            </a>
                                                                        </span>
                                                                        <input name="qty" class="input-number" v-model="productForm.quantity=quantity" min="1" />
                                                                        <span class="input-group-btn">
                                                                            <a v-on:click="increment" id="quantity-right">
                                                                                <i class="fa fa-plus"></i>
                                                                            </a>
                                                                        </span>
                                                                    </div>
                                                                </div>

                                                                <div class="details-cart-part">
                                                                    <div class="form-group" v-if="details.proQuantity > 0">
                                                                        <button class="dbutton addcart btn-overlay m_cart_btn" type="submit">Add to Cart</button>

                                                                        <a class="addtcompare btn-overlay" @click="AddToCompare(details)">Compare</a>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                            <div v-else>
                                                                <button class="stockout-btn btn-overlay">
                                                                    Stock Out
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- row end -->
                            <div class="modal-close">
                                <button @click="modalClose()">x</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div :class="{'modal-overlay': isModalopen}" @click="modalClose()"></div>
            </section>
        </div>
    </div>
</template>

<script>
    import Form from "vform";
    import { AddToCart, AddToWishlist, AddToCompare } from "~/mixins.js/global";

    export default {
        components: {
            AddToCart,
            AddToWishlist,
            AddToCompare,
        },
        head() {
            return {
                title: this.siteinfo.title + " :: " + this.siteinfo.description,
                meta: [
                    {
                        hid: "og:title",
                        name: "og:title",
                        content: this.siteinfo.title,
                    },
                    {
                        hid: "og:url",
                        name: "og:url",
                        content: this.siteinfo.link,
                    },
                    {
                        hid: "og:type",
                        name: "og:type",
                        content: "website",
                    },
                    {
                        hid: "og:site_name",
                        name: "og:site_name",
                        content: this.siteinfo.title,
                    },
                    {
                        hid: "og:description",
                        name: "og:description",
                        content: this.siteinfo.description,
                    },
                    {
                        hid: "og:image",
                        name: "og:image",
                        content: "https://youthit.com.bd/backend/" + this.siteinfo.logo,
                    },
                    {
                        hid: "og:updated_time",
                        name: "og:updated_time",
                        content: this.siteinfo.updated_at,
                    },
                    {
                        hid: "og-image-height",
                        property: "og:image:height",
                        content: "300",
                    },
                    {
                        hid: "og-image-width",
                        property: "og:image:width",
                        content: "400",
                    },
                    {
                        hid: "og-image-alt",
                        property: "og:image:alt",
                        content: this.siteinfo.title,
                    },
                    {
                        hid: "og-image-type",
                        property: "og:image:type",
                        content: "image/jpeg",
                    },
                    {
                        hid: "og-image-secure_url",
                        property: "og:image:secure_url",
                        content: "https://youthit.com.bd/backend/" + this.siteinfo.logo,
                    },
                    {
                        hid: `twitter:card`,
                        property: "twitter:card",
                        content: "https://youthit.com.bd/backend/" + this.siteinfo.logo,
                    },

                    {
                        hid: `twitter:url`,
                        property: "twitter:url",
                        content: this.siteinfo.link,
                    },

                    {
                        hid: `twitter:image`,
                        property: "twitter:image",
                        content: this.siteinfo.link,
                    },

                    {
                        hid: `twitter:title`,
                        property: "twitter:title",
                        content: this.siteinfo.title,
                    },
                    {
                        hid: `keywords`,
                        property: "keywords",
                        content: this.siteinfo.keyword,
                    },
                    {
                        hid: `author`,
                        property: "author",
                        content: this.siteinfo.title,
                    },
                    {
                        hid: `brand_name`,
                        property: "brand_name",
                        content: this.siteinfo.title,
                    },

                    {
                        hid: `twitter:description`,
                        property: "twitter:description",
                        content: this.siteinfo.description,
                    },
                    {
                        hid: `keywords`,
                        property: "keywords",
                        content: this.siteinfo.keyword,
                    },
                ],
            };
        },
        async fetch() {
            const response = await this.$axios.get("/api/v1/siteinfo");
            this.siteinfo = response.data.siteinfo;
        },
        async asyncData({ $axios, params }) {
            let response = await $axios.get(`/api/v1/siteinfo`);
            let siteinfo = response.data.siteinfo;
            return {
                siteinfo,
            };
        },

        data: () => ({
            productForm: new Form({
                quantity: "",
                product_id: "",
                product_color: "",
                product_size: "",
            }),
            quantity: 1,
            isModalopen: false,
            details: {},

            siteinfo: {},
            sliders: [],
            featured: [],
            topsell: [],
            announcement: [],
            categorylists: [],
            homefeatsub: [],
            homefeatchild: [],
            images: [],
            activeImage: 0,
            loading: true,

            zoonindex: null,
            galimages: {},
        }),
        methods: {
            zoomactive() {
                this.zoonindex = 1;
            },
            loadData() {
                let id = this.$route.params.id;
                this.$axios.get("/api/v1").then((response) => {
                    this.sliders = response.data.sliders;
                    this.featured = response.data.featured;
                    this.topsell = response.data.topsell;
                    this.announcement = response.data.announcement;
                    this.loading = false;
                });
                this.$axios.get("/api/v1/category-list").then((response) => {
                    this.categorylists = response.data.categorylists;
                });
                this.$axios.get("/api/v1/home-featured-subcategory").then((response) => {
                    this.homefeatsub = response.data.homefeatsub;
                });
                this.$axios.get("/api/v1/home-featured-childcategory").then((response) => {
                    this.homefeatchild = response.data.homefeatchild;
                });
            },

            viewdetails(id) {
                this.$axios.get("/api/v1/popup/details/" + id).then((response) => {
                    this.details = response.data.productdetails;
                    this.images = response.data.images;

                    this.galimages = response.data.galimages;
                    this.isModalopen = true;
                });
            },
            modalClose() {
                this.isModalopen = false;
            },
            async addtocart() {
                const response = await this.$axios.post("/api/v1/add-to-cart", this.productForm).then((response) => {
                    if (response.data.status == "success") {
                        this.$store.dispatch("getCartitems");
                        this.$store.dispatch("detailsProduct", response.data);
                        this.$toast.success("Add to cart successfully.");
                        this.isModalopen = false;
                    } else {
                        this.$toast.error("Not added something wrong.");
                    }
                });
            },

            increment() {
                this.quantity++;
            },
            decrement() {
                if (this.quantity > 1) {
                    this.quantity--;
                }
            },

            nextImage() {
                var active = this.activeImage + 1;
                if (active >= this.images.length) {
                    active = 0;
                }
                this.activateImage(active);
            },
            prevImage() {
                var active = this.activeImage - 1;
                if (active < 0) {
                    active = this.images.length - 1;
                }
                this.activateImage(active);
            },
            activateImage(imageIndex) {
                this.activeImage = imageIndex;
            },
        },

        computed: {
            currentImage() {
                return this.images[this.activeImage].image;
            },
        },
        mounted() {
            this.loadData();
        },
        mixins: [AddToCart, AddToWishlist, AddToCompare],
    };
</script>
