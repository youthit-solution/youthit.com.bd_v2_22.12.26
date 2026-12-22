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
                                <li><nuxt-link to="/customer/transaction">My Transactions</nuxt-link></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb -->
        <div class="account-layout container">
            <Accountheader></Accountheader>
            <Accountnavbar></Accountnavbar>           
        </div>
        
        <section class="customer-profile">
            <div class="account-layout container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="account-details table-responsive">
                            <h3 class="account-info-title">My Transactions</h3>
                            <table class="table table-bordered">
                                <thead class="text-white">
                                    <tr>
                                        <td>SL No</td>
                                        <td>Order Date</td>
                                        <td>Order No</td>
                                        <td>Total Price</td>
                                        <td>Payment Mode</td>
                                        <td>Transaction ID</td>
                                        <td>Sender Number</td>
                                        <td>Order Status</td>
                                        <td>Payment Status</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(transaction, index) in transactioninfo">
                                        <td>{{index + 1}}</td>
                                        <td>{{transaction.created_at}}</td>
                                        <td>#{{transaction.trackingId}}</td>
                                        <td>{{transaction.orderTotal}} BDT</td>
                                        <td class="text-capitalize">{{transaction.payment.paymentType}}</td>
                                        <td>{{transaction.payment.transectionId}}</td>
                                        <td>{{transaction.payment.senderId}}</td>
                                        <td>{{transaction.ordertype.name}}</td>
                                        <td class="text-capitalize">{{transaction.payment.paymentStatus}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
	</div>
</template>

<script>
export default {
    components:{
    },
    data() {
    	return {
    		transactioninfo: [],
    	}
    },
    methods: {
    	loadData() {
    		this.$axios.get('api/v1/customer/transaction', {
    			headers: {
    				Authorization: 'Bearer ' + localStorage.getItem('token')
    			}
    		}).then(response=> {
    			this.transactioninfo = response.data.transactioninfo
    		})
    	},
    },
    mounted() {
        this.loadData();
    }
}


</script>