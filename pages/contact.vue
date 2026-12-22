<template>
    <div>
        <section></section>
        <div class="contact-page">
            <div class="container">
                <div class="text-center pb-2">
                    <h1 class="mb-4">Contact Us</h1>
                </div>
                <div class="row">
                    <div class="col-lg-7 mb-5">
                        <div class="contact-form">
                            <div id="success"></div>
                            <form @submit.prevent="contactsave">
                                <div class="control-group">
                                    <input type="text" v-model="contactForm.name" class="form-control" id="name" placeholder="Your Name" name="name"/>
                                     <div v-if="contactForm.errors.has('name')" v-html="contactForm.errors.get('name')" />
                                </div>
                                <div class="control-group">
                                    <input type="email" v-model="contactForm.email" class="form-control" id="email" placeholder="Your Email" />
                                </div>
                                <div class="control-group">
                                    <input type="number" v-model="contactForm.phone" class="form-control" id="phone" placeholder="Your Phone" />
                                </div>
                                <div class="control-group">
                                    <textarea v-model="contactForm.message" class="form-control" rows="6" id="message" placeholder="Message"></textarea>
                                </div>
                                <div>
                                    <button class="contact-btn" type="submit">Send Message</button>
                                </div>
                            </form>

                            

                        </div>
                    </div>
                    <div class="col-lg-5 mb-5" v-for="(value, index) in contact">
                        <div class="cont_itme">
                            <i class="fa fa-map-marker-alt d-inline-flex align-items-center justify-content-center main-bg rounded-circle" style="width: 45px; height: 45px; color: #fff;"></i>
                            <div class="pl-3 text-left">
                                <h5>Address</h5>
                                <p>{{ value.address }}</p>
                            </div>
                        </div>
                        <div class="cont_itme">
                            <i class="fa fa-envelope d-inline-flex align-items-center justify-content-center main-bg rounded-circle" style="width: 45px; height: 45px; color: #fff;"></i>
                            <div class="pl-3 text-left">
                                <h5>Email</h5>
                                <p>
                                <a href="mailto:info@youthit.com.bd">
                                {{ value.email }}
                                </a>
                            </p>
                            </div>
                        </div>
                        <div class="cont_itme">
                            <i class="fa fa-phone-alt d-inline-flex align-items-center justify-content-center main-bg rounded-circle" style="width: 45px; height: 45px; color: #fff;"></i>
                            <div class="pl-3 text-left">
                                <h5>Phone</h5>
                                <p>
                                    <a href="tel:01401 400 800">{{ value.phone }}</a>
                                
                               </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="google-map" v-for="(value, index) in contact">
                            <iframe :src="value.maplink" height="450" width="100%" style="border:0;"  loading="lazy"></iframe>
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
            contactForm: new Form({
                name: "",
                email: "",
                phone: "",
                message: "",
            }),
             
            socialicons: [],
            contact: [],
        }),
        methods: {
            
            loadData() {
                this.$axios.get("/api/v1/contact-us").then((response) => {
                    this.contact = response.data.contact;
                    this.socialicons = response.data.socialicons;
                });
            },
            async contactsave(){
                const response = await this.$axios.post("/api/v1/contact-data/save",this.contactForm).then((response) => {
                    if (response.data.status == "success") {
                        this.$toast.success("Message sent successfully");
                        this.contactForm.reset();
                    }else {
                        this.$toast.error("Your mail send failed");
                    }
                });
                
            },

        },

        
        mounted() {
            this.loadData();
        },
    };
</script>
