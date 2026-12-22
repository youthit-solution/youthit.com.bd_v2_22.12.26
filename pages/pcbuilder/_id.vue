<template>
    <div>
        <!--common html-->
        <div class="custom-breadcrumb">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 col-12">
                        <ul>
                            <li>
                                <nuxt-link to="/">
                                    <i class="fa fa-home"></i>
                                    Home
                                </nuxt-link>
                            </li>
                            <li>
                                <a class="anchor"><i class="fa fa-angle-right"></i></a>
                            </li>
                            <li>
                                <nuxt-link to="/pc-builder">Pc Builder</nuxt-link>
                            </li>
                            <li>
                                <a class="anchor"><i class="fa fa-angle-right"></i></a>
                            </li>
                            <li><a href="">{{category.component_name}}</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!--custom breadcrumb end-->
        <section class="productarea section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-sm-3 pc-sidebar">
                        <div class="sidebar-item">
                          <div class="sidebar-header">
                            <span>Price</span>
                          </div>
                          <div class="sidebar-body">
                            <form @submit.prevent="loadProducts">
                              <input type="text" v-model="minprice" name="minprice" placeholder="Min" class="width40 minprice" />
                              <input type="text" v-model="maxprice" name="maxprice" placeholder="Max" class="width40 maxprice" />
                              <button type="submit" class="width20">Send</button>
                            </form>
                          </div>
                        </div>
                        <div class="sidebar-item">
                          <div class="sidebar-header">
                            <button data-toggle="collapse" data-target="#availSidebar" aria-expanded="true" aria-controls="availSidebar">Availability</button>
                          </div>
                          <div class="sidebar-body collapse show" id="availSidebar">
                            <div class="available-div">
                              <label class="available-label" for="available">
                                <input type="radio" @change="loadProducts" :value="1" id="available" v-model="availability" class="available-input" name="availability" />
                                In Stock
                              </label>
                            </div>
                            <div class="available-div">
                              <label class="available-label" for="preOrder">
                                <input type="radio" @change="loadProducts" :value="2" id="preOrder" v-model="availability" class="available-input" name="availability" />
                                Out of Stock
                              </label>
                            </div>
                          </div>
                        </div>
                        <!-- sidebar item -->
                      </div>
                    <!-- pc sidebar end -->

                    <div class="col-lg-3 col-sm-3 mobile-sidebar">
                        <div class="mobile-filter">
                            <div class="row light_bg">
                                <div class="col-5">
                                    <nuxt-link to="/pc-builder"> <i class="fa fa-arrow-left"></i> Back</nuxt-link>
                                    <a class="open-login open_filter" @click="SidebarFilter()"><i class="fas fa-sort-amount-down"></i> Filter </a>
                                </div>
                                <div class="col-7">
                                    <div class="sort-form filter-short-form">
                                        <span class="sortBy">Sort By: </span>
                                        <select class="form-control" @change="loadProducts()" v-model="sort">
                                            <option value="1">Price: (Low > High)</option>
                                            <option value="2">Price: (High > Low)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- mobile sidebar -->
                    <div class="category-product-container">
                        <div class="category-bar col-sm-hide">
                            <div class="row">
                                <div class="col-sm-4">
                                <div class="back-btn">
                                    <nuxt-link to="/pc-builder"> <i class="fa fa-arrow-left"></i> Back</nuxt-link>
                                    <form v-on:submit.prevent>
                                        <input type="text" @keyup="loadProducts()" v-model="keyword">
                                        <button><i class="fa fa-search"></i></button>
                                    </form>
                                </div>
                                </div>
                                <div class="col-sm-8 category-bar-sort">
                                    <div class="show-form">
                                        <label for="">Show: </label>
                                        <select class="form-control" @change="loadProducts()" v-model="show">
                                            <option value="20" selected>20</option>
                                            <option value="24">24</option>
                                            <option value="48">48</option>
                                            <option value="75">75</option>
                                            <option value="90">90</option>
                                        </select>
                                    </div>
                                    <div class="sort-form">
                                        <label for="">Sort By: </label>
                                        <select class="form-control" @change="loadProducts()" v-model="sort">
                                            <option value="1">Price: (Low > High)</option>
                                            <option value="2">Price: (High > Low)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pcbuilder-product">
                            <div class="pc-product-item" v-for="(product,index) in products.data">
                            <div class="pcbuilder-inner">
                              <div class="row">
                              	<div class="col-sm-3">
                              		<div class="product-img">
		                                <nuxt-link :to="'/details/'+product.slug">
		                                  <img v-if="product.image" :src="$config.baseURL+product.image.image" alt="" />
                                          <img v-else src="~/assets/images/image-placeholder.jpg" alt="" />
		                                </nuxt-link>
		                              </div>
                              	</div>
                              	<!-- col-sm3 -->
                              	<div class="col-sm-6">
                              		<div class="pcbuilder-text">
                              			<nuxt-link :to="'/details/'+product.slug">{{product.proName}}</nuxt-link>
                              			<div v-html="product.shortDescription">
                                            {{product.shortDescription}}
                                        </div>
                              		</div>
                              	</div>
                              	<!-- col-sm-6 -->
                              	<div class="col-sm-3">
                              		<div class="pc-builder-action">
                                        <p>
                                            <span class="price-new">{{ Number(product.proNewprice).toLocaleString() }}৳</span>
                                            <span class="price-old" v-if="product.proOldprice">{{ Number(product.proOldprice).toLocaleString() }}৳</span>
                                        </p>
                                        <a @click="AddToPcBuilder(product,$route.params.id)"  class="pc-builder-btn">Add To Pc Builder</a>
                              		</div>
                              	</div>
                              </div>
                            </div>
                          </div>
                            <div class="col-sm-12">
                                <pagination :data="products" @pagination-change-page="loadProducts"></pagination>
                            </div>
                        </div>
                        <div class="no-found" v-if="products.data == '' ">
                            <img src="~/assets/images/no-product.webp" alt="">
                        </div>
                    </div>
                    <!--col end-->
                </div>
            </div>
        </section>
        <!--productarea end-->
        <div class="customer-sidebar">
      <div class="overlay"></div>
      <div class="filtersidebar">
        <div class="customer-register">
          <div class="title">
            <h5>My Filter</h5>
            <a class="remove_filter" @click="SidebarFilter()">
              <i class="fas fa-times"></i>
            </a>
          </div>
        </div>
        <div class="sidebar-item">
          <div class="sidebar-header">
            <span>Price</span>
          </div>
          <div class="sidebar-body">
            <form @submit.prevent="loadProducts">
              <input type="text" v-model="minprice" name="minprice" placeholder="Min" class="width40 minprice" />
              <input type="text" v-model="maxprice" name="maxprice" placeholder="Max" class="width40 maxprice" />
              <button type="submit" class="width20">Send</button>
            </form>
          </div>
        </div>
        <div class="sidebar-item">
          <div class="sidebar-header">
            <button data-toggle="collapse" data-target="#mobAvailSidebar" aria-expanded="true" aria-controls="mobAvailSidebar">Availability</button>
          </div>
          <div class="sidebar-body collapse show" id="mobAvailSidebar">
            <div class="available-div">
              <label class="available-label" for="mobAvailable">
                <input type="radio" @change="loadProducts"  id="mobAvailable" v-model="mavailability" class="available-input" name="availability" />
                All
              </label>
            </div><div class="available-div">
              <label class="available-label" for="mobAvailable">
                <input type="radio" @change="loadProducts" :value="1" id="mobAvailable" v-model="mavailability" class="available-input" name="availability" />
                In Stock
              </label>
            </div>
            <div class="available-div">
              <label class="available-label" for="mobPreOrder">
                <input type="radio" @change="loadProducts" :value="2" id="mobPreOrder" v-model="mavailability" class="available-input" name="availability" />
                Out of Stock
              </label>
            </div>
          </div>
        </div>
        <!-- sidebar item -->
      </div>
    </div>
    </div>
