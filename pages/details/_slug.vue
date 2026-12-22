<template>
  <div>
    <!--common html-->
    <div class="custom-breadcrumb">
      <div class="container">
        <div class="row">
          <div class="col-sm-12">
            <ul>
              <li><i class="fa fa-home"></i> <nuxt-link to="/"> Home </nuxt-link></li>
              <li><a class="anchor">/</a></li>
              <li v-if="details.category != null">
                <nuxt-link :to="'/category/'+details.category.slug">
                  {{details.category.name}}
                </nuxt-link>
              </li>
              <li v-if="details.subcat !=null">
                <a class="anchor">/</a>
              </li>
              <li v-if="details.subcat !=null">
                <nuxt-link :to="'/subcategory/'+details.subcat.slug">
                  {{details.subcat.subcategoryName}}
                </nuxt-link>
              </li>
              <li v-if="details.childcat !=null">
                <a class="anchor">/</a>
              </li>
              <li v-if="details.childcat !=null">
                <nuxt-link :to="'/childcategory/'+details.childcat.slug+'/'+details.childcat.id">
                  {{details.childcat.childcategoryName}}
                </nuxt-link>
              </li>
              <li><a class="anchor">/</a></li>
              <li><nuxt-link to="">{{details.proName}}</nuxt-link></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  <div class="pro-details-bg">

  <!-- product details section -->
  <div class="product-details">
    <div class="container">
      <div class="row">

        <div class="col-lg-5 col-md-5 col-sm-12" v-if="loading">
          <div class="productdetails-slider">
            <div class="card-carousel">
              <div class="dslider-big">
                <Skeleton height="400" class="w100"/>
              </div>
              <div class="dslider-thumbs" style="margin-top:10px;">
                <div class="skslide" v-for="(image, index) in  4">
                  <Skeleton height="50" class="w100 mar-rad"/>
                </div>
              </div>
            </div>
            <!-- Swiper -->
          </div>
        </div>

        <div class="col-lg-5 col-md-5 col-sm-12" v-else>
          <div class="productdetails-slider" v-if="images.length > 0">
            <div class="card-carousel">
              <div class="dslider-big">
                <img :src="$config.baseURL +currentImage" @click="zoomactive"/>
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
            <!-- Swiper -->
            <div class="nuxtgallary">
              <LightGallery
                :images="galimages"
                :index="zoonindex"
                :disable-scroll="true"
                @close="zoonindex = null"
              />
            </div>

          </div>
        </div>

        <div class="col-lg-7 col-md-7 col-sm-12">
          <div class="productdetails-info" v-if="loading">
            <p class="dproduct-name">
            <Skeleton height="30" class="w100 mar-rad"/>
            </p>
              <div class="pro-code">
                 <p class="mars-top">
                  <span>
                   <Skeleton height="10" class="w-30 mar-rad"/>
                 </span>
                   
                 </p>

                 <p class="mars-top">
                   <span>
                   <Skeleton height="10" class="w-50 mar-rad"/>
                   </span>
                 </p>
                  
              </div>
            <div class="" class="mars-top">
              <div class="">
                <div class="">
                  <span >
                    <Skeleton height="10" class="w-80 mar-rad"/>
                  </span>
              </div>
              </div>
             <div class="pro-price mars-top">
               <p>
                <strong>
                  <Skeleton height="10" class="w-30"/>
                </strong> 
                </p>
             </div>
           
            <div class="product-short-desc">
              <Skeleton height="150" class="w-80 mar-rad"/>
            </div>

            <div class="details-cart-part">
              <div class="form-group">
                <button class="dbutton addcart btn-overlay" type="submit">
                 <Skeleton height="30" class="w-30 mar-rad"/>
               </button>

                <a class="addtcompare btn-overlay"
                >
                   <Skeleton height="30" class="w-30 mar-rad"/>
                </a>

              </div>
            </div>

          </div>
          </div>

          <div class="productdetails-info" v-else>
            <p class="dproduct-name">{{details.proName}}</p>
              <div class="pro-code">
                 <p>
                   Product Code:
                  <span v-if="details.proCode" class="com_color">
                   {{ details.proCode }} </span>
                   <span v-else class="com_color">{{details.id}}</span>
                 </p>
                 <p>
                   <span>Brand:</span>
                   <span v-if="details.brand" class="com_color">{{ details.brand.brandName }}</span>
                   <span v-else class="com_color">N/A</span>
                 </p>
              </div>
              <div class="share-box">
              <div class="share-flex">
                <div class="share-title">Availability: <span v-if="details.proQuantity > 0" class="green_color">In Stock</span>
                <span v-else class="red_color">Stock Out</span></div>
              </div>
              
            </div>
             <div class="pro-price" v-if="details.proQuantity >= 1">
               <p><strong>৳ {{ Number(details.proNewprice).toLocaleString() }}</strong> <span v-if="details.proOldprice">{{ Number(details.proOldprice).toLocaleString() }} ৳</span></p>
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
                    <button class="dbutton addcart btn-overlay" type="submit">Buy Now</button>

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

            <div class="share_area">
             <!--  <p>Share</p> -->
              <div class="share_icon">

                <ShareNetwork
                  v-for="network in networks"
                  :network="network.network"
                  :key="network.network"
                  :style="{backgroundColor: network.color}"
                  :url="'https://youthit.com.bd/details/'+details.slug"
                >
                <i :class="network.icon"></i>
                <span>{{ network.name }}</span>
                </ShareNetwork>

              </div>
            </div>

          </div>
        </div>


      </div>
    </div>
  </div>
</div>
<div class="product-desc-box">
  <div class="container">
    <div class="row">
      <div class="col-lg-9 col-md-12">
        <div class="description-nav">
              <ul class="desc-nav-ul">
                <li class="active">
                  <a href="#specification" v-smooth-scroll="{ duration: 1000, offset: -150 }" target="_self">Specification</a>
                </li>
                <li class="">
                  <a href="#description" v-smooth-scroll="{ duration: 1000, offset: -150 }" target="_self">Description</a>
                </li>
                <li>
                  <a href="#question" v-smooth-scroll="{ duration: 1000, offset: -150 }" target="_self">Questions ({{comments.length}})</a>
                </li>
                <li>
                  <a href="#writeReview" v-smooth-scroll="{ duration: 1000, offset: -150 }" target="_self">Reviews ({{reviews.length}}) </a>
                </li>
              </ul>
            </div>

        <section id="specification" class="details-action-box">
          <div class="section-head">
            <h2>Specification</h2>
          </div>
          <div class="description-content" v-html="details.specification">
            {{ details.specification }}
          </div>
        </section>

        <section id="description" class="details-action-box">
          <div class="section-head">
            <h2>Description</h2>
          </div>
          <div class="description-content" v-html="details.proDescription">
            {{ details.proDescription }}
          </div>
        </section>

        <section id="question" class="details-action-box">
          <div class="section-head">
            <div class="title">
              <h2>Questions ({{comments.length}})</h2>
              <p>Have question about this product? Get specific details about this product from expert.</p>
            </div>
            <div class="action">
              <div v-if="isLoggedIn">
                <button type="button" class="details-action-btn question-btn btn-overlay" data-toggle="modal" data-target="#questionModal">
                  Ask Question
                </button>
              </div>
              <div v-else>
                <nuxt-link to="/customer/login" class="details-action-btn question-btn">
                  Ask Question
                </nuxt-link>
              </div>
            </div>
          </div>
          <div id="questions" class="question-content">
            <div>
              <div class="modal fade" id="questionModal" tabindex="-1" role="dialog" aria-labelledby="questionModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="questionModalLabel">Ask Question</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <form @submit.prevent="newcomment" class="commentform" v-if="isLoggedIn">
                        <input type="hidden" name="product_id" v-model="commentForm.product_id=details.id" />
                        <div class="form-group">
                          <label for="">Product Name</label>
                          <input class="form-control" type="text" :value="details.proName" disabled />
                        </div>
                        <div class="form-group">
                          <label>Your comments</label>
                          <textarea cols="8" class="from-control" v-model="commentForm.comment" name="comment"></textarea>
                        </div>
                        <div class="form-group">
                          <button type="submit">Submit</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>

              <div class="product-comments" v-if="comments.length > 0">
                <div class="question-item" v-for="(comment, index) in comments">
                  <div class="question">
                    <strong>Q</strong><span style="font-weight: 600;"> {{comment.comment}}</span>
                    <p style="font-weight: normal;">
                      <span>{{comment.created_by}}</span>
                    </p>
                  </div>
                  <div class="answer">
                    <strong>Ans: <span> no answer</span></strong>
                    <p style="font-weight: normal;">
                      -
                      <span></span>
                    </p>
                  </div>
                </div>
              </div>
              <div class="empty-content" v-else>
                <i class="fa fa-comment-dots"></i>
                <p class="empty-text">There are no questions asked yet. Be the first one to ask a question.</p>
              </div>
            </div>
          </div>
        </section>

        <section id="writeReview" class="details-action-box">
          <div class="section-head">
            <div class="title">
              <h2>Reviews ({{reviews.length}})</h2>
              <p>Get specific details about this product from customers who own it.</p>
            </div>
            <div class="action">
              <div v-if="isLoggedIn">
                <button type="button" class="details-action-btn review-btn btn-overlay" data-toggle="modal" data-target="#reviewModal">
                  Write a Review
                </button>
              </div>
              <div v-else>
                <nuxt-link to="/customer/login" class="details-action-btn review-btn">
                  Write a Review
                </nuxt-link>
              </div>
            </div>
          </div>


          <div id="reviews" class="review-content">
            <div>
              <div class="modal fade" id="reviewModal" tabindex="-1" role="dialog" aria-labelledby="reviewModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="reviewModalLabel">Write a Review</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <form @submit.prevent="review" enctype="multipart/form-data">
                        <input type="hidden" name="product_id" v-model="reviewForm.product_id=details.id" />
                        <div class="form-group">
                          <label for="ratting">Select Ratting</label>
                          <select name="ratting" v-model="reviewForm.ratting" class="form-control border-1">
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                          </select>
                        </div>
                        <div class="form-group">
                          <label for="review">Your Review Message</label>
                          <textarea class="form-control" v-model="reviewForm.review" name="review" id="" rows="5"></textarea>
                        </div>
                        <div class="form-group">
                          <label>Image</label>
                          <input type="file" accept="*" class="form-control" name="image" />
                        </div>
                        <div class="form-group">
                          <input type="submit" value="submit review" class="btn btn-success" />
                        </div>
                      </form>
                    </div>

                  </div>
                </div>
              </div>
            </div>

            <div>
              <div class="person-review" v-if="reviews.length > 0">
                <div class="review" v-for="(review, index) in reviews">
                  <div class="review-img">
                    <img :src="$config.baseURL+review.rcustomer.image" />
                  </div>
                  <div class="review-text">
                    <ul>
                    <li v-if="review.ratting == 1 ">
                      <i class="fa fa-star"></i>
                    </li>
                    <li v-if="review.ratting >=2 && review.ratting < 1">
                      <i class="fa fa-star"></i>
                      <i class="fa fa-star"></i>
                    </li>
                    <li v-if="review.ratting >=3 && review.ratting < 2 ">
                      <i class="fa fa-star"></i>
                      <i class="fa fa-star"></i>
                      <i class="fa fa-star"></i>
                    </li>
                    <li v-if="review.ratting >=4 && review.ratting < 3 ">
                      <i class="fa fa-star"></i>
                      <i class="fa fa-star"></i>
                      <i class="fa fa-star"></i>
                      <i class="fa fa-star"></i>
                    </li>
                    <li v-if="review.ratting >=5 ">
                      <i class="fa fa-star"></i>
                      <i class="fa fa-star"></i>
                      <i class="fa fa-star"></i>
                      <i class="fa fa-star"></i>
                      <i class="fa fa-star"></i>
                    </li>
                  </ul>
                  <h4>By {{review.rcustomer.fullName}}</h4>
                  <p>{{review.review}}</p>
                  </div>
                </div>
              </div>
              <div class="empty-content">
                <i class="fa fa-clipboard-list"></i>
                <p class="empty-text">This product has no reviews yet. Be the first one to write a review.</p>
              </div>
            </div>


          </div>
        </section>
      </div>
      <div class="col-lg-3 col-md-12">
        <div class="detail-related-box">
          <div class="detail-related-title">
            <h3>Related Product</h3>
          </div>
          <div class="detail-related-flex" v-if="loading">
            <div class="product-item" v-for="(product,index) in 6">
              <div class="product-inner rel_product">
                <div class="product-img">
                  <nuxt-link to="">
                    <Skeleton height="80" class="w100 mar-rad"/>
                  </nuxt-link>
                </div>
                <div class="product-info">
                  <h4 class="">
                    <nuxt-link to="">
                      <Skeleton height="30" class="w100 mar-rad"/>
                    </nuxt-link>
                  </h4>
                  <div class="product-price">
                    <span class="price-new">
                      <Skeleton height="30" class="w-80 mar-rad"/>
                    </span>
                    
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="detail-related-flex" v-else>
            <div class="product-item" v-for="(product,index) in products">
              <div class="product-inner rel_product">
                <div class="product-img rel_pro_img">
                  <nuxt-link :to="'/details/'+product.slug">
                    <img :src="$config.baseURL +product.image.image" alt="" />
                   
                  </nuxt-link>
                </div>
                <div class="product-info">
                  <h4 class="product-name">
                    <nuxt-link :to="'/details/'+product.slug">
                      {{ product.proName }}
                    </nuxt-link>
                  </h4>
                  <div class="product-price" v-if="product.proQuantity >= 1">
                    <span class="price-new">{{ Number(product.proNewprice).toLocaleString() }}৳</span>
                    <span class="price-old" v-if="product.proOldprice">{{ Number(product.proOldprice).toLocaleString() }}৳</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
 
