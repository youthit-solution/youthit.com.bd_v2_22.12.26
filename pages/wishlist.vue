<template>
    <div>
        <!--common html-->
        <div class="custom-breadcrumb">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <ul>
                            <li>
                                <nuxt-link to="/"><i class="fa fa-home"></i> Home</nuxt-link>
                            </li>
                            <li>
                                <a class="anchor"><i class="fa fa-angle-right"></i></a>
                            </li>
                            <li>
                                <a class="anchor">Shopping <i class="fa fa-angle-right"></i></a>
                            </li>
                            <li><a class="anchor">Wishlist</a></li>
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
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="thead-light">
                                        <th scope="col">Delete</th>
                                        <th scope="col">Image</th>
                                        <th scope="col">Product</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Cart</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="item in wishlist" :key="item.id">
                                        <td class="align-middle text-center">
                                            <button class="text-danger wishlist__btn" @click="RemoveToWishlist(item.product)"><i class="fa fa-times"></i></button>
                                        </td>
                                        <td class="align-middle text-center">
                                            <img :src="$config.baseURL + item.product.image.image" alt="" width="50" />
                                        </td>
                                        <td><nuxt-link :to="'/details/' + item.product.slug">{{item.product.proName}}</nuxt-link></td>
                                        <td>৳ {{item.product.proNewprice}}</td>
                                        <td class="text-left"><a @click="AddToCart(item.product)" class="btn btn-primary anchor">Add To Cart</a></td>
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
    import { AddToCart, AddToWishlist, AddToCompare, RemoveToWishlist } from "~/mixins.js/global";
    export default {
        components: {
            AddToCart,
            AddToWishlist,
            AddToCompare,
            RemoveToWishlist,
        },
        computed: {
            wishlist() {
                return this.$store.state.wishlist;
            },
        },
        mixins: [AddToCart, AddToWishlist, AddToCompare, RemoveToWishlist],
    };
</script>
