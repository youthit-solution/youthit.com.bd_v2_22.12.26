<template>
  <div>
    <!--custom breadcrumb end-->

    <div class="login-card-container">
      <div class="login-card-box">
        <div class="login-card-inner">
          <div class="login-card-header">
            <h1>User Login</h1>
          </div>
          <div class="login-card-body">
            <form @submit.prevent="login">
              <div class="login-form-inner">
                <div class="login-form-item">
                  <div class="login-item-left">
                    <i class="fa fa-lock"></i>
                  </div>
                  <div class="login-item-right">
                    <input type="number" minlength="11"  maxlength="11" pattern="0[0-9]+"  name="phoneNumber" placeholder="Enter 11 Digit Mobile Number" v-model="loginForm.phoneNumber" :class="{ 'is-invalid': errors.phoneNumber }" />
                    <div v-if="errors.phoneNumber && !loginForm.phoneNumber" :class="{ 'is-error': errors.phoneNumber}" v-html="errors.phoneNumber[0]">
                  </div>
                  </div>
                  
                </div>
                <div class="login-form-item">
                  <div class="login-item-left">
                    <i class="fa fa-user"></i>
                  </div>
                  <div class="login-item-right">
                    <input type="password" placeholder="Enter Your Password" v-model="loginForm.password" :class="{ 'is-invalid': errors.password }"/>
                    <div v-if="errors.password && !loginForm.password" :class="{ 'is-error': errors.password }" v-html="errors.password[0]">
                     </div>
                  </div>
                </div>

                <div class="logreg_btn">
                  <div class="login-form-submit">
                    <button type="submit">Sign In</button>
                  </div>
                </div>
                <div class="login-form-already-account">
                  <p>Create a New Account?</p>
                </div>

                <div class="logreg_btn">
                  <div class="login-form-submit"> 
                    <nuxt-link to="/customer/register/">Register</nuxt-link>
                  </div>
                </div>

                <div class="login-forget-pass">
                  <nuxt-link to="/customer/forgetpassword/">Forgot Password?</nuxt-link>
                </div>
                
              </div>
            </form>
          </div>
        </div>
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
      loginForm: new Form({
        email: "",
        password: "",
      }),
      errors:[],
      showcart: false,
    }),
    methods: {
      async login() {
        
        const response = await this.$axios.post("/api/v1/customer/login",this.loginForm).then((response) => {
          if (response.data.status == "success") {
              let token = response.data.token;
              localStorage.setItem("token", token);
              token = localStorage.setItem("token", token);
              this.$toast.success("You are logged in successfully.");
              this.$store.dispatch("isLoggedIn");
              this.$store.dispatch("searchOff");
              if (this.cartItemCount > 0) {
                this.$router.push({ path: "/checkout" });
              }else {
                this.$router.push({ path: "/customer/account" });
              }
            }else if(response.data.status == "validationfail") {
              this.errors = response.data.message;
            }else {
              this.$toast.error("Your credentials not match");
            }
        });
      },
       loadData() {
         console.log('history',this.$route.back);
      },
    },
    computed: {
      cartItemCount() {
        return this.$store.getters.cartItemCount;
      },
    },
    mounted() {
      this.loadData();
     
    },
  };
</script>
