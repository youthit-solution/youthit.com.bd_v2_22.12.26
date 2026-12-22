<template>
	<div>
        <!--custom breadcrumb end-->
        <section class="section-padding">
           <div class="container-fluid">
             <div class="row">
              <div class="col-sm-4"></div>
               <div class="col-lg-4 col-md-4 col-sm-4">
                    <div class="login-content">
                        <h2 class="login-title">Forget Password </h2>
                        <form @submit.prevent="forget">
                            <div class="form-group">
                                <label for="phoneNumber">Phone Number</label>
                                <input type="text" name="phoneNumber" v-model="forgetForm.phoneNumber" class="form-control">
                                <div v-if="forgetForm.errors.has('phoneNumber')" v-html="forgetForm.errors.get('phoneNumber')" />
                            </div>
                            <!-- form group -->
                            <input class="login-sub mb-4" type="submit" value="Submit">
                        </form>
                    </div>
                    <!--login content end-->
                </div>
                <!-- col end -->
             </div>
           </div>
        </section>
	</div>
</template>
<script>
import Form from 'vform'
export default {
	components: {
    },
  data: () => ({
    forgetForm: new Form({
      email: '',
    }),
  }),
  methods: {
    async forget () {
      const response = await this.$axios.post('/api/v1/customer/forget-password',this.forgetForm).then(response=>{
        if(response.data.status=='success'){
            let customerphone = response.data.customerphone;
            localStorage.setItem('customerphone',customerphone);
            this.$toast.success("Please check your phone number.");
            this.$router.push({ path: "/customer/forgetverify" });
        }else{
            this.$toast.error("Your mobile number does not found");
        }
      })
    }
  }
}
</script>