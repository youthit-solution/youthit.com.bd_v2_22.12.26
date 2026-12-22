import store from '../store/index';
export default ({ app,store}) => {
   app.router.afterEach((to, from) => {
       $('.mm-ocd').removeClass('mm-ocd--open');
       $('body').removeClass('mm-ocd-opened');
       $('.search-result').hide();
       $('#hidemenu').hide();
       store.dispatch("Toggleclose");
   })
}