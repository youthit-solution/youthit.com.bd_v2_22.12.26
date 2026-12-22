<template>
	<div>
		<!--common html-->
        <div class="custom-breadcrumb">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <ul>
	                        <li><nuxt-link to="/"><i class="fa fa-home"></i> Home</nuxt-link></li>
	                        <li><a class="anchor"><i class="fa fa-angle-right"></i></a></li>
	                        <li><a class="anchor">Shopping <i class="fa fa-angle-right"></i></a></li>
	                        <li><a class="anchor">Compare</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!--custom breadcrumb end-->
         <section class="productarea section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="show-cart-body">
                            <table class="table table-bordered table-responsive-sm compare-table">
                                <tbody v-if="compare.length > 0">
                                    <tr>
                                        <th>Remove compare</th>
                                        <td v-for="item in compare" :key="item.id">
                                            
                                            <button class="btn btn-danger btn-sm" @click="RemoveToCompare(item.product)">
                                                Remove
                                                <i class="fa fa-times"></i>
                                            </button>                                                
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Image</th>
                                        <td v-for="item in compare" :key="item.id">
                                            <img :src="$config.baseURL + item.product.image.image" style="width: 50px max-height:50px;" class="show-cart-image" alt="" />                  
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Title</th>
                                        <td v-for="item in compare" :key="item.id">
                                            <nuxt-link :to="'details/'+item.product.slug" target="_blank">{{ item.product.proName}}</nuxt-link>                           
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Price</th>
                                        <td v-for="item in compare" :key="item.id">
                                            ৳ {{item.product.proNewprice}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Availability</th>
                                        <td v-for="item in compare" :key="item.id">
                                            <span v-if="item.product.proQuantity > 0"> In Stock</span> <span v-else> Stock Out</span>
                                            
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Add to Cart</th>
                                        <td v-for="item in compare" :key="item.id">
                                            <button @click="AddToCart(item.product)"  class="btn btn-primary btn-sm">Add To Cart</button>
                                        </td>
                                    </tr>
                                </tbody>
                                <tbody v-else>
                                    <tr>
                                        <td>No items to be compared</td>
                                    </tr>
                                </tbody>
                            </table>
                             </div>
                        </div>
                    </div>
                 <!--row end-->
            </div>
        </section>
        <!--productarea end-->
	</div>
</template>

<script>
    import {RemoveToCompare,AddToCart}  from "~/mixins.js/global";
    export default {
        computed:{
            compare(){
                return this.$store.state.compare;
            }
        },
        mixins : [RemoveToCompare,AddToCart],
    }
</script>