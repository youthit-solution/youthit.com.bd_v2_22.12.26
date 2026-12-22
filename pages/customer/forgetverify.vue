<template>
  <div class="log_reg_section my-4">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-sm-5">
          <div class="login-content">
            <div class="signin-form">
              <h2 class="login-title">Forget password verify</h2>
              <form @submit.prevent="forgetreset">
                <div class="form-group">
                  <label for="token">Verify Token</label>
                  <input
                    type="text"
                    name="token"
                    v-model="resetforgetForm.token"
                    class="form-control"
                  />
                  <div
                    v-if="resetforgetForm.errors.has('token')"
                    v-html="resetforgetForm.errors.get('token')"
                  />
                </div>
                <!-- form group -->
                <div class="form-group">
                  <label for="password">New Password</label>
                  <input
                    type="password"
                    name="password"
                    v-model="resetforgetForm.password"
                    class="form-control"
                  />
                  <div
                    v-if="resetforgetForm.errors.has('password')"
                    v-html="resetforgetForm.errors.get('password')"
                  />
                </div>
                <!-- form group -->
                <div class="form-group">
                  <label for="confirm_password">Confirm Password</label>
                  <input
                    type="password"
                    name="confirm_password"
                    v-model="resetforgetForm.confirm_password"
                    class="form-control"
                  />
                  <div
                    v-if="resetforgetForm.errors.has('confirm_password')"
                    v-html="resetforgetForm.errors.get('confirm_password')"
                  />
                </div>
                <!-- form group -->
                <div class="form-group">
                  <input class="login-sub my-4" type="submit" value="Submit">
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>


<script>
import Form from "vform";
export default {
  data: () => ({
    resetforgetForm: new Form({
      token: "",
      password: "",
      confirm_password: "",
    }),
  }),
  methods: {
    async forgetreset() {
      const response = await this.$axios
        .post("/api/v1/customer/forget-password/reset", this.resetforgetForm, {
          headers: {
            customerphone: localStorage.getItem("customerphone"),
          },
        })
        .then((response) => {
          if (response.data.status == "success") {
            localStorage.removeItem("customerphone");
            let token = response.data.token;
            localStorage.setItem("token", token);
            token = localStorage.setItem("token", token);
            this.$toast.success("You are logged in successfully.");
            this.$store.dispatch("isLoggedIn");
            this.$store.dispatch("searchOff");
            this.$router.push({ path: "/customer/account" });
          } else {
            this.$toast.error("Your token not match.");
          }
        });
    },
  },
};
</script>