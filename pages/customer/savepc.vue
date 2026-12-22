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
                <li><nuxt-link to="">My Save Pc</nuxt-link></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- breadcrumb -->
    <div class="account-layout container">
      <Accountheader></Accountheader>
    </div>
    <!-- account menu items -->
    <div class="save-pc-section">
      <div class="container">
        <div class="row">
          <div class="col-sm-12">
            <div class="spcbuilder-title">
                <h4>My Save PC Builder</h4>
            </div>
            <div class="pc-item-inner" v-for="(pclist,index) in pclists">
              <div class="save-pcbutton"> 
                  <ul>
                    <li><a @click="SavePcToCart(pclist.id)" class="sp-btn-cart">Add To Cart</a></li>
                    <li><a @click="SavePcToRemove(pclist.id)" class="sp-btn-delete">Delete</a></li>
                  </ul>
              </div>  
              <div class="spcbuilder-item">
                <div class="pc-builder-heading">
                  <h5>Pc Item - #{{pclist.id}}</h5>
                </div>
                <div class="spc-components">
                  <h6>Core Components</h6>
                  <table class="table table-bordered">
                    <thead>
                    </thead>
                    <tbody>
                      <tr v-for="(corecomponent,index) in pclist.coresavepc">
                        <td>{{corecomponent.component.component_name}}</td>
                         <td>{{corecomponent.product.proName}}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="spc-components">
                  <h6>Peripherals Components</h6>
                  <table class="table table-bordered">
                    <thead>
                    </thead>
                    <tbody>
                      <tr v-for="(perifcomponent,index) in pclist.perisavepc">
                        <td>{{perifcomponent.component.component_name}}</td>
                        <td>{{perifcomponent.product.proName}}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
 import { SavePcToCart,SavePcToRemove} from "~/mixins.js/global";
import Form from "vform";
  export default {
    middleware:'authenticated',
    components: {
          SavePcToCart,SavePcToRemove
      },
    data() {
      return {
        pclists: [],
        corecomponents: [],
        peripheralscomponents: [],
      };
    },
    methods: {
      loadData() {
        this.$axios.get("/api/v1/customer/save-pcinfo", {
            headers: {
              Authorization: "Bearer " + localStorage.getItem("token"),
            },
          }).then((response) => {
            this.pclists = response.data.pclists;
            console.log('pclist',this.pclists);
          });
      },
    },
    mounted() {
      this.loadData();
    },
    mixins: [SavePcToCart,SavePcToRemove],
  };
</script>