</template>

<script>
    import { AddToPcBuilder,SidebarFilter } from "~/mixins.js/global";
    export default {
        components: {
        	  AddToPcBuilder,SidebarFilter
        },
        data() {
            return {
                category: {},
                pc_categories: [],
                brands: [],
                products: {},
                sort: 1,
                show: 20,
                minprice: "",
                maxprice: "",
                availability: "",
                mavailability: "",
                keyword: "",
                loading:true,
            };
        },
        methods: {
            loadProducts(page = 1) {
                let id = this.$route.params.id;
                let show = this.show;
                let sort = this.sort;
                let minprice = this.minprice;
                let maxprice = this.maxprice;
                let keyword = this.keyword;
                let availability = this.availability ? this.availability : this.mavailability;
                this.$axios.get("/api/v1/pcbuilder/" + id + "?page=" + page +"&show=" + show + "&sort=" + sort + "&minprice=" + minprice + "&maxprice=" + maxprice + "&availability=" + availability+ "&keyword=" + keyword).then((response) => {
                    this.products = response.data.products;
                    this.category = response.data.category;
                    this.pc_categories = response.data.pc_categories;
                    this.loading = false;
                });
            },    
        },
        mounted() {
            this.loadProducts();
        },
        mixins: [AddToPcBuilder,SidebarFilter],
    };
</script>
