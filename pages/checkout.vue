<template>
  <div>
    <section></section>
    <section class="productarea section-padding">
      <div class="container">
        <form @submit.prevent="checkout">
          <div class="row light_bg">
            <div class="col-sm-4">
              <div class="checkout-card">
                <div class="customer-info-header">
                  <h2 class="mb-0">
                    Shipping Address
                  </h2>
                </div>

                <div class="checkout-card-body row">
                  <div class="col-sm-12">
                    <div class="form-group">
                      <label for="fullName">Full Name *</label>
                      <input type="text" class="form-control" placeholder="Your Name*" name="fullName" v-model="checkoutForm.fullName=customer.fullName" id="fullName" :class="{ 'is-invalid': errors.fullName }"/>

                      <div v-if="errors.fullName && !checkoutForm.fullName" :class="{ 'is-error': errors.fullName}" v-html="errors.fullName[0]">
                     </div>


                    </div>
                  </div>
                  <div class="col-sm-12">
                    <div class="form-group">
                      <label for="phoneNumber">Phone Number *</label>
                      <input type="number" minlength="11"  maxlength="11" pattern="0[0-9]+" class="form-control" placeholder="Enter 11 Digit Mobile Number" v-model="checkoutForm.phoneNumber=customer.phoneNumber" name="phoneNumber" id="phoneNumber" :class="{ 'is-invalid': errors.phoneNumber }"/>

                      <div v-if="errors.phoneNumber && !checkoutForm.phoneNumber" :class="{ 'is-error': errors.phoneNumber}" v-html="errors.phoneNumber[0]">
                     </div>

                    </div>
                  </div>
                  <!-- phone number ends -->
                  <div class="col-sm-12">
                    <div class="form-group">
                      <label for="district">District *</label>

                      <select class="form-control district" name="district" id="district" @change="selectdist()" v-model="checkoutForm.district" :class="{ 'is-invalid': errors.district }">
                        <option value="">Select District</option>
                        <option :selected="district.id == customer.district_id ? true : false" v-for="(district,index) in districts" :value="district.id">{{district.name}}</option>
                      </select>

                      <div v-if="errors.district && !checkoutForm.district" :class="{ 'is-error': errors.district}" v-html="errors.district[0]">
                      </div>

                    </div>
                  </div>
                  <!-- /.form-group -->

                  <div class="col-sm-12">
                    <div class="form-group">
                      <label for="area">Area *</label>
                      <select class="form-control" @change="selectarea()" v-model="checkoutForm.area" name="area" id="area" :class="{ 'is-invalid': errors.area }">
                        <option value="">Select Area</option>
                        <option v-for="area in areas" :key="area.id" :value="area.id">{{area.area}}</option>
                      </select>

                      <div v-if="errors.area && !checkoutForm.area" :class="{ 'is-error': errors.area}" v-html="errors.area[0]">
                      </div>

                    </div>
                  </div>
                  <!-- /.form-group -->

                  <div class="col-sm-12">
                    <div class="form-group">
                      <label for="address">Full Address *</label>
                      <textarea type="text" class="form-control" name="address" v-model="checkoutForm.address=customer.address" id="address" placeholder="Your Address*" :class="{ 'is-invalid': errors.address }"></textarea>
                      <div v-if="errors.address && !checkoutForm.address" :class="{ 'is-error': errors.address}" v-html="errors.address[0]">
                      </div>
                    </div>
                  </div>
                  <!-- /.form-group -->
                  <div class="col-sm-12">
                    <div class="form-group">
                      <label for="note">Note (optional)</label>
                      <textarea type="text" v-model="checkoutForm.note" class="form-control note_area" name="note" id="note" placeholder="Note"></textarea>
                    </div>
                  </div>
                  <!-- /.form-group -->
                </div>
              </div>
            </div>
            <!-- col-7 end -->
            <div class="col-sm-8">
              <div class="payment-container">
                <div class="payment-method-grid">
                  <div class="payment-method-box">
                    <div class="payment-header">
                      <h3>Payment Method</h3>
                    </div>
                    <div class="payment-body">
                      <p class="method-select">Select a Payment Method</p>
                      <label for="cod" class="cbutton">
                        <input type="radio" id="cod" value="cod" class="paymentoption" v-model="checkoutForm.paymentType" name="paymentType" :class="{ 'is-invalid': errors.paymentType }"/>
                        Cash On Delivery
                        <div v-if="errors.paymentType && !checkoutForm.paymentType" :class="{ 'is-error': errors.paymentType}" v-html="errors.paymentType[0]">
                      </div>
                      </label>

                      <label for="bkash" class="bbutton">
                        <input type="radio" id="bkash" value="bkash" class="paymentoption" name="paymentType" v-model="checkoutForm.paymentType" :class="{ 'is-invalid': errors.paymentType }"/>
                        Bkash
                        <img src="public/frontEnd/images/pbkash.png" />

                        <div v-if="errors.paymentType && !checkoutForm.paymentType" :class="{ 'is-error': errors.paymentType}" v-html="errors.paymentType[0]">
                      </div>
                      </label>
                      <label for="roket" class="rbutton">
                        <input type="radio" id="roket" value="roket" class="paymentoption" name="paymentType" v-model="checkoutForm.paymentType" :class="{ 'is-invalid': errors.paymentType }"/> Roket
                        <img src="public/frontEnd/images/procket.png" alt="" style="width: 50px;" />
                        <div v-if="errors.paymentType && !checkoutForm.paymentType" :class="{ 'is-error': errors.paymentType}" v-html="errors.paymentType[0]">
                      </div>
                      </label>
                      <label for="nagad" class="nbutton">
                        <input type="radio" id="nagad" value="nagad" class="paymentoption" name="paymentType" v-model="checkoutForm.paymentType" :class="{ 'is-invalid': errors.paymentType }"/> Nagad
                        <img src="public/frontEnd/images/pnagad.png" alt="" />
                        <div v-if="errors.paymentType && !checkoutForm.paymentType" :class="{ 'is-error': errors.paymentType}" v-html="errors.paymentType[0]">
                      </div>
                      </label>
                    </div>
                  </div>
                  <div class="payment-info-box">
                    <div class="payment-header">
                      <h3>Payment Info</h3>
                    </div>
                    <div class="payment-body">
                      <div class="none-method">
                        <p>Select a Payment Method</p>
                      </div>
                      <div class="codform">
                        <div class="form-group">
                          <p>Inside Dhaka Full Cash On Delivery . If your address is outside Dhaka, you only need to bKash the delivery charge of amount in advance.</p>
                        </div>
                      </div>
                      <div class="bkashform">
                        <p>Follow these steps for bKash payment</p>
                        <p>01. Go to your bKash Mobile Menu by dialing *247#</p>
                        <p>02. Choose “Send Money”</p>
                        <p>03. Enter The bKash Account Number 01401 400 800</p>
                        <p>04. Enter Your amount</p>
                        <p>05. Enter a reference 1234</p>
                        <p>07. Now enter your bKash Mobile Menu PIN to confirm</p>
                        <div class="form-group">
                          <input type="text" class="form-control" name="bsenderId" value="" placeholder="Enter Mobile Number" v-model="checkoutForm.senderId" />
                        </div>
                        <div class="form-group">
                          <input type="text" class="form-control" name="btransectionId" value="" placeholder="Enter Transection ID" v-model="checkoutForm.transectionId" />
                        </div>
                      </div>

                      <div class="roketform">
                        <p>Follow these steps for Rocket payment</p>
                        <p>01. Go to your Rocket mobile menu by dialing *322#</p>
                        <p>02. Choose “Send Money”</p>
                        <p>03. Enter The Roket Account Number 01401 400 800</p>
                        <p>04. Enter Your amount</p>
                        <p>05. Enter a reference 1234</p>
                        <p>07. Now enter your roket mobile menu PIN to confirm</p>
                        <div class="form-group">
                          <input type="text" class="form-control" name="rsenderId" value="" placeholder="Enter Mobile Number" v-model="checkoutForm.senderId" />
                        </div>
                        <div class="form-group">
                          <input type="text" class="form-control" name="rtransectionId" value="" placeholder="Enter Transection ID" v-model="checkoutForm.transectionId" />
                        </div>
                      </div>

                      <div class="nagadform">
                        <p>Follow these steps for Nagad payment</p>
                        <p>01. Go to your Nagad Mobile Menu by dialing *167#</p>
                        <p>02. Choose “Send Money”</p>
                        <p>03. Enter The Nagad Account Number 01401 400 800</p>
                        <p>04. Enter Your amount</p>
                        <p>05. Enter a reference 1234</p>
                        <p>07. Now enter your Nagad Mobile Menu PIN to confirm</p>
                        <div class="form-group">
                          <input type="text" class="form-control" name="nsenderId" value="" placeholder="Enter Mobile Number" v-model="checkoutForm.senderId" />
                        </div>
                        <div class="form-group">
                          <input type="text" class="form-control" name="ntransectionId" value="" placeholder="Enter Transection ID" v-model="checkoutForm.transectionId" />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="voucher-coupon">
                <div class="row">
                  <!-- <div class="col-sm-6">
                    <form class="voucher-form">
                      <div class="form-group voucher-text">
                        <input type="text" name="" placeholder="Gift Voucher" id="" />
                      </div>
                      <div class="form-group voucher-submit">
                        <button type="submit">Apply</button>
                      </div>
                    </form>
                  </div> -->
                  <div class="col-sm-6">
                    <form class="coupon-form" @submit.prevent="coupon">
                      <div class="form-group coupon-text">
                        <input type="text" name="coupon" placeholder="Enter Coupon Code" v-model="couponForm.couponcode" />
                      </div>
                      <div class="form-group coupon-submit">
                        <button type="submit">Apply</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

              <div class="cart-checkout-box">
                <div class="payment-header">
                  <h3>Order Overview</h3>
                </div>
                <div class="table-responsive">
                  <table class="table table-bordered cart-item-table">
                    <thead>
                      <tr>
                        <th>Product Name</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Remove</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="item in cart" :key="item.product.id">
                        <td class="text-left">
                          <h6><nuxt-link :to="'/details/'+item.product.slug"> {{item.product.proName.substring(0,80)}}</nuxt-link></h6>
                        </td>
                        <td>
                          <p>{{item.product.proNewprice}}৳</p>
                        </td>
                        <td>
                          <div class="quantity-part qty_part_inner">
                            <div class="quantity-part-input">

                              <span class="input-group-btn">
                                  <button
                                    type="button"
                                    class="quantity-left-minus hove_btn"
                                    @click="
                                      DecrementToCart(
                                        item.product,
                                        item.id
                                      )
                                    "
                                    v-if="item.quantity > 1"
                                  >
                                    <i class="fa fa-minus"></i>
                                  </button>
                                  <button type="button" class="quantity-left-minus" v-else disabled>
                                    <i class="fa fa-minus"></i>
                                  </button>
                                </span>

                              <input name="qty" class="input-number" min="1" :value="item.quantity"/>
                              <span class="input-group-btn">
                                  <button
                                    type="button"
                                    @click="
                                      IncrementToCart(
                                        item.product,
                                        item.id
                                      )
                                    "
                                    class="quantity-right-plus hove_btn"
                                  >
                                    <i class="fa fa-plus"></i>
                                  </button>
                                </span>

                            </div>
                          </div>
                      
                        </td>
                        <td>
                          <h6>{{item.product.proNewprice*item.quantity}}৳</h6>
                        </td>
                        <td>
                          <a class="delete-icon remove_icon" @click="RemoveToCart(item.product, item.id)">
                            <i class="far fa-trash-alt"></i>
                          </a>
                        </td>

                      </tr>
                    </tbody>
                  </table>
                </div>

                <div class="cart-checkout-body">
                  <div class="checkout-table table-responsive">
                    <table class="table table-bordered checkout-item-table">
                      <tbody>
                        <tr>
                          <td class="text-right"><strong>Sub-Total:</strong></td>
                          <td class="text-right cart-amount">{{ cartTotalPrice }}৳</td>
                        </tr>
                        <tr>
                          <td class="text-right"><strong>Delivery Charge:</strong></td>
                          <td class="text-right cart-amount">{{ shippingfee }}৳</td>
                        </tr>
                        <tr>
                          <td class="text-right"><strong>Discount:</strong></td>
                          <td class="text-right cart-amount">{{Number(discount) }}৳</td>
                        </tr>
                        <tr>
                          <td class="text-right"><strong>Total:</strong></td>
                          <td class="text-right cart-amount">{{ (Number(cartTotalPrice) + Number(shippingfee))- Number(discount) }}৳</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <!--row end-->
            <div class="col-sm-12 mt-4">
              <div class="row">
                <div class="pcondition col-sm-8 col-12 text-left">
                  <label for="terms" class="" style="text-align: left;">
                    <input type="checkbox" id="terms" class="paymentoption" name="terms" required="" checked /> I have read and agree to the website <nuxt-link :to="'/more/terms-and-condition'">terms and conditions</nuxt-link>,
                    <nuxt-link :to="'more/privacy-&-security-policy'">privacy policy</nuxt-link> and <nuxt-link :to="'more/shipping-&-replacement'">return and refund policy</nuxt-link>*
                  </label>
                </div>
                <div class="form-group col-sm-4 col-12 text-right">
                  <button type="submit" class="btn-order btn-overlay">Confirm Order</button>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </section>
    <!--productarea end-->
  </div>
