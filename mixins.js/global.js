
import { mapActions } from "vuex";
import StoreIndex from '../store/index';

export default {
    StoreIndex
}

// Add To Cart Section
export const AddToCart = {
    methods: {
        AddToCart(product,quantity) {
            this.$store.dispatch("addProductToCart", {
                product: product,
                quantity: quantity?quantity:1
            });
            this.$store.dispatch("cartToggle");
        },
    },
}
// Add To Cart Section
export const AddToPcBuilder = {
    methods: {
        AddToPcBuilder(product,component_id,quantity) {
            this.$store.dispatch("addToPcBuilder", {
                product: product,
                component_id: component_id,
                quantity: quantity?quantity:1
            });
            this.$toast.success('Product add to pc builder.');
        },
    },
}


export const AllCartToPC = {
    methods: {
        AllCartToPC() {
            this.$store.dispatch("AllCartToPC");
            this.$toast.success('Add To Cart from Pc builder');
        },
    },
}

export const SavePc = {
    methods: {
        SavePc() {
            this.$store.dispatch("SavePc");
            this.$toast.success('Save Pc from Pc builder');
        },
    },
}

export const RemoveToPcbuilder = {
    methods: {
        RemoveToPcbuilder(product) {
            this.$store.dispatch("RemoveToPcbuilder", { product: product});
            this.$toast.success('Product remove from Pc builder');

        },
    },
}

export const AddToCctvBuilder = {
    methods: {
        AddToCctvBuilder(product,component_id,quantity) {
            this.$store.dispatch("addToCctvBuilder", {
                product: product,
                component_id: component_id,
                quantity: quantity?quantity:1
            });
            this.$toast.success('Product add to cctv builder.');
        },
    },
}
export const RemoveToCctvbuilder = {
    methods: {
        RemoveToCctvbuilder(product) {
            this.$store.dispatch("RemoveToCctvbuilder", { product: product});
            this.$toast.success('Product remove from cctv builder');

        },
    },
}

export const IncrementToCctvbuilder = {
    methods: {

        IncrementToCctvbuilder(product) {
            this.$store.dispatch("IncrementToCctvbuilder", { product: product });
        },
    },

}

export const DecrementToCctvbuilder = {
    methods: {
        DecrementToCctvbuilder(product) {
            this.$store.dispatch("DecrementToCctvbuilder", { product: product });
        },
    },

}



export const AllCartToCctv = {
    methods: {
        AllCartToCctv() {
            this.$store.dispatch("AllCartToCctv");
            this.$toast.success('Add To Cart from Cctv builder');
        },
    },
}
export const SaveCctv = {
    methods: {
        SaveCctv() {
            this.$store.dispatch("SaveCctv");
            this.$toast.success('Save Cctv from Cctv builder');
        },
    },
}
export const RemoveToCart = {
    methods: {
        RemoveToCart(product) {
            this.$store.dispatch("RemoveToCart", { product: product});
            this.$toast.success('Item remove from cart.');

        },

    },

}
export const SavePcToCart = {
    methods: {
        SavePcToCart(savepc_id) {
            this.$store.dispatch("SavePcToCart", {
                savepc_id: savepc_id,
            });
            this.$toast.success('Add To Cart from Save PC Builder');
        },
    },
}
export const SavePcToRemove = {
    methods: {
        SavePcToRemove(savepc_id) {
            this.$store.dispatch("SavePcToRemove", {
                savepc_id: savepc_id,
            });
            this.$toast.success('Remove To Cart from Save PC Builder');
        },
    },
}
export const SaveCctvToCart = {
    methods: {
        SaveCctvToCart(savecctv_id) {
            this.$store.dispatch("SaveCctvToCart", {
                savecctv_id: savecctv_id,
            });
            this.$toast.success('Add To Cart from Save Cctv Builder');
        },
    },
}
export const SaveCctvToRemove = {
    methods: {
        SaveCctvToRemove(savecctv_id) {
            this.$store.dispatch("SaveCctvToRemove", {
                savecctv_id: savecctv_id,
            });
            this.$toast.success('Remove To Cart from Save Cctv Builder');
        },
    },
}
export const IncrementToCart = {
    methods: {
        IncrementToCart(product, product_size) {
            this.$store.dispatch("IncrementToCart", { product: product, product_size: product_size });
        },
    },

}
export const DecrementToCart = {
    methods: {
        DecrementToCart(product, product_size) {
            this.$store.dispatch("DecrementToCart", { product: product, product_size: product_size });
        },
    },

}


// Add To Wishlist Section
export const AddToWishlist = {
    methods: {
        AddToWishlist(product) {
            this.$store.dispatch("AddToWishlist", {
                product: product,
                quantity: 1
            });
        },
    },

}

export const RemoveToWishlist = {
    methods: {
        RemoveToWishlist(product) {
            this.$store.dispatch("RemoveToWishlist", product);
        },
    },

}

// Add To Compare Section
export const AddToCompare = {
    methods: {
        AddToCompare(product) {
            this.$store.dispatch("AddToCompare", {
                product: product,
                quantity: 1
            });
            this.$toast.success('Product is successfully add to Compare');
        },
    },

}
export const RemoveToCompare = {
    methods: {
        RemoveToCompare(product) {
            this.$store.dispatch("RemoveToCompare", product);
        },
    },

}

export const  SidebarFilter = {
    methods:{
        SidebarFilter(){
              $('.filtersidebar').toggleClass('active');
              $('.overlay').toggleClass('active');
        },
    },

}