</div>

  </div>
</template>
<script>
  import Form from "vform";
  import { AddToCart, AddToWishlist, AddToCompare } from "~/mixins.js/global";

  export default {
    components: {
      AddToCart,
      AddToCompare,
      AddToWishlist,
    },
    data: () => ({
      productForm: new Form({
        quantity: "",
        product_id: "",
      }),
      reviewForm: new Form({
        product_id: "",
        ratting: "",
        review: "",
        image: "",
      }),
      commentForm: new Form({
        product_id: "",
        comment: "",
      }),
      details: {},
      image: {},
      quantity: 1,
      reviews: {},
      comments: {},
      category: [],
      images: [],
      sresult: false,
      activeImage: 0,
      products: [],
      star: 5, // default star
      ratingdescription: [
        {
          text: "Poor",
          class: "star-poor",
        },
        {
          text: "Below Average",
          class: "star-belowAverage",
        },
        {
          text: "Average",
          class: "star-average",
        },
        {
          text: "Good",
          class: "star-good",
        },
        {
          text: "Excellent",
          class: "star-excellent",
        },
      ],
      hasresults: true,
      hasdescription: true,
      starsize: "lg", //[xs,lg,1x,2x,3x,4x,5x,6x,7x,8x,9x,10x],
      maxstars: 5,
      disabled: false,
      loading:true,
      zoonindex: null,
      galimages:{},

      networks: [
        { network: 'facebook', icon: 'fab fa-facebook-f', color: '#1877f2' },
        { network: 'linkedin', icon: 'fab fa-linkedin', color: '#007bb5' },
        { network: 'twitter', icon: 'fab fa-twitter', color: '#1da1f2' },
        
        { network: 'whatsapp', icon: 'fab fa-lg fa-whatsapp', color: '#25d366' },
        { network: 'Email', icon: 'fas fa-lg fa-envelope', color: '#bd081c' },
      ],


    }),
    head() {
      return {
        title: this.details.proName,
        meta: [
          {
            hid: 'og:title',
            name: 'og:title',
            content: this.details.proName,
          },
          {
            hid: 'og:url',
            name: 'og:url',
            content: 'https://youthit.com.bd/api/v1'+this.$route.fullPath,
          },
          {
            hid: 'og:type',
            name: 'og:type',
            content: 'website',
          },
          {
            hid: 'og:site_name',
            name: 'og:site_name',
            content: this.details.proName,
          },
          {
            hid: 'og:description',
            name: 'og:description',
            content: this.details.proDescription.replace(/<[^>]*>?/gm, ""),
          },
          {
            hid: 'og:image',
            name: 'og:image',
            content: 'https://youthit.com.bd/backend/'+this.image.image,
          },
          {
            hid: 'og:updated_time',
            name: 'og:updated_time',
            content: 'https://youthit.com.bd/backend/'+this.details.updated_at,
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
            content: this.details.proName ,
          },
          {
            hid: "og-image-type",
            property: "og:image:type",
            content: "image/jpeg",
          },
           {
            hid: "og-image-secure_url",
            property: "og:image:secure_url",
            content: 'https://youthit.com.bd/backend/'+this.image.image,
          },
        {
          hid: `twitter:card`,
          property: "twitter:card",
          content: "summary_large_image",
        },

        {
          hid: `twitter:url`,
          property: "twitter:url",
          content: 'https://youthit.com.bd/api/v1'+this.$route.fullPath,
        },

        {
          hid: `twitter:image`,
          property: "twitter:image",
          content: 'https://youthit.com.bd/backend/'+this.image.image,
        },

        {
          hid: `twitter:title`,
          property: "twitter:title",
          content: this.details.proName,
        },
        {
          hid: `keywords`,
          property: "keywords",
          content: this.details.proName,
        },
        {
          hid: `author`,
          property: "author",
          content: "Youth IT",
        },
        {
          hid: `brand_name`,
          property: "brand_name",
          content: "Youth IT",
        },

        {
          hid: `twitter:description`,
          property: "twitter:description",
          content: this.details.proDescription.replace(/<[^>]*>?/gm, ""),
        },
        {
          hid: `keywords`,
          property: "keywords",
          content: this.details.proName,
        },
        ],
      }
    },
    async fetch(){
      const response = await this.$axios.get('/api/v1/details/'+this.$route.params.slug)
        this.details = response.data.productdetails;
        this.image = response.data.image;
        this.images = response.data.images;
        this.products = response.data.products;
        this.category = response.data.category;
        this.galimages = response.data.galimages;
        this.loading = false;
    },
    async asyncData({$axios, params}) {
      let response = await $axios.get(`/api/v1/details/${params.slug}`)
      let image    = response.data.image;
      let details = response.data.productdetails;
      let images = response.data.images;
      let products = response.data.products;
      let category = response.data.category;
      let galimages = response.data.galimages;
      return {
        details
      }
    },
    methods: {

     zoomactive() {
      this.zoonindex=1;
     },

      increment() {
        this.quantity++;
      },
      decrement() {
        if (this.quantity > 1) {
          this.quantity--;
        }
      },
      loadProducts() {
        let slug = this.$route.params.slug;
        this.$axios.get("/api/v1/product-reviews/" + slug).then((response) => {
          this.reviews = response.data.reviews;
        });
        this.$axios.get("/api/v1/product-comments/" + slug).then((response) => {
          this.comments = response.data.comments;
        });
        localStorage.setItem("pageback", 'yes');
      },
      async addtocart() {
        const response = await this.$axios.post("/api/v1/add-to-cart",this.productForm,).then((response) => {
          if (response.data.status == "success") {
            this.$store.dispatch("getCartitems");
            this.$store.dispatch("detailsProduct", response.data);
            this.$toast.success("Add to cart successfully."
            );
            this.$router.push({ path: "/checkout" });
          } else {
            this.$toast.error( "Not added something wrong.");
          }
        });
      },
      async review() {
        const response = await this.$axios
          .post("/api/v1/customer/product/review", this.reviewForm,{
            headers: {
              Authorization: "Bearer " + localStorage.getItem("token"),
            },
          })
          .then((response) => {
            if (response.data.status == "success") {
              this.reviews = response.data.reviews;
              this.$toast.success("Review submit successfully",
              );
              this.reviewForm.reset();
              document.getElementById('reviewModal').click();
            } else {
              this.$toast.error("Not added something wrong.");
            }
          });
      },
      async newcomment() {
        const response = await this.$axios
          .post("/api/v1/customer/product/comment", this.commentForm,{
            headers: {
              Authorization: "Bearer " + localStorage.getItem("token"),
            },
          })
          .then((response) => {
            if (response.data.status == "success") {
              this.comments.push(response.data.comment);
              this.$toast.success("Comment submit successfully");
              this.commentForm.reset();
              document.getElementById('questionModal').click();
            } else {
              this.$toast.error("Not added something wrong.");
            }
          });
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
      isLoggedIn() {
        return this.$store.state.token;
      },
     
    },
    mounted() {
      this.loadProducts();
    },
    mixins: [AddToCart, AddToWishlist, AddToCompare],
  };
</script>
