<template>
  <div>
    <div class="login-card-container">
      <div class="login-card-box">
        <div class="login-card-inner">
          <div class="login-card-header">
            <h1>create an account</h1>
          </div>
          <div class="login-card-body">
            <form @submit.prevent="login">
              <div class="login-form-inner">
                <div class="login-form-item">
                  <div class="login-item-left">
                    <i class="fa fa-user-alt"></i>
                  </div>
                  <div class="login-item-right">
                    <input type="text" name="fullName" v-model="registerForm.fullName" placeholder="Enter Your Full Name" :class="{ 'is-invalid': errors.fullName }"/>

                    <div v-if="errors.fullName && !registerForm.fullName" :class="{ 'is-error': errors.fullName }" v-html="errors.fullName[0]">
                    </div>

                  </div>
                  <!-- form group -->
                </div>
                <div class="login-form-item">
                  <div class="login-item-left">
                    <i class="fa fa-phone-alt"></i>
                  </div>
                  <div class="login-item-right">
                    <input type="number" minlength="11"  maxlength="11" pattern="0[0-9]+" name="phoneNumber" v-model="registerForm.phoneNumber" placeholder="Enter 11 Digit Mobile Number" :class="{ 'is-invalid': errors.phoneNumber }"/>

                    <div v-if="errors.phoneNumber && !registerForm.phoneNumber" :class="{ 'is-error': errors.phoneNumber }" v-html="errors.phoneNumber[0]">
                    </div>

                  </div>
                </div>
                <div class="login-form-item">
                  <div class="login-item-left">
                    <i class="fa fa-at"></i>
                  </div>
                  <div class="login-item-right">
                    <input type="email" name="email" v-model="registerForm.email" placeholder="Enter Your Email Address" :class="{ 'is-invalid': errors.email }"/>

                    <div v-if="errors.email && !registerForm.email" :class="{ 'is-error': errors.email }" v-html="errors.email[0]">
                    </div>
                  </div>
                  <!-- form group -->
                </div>
                <div class="login-form-item">
                  <div class="login-item-left">
                    <i class="fa fa-lock"></i>
                  </div>
                  <div class="login-item-right">
                    <input v-model="registerForm.password" type="password" name="password" placeholder="Enter Password" :class="{ 'is-invalid': errors.password }"/>

                    <div v-if="errors.password && !registerForm.password" :class="{ 'is-error': errors.password }" v-html="errors.password[0]">
                    </div>

                  </div>
                </div>
                <div class="login-form-item">
                  <div class="login-item-left">
                    <i class="fa fa-lock"></i>
                  </div>
                  <div class="login-item-right">
                    <input v-model="registerForm.confirmed" type="password" name="confirmed" placeholder="Enter Confirmed Password" :class="{ 'is-invalid': errors.password }"/>
                    <div v-if="errors.password && !registerForm.password" :class="{ 'is-error': errors.password }" v-html="errors.password[0]">
                    </div>
                  </div>
                </div>
                <div class="logreg_btn">
                <div class="login-form-submit">
                  <button type="submit">Register</button>
                </div>
               
                </div>

                <div class="login-form-already-account">
                  <p>Already Have an Account?</p>
                  <span>If you already have an account with us, please login at the</span>
                </div>
                <div class="logreg_btn">
                    <div class="login-form-submit log_submit">
                      <nuxt-link to="/customer/login">Sign In</nuxt-link>
                    </div>
                </div>
                
              </div>
              <!--login content end-->
              <!-- col end -->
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
    components: {},
    data: () => ({
      registerForm: new Form({
        fullName: "",
        phoneNumber: "",
        email: "",
        password: "",
        confirmed: "",
      }),
      errors:[],
    }),
    methods: {
      async login() {

        const response = await this.$axios.post("/api/v1/customer/register",this.registerForm).then((response) => {

          if (response.data.status == "success") {
            let verifyphone = response.data.verifyphone;
            let initpass = response.data.initpass;
            localStorage.setItem("verifyphone", verifyphone);
            localStorage.setItem("initpass", initpass);

          this.$toast.success("You are logged in successfully.");
          this.$store.dispatch("searchOff");
          this.$router.push({ path: "/customer/accountverify" });
          
          }else if(response.data.status == "validationfail") {
              this.errors = response.data.message;
            } else {
            this.$toast.error("Your credentials does not match");
          }


        });
      },
    },
  };
</script>
