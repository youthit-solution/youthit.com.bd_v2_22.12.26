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
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- breadcrumb -->
    <!-- account menu items -->
    <div class="account-menu account-layout">
      <div class="account-item">
        <nuxt-link to="/customer/orders">
          <i class="fa fa-list-alt"></i>
          <span class="name">Orders</span>
        </nuxt-link>
      </div>
      <div class="account-item">
        <nuxt-link to="/customer/trackform">
          <i class="fa fa-truck-moving"></i>
          <span class="name">Track Orders</span>
        </nuxt-link>
      </div>
      <div class="account-item">
        <nuxt-link to="/customer/editprofile">
          <i class="fa fa-user"></i>
          <span class="name">Edit Profile</span>
        </nuxt-link>
      </div>
      <div class="account-item">
        <nuxt-link to="/customer/changepassword">
          <i class="fa fa-lock"></i>
          <span class="name">Change Password</span>
        </nuxt-link>
      </div>
      <div class="account-item">
        <nuxt-link to="/customer/transaction">
          <i class="fa fa-money-check-alt"></i>
          <span class="name">Your Transactions</span>
        </nuxt-link>
      </div>
      <div class="account-item">
        <nuxt-link to="/customer/savepc">
          <i class="fa fa-laptop"></i>
          <span class="name">Save Pc Builder</span>
        </nuxt-link>
      </div>
      <div class="account-item">
        <nuxt-link to="/customer/savecctv">
          <i class="fa fa-camera"></i>
          <span class="name">Save Cctv Builder</span>
        </nuxt-link>
      </div>
      <div class="account-item">
        <a class="anchor" @click.prevent="logout">
          <i class="fa fa-sign-out-alt"></i>
          <span class="name">Logout</span>
        </a>
      </div>
    </div>
  </div>
</template>
<script>
import Form from "vform";
  export default {
    middleware:'authenticated',
    data() {
      return {
        customer: {},
      };
    },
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
          });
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
