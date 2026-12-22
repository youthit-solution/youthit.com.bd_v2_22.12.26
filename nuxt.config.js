export default {
  // Global page headers: https://go.nuxtjs.dev/config-head
  loading : false,
  server: {
    port: 3200,
   },
  head: {
    title: 'Youth IT',
    htmlAttrs: {
      lang: 'en'
    },
    meta: [
      { charset: 'utf-8' },
      { name: 'viewport', content: 'width=device-width, initial-scale=1' },
      { name: 'format-detection', content: 'telephone=no' }
    ],
    link: [
      { rel: 'icon', type: 'image/x-icon', href: '/logo.png' },
      
    ],
    script: [
      {
        src: 'https://code.jquery.com/jquery-3.6.0.min.js',
      },
     
      {
        src: 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js'
      },
    ]


  },

  // Global CSS: https://go.nuxtjs.dev/config-css
  css: [
  '@/assets/css/bootstrap.min.css',
  '@/assets/css/font-awesome.min.css',
  '@/assets/css/style.css',
  '@/assets/css/responsive.css',
  ],

  // Plugins to run before rendering page: https://go.nuxtjs.dev/config-plugins
  plugins: [
  { src: '@/plugins/v-smooth-scroll.js', ssr: false },
  { src: '@/plugins/afterEach.js', ssr: false },
  { src: '@/plugins/owl.js', ssr: false },
  { src: '@/plugins/skeleton.js', ssr: true },
  { src: '~/plugins/vuex-persist.js', ssr:true },
  { src: '~/plugins/mobile-menu.js', mode: 'client' },
  { src: '~/plugins/bootstrap.min.js', mode: 'client' },
  { src: '~/plugins/lightGallery.client.js', mode: 'client' },
  { src: '~/plugins/vue-social-sharing.js', mode: 'client' },
  { src: '~/plugins/vue-html-top-paper.js', mode: 'client' },
  { src: '~/plugins/vue-fb-customer-chat.js', mode: 'client' },
  { src: '~plugins/vs-pagination.js', mode: 'client' },
  
  ],

  // Auto import components: https://go.nuxtjs.dev/config-components
  components: true,

  // Modules for dev and build (recommended): https://go.nuxtjs.dev/config-modules
  buildModules: [
  '@nuxtclub/feathericons',
  ],

  // Modules: https://go.nuxtjs.dev/config-modules
  modules: [
    '@nuxtjs/axios',
    '@nuxtjs/toast',
    'vue-social-sharing/nuxt',
  ],
  toast: {
    position: 'top-left',
    theme: "bubble",
    duration: 3000
  },
  axios: {
    baseURL: 'https://youthit.com.bd/backend/'
    // baseURL: 'http://localhost/youthit/'
  },

  // Build Configuration: https://go.nuxtjs.dev/config-build
  build: {
    // publicPath: 'https://youthit.com.bd/'
    // publicPath: 'http://localhost/youthit/'
  },

  publicRuntimeConfig: {
    baseURL: 'https://youthit.com.bd/backend/'
    // baseURL: 'http://localhost/youthit/'
  }


}