</template>

<script>
  import Form from "vform";
  import $ from "jquery";
  import { RemoveToCart, IncrementToCart, DecrementToCart } from "~/mixins.js/global";
  export default {
    middleware:'authenticated',
     components: {
    },
    data: () => ({
      checkoutForm: new Form({
        paymentType: "",
        fullName: "",
        phoneNumber: "",
        district: "",
        area: "",
        address: "",
        note: "",
        senderId: "",
        transectionId: "",
      }),
      couponForm: new Form({
        couponcode: "",
      }),
      errors:[],
      customer: {},
      areas: [],
      quantity: 1,
      shippingfee: localStorage.getItem("shippingfee") ? localStorage.getItem("shippingfee") : 0,
      discount: localStorage.getItem("discount") ? localStorage.getItem("discount") : 0,
      showcart : false,
    }),


    methods: {
      loadData() {
        this.$axios
          .get("/api/v1/customer/account", {
            headers: {
              Authorization: "Bearer " + localStorage.getItem("token"),
            },
          })
          .then((response) => {
            this.customer = response.data.customer;
            console.log('customer',this.customer);
            this.checkoutForm.district = response.data.customer.district_id;
            this.checkoutForm.area = response.data.customer.area_id;
            this.areas = response.data.areas;
            this.shippingfee = response.data.shippingfee;
            localStorage.setItem("shippingfee", response.data.shippingfee);
            this.$store.dispatch("searchOff");
          });
      },
      districts() {
        this.$axios.get("api/v1/districts").then((response) => {
          this.districts = response.data.districts;
        });
      },
      selectdist() {
        this.$axios.get("/api/v1/areas/" + this.checkoutForm.district).then((response) => {
          this.areas = response.data.areas;
          console.log(this.areas);
        });
      },
      // areas() {
      //     axios.get("/api/v1/areas").then((response) => {
      //         this.areas = response.data.areas;
      //     });
      // },
      selectarea() {
        this.$axios.get("/api/v1/shippingfee/" + this.checkoutForm.area).then((response) => {
          this.shippingfee = response.data.shippingfee.shippingfee;
          localStorage.setItem("shippingfee", response.data.shippingfee.shippingfee);
        });
      },
      async checkout() {
        if (this.$store.state.token) {
          const response = await this.$axios
            .post("/api/v1/customer/order/save", this.checkoutForm,{
              headers: {
                Authorization: "Bearer " + localStorage.getItem("token"),

                shippingfee: localStorage.getItem("shippingfee") ? localStorage.getItem("shippingfee") : 0,
                discount: localStorage.getItem("discount") ? localStorage.getItem("discount") : 0,
              },
            })
            .then((response) => {
              if (response.data.status == "success") {
                this.$toast.success("Your order place successfully.");
                this.$store.dispatch("getCartitems");
                localStorage.removeItem("discount");
                this.$router.push({ path: "/customer/orders" });
              } else if (response.data.status == "transactionerror") {
                this.$toast.error("Fill up Transaction ID or Sender ID properly."
                );
              }else if(response.data.status == "validationfail") {
              this.errors = response.data.message;
            } else {
                this.$toast.error("Order place failed");
              }
            });
        } else {
          this.$router.push({ path: "/customer/login" });
        }
      },
      async coupon() {
        const response = await this.$axios
          .post("/api/v1/customer/coupon-apply", this.couponForm, {
              headers: {
                  cartamount: this.cartTotalPrice,
              },
          })
          .then((response) => {
              if (response.data.status == "success") {
                  let discount = response.data.amount;
                  let couponcode = response.data.couponcode;
                  localStorage.setItem("discount", discount);
                  localStorage.setItem("couponcode", couponcode);
                  this.discount = discount;
                  this.$toast.success("Your coupon code applied");
              } else if (response.data.status == "expaire") {
                  this.$toast.error("Your coupon code expaire");
              } else if (response.data.status == "lowamount") {
                  this.$toast.error("Your purchase amount is low");
              } else {
                  this.$toast.error("Your coupon code is invalid");
              }
          });
      },
      loadScript() {
        $(".codform").hide();
        $(".bkashform").hide();
        $(".nagadform").hide();
        $(".roketform").hide();

        $(".paymentoption").on("click", function () {
          var id = $(this).val();
          var area = $(".area").val();
          if ((id, area)) {
            $.ajax({
              type: "GET",
              url: "https://youthit.com.bd/payment-charge/" + id + "/" + area,
              dataType: "html",
              success: function (response) {
                $(".paymentCharge").html(response);
              },
            });
          }
          if (id == "cod") {
            $(".codform").show();
            $(".bkashform").hide();
            $(".nagadform").hide();
            $(".roketform").hide();
            $(".none-method").hide();
          } else if (id == "bkash") {
            $(".codform").hide();
            $(".roketform").hide();
            $(".nagadform").hide();
            $(".none-method").hide();
            $(".bkashform").show();
          } else if (id == "roket") {
            $(".codform").hide();
            $(".bkashform").hide();
            $(".nagadform").hide();
            $(".none-method").hide();
            $(".roketform").show();
          } else if (id == "nagad") {
            $(".codform").hide();
            $(".bkashform").hide();
            $(".roketform").hide();
            $(".none-method").hide();
            $(".nagadform").show();
          } else if (id == "") {
            $(".codform").show();
            $(".bkashform").hide();
            $(".nagadform").hide();
            $(".roketform").hide();
          }
        });
        $(".cbutton").on("click", function () {
          $(this).addClass("active");
          $(".bbutton").removeClass("active");
          $(".rbutton").removeClass("active");
          $(".nbutton").removeClass("active");
        });
        $(".bbutton").on("click", function () {
          $(this).addClass("active");
          $(".cbutton").removeClass("active");
          $(".rbutton").removeClass("active");
          $(".nbutton").removeClass("active");
        });
        $(".rbutton").on("click", function () {
          $(this).addClass("active");
          $(".cbutton").removeClass("active");
          $(".bbutton").removeClass("active");
          $(".nbutton").removeClass("active");
        });
        $(".nbutton").on("click", function () {
          $(this).addClass("active");
          $(".cbutton").removeClass("active");
          $(".bbutton").removeClass("active");
          $(".rbutton").removeClass("active");
        });
      },
    },
    mounted() {
      this.districts();
      // this.areas();
      this.loadData();
      this.loadScript();
    },
   
    computed: {
     

      cart() {
        return this.$store.state.cart;
      },
      cartItemCount() {
        return this.$store.getters.cartItemCount;
      },
      cartTotalPrice() {
        return this.$store.getters.cartTotalPrice;
      },
    },
    mixins: [RemoveToCart, IncrementToCart, DecrementToCart],
  };
</script>
