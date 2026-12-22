<template>
    <div>
        <section class="account-breadcrumb" v-if="isLoggedIn">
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
                                <li><nuxt-link to="/customer/trackform">Track Order</nuxt-link></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb -->
        <div class="account-layout container">
            <Accountheader v-if="isLoggedIn"></Accountheader>
            <Accountnavbar v-if="isLoggedIn"></Accountnavbar>
            <div class="row justify-content-center mb-5 mt-5">
                <h2 class="track-form-title col-12 text-center">Order Track Form</h2>
                <div class="col-lg-4 col-md-4 col-sm-4">
                    <div class="trackform">
                        <form @submit.prevent="track">
                            <div class="form-group">
                                <label for="phoneNumber"><span>*</span> Phone Number</label>
                                <input type="text" name="phoneNumber" v-model="trackForm.phoneNumber" class="form-control" required />
                                <div v-if="trackForm.errors.has('phoneNumber')" v-html="trackForm.errors.get('phoneNumber')" />
                            </div>
                            <!-- form group -->
                            <div class="form-group">
                                <label for="trackId"><span>*</span> Order No</label>
                                <input type="text" name="trackId" v-model="trackForm.trackId" class="form-control" required />
                                <div v-if="trackForm.errors.has('trackId')" v-html="trackForm.errors.get('trackId')" />
                            </div>
                            <button type="submit">Submit</button>
                        </form>
                    </div>
                    <!--login content end-->
                </div>
                <!-- col end -->
            </div>
        </div>
    </div>
</template>
<script>
    import Form from "vform";

    export default {
        components: {
        },
        data: () => ({
            trackForm: new Form({
                trackId: "",
                phoneNumber: "",
            }),
        }),
        methods: {
            async track() {
                // let trackForm = new FormData();
                const response = await this.$axios.post("/api/v1/track/order", this.trackForm).then((response) => {
                    console.log(response.data.orderinfo);
                    let trackId = response.data.orderinfo.trackingId;
                    if (response.data.status == "success") {
                        this.$router.push({ path: "/customer/trackresult/" +  trackId });
                    } else {
                        this.$toast.error('Your order track ID doesn"t match.');
                    }
                });
            },
        }, 
        computed: {
            isLoggedIn() {
                return this.$store.state.token;
            },
        },
    };
</script>
