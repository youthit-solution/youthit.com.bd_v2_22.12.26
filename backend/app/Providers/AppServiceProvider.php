<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use App\Category;
use App\Logo;
use App\Product;
use App\Brand;
use App\Seller;
use App\Customer;
use App\District;
use App\Area;
use App\Productimage;
use App\Pagecategory;
use App\Socialmedia;
use App\Blogcategory;
use App\Createpage;
use App\Ordertype;
use App\Contact;
use App\Expencecategory;
use App\VisitorCount;
use App\CustomerComplain;
use DB;
use Session;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        
        // main logo here
            $mainlogo = Logo::where(['status'=>'1', 'position'=>'1'])->orderBy('id','DESC')->limit(1,0)->get(); 
            view()->share(compact('mainlogo'));
            // mainlogo
            $categories = Category::where('status',1)->orderBy('level')->get();
            view()->share(compact('categories'));
            // category
            $contactinfoes = Contact::where('status',1)->get();
            view()->share(compact('contactinfoes'));
            // category
            $frontcategories = Category::where(['status'=>1,'frontProduct'=>1])->get();
            view()->share(compact('frontcategories'));
            // Front category
            $hcategories = Category::where('status',1)->orderBy('id','ASC')->get();
            view()->share(compact('hcategories'));
            // category
            $sidebarmenu = Category::where('status',1)->get();
            view()->share(compact('sidebarmenu'));
            // brand
            $brands = Brand::where('status',1)->get();
            view()->share(compact('brands'));
            // product image
            $productimage =Productimage::orderBy('id','DESC')
            ->get();
             view()->share(compact('productimage'));
            // district
             $districts = District::where('status',1)->get();
             view()->share(compact('districts'));
             // area
            $areas = Area::where('status',1)->get();
             view()->share(compact('areas'));
             // all page
             $allpage = Createpage::where(['status'=>1])->get();
            view()->share(compact('allpage'));
            // footrleftmenu
            $footermenuleft = Pagecategory::where(['status'=>1,'menu_id'=>1])->get();
            view()->share(compact('footermenuleft'));
            // footerrightmenu
            $footermenuright = Pagecategory::where(['status'=>1,'menu_id'=>2])->get();
            view()->share(compact('footermenuright'));
            // social icon
            $socialicons = Socialmedia::where(['status'=>1])-> orderBy('id','DESC')->get();
            view()->share(compact('socialicons'));
            // Blog Categories 
            $ordertypes = Ordertype::get();
            view()->share(compact('ordertypes'));
            
            // order type
            $expencetypes = Expencecategory::where('status',1)->get();
            view()->share(compact('expencetypes'));

            // customer complains
            $customercomplains = CustomerComplain::where('answer', NULL)->get();
            view()->share(compact('customercomplains'));
            // order type 
            
            $todayvisitor = VisitorCount::where('date',date('d-m-Y'))->count();
            view()->share(compact('todayvisitor'));
            
            $totalvisitor = VisitorCount::count();
            view()->share(compact('totalvisitor'));
    }
}
