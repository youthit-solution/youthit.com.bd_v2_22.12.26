<template>
	<div>
		<section class="pc-bulder-section" id="pc-builder-container">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-sm-10">
						<div class="pc-builder-head">
							<div class="row">
								<div class="col-sm-4">
									<div class="pc-logo">
										<nuxt-link to="/" v-for="(value,index) in logo" :key="index">
											<img :src="$config.baseURL +value.image" alt="" />
										</nuxt-link>
									</div>
								</div>
								<div class="col-sm-8">
									<div class="pc-builder-cart">
										<ul>
											<li><a @click="AllCartToCctv"><div v-html="$feathericons['shopping-bag'].toSvg()"></div> add to cart</a></li>
											<li v-if="isLoggedIn"><a @click="SaveCctv">
												<div v-html="$feathericons['save'].toSvg()"></div> save Cctv</a></li>
											<li v-else><nuxt-link to="/customer/login">
												<div v-html="$feathericons['save'].toSvg()"></div> save Cctv</nuxt-link></li>
											<li>
												<a class="anchor" @click="print">
													<div v-html="$feathericons['printer'].toSvg()"></div> print</a>
											</li>
											<li><a id="pc-builder-screenshot"><div v-html="$feathericons['image'].toSvg()" ></div> screenshot</a></li>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-10" id="printMe">
						<div class="pcbuilder-total">
							<div class="row">
								<div class="col-sm-6 col-8">
									<div class="pcbuilder-heading">
										<h6>CCTV Builder - Build Your Own CCTV - Youth IT</h6>
										<label for="checked"><input id="checked" type="checkbox" value="checked" v-model="checked"/> Hide Unconfigured Components</label>
									</div>
								</div>
								<div class="col-sm-6 col-4">
									<div class="pctotal-amount" v-if="totalamount">
										<h6><strong>{{Number(totalamount).toLocaleString()}} Tk</strong></h6>
										<p>{{totalqty}} items</p>
									</div>
									<div class="pctotal-amount" v-else>
										<h6><strong>0 Tk</strong></h6>
										<p>0 items</p>
									</div>
								</div>
							</div>
						</div>
						<div class="pc-builder-content">
							<div class="compontent-title">
								<p>Core Components</p>
							</div>
							<div class="component-item" v-for="(corecomponent,index) in corecomponents"  v-if="!checked || corecomponent.pcart">
								<div class="row" >
									<div class="col-sm-1 col-2">
										<div class="component-img" v-if="corecomponent.pcart">
											<img :src="$config.baseURL+corecomponent.pcart.image.image" alt="" style="width: 40px;height:40px">
										</div>
										<div class="component-img" v-else>
											<img :src="$config.baseURL+corecomponent.image" alt="" style="width: 40px;">
										</div>
									</div>
									<div class="col-sm-6 col-6">
										<div class="component-text">
											<h6>{{corecomponent.component_name}}</h6>
											<p v-if="corecomponent.pcart">{{corecomponent.pcart.product.proName}}</p>
											<p class="blank-component"v-else></p>
										</div>
									</div>
									<div class="col-sm-5 col-4">
									<div class="pc-builder-cart" v-if="corecomponent.pcart">
									<div class="quantity-part qty_part_inner">
                  <div class="quantity-part-input">

                    <span class="input-group-btn">
                      <a id="quantity-left" @click="DecrementToCctvbuilder(corecomponent.pcart)">
                        <i class="fa fa-minus"></i>
                      </a>
                    </span>
                    <input name="qty" class="input-number" min="1" :value="corecomponent.pcart.quantity"/>
                    <span class="input-group-btn">
                      <a @click="IncrementToCctvbuilder(corecomponent.pcart)" id="quantity-right">
                        <i class="fa fa-plus"></i>
                      </a>
                    </span>
                  </div>
                </div>
											
											<ul>
												<li><p>{{Number(corecomponent.pcart.product.proNewprice*corecomponent.pcart.quantity).toLocaleString()}} Tk</p></li>
												<li><button @click="RemoveToCctvbuilder(corecomponent.pcart)"><div v-html="$feathericons['x'].toSvg()"></div></button></li>
												<li><nuxt-link :to="'/cctvbuilder/'+corecomponent.id" class="change-btn"><div v-html="$feathericons['refresh-ccw'].toSvg()"></div></nuxt-link></li>
											</ul>
										</div>
										<div class="component-action" v-else>
											<ul>
												<li><nuxt-link :to="'/cctvbuilder/'+corecomponent.id" class="change-btn">Choose</nuxt-link></li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="pc-builder-content">
							<div class="compontent-title">
								<p>Peripherals & Others</p>
							</div>
							<div class="component-item" v-for="(peripheralscomponent,index) in peripheralscomponents"  v-if="!checked || peripheralscomponent.pcart">
								<div class="row">
									<div class="col-sm-1 col-2">
										<div class="component-img" v-if="peripheralscomponent.pcart">
											<img :src="$config.baseURL+peripheralscomponent.pcart.image.image" alt="" style="width: 40px;height:40px" >
										</div>
										<div class="component-img" v-else>
											<img :src="$config.baseURL+peripheralscomponent.image" alt="" style="width: 40px;">
										</div>
									</div>
									<div class="col-sm-6 col-6">
										<div class="component-text">
											<h6>{{peripheralscomponent.component_name}}</h6>
											<p v-if="peripheralscomponent.pcart">{{peripheralscomponent.pcart.product.proName}}</p>
											<p class="blank-component"v-else></p>
										</div>
									</div>
									<div class="col-sm-5 col-4">
										<div class="pc-builder-cart" v-if="peripheralscomponent.pcart">
											<div class="quantity-part qty_part_inner">
                  <div class="quantity-part-input">

                    <span class="input-group-btn">
                      <a id="quantity-left" @click="DecrementToCctvbuilder(peripheralscomponent.pcart)">
                        <i class="fa fa-minus"></i>
                      </a>
                    </span>
                    <input name="qty" class="input-number" min="1" :value="peripheralscomponent.pcart.quantity"/>
                    <span class="input-group-btn">
                      <a @click="IncrementToCctvbuilder(peripheralscomponent.pcart)" id="quantity-right">
                        <i class="fa fa-plus"></i>
                      </a>
                    </span>
                  </div>
                </div>
                
											<ul>
												<li><p>{{Number(peripheralscomponent.pcart.product.proNewprice).toLocaleString()}} Tk</p></li>
												<li><button @click="RemoveToCctvbuilder(peripheralscomponent.pcart)"><div v-html="$feathericons['x'].toSvg()"></div></button></li>
												<li><nuxt-link :to="'/cctvbuilder/'+peripheralscomponent.id" class="change-btn"><div v-html="$feathericons['refresh-ccw'].toSvg()"></div></nuxt-link></li>
											</ul>
										</div>
										<div class="component-action" v-else>
											<ul>
												<li><nuxt-link :to="'/cctvbuilder/'+peripheralscomponent.id" class="change-btn">Choose</nuxt-link></li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div id="printsection" v-show="isPrint">
					<div class="row justify-content-center">
						<div class="col-sm-12">
							  <div class="youthit-pad" style="position: relative; width: 1000px;margin: 0 auto;height:1480px;background:transparent !important">
							  	<img src="~/assets/images/youthit-pad.jpeg" alt="" style="width:100%">
							  	<div class="pcbuilder-table" style="position: absolute; top: 0;left: 0;right: 0;padding: 0 25px;margin-top:320px;background:transparent !important">
							  	<table class="table table-bordered" style="background:transparent !important">
							  		<thead>
							  			<tr>
							  				<td style="background:#00205E !important;color:#fff !important">Component</td>
							  				<td style="background:#00205E !important;color:#fff !important">Product Name</td>
							  				<td style="background:#00205E !important;color:#fff !important">Price</td>
							  			</tr>
							  		</thead>
							  		<tbody style="background:transparent !important">
							  			<tr style="background:transparent !important;" v-for="(value,index) in corecomponents">
							  			<td style="background:transparent !important;padding:15px">{{value.component_name}}</td>
											<td style="background:transparent !important;padding:15px"><p v-if="value.pcart">{{value.pcart.product.proName}}</p></td>
							  			<td style="background:transparent !important;padding:15px"><p v-if="value.pcart">{{value.pcart.product.proNewprice}} </p></td>
							  		</tr>
							  		<tr style="background:transparent !important;" v-for="(value,index) in peripheralscomponents">
							  			<td style="background:transparent !important;padding:15px">{{value.component_name}}</td>
											<td style="background:transparent !important;padding:15px"><p v-if="value.pcart">{{value.pcart.product.proName}}</p></td>
							  			<td style="background:transparent !important;padding:15px"><p v-if="value.pcart">{{value.pcart.product.proNewprice}}</p></td>
							  		</tr>
							  		<tr style="background:transparent !important;">
							  			<td style="background:transparent !important;padding:15px" colspan="2" class="text-right"> Total</td>
							  			<td style="background:transparent !important;padding:15px">{{totalamount}} Tk</td>
							  		</tr>
							  		</tbody>
							  	</table>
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
  import { RemoveToCctvbuilder,AllCartToCctv,SaveCctv,IncrementToCctvbuilder,DecrementToCctvbuilder} from "~/mixins.js/global";
  export default {
    name: "Default",
    components: {
          RemoveToCctvbuilder,
          AllCartToCctv,
    	},
    data: () => ({
      logo: [],
      corecomponents: [],
      peripheralscomponents: [],
      output: null,
      totalamount: {},
      totalqty: {},
      checked: false,
      isPrint: false,
    }),
    methods: {
      loadData() {
        this.$axios.get("/api/v1/logo").then((response) => {
          this.logo = response.data.logo;
        });
        this.$axios.get("/api/v1/cctv-builder").then((response) => {
          this.corecomponents = response.data.corecomponents;
          this.peripheralscomponents = response.data.peripheralscomponents;
          this.totalamount = response.data.totalamount;
          this.totalqty = response.data.totalqty;
          this.$store.dispatch("searchOff");
        });
      },
      print () {
      	this.$htmlToPaper('printsection');
      },

    },
    mounted() {
      this.loadData();
      $('#pc-builder-screenshot').on('click',function(){
        html2canvas(document.querySelector("#pc-builder-container")).then(canvas => {
        var a = document.createElement('a');
        
        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
        a.download = 'cctv-builder-' + getRandomString(10) + '.jpg';
        a.click();
        });
      });

      function getRandomString(length) {
      var randomChars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
      var result = '';
      for ( var i = 0; i < length; i++ ) {
      result += randomChars.charAt(Math.floor(Math.random() * randomChars.length));
      }
      return result;
      }
    },
    computed:{
        pccart(){
          return this.$store.state.pccart;
        },
        isLoggedIn(){
            return this.$store.state.token;
        }
    },
    mixins: [RemoveToCctvbuilder,AllCartToCctv,SaveCctv,IncrementToCctvbuilder,DecrementToCctvbuilder],
  };
</script>
