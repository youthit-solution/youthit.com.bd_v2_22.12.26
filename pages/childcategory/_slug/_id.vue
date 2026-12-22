<template>
  <div>
    <!--common html-->
    <div class="custom-breadcrumb">
      <div class="container">
        <div class="row">
          <div class="col-sm-12">
            <ul>
              <li>
                <nuxt-link to="/"><i class="fa fa-home"></i> Home</nuxt-link>
              </li>
              <li><a class="anchor">/</a></li>
              <li v-if="childcategory.subcategory">
                <nuxt-link :to="'/category/'+childcategory.subcategory.category.slug">{{childcategory.subcategory.category.name}}</nuxt-link>
              </li>
              <li><a class="anchor">/</a></li>
              <li v-if="childcategory.subcategory">
                <nuxt-link :to="'/subcategory/'+childcategory.subcategory.slug">{{childcategory.subcategory.subcategoryName}}</nuxt-link>
              </li>
              <li><a class="anchor">/</a></li>
              <li>
                <nuxt-link :to="'/childcategory/'+childcategory.slug">{{childcategory.childcategoryName}}</nuxt-link>
              </li>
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
                    <input type="radio" @change="loadProducts" v-model="availability" :value="1" id="available" class="available-input" name="availability" />
                    In Stock
                  </label>
                </div>
                <div class="available-div">
                  <label class="available-label" for="preOrder">
                    <input type="radio" @change="loadProducts" v-model="availability" :value="2" id="preOrder" class="available-input" name="availability" />
                    Out of Stock
                  </label>
                </div>
              </div>
            </div>
            <!-- sidebar item -->
            <div class="sidebar-item" v-for="(attribute,index) in attributes" :key="index">
                <div class="sidebar-header">
                    <button data-toggle="collapse" :data-target="'#attribute'+index" aria-expanded="true" aria-controls="sizeSidebar">
                        {{attribute.name}}
                    </button>
                </div>
                <div class="sidebar-body collapse show" :id="'attribute'+index">
                    <div class="ls-checkbox" v-for="(value,index) in attribute.attribute_values" :key="index">
                      <label class="cat-chechbox"
                         :for="'attribute_value'+value.id"><p>{{value.name}}</p>
                         <input type="checkbox"  :value="value.id"  :id="'attribute_value'+value.id"  v-model="attributechecked"  @change="loadProducts()"   />
                        <span class="checkmark"></span>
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
                <div class="col-4">
                  <a class="open-login open_filter" @click="SidebarFilter()"><i class="fas fa-sort-amount-down"></i> Filter </a>
                </div>
                <div class="col-8">
                  <div class="sort-form filter-short-form">
                    <span class="sortBy">Sort By: </span>
                    <select class="form-control" @change="loadProducts()" v-model="sort">
                      <option value="">Default</option>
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
            <div class="category-bar">
              <div class="row">
                <div class="col-sm-4">
                  <h4>{{childcategory.childcategoryName}}</h4>
                </div>
                <div class="col-sm-8 category-bar-sort">
                  <div class="show-form">
                    <label for="">Show: </label>
                    <select class="form-control" @change="loadProducts()" v-model="show">
                      <option value="">Default</option>
                      <option value="20">20</option>
                      <option value="24">24</option>
                      <option value="48">48</option>
                      <option value="75">75</option>
                      <option value="90">90</option>
                    </select>
                  </div>
                  <div class="sort-form">
                    <label for="">Sort By: </label>
                    <select class="form-control" @change="loadProducts()" v-model="sort">
                      <option value="">Default</option>
                      <option value="1">Price: (Low > High)</option>
                      <option value="2">Price: (High > Low)</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
            <div class="parent-flex category-product" v-if="loading">
            <div class="product-item" v-for="(product,index) in 8">
            <div class="product-inner">
              <div class="product-img">
                <nuxt-link to="">
                  <Skeleton height="200" class="w100"/>
                </nuxt-link>
              </div>
              <div class="product-info">
                <h4 class="product-name">
                  <nuxt-link to="">
                    <Skeleton height="40" class="w100 mar-rad"/>
                  </nuxt-link>
                </h4>
                <div class="product-price">
                  <span class="price-new">
                  <Skeleton height="30" class="w100 mar-rad"/>
                  </span>
                 <Skeleton height="10" class="w-50 mar-rad mars-top"/>
                </div>
                <div class="product-cart cartcomwish">
                  <div class="cart_button">
                    <span>
                    <a class="cart-btn">
                     
                      <Skeleton height="25" class="w100 mar-rad"/>
                    </a>
                  </span>

                  </div>
                  <div class="compare_button com_btn">
                    <a>
                       <div v-html="$feathericons['bar-chart'].toSvg()"></div>
                    </a>
                  </div>
                  <div class="compare_button">
                    <a >
                      <div v-html="$feathericons['heart'].toSvg()"></div>
                    </a>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
            <div class="parent-flex category-product" v-else>
              <div class="product-item" v-for="(product,index) in products.data">
                <div class="product-inner">
                  <div class="product-img">
                    <nuxt-link :to="'/details/'+product.slug">
                      <img :src="$config.baseURL+product.image.image" alt="" />
                      <p class="discount" v-if="product.proOldprice">
                       <span  v-if="product.proQuantity >= 1"> {{Number(product.proOldprice - product.proNewprice).toLocaleString()}} Tk OFF</span>
                      </p>
                    </nuxt-link>
                  </div>
                  <div class="product-info">
                    <h4 class="product-name">
                      <nuxt-link :to="'/details/'+product.slug">
                        {{ product.proName }}
                      </nuxt-link>
                    </h4>
                    <div class="product-price"  v-if="product.proQuantity >= 1">
                      <span class="price-new">{{ Number(product.proNewprice).toLocaleString()}} ৳</span>
                      <span class="price-old" v-if="product.proOldprice">{{Number(product.proOldprice).toLocaleString()}}৳</span>
                    </div>
                    <div class="product-cart cartcomwish">
                      <div class="cart_button">
                        <span v-if="product.proQuantity >= 1">
                        <a @click="AddToCart(product)" class="cart-btn">
                          <i class="fa fa-shopping-basket"></i>
                          add to cart
                        </a>
                      </span>
                      <span v-else>
                        <a class="stock-out">
                          stock out
                        </a>
                      </span>
                      </div>
                      <div class="compare_button com_btn">
                        <a @click="AddToCompare(product)" class="custtooltip">
                          <span class="tooltiptext">Compare</span>
                           <div v-html="$feathericons['bar-chart'].toSvg()"></div>
                        </a>
                      </div>
                      <div class="compare_button">
                        <a @click="AddToWishlist(product)" class="custtooltip">
                          <span class="tooltiptext">Wishlist</span>
                          <div v-html="$feathericons['heart'].toSvg()"></div>
                        </a>
                      </div>

                    </div>
                  </div>
                </div>
              </div>
              <!-- product col 3 end -->
              <div class="col-sm-12">
                <div class="custom-page" v-if="products.last_page > 1">
                    <vs-pagination :total-pages="products.last_page" @change="loadProducts"></vs-pagination>
                </div>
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
                <input type="radio" @change="loadProducts" v-model="mavailability" :value="1" id="mobAvailable" class="available-input" name="availability" />
                In Stock
              </label>
            </div>
            <div class="available-div">
              <label class="available-label" for="mobPreOrder">
                <input type="radio" @change="loadProducts" v-model="mavailability" :value="2" id="mobPreOrder" class="available-input" name="availability" />
                Out of Stock
              </label>
            </div>
          </div>
        </div>
        <!-- sidebar item -->
        <div class="sidebar-item" v-for="(attribute,index) in attributes" :key="index">
          <div class="sidebar-header">
              <button data-toggle="collapse" data-target="#attribute" aria-expanded="true" aria-controls="sizeSidebar">
                  {{attribute.name}}
              </button>
          </div>
          <div class="sidebar-body collapse show" id="attribute">
              <div class="ls-checkbox" v-for="(value,index) in attribute.attribute_values" :key="index">
                <label class="cat-chechbox"
                  ><p>{{value.name}}</p>
                   <input type="checkbox" :value="value.id"  :id="value.id"  v-model="attributechecked" @change="loadProducts()"   />
                  <span class="checkmark"></span>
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
  import { AddToCart, AddToWishlist, AddToCompare, SidebarFilter } from "~/mixins.js/global";

  export default {
    components: {
      AddToCart,
      AddToWishlist,
      AddToCompare,
      SidebarFilter,
    },
    data() {
      return {
        childcategory: [],
        categories: [],
        products: {},
        sort: "",
        show: "",
        minprice: "",
        maxprice: "",
        availability: "",
        mavailability: "",
        attributechecked: [],
        attributes: [],
        loading:true,
      };
    },
    methods: {
      loadProducts(page = 1) {
        let slug = this.$route.params.slug;
        let id = this.$route.params.id;
        let sort = this.sort;
        let show = this.show;
        let minprice = this.minprice;
        let maxprice = this.maxprice;
        let availability = this.availability ? this.availability : this.mavailability;
        let attributechecked = this.attributechecked;
        this.$axios
          .get("/api/v1/products/" + slug + "/" + id + "?page=" + page + "&show=" + show + "&sort=" + sort + "&minprice=" + minprice + "&maxprice=" + maxprice + "&availability=" + availability + "&attributechecked="+attributechecked)
          .then((response) => {
            this.products = response.data.products;
            this.childcategory = response.data.childcategory;
            this.categories = response.data.categories;
            this.attributes = response.data.attributes;
            this.loading=false;
          });
      },
    },
    mixins: [AddToCart, AddToWishlist, AddToCompare,SidebarFilter],
    mounted() {
      this.loadProducts();
    },
    watch: {
      $route() {
        this.loadProducts();
      },
    },
  };
</script>
