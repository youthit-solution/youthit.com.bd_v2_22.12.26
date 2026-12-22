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
                                <li><nuxt-link to="/customer/editprofile">Edit Profile</nuxt-link></li>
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
            
            <section class="customer-profile">
                <div class="row justify-content-center">
                    <div class="col-sm-12">
                        <h3 class="account-info-title">My Account Information</h3>
                    </div>
                    <div class="col-lg-5 col-md-5 col-sm-5">
                        <div class="cprofile-details">
                            <form @submit.prevent="profileUpdate" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" class="form-control" v-model="EditProfile.fullName=customer.fullName" name="fullName" />
                                    <div v-if="EditProfile.errors.has('fullName')" v-html="EditProfile.errors.get('fullName')" />
                                </div>
								<div class="form-group d-none">
									<label>Phone</label>
									<input type="text"  class="form-control" name="phoneNumber" v-model="EditProfile.phoneNumber=customer.phoneNumber">
									<div v-if="EditProfile.errors.has('phoneNumber')" v-html="EditProfile.errors.get('phoneNumber')" />
								</div>
								<div class="form-group d-none">
									<label>Email</label>
									<input type="text"  class="form-control" name="email" v-model="EditProfile.email=customer.email">
									<div v-if="EditProfile.errors.has('email')" v-html="EditProfile.errors.get('email')" />
								</div>                                
                                <!-- /.form-group -->
                                <div class="form-group">
                                    <label for="district">District *</label>
                                    <select class="form-control district" name="district_id" id="district" @change="selectdist()" v-model="EditProfile.district_id">
                                        <option value="">Select District</option>
                                        <option v-for="(district,index) in districts" :value="district.id">{{district.name}}</option>
                                    </select>
                                    <div v-if="EditProfile.errors.has('district_id')" v-html="EditProfile.errors.get('district_id')" />
                                </div>
                                <!-- /.form-group -->
                                <div class="form-group">
                                    <label for="area">Area *</label>
                                    <select class="form-control" @change="selectarea()" v-model="EditProfile.area_id" name="area_id" id="area">
                                        <option value="">Select Area</option>
                                        <option v-for="area in areas" :key="area.id" :value="area.id">{{area.area}}</option>
                                    </select>
                                    <div v-if="EditProfile.errors.has('area_id')" v-html="EditProfile.errors.get('area_id')" />
                                </div>
                                <!-- /.form-group -->
                                <div class="form-group">
                                    <label>Address</label>
                                    <textarea class="form-control" name="address" v-model="EditProfile.address=customer.address"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Image</label>
                                    <input type="file" v-on:change="onFileChange" class="form-control" name="image" />
                                    <img :src="EditProfile.image=customer.image" alt="" style="width: 50px; height: 50px; border-radius: 50%; margin-top: 5px;" />
                                </div>
                                <div class="form-group">
                                    <input type="submit" class="btn btn-success" value="Save Change" />
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>

<script>
    import Form from "vform";
    export default {
        components: {
        },
        data: () => ({
            customer: {},
            EditProfile: new Form({
                fullName: "",
      			phoneNumber: '',
      			email: '',
                district_id: "",
                area_id: "",
      			address: '',
            }),            
            areas: [],
            districts: [],
            image: null,
            url: null,
        }),
        methods: {
            loadData() {
                this.$axios.get("/api/v1/customer/profile/edit?token=" + localStorage.getItem("token")).then((response) => {
                    this.customer = response.data.customer;
                    this.EditProfile.district_id = response.data.customer.district_id;
                    this.EditProfile.area_id = response.data.customer.area_id;
                    this.areas = response.data.areas;
                });
            },
            loadDistricts() {
                this.$axios.get("api/v1/districts").then((response) => {
                    this.districts = response.data.districts;
                });
            },
            selectdist() {
                this.$axios.get("/api/v1/areas/" + this.EditProfile.district_id).then((response) => {
                    this.areas = response.data.areas;
                });
            },            
            selectarea() {
                this.$axios.get("/api/v1/shippingfee/" + this.EditProfile.area_id).then((response) => {
                    this.shippingfee = response.data.shippingfee.shippingfee;
                    localStorage.setItem("shippingfee", response.data.shippingfee.shippingfee);
                });
            },
            onFileChange(e) {
                this.image = e.target.files[0];
                this.url = URL.createObjectURL(e.target.files[0]);
            },
            async profileUpdate() {
                // file upload
                const fileConfig = {
                    headers: {
                        "Content-Type": "multipart/form-data",
                    },
                };
                let EditProfile = new FormData();
                EditProfile.append("image", this.image);
                EditProfile.append("fullName", this.EditProfile.fullName);
                EditProfile.append("phoneNumber", this.EditProfile.phoneNumber);
                EditProfile.append("email", this.EditProfile.email);
                EditProfile.append("address", this.EditProfile.address);
                EditProfile.append("district_id", this.EditProfile.district_id);
                EditProfile.append("area_id", this.EditProfile.area_id);
                const response = await this.$axios.post("/api/v1/customer/profile/update", this.EditProfile,{
                    headers: {
                        Authorization: "Bearer " + localStorage.getItem("token"),
                    },
                }).then((response) => {
                    if (response.data.status == "success") {
                        this.$toast.success("Your profile update successfully.");
                        this.$router.push({ path: "/customer/account" });
                    } else {
                        this.$toast.error("Your data process something wrong"
                        );
                    }
                });
            },
            logout() {
                this.$axios.post("/api/v1/customer/logout?token=" + localStorage.getItem("token")).then((response) => {
                    if (response.data.status == "success") {
                        this.$toast.success("You are Logout successfully.");
                        localStorage.removeItem("token");
                        this.$store.dispatch("Logout");
                        this.$router.push({ path: "/customer/login" });
                    } else {
                        this.$toast.error("Your token does not match.");
                    }
                });
            },
        },
        mounted() {
            this.loadData();
            this.loadDistricts();
        },
    };
</script>
