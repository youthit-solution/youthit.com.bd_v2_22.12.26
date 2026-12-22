<template>
  <div>
    <section class="account-breadcrumb">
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
                <li><nuxt-link to="/customer/orders">Orders</nuxt-link></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- breadcrumb -->
    <div class="account-layout container">
      
      <div class="account-navbar">
        <ul class="account-ul">
          <li>
            <nuxt-link to="/customer/orders">
              <i class="fa fa-list-alt"></i>
              <span>Orders</span>
            </nuxt-link>
          </li>
          <li>
            <nuxt-link to="/customer/trackform">
              <i class="fa fa-list-alt"></i>
              <span>Order Track</span>
            </nuxt-link>
          </li>
          <li>
            <nuxt-link to="/customer/editprofile">
              <i class="fa fa-user"></i>
              <span>Edit Profile</span>
            </nuxt-link>
          </li>
          <li>
            <nuxt-link to="/customer/changepassword">
              <i class="fa fa-lock"></i>
              <span>Change Password</span>
            </nuxt-link>
          </li>
          <li>
            <nuxt-link to="/customer/transaction">
              <i class="fa fa-money-check-alt"></i>
              <span>My Transactions</span>
            </nuxt-link>
          </li>
          <li>
            <a @click.prevent="logout" class="anchor">
              <i class="fa fa-sign-out-alt"></i>
              <span>Logout</span>
            </a>
          </li>
        </ul>
      </div>
    </div>
    <section class="customer-profile">
      <div class="account-layout container">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="account-details table-responsive">
              <h3 class="account-info-title">My Order </h3>
              <!-- <div class="no-order">  
                  <h5>“You Have Not Placed Any Order Yet”</h5>
              </div>  --> 
              <div class="order-cards" v-for="(order,index) in orders">
                <div class="order-card">
                  <div class="card-head">
                    <div class="left">
                      <div class="order-no">
                        <h4>Order #{{ order.trackingId }}</h4>
                      </div>
                      <div class="order-date">
                        <p>Date Added: {{ order.created_at }}</p>
                      </div>
                    </div>
                    <div class="right">
                      <i class="fa fa-check"></i>
                      <span>{{ order.ordertype.name }}</span>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="card-body-left" :class="{ 'active': activeIndex === index }">
                      <div v-for="(details, index) in order.orderdetails" class="order-item">
                        <div class="img-title">
                          <div class="img">
                            <img :src="details.image" alt="" />
                          </div>
                          <div class="title">
                            <h4>{{ details.productName }}</h4>
                          </div>
                        </div>
                        <div class="amount">
                          <span>{{ order.orderTotal }}৳</span>
                        </div>
                      </div>
                    </div>
                    <div class="card-body-right">
                      <div class="actions">
                        <nuxt-link :to="'/customer/orderdetails/' +order.orderIdPrimary" class="order-btn" title="Order Details">
                          view
                        </nuxt-link>
                      </div>
                    </div>
                  </div>
                  <span :class="{ 'active': activeIndex === index }" :key="order.id" @click="setActive(order, index)" v-if="order.orderdetails_count > 1" class="more-order-items">+ {{ order.orderdetails_count - 1 }} item(s)</span>
                  <span :class="{ 'active': activeIndex === index }" :key="order.id" @click="setActive(order, index)" v-if="order.orderdetails_count > 1" class="less-order-items">Show less item(s)</span>
                </div>
              </div> 
              <div class="order-cards no-order" v-if="orders.length == 0">
                <div class="order-card">
                  
                  <div class="card-body">
                    <div class="card-body-left d-flex" >
                      <div class="order-item">
                        <h5>“You Have Not Placed Any Order Yet”</h5>
                      </div>
                    </div>
                    <div class="card-body-right">
                      <div class="actions">
                        <nuxt-link to="/" class="order-btn" title="Order Details">
                          Go to Home Page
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
    </section>
  </div>
</template>
<script>
  export default {
    name: "order",
    middleware: "authenticated",
    components: {},
    data() {
      return {
        orders: [],
        customer: {},
        latestproduct: {},
        activeIndex: undefined,
      };
    },
    methods: {
      loadData() {
        this.$axios
          .get("/api/v1/customer/order", {
            headers: {
              Authorization: "Bearer " + localStorage.getItem("token"),
            },
          })
          .then((response) => {
            this.orders = response.data.orders;
            this.customer = response.data.customer;
            this.latestproduct = response.data.latestproduct;
            this.$store.dispatch("searchOff");
          });
      },
      setActive(order, index) {
        this.activeIndex = index;
      },
      logout() {
        this.$axios.post("/api/v1/customer/logout?token=" + localStorage.getItem("token")).then((response) => {
          if (response.data.status == "success") {
             this.$toast.success("You are logged Out successfully.");
              localStorage.removeItem("token");
              this.$store.dispatch("Logout");
              this.$store.dispatch("searchOff");
              this.$router.push({ path: "/" });
          } else {
            this.$toast.error("Your token does not match.");
          }
        });
      },
    },
    mounted() {
      this.loadData();
    },
  };
</script>
