<template>
  <div>
    <section class="account-breadcrumb" style="margin-bottom: 0;">
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-12">
            <div class="breadcrumb-text">
              <ul>
                <li class="active">
                  <nuxt-link to="/"><i class="fa fa-home"></i></nuxt-link>
                </li>
                <li><a class="anchor">/</a></li>
                <li><nuxt-link to="/customer/account">Account</nuxt-link></li>
                <li><a class="anchor">/</a></li>
                <li><nuxt-link to="/customer/orders">Order History</nuxt-link></li>
                <li><a class="anchor">/</a></li>
                <li>Order Information</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- order details section -->
    <section class="order-details-section bg-gray">
      <div class="account-layout container">
        <div class="row">
          <div class="col-12 col-md-8">
            <div class="order-details">
              <div class="order-details-head">
                <h1>Order Information</h1>
                <span v-if="orderInfo.ordertype">{{ orderInfo.ordertype.name }}</span>
              </div>
              <div class="body">
                <div class="row">
                  <div class="address col-md-6">
                    <h5>Shipping Address</h5>
                    <address>
                    	<span v-if="orderInfo.shipping">{{ orderInfo.shipping.name }}</span>
                      <br />
                      <span v-if="orderInfo.shipping">{{ orderInfo.shipping.address }}</span>
                      <br />
                      <span v-if="orderInfo.shipping">{{ orderInfo.shipping.district.name }}</span>
                      <br />
                      <span v-if="orderInfo.shipping"> {{ orderInfo.shipping.area }}</span>
                     <br />
                      Bangladesh
                    </address>
                    <div class="telephone">
                      <span>Mobile:</span>
                      <span v-if="orderInfo.shipping">{{ orderInfo.shipping.phone }}</span>
                    </div>
                  </div>
                  <div class="order-summary col-md-6">
                    <h5>Order Summary</h5>
                    <table class="table">
                      <tbody>
                        <tr>
                          <td class="text-left">Sub-Total</td>
                          <td class="text-right" v-if="orderInfo.shipping">{{ (Number(orderInfo.orderTotal)+ Number(orderInfo.discount)) - orderInfo.shipping.shippingfee }}৳</td>
                        </tr>
                        <tr>
                          <td class="text-left">Home Delivery</td>
                          <td class="text-right" v-if="orderInfo.shipping">{{ orderInfo.shipping.shippingfee }}৳</td>
                        </tr>
                        <tr>
                          <td class="text-left">Total</td>
                          <td class="text-right" v-if="orderInfo.shipping">{{ (Number(orderInfo.orderTotal)+ Number(orderInfo.discount)) + Number( orderInfo.shipping.shippingfee) }}৳</td>
                        </tr>
                        <tr v-if="orderInfo.discount">
                          <td class="text-left">Discount</td>
                          <td class="text-right" >{{ orderInfo.discount }}৳</td>
                        </tr>
                        <tr class="paid">
                          <td class="text-left">Paid</td>
                          <td class="text-right green" v-if="orderInfo.payment"><span v-if="orderInfo.payment.paymentStatus = 'paid' ">{{ orderInfo.orderTotal }}৳</span><span v-else>{{ orderInfo.bkashFee }}৳</span></td>
                        </tr>
                        <tr class="due">
                          <td class="text-left">Due</td>
                          <td class="text-right red" v-if="orderInfo.payment"><span v-if="orderInfo.payment.paymentStatus = 'paid' ">0৳</span><span v-else>{{ orderInfo.orderTotal}}৳</span></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <h5 class="product-title">Products</h5>
              <div class="product-table table-responsive">
                <table class="table table-bordered cart-item-table">
                  <thead>
                    <tr>
                      <th>Image</th>
                      <th>Product Name</th>
                      <th>Quantity</th>
                      <th>Total</th>
                    </tr>
                  </thead>

                  <tbody>
                    <tr v-for="(value,index) in orderInfo.orderdetails">
                      <td>
                        <img :src="$config.baseURL +value.image.image" alt="" />
                      </td>
                      <td class="text-left">
                        <h6>{{ value.productName.substring(0,80) }}</h6>
                      </td>
                      <td>
                        <p>{{ value.productQuantity }}</p>
                      </td>
                      <td>
                        <h6>{{ value.productPrice * value.productQuantity }}৳</h6>
                      </td>
                    </tr>
                  </tbody>
                  
                </table>
              </div>
              <div class="text-right order-details-btn">
                <nuxt-link class="btn-overlay" to="/customer/orders">
                  <i class="fa fa-arrow-left"></i> Back
                </nuxt-link>
              </div>
             
            </div>
          </div>
          <div class="col-12 col-md-4 mb-4 mb-sm-2">
            <div class="order-details-history">
              <h3>Order History</h3>
              <h4>Order No: #{{ orderInfo.trackingId }}</h4>
              <div class="histories">
                <div class="history" v-for="(value, index) in notes">
                  <h5>{{ value.note }}</h5>
                  <span>
                    <span>{{ value.updated_at }}</span>
                    <span>{{ value.created_at }}</span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
  export default {
    components: {},
    data() {
      return {
        logo: {},
        orderInfo: [],
        notes: [],
      };
    },
    methods: {
      loadData() {
        let id = this.$route.params.orderIdPrimary;
        this.$axios
          .get("/api/v1/customer/order/invoice/" + id, {
            headers: {
              Authorization: "Bearer " + localStorage.getItem("token"),
            },
          })
          .then((response) => {
            this.orderInfo = response.data.orderInfo;
          });
        this.$axios.get("/api/v1/logo").then((response) => {
          this.logo = response.data.logo;
        });
        this.$axios
          .get("/api/v1/customer/order/note/" + id, {
            headers: {
              Authorization: "Bearer " + localStorage.getItem("token"),
            },
          })
          .then((response) => {
            this.notes = response.data.notes;
          });
      },
    },
    mounted() {
      this.loadData();
    },
  };
</script>
