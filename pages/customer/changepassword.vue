<template>
	 <div>
	 	<section class="account-breadcrumb">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="breadcrumb-text">                            
                            <ul>
                                <li class="active"><nuxt-link to="/"><i class="fa fa-home"></i></nuxt-link></li>
                                <li><a class="anchor">/</a></li>
                                <li><nuxt-link to="/customer/account">Account</nuxt-link></li>
                                <li><a class="anchor">/</a></li>
                                <li><nuxt-link to="/customer/changepassword">Change Password</nuxt-link></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb -->
	  	<div class="account-layout">
            <Accountheader></Accountheader>
            <Accountnavbar></Accountnavbar>
                        
        </div>
        <section class="customer-profile ">
            <div class="account-layout">
                <div class="row justify-content-center">
                	<div class="col-sm-12">
	                    <h3 class="account-info-title">Change Password </h3>                		
                	</div>
	               <div class="col-lg-5 col-md-5 col-sm-5">
	                    <div class="cprofile-details">
	                        <form @submit.prevent="passwordchange">
	                            <div class="form-group">
	                                <label for="old_password">Old Password</label>
	                                <input type="password" name="old_password" v-model="changePassword.old_password" class="form-control">
	                            </div>
	                            <!-- form group -->
	                            <div class="form-group">
	                                <label for="newPassword">New Password</label>
	                                <input type="password" name="new_password" v-model="changePassword.new_password" class="form-control">
	                               
	                            </div>
	                            <!-- form group -->
	                            <input class="login-sub mb-4 btn btn-info" type="submit" value="Submit">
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
	export default{
        components:{
        },
		data: () => ({
    	    changePassword: new Form({
                old_password: '',
                new_password: '',
    	    }),
	    }),
		methods:{
			async passwordchange () {
                const response = await this.$axios.post('/api/v1/customer/password/change', this.changePassword,{
                    headers:{
    		      		Authorization: 'Bearer '+localStorage.getItem('token')
    		      	}
                }).then(response=>{
                if(response.data.status=='success'){
		            this.$toast.success('Password change successfully.');
		            this.$router.push({ path:'/customer/account'});
		        }else{
		            this.$toast.error('Your Old Password does not match.'
		            );
		        }
		      })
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

		mounted(){
            
        }
	}
    

</script>