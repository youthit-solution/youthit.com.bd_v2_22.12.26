export const state = () => ({
    cart: [],
    wishlist: [],
    compare: [],
    token: '',
    cartToggle: false,
});
export const mutations = {
    ADD_TO_CART(state, { product, quantity, product_size, id }) {
        let productInCart = state.cart.find(item => {
            return item.product.id == product.id && item.id === id;
        });
        if (productInCart) {
            productInCart.quantity++;
            return;
        }
        state.cart.push({
            product, quantity, product_size, id
        });
    },
    CART_TOGGLE(state) {
        state.cartToggle = true;
    },
    CLOSE_TOGGLE(state) {
        state.cartToggle = false;
    },
    SET_CART(state, cartItems) {
        state.cart = cartItems;
    },
    ADD_TO_WISHLIST(state,{product,quantity}) {
        let wishlistCart = state.wishlist.find(item =>{
            return item.product.id == product.id;
        });
        state.wishlist.push({
            product,quantity    
        })
    },
    REMOVE_TO_WISHLIST (state, product) {
        state.wishlist = state.wishlist.filter(item => {
            return item.product.id !== product.id;
        })
    },
    REMOVE_TO_CART(state, { product, id }) {
        state.cart = state.cart.filter(item => {
           return item.product.id !==product.id;
        })
    },
    INCREMENT_TO_CART(state, { product }) {
        let productInCart = state.cart.find(item => {
            return item.product.id === product.id;
        });
        if (productInCart) {
            productInCart.quantity++;
            return;
        }
        state.cart.push({
            product, quantity
        })
    },
    DECREMENT_TO_CART(state, { product }) {
        let productInCart = state.cart.find(item => {
            return item.product.id === product.id;
        });
        if (productInCart) {
            productInCart.quantity--;
            return;
        }
        state.cart.push({
            product, quantity
        })
    },
    ADD_TO_COMPARE(state,{product,quantity}){
        let compareCart = state.compare.find(item =>{
            return item.product.id == product.id;
        });
        if(compareCart){
            compareCart.quantity++;
            return;
        }
        state.compare.push({
            product,quantity    
        })
    },
    SET_COMPARE  (state, compareItems) {
        state.compare = compareItems;
    },
     REMOVE_TO_COMPARE  (state, product){
        state.compare = state.compare.filter(item => {
            return item.product.id !==product.id;
        })
    },


    SET_POINTAMOUNT(state, pointamount) {
        state.pointamount = pointamount;
    },
    SET_TOKEN(state, token) {
        state.token = token;
    },
    CLEAR_TOKEN(state) {
        state.token = '';
    }
}

export const actions = {
    addProductToCart({ commit }, { product, quantity }) {
        
        this.$axios.post('/api/v1/cart', {
            product_id: product.id,
            quantity
        }).then(response => {
            if(response.data.status=='success'){
                commit('ADD_TO_CART', { product, quantity });
                commit('CART_TOGGLE');
                this.$toast.success('Product is successfully added in Cart');
            } else if(response.data.status=='exist'){
                this.$toast.error('Product already added in Cart');
            }
        });

       
    },
    addToPcBuilder({ commit }, { product,component_id, quantity }) {
        this.$axios.post('/api/v1/add-to-pcbuilder', {
            component_id: component_id,
            product_id: product.id,
            quantity
        }).then(response => {
            window.location.href = "/pc-builder"
        });
    },
    AllCartToPC({ commit }) {
        this.$axios.post('/api/v1/pcbuilder/add-to-cart').then(response => {
            window.location.href = "/pc-builder"
        });
    },
        RemoveToPcbuilder({ commit }, { product }) {
        this.$axios.post('/api/v1/pcbuilder/delete/' + product.id).then(response => {
            // window.location.href = "/pc-builder"
        });
    },
    SavePcToCart({ commit,state},{savepc_id}) {
        this.$axios.post('/api/v1/customer/save-pc-cart?token='+state.token+'&savepc_id='+savepc_id).then(response => {
            window.location.href = "/customer/savepc"
        });
    },
    SavePcToRemove({ commit,state},{savepc_id}) {
        this.$axios.post('/api/v1/customer/save-pc-remove?token='+state.token+'&savepc_id='+savepc_id).then(response => {
            // window.location.href = "/customer/savepc"
        });
    },
    addToCctvBuilder({ commit }, { product,component_id, quantity }) {
        this.$axios.post('/api/v1/add-to-cctvbuilder', {
            component_id: component_id,
            product_id: product.id,
            quantity
        }).then(response => {
            window.location.href = "/cctv-builder"
        });
    },

    IncrementToCctvbuilder({ commit }, { product }) {
        commit('INCREMENT_TO_Cctvbuilder', { product });
        this.$axios.post('/api/v1/cctvbuilder/increment/' + product.id).then(response => {
            window.location.href = "/cctv-builder"
            });
    },
    DecrementToCctvbuilder({ commit }, { product }) {
        commit('DECREMENT_TO_Cctvbuilder', { product });
        this.$axios.post('/api/v1/cctvbuilder/decrement/' + product.id).then(response => {
            window.location.href = "/cctv-builder"
            });
    },

    RemoveToCctvbuilder({ commit }, { product }) {
        this.$axios.post('/api/v1/cctvbuilder/delete/' + product.id).then(response => {
            window.location.href = "/cctv-builder"
        });
    },
    AllCartToCctv({ commit }) {
        this.$axios.post('/api/v1/cctvbuilder/add-to-cart').then(response => {
            window.location.href = "/cctv-builder"
        });
    },
    SaveCctv({ commit,state }) {
        this.$axios.post('/api/v1/cctvbuilder/save-cctv?token='+state.token).then(response => {
            window.location.href = "/cctv-builder"
        });
    },
    SaveCctvToCart({ commit,state},{savecctv_id}) {
        this.$axios.post('/api/v1/customer/save-cctv-cart?token='+state.token+'&savecctv_id='+savecctv_id).then(response => {
            window.location.href = "/customer/savecctv"
        });
    },
    SaveCctvToRemove({ commit,state},{savecctv_id}) {
        this.$axios.post('/api/v1/customer/save-pc-remove?token='+state.token+'&savecctv_id='+savecctv_id).then(response => {
            // window.location.href = "/customer/savecctv"
        });
    },

    Toggleopen({ commit }) {
        commit('CART_TOGGLE');
    },
    Toggleclose({ commit }) {
        commit('CLOSE_TOGGLE');
    },
    getCartitems({ commit }) {
        this.$axios.get('/api/v1/cart')
            .then(response => {
                commit('SET_CART', response.data);
            })
    },
    RemoveToCart({ commit }, { product }) {
        if(confirm("Do you want to delete this product from your add to cart?")){
            commit('REMOVE_TO_CART', { product });
            this.$axios.post('/api/v1/cart/delete/' + product.id).then(response => {});
        }
    },
    IncrementToCart({ commit }, { product }) {
        commit('INCREMENT_TO_CART', { product });
        this.$axios.post('/api/v1/cart/increment/' + product.id);
    },
    DecrementToCart({ commit }, { product }) {
        commit('DECREMENT_TO_CART', { product });
        this.$axios.post('/api/v1/cart/decrement/' + product.id);
    },

    // Add To Wishlist Section
     AddToWishlist ({ commit },{product,quantity}){        
        this.$axios.post('/api/v1/wishlist', { 
            product_id: product.id,
            quantity
        }).then(response => {
            if(response.data.status=='success'){
                commit('ADD_TO_WISHLIST',{product,quantity});
                this.$toast.success('Product is successfully added in wishlist');
            } else if(response.data.status=='exist'){
                this.$toast.error('Product already added in wishlist');
            }
        });
    },
    getWishitems({ commit })  {
        this.$axios.get('/api/v1/wishlist')
        .then(response => {
            commit('SET_WISHLIST', response.data);
        })
    },
    RemoveToWishlist ({ commit }, product)  {
        if(confirm("Do you want to delete this product from your wishlist?")){
            commit('REMOVE_TO_WISHLIST', product);
            this.$axios.delete('/api/v1/wishlist/delete/'+product.id);
        }
    },

    AddToCompare({ commit },{product,quantity}){
        commit('ADD_TO_COMPARE',{product,quantity});
        this.$axios.post('/api/v1/compare',{ 
            product_id: product.id,
            quantity
        });
    },
    getCompareitems({ commit }){
        this.$axios.get('/api/v1/compare')
        .then(response => {
            commit('SET_COMPARE', response.data);
        })
    },
    RemoveToCompare  ({ commit }, product){
        commit('REMOVE_TO_COMPARE', product);
        this.$axios.delete('/api/v1/compare/delete/'+product.id);
    },
    
    

    isLoggedIn({ commit }) {
        let token = (localStorage.getItem('token'));
        commit('SET_TOKEN', token);
    },
    Logout({ commit }) {
        commit('CLEAR_TOKEN');
    }
}

export const getters = {
    cartItemCount(state) {
        return state.cart.length;
    },
    cartTotalPrice(state) {
        let total = 0;
        state.cart.forEach(item => {
            total += item.product.proNewprice * item.quantity;
        })
        return total;
    },
    wishlistCount(state) {
        return state.wishlist.length;
    },
    compareCount(state) {
        return state.compare.length;
    },
    isLogged(state) {
        return state.token;
    }
}

