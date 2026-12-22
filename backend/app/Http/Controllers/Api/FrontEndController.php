<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Logo;
use App\Category;
use App\Subcategory;
use App\Childcategory;
use App\Slider;
use App\Product;
use App\Advertisement;
use App\Announcement;
use App\Brand;
use App\Contact;
use App\Pagecategory;
use App\Socialmedia;
use App\Review;
use App\Comment;
use App\Createpage;
use App\Blog;
use App\Blogcategory;
use App\Order;
use App\District;
use App\Area;
use App\Couponcode;
use App\Productcolor;
use App\Productsize;
use App\Productimage;
use App\Seller;
use App\CustomerComplain;
use App\Pcbuildercategory;
use App\CctvbuilderCategory;
use App\Cctvbuilder;
use App\Pcbuilder;
use App\VisitorCount;
use App\SiteInfo;
use App\Attribute;
use App\AttributeValue;
use App\AttributeCategory;
use Auth;
use Response;
use Cart;
use DB;
use Mail;
class FrontEndController extends Controller
{
    // Config Data
    public function logo()
    {
        $logo = Logo::where(['position' => 1, 'status' => 1])->get();
        return response()->json(compact('logo'), 200);
    }
    public function siteinfo()
    {
        $siteinfo = SiteInfo::first();
        return response()->json(compact('siteinfo'), 200);
    }

    public function pdetails($id)
    {
        $images = Productimage::where('product_id', $id)->get();
        $productdetails = Product::where(['status' => 1, 'id' => $id])
            ->with('category', 'brand')
            ->select('proName', 'id', 'slug', 'proNewprice', 'proOldprice', 'shortDescription', 'proQuantity')
            ->first();

        $galimages[] = '';
        foreach ($images as $value) {
            $galimages[] = [
                'title' => $productdetails->proName,
                'url' => 'https://youthit.com.bd/backend/' . $value->image,
            ];
        }

        if ($productdetails) {
            return response()->json(compact('productdetails', 'images', 'galimages'));
        } else {
            return response()->json('error', 'Something wrong');
        }
    }

    // Main Page Start
    public function index()
    {
        $sliders = Slider::where('status', 1)
            ->select('id', 'image','burl')
            ->get();
        $announcement = Announcement::where('status', 1)
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get();
        $featured = Product::where(['featured' => 1, 'status' => 1])
            ->select('id', 'slug', 'proName', 'proNewprice', 'proOldprice', 'proQuantity', 'featured')
            ->orderBy('id', 'DESC')
            ->limit(18)
            ->with('image')
            ->get();
        $topsell = Product::where(['topSell' => 1, 'status' => 1])
            ->select('id', 'slug', 'proName', 'proNewprice', 'proOldprice', 'proQuantity', 'topSell')
            ->limit(12)
            ->orderBy('id', 'DESC')
            ->with('image')
            ->get();

        $currentdate = date('d-m-Y');
        $clientIp = request()->ip();
        $voteinfo = VisitorCount::where('date', $currentdate)
            ->where('clientIp', $clientIp)
            ->get();
        if ($voteinfo->count() < 1) {
            $getvote = new VisitorCount();
            $getvote->date = $currentdate;
            $getvote->clientIp = request()->ip();
            $getvote->save();
        }
        return response()->json(compact('sliders', 'featured', 'announcement', 'topsell'), 200);
    }
    public function visitorcounter()
    {
        $todayvisitor = VisitorCount::where('date', date('d-m-Y'))->count();
        $totalvisitor = VisitorCount::count();
        return response()->json(compact('todayvisitor', 'totalvisitor'), 200);
    }

    public function homeproduct()
    {
        $homeproducts = Category::where(['frontProduct' => 1, 'status' => 1])
            ->orderBy('level')
            ->limit(8)
            ->with(['products', 'products.image'])
            ->get()
            ->map(function ($query) {
                $query->setRelation('products', $query->products->take(6));
                return $query;
            });
        return response()->json(compact('homeproducts'), 200);
    }
    public function category(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)
            ->select('id', 'slug', 'name')
            ->first();
        $products = Product::where(['status' => 1, 'proCategory' => $category->id])
            ->with('image')
            ->select('id', 'slug', 'proName', 'proNewprice', 'proOldprice', 'proQuantity', 'choice_options', 'attributes');
        //  category end
        if ($request->minprice != null && $request->maxprice != null) {
            $products->where('proNewprice', '>=', $request->minprice)->where('proNewprice', '<=', $request->maxprice);
        }
        // price filter end
        switch ($request->sort) {
            case '1':
                $products->orderBy('proNewprice', 'ASC');
                break;
            case '2':
                $products->orderBy('proNewprice', 'DESC');
                break;
            default:
                $products->orderBy('proNewprice', 'DESC');
                break;
        }
        // sorting end
        if ($request->availability) {
            $products->where('availability', $request->availability);
        }
        // availability end
        if ($request->attributechecked != null) {
            $string = $request->attributechecked;
            $selected_attribute_values = array_slice(explode(',', $string), 0);
            $products->where(function ($query) use ($selected_attribute_values) {
                foreach ($selected_attribute_values as $key => $value) {
                    $str = '"' . $value . '"';
                    $query->orWhere('choice_options', 'like', '%' . $str . '%');
                }
            });
        }
        // attributes end
        $paginate = $request->show ? $request->show : 20;
        $products = $products->paginate($paginate);
        // paginate end

        $subcategories = Subcategory::where(['category_id' => $category->id, 'status' => 1])
            ->select('id', 'subcategoryName', 'slug')
            ->get();
        // subcategory

        $attribute_ids = AttributeCategory::where('category_id', $category->id)
            ->pluck('attribute_category_id')
            ->toArray();
        $attributes = Attribute::whereIn('id', $attribute_ids)
            ->select('id', 'name', 'slug')
            ->with('attribute_values')
            ->where('status', 1)
            ->get();
        // show sidebar attribute

        return response()->json(compact('products', 'category', 'subcategories', 'attributes'));
    }

    public function subcategory(Request $request, $slug)
    {
        $subcategory = Subcategory::where('slug', $slug)
            ->with('category')
            ->first();
        $products = Product::where(['status' => 1, 'proSubcategory' => $subcategory->id])
            ->with('image')
            ->select('id', 'slug', 'proName', 'proNewprice', 'proOldprice', 'proQuantity', 'choice_options', 'attributes');
        //  category end
        if ($request->minprice != null && $request->maxprice != null) {
            $products->where('proNewprice', '>=', $request->minprice)->where('proNewprice', '<=', $request->maxprice);
        }
        // price filter end
        switch ($request->sort) {
            case '1':
                $products->orderBy('proNewprice', 'ASC');
                break;
            case '2':
                $products->orderBy('proNewprice', 'DESC');
                break;
            default:
                $products->orderBy('proNewprice', 'DESC');
                break;
        }
        // sorting end
        if ($request->availability) {
            $products->where('availability', $request->availability);
        }
        // availability end
        if ($request->attributechecked != null) {
            $string = $request->attributechecked;
            $selected_attribute_values = array_slice(explode(',', $string), 0);
            $products->where(function ($query) use ($selected_attribute_values) {
                foreach ($selected_attribute_values as $key => $value) {
                    $str = '"' . $value . '"';
                    $query->orWhere('choice_options', 'like', '%' . $str . '%');
                }
            });
        }
        // attributes end
        $paginate = $request->show ? $request->show : 20;
        $products = $products->paginate($paginate);
        // paginate end
        $attribute_ids = AttributeCategory::where('subcategory_id', $subcategory->id)
            ->pluck('attribute_category_id')
            ->toArray();
        $attributes = Attribute::whereIn('id', $attribute_ids)
            ->select('id', 'name', 'slug')
            ->with('attribute_values')
            ->get();

        $childcategories = Childcategory::where(['subcategory_id' => $subcategory->id, 'status' => 1])
            ->select('id', 'slug', 'childcategoryName')
            ->get();
        return response()->json(compact('products', 'subcategory', 'childcategories', 'attributes'));
    }
    public function products($slug, $id, Request $request)
    {
        $childcategory = Childcategory::where('id', $id)
            ->with('subcategory', 'subcategory.category')
            ->first();
        $products = Product::where(['status' => 1, 'proChildcategory' => $childcategory->id])
            ->with('image')
            ->select('id', 'slug', 'proName', 'proNewprice', 'proOldprice', 'proQuantity', 'choice_options', 'attributes');
        //  category end
        if ($request->minprice != null && $request->maxprice != null) {
            $products->where('proNewprice', '>=', $request->minprice)->where('proNewprice', '<=', $request->maxprice);
        }
        // price filter end
        switch ($request->sort) {
            case '1':
                $products->orderBy('proNewprice', 'ASC');
                break;
            case '2':
                $products->orderBy('proNewprice', 'DESC');
                break;
            default:
                $products->orderBy('proNewprice', 'DESC');
                break;
        }
        // sorting end
        if ($request->availability) {
            $products->where('availability', $request->availability);
        }
        // availability end
        if ($request->attributechecked != null) {
            $string = $request->attributechecked;
            $selected_attribute_values = array_slice(explode(',', $string), 0);
            $products->where(function ($query) use ($selected_attribute_values) {
                foreach ($selected_attribute_values as $key => $value) {
                    $str = '"' . $value . '"';
                    $query->orWhere('choice_options', 'like', '%' . $str . '%');
                }
            });
        }
        // attributes end
        $paginate = $request->show ? $request->show : 20;
        $products = $products->paginate($paginate);
        // paginate end
        $attribute_ids = AttributeCategory::where('childcategory_id', $childcategory->id)
            ->pluck('attribute_category_id')
            ->toArray();
        $attributes = Attribute::whereIn('id', $attribute_ids)
            ->select('id', 'name', 'slug')
            ->with('attribute_values')
            ->get();

        return response()->json(compact('products', 'childcategory', 'attributes'));
    }

    public function sidebar()
    {
        $sidecategories = Category::where('status', 1)
            ->with('subcategories', 'subcategories.childcategories')
            ->get();
        return response()->json(compact('sidecategories'), 200);
    }
    public function contact()
    {
        $socialicons = Socialmedia::where(['status' => 1])
            ->orderBy('serial', 'ASC')
            ->get();
        $contact = Contact::where('status', 1)
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get();
        return response()->json(compact('contact', 'socialicons'));
    }
    public function aboutcompany()
    {
        $footermenuleft = Pagecategory::where(['status' => 1, 'menu_id' => 1])->get();
        $footermenuright = Pagecategory::where(['status' => 1, 'menu_id' => 2])->get();
        return response()->json(compact('footermenuleft', 'footermenuright'));
    }

    public function categorylist()
    {
        $categorylists = Category::where(['status' => 1, 'featured' => 1])
            ->select('id', 'slug', 'name', 'image')
            ->get();
        return response()->json(compact('categorylists'));
    }

    public function homeFeatSub()
    {
        $homefeatsub = Subcategory::where(['status' => 1, 'featured' => 1])
            ->select('id', 'slug', 'subcategoryName', 'image')
            ->get();
        return response()->json(compact('homefeatsub'));
    }

    public function homeFeatChild()
    {
        $homefeatchild = Childcategory::where(['status' => 1, 'featured' => 1])
            ->select('id', 'slug', 'childcategoryName', 'image')
            ->get();
        return response()->json(compact('homefeatchild'));
    }

    public function allcategory()
    {
        $categories = Category::where(['status' => 1])
            ->with('subcategories', 'subcategories.childcategories')
            ->get();
        return response()->json(compact('categories'));
    }

    public function menucategory()
    {
        $categories = Category::where(['status' => 1])
            ->select('name', 'slug', 'id')
            ->with('menusubcategories', 'menusubcategories.menuchildcategories')
            ->limit(13)
            ->get();
        return response()->json(compact('categories'));
    }

    public function allcatonly()
    {
        $categories = Category::where(['status' => 1])
            ->withCount('productcount')
            ->get();
        return response()->json(compact('categories'));
    }

    public function productdetails($slug, $id)
    {
        $productdetails = Product::where(['status' => 1, 'products.id' => $id])
            ->with('category', 'brand', 'subcat', 'childcat', 'seller')
            ->first();
        $products = Product::where(['status' => 1, 'proCategory' => $productdetails->proCategory])
            ->orderBy('id', 'DESC')
            ->with('image')
            ->limit(3)
            ->get();
        $images = Productimage::where('product_id', $id)->get();

        $galimages[] = '';
        foreach ($images as $value) {
            $galimages[] = [
                'title' => $productdetails->proName,
                'url' => 'https://youthit.com.bd/backend/' . $value->image,
            ];
        }

        if ($productdetails) {
            return response()->json(compact('productdetails', 'products', 'images', 'galimages'));
        } else {
            return response()->json('error', 'Something wrong');
        }
    }
    public function details($slug)
    {
        $productdetails = Product::where(['status' => 1, 'slug' => $slug])
            ->with('category', 'brand', 'subcat', 'childcat')
            ->first();

        $products = Product::where(['status' => 1, 'proCategory' => $productdetails->proCategory])
            ->orderBy('id', 'DESC')
            ->select('id', 'slug', 'proName', 'proNewprice', 'proOldprice', 'proQuantity')
            ->with('image')
            ->limit(3)
            ->get();
        $images = Productimage::where('product_id', $productdetails->id)->get();

        $galimages[] = '';
        foreach ($images as $value) {
            $galimages[] = [
                'title' => $productdetails->proName,
                'url' => 'https://youthit.com.bd/backend/' . $value->image,
            ];
        }
        $image = Productimage::where('product_id', $productdetails->id)->first();

        if ($productdetails) {
            return response()->json(compact('productdetails', 'products', 'images', 'galimages', 'image'));
        } else {
            return response()->json('error', 'Something wrong');
        }
    }

    public function proreview($slug)
    {
        $product_id = Product::where('slug', $slug)->first()->id;
        $reviews = Review::where(['product_id' => $product_id])
            ->with('rcustomer')
            ->get();
        return response()->json(compact('reviews'), 200);
    }
    public function procolor($id)
    {
        $colors = Productcolor::where(['product_id' => $id])
            ->with('color')
            ->get();
        return response()->json(compact('colors'), 200);
    }
    public function prosize($id)
    {
        $sizes = Productsize::where(['product_id' => $id])
            ->with('size')
            ->get();
        return response()->json(compact('sizes'), 200);
    }
    public function procomment($slug)
    {
        $product_id = Product::where('slug', $slug)->first()->id;
        $comments = Comment::where(['product_id' => $product_id])
            ->with('customer')
            ->get();
        return response()->json(compact('comments'), 200);
    }
    public function morepage($slug)
    {
        $pagecategory = Pagecategory::where('slug', $slug)->first();
        $content = Createpage::where(['page_id' => $pagecategory->id, 'status' => 1])->first();
        return response()->json(compact('content'));
    }
    public function livesearch(Request $request)
    {
        if ($request->keyword != '') {
            $products = Product::where(['status' => 1])
                ->where('proName', 'LIKE', '%' . $request->keyword . "%")
                ->orderBy('proName', 'ASC')
                ->with('image')
                ->select('id', 'slug', 'proName', 'proNewprice', 'proOldprice')
                ->get();

            $categories = Category::where(['status' => 1])
                ->where('name', 'LIKE', '%' . $request->keyword . "%")
                ->orderBy('name', 'ASC')
                ->select('id', 'slug', 'name', 'image')
                ->get();
        } else {
            $products = '';
        }
        return response()->json(compact('products', 'categories'));
    }
    public function search(Request $request, $keyword)
    {
        $products = Product::where(['status' => 1])
            ->where('proName', 'LIKE', '%' . $keyword . "%")
            ->with('image')
            ->select('slug', 'id', 'proName', 'proNewprice', 'proOldprice', 'proQuantity');
        //  category end
        if ($request->minprice != null && $request->maxprice != null) {
            $products->where('proNewprice', '>=', $request->minprice)->where('proNewprice', '<=', $request->maxprice);
        }
        // price filter end
        switch ($request->sort) {
            case '1':
                $products->orderBy('proNewprice', 'ASC');
                break;
            case '2':
                $products->orderBy('proNewprice', 'DESC');
                break;
            default:
                $products->orderBy('proNewprice', 'DESC');
                break;
        }
        // sorting end
        if ($request->availability) {
            $products->where('availability', $request->availability);
        }
        // availability end
        $paginate = $request->show ? $request->show : 20;
        $products = $products->paginate($paginate);

        return response()->json(compact('products'));
    }
    public function blogcategories()
    {
        $blogcategories = Blogcategory::where('status', 1)->get();
        return response()->json(compact('blogcategories'));
    }
    public function blog()
    {
        $blogs = Blog::where('status', 1)
            ->latest()
            ->get();
        return response()->json(compact('blogs'));
    }
    public function latestblog()
    {
        $latestblog = Blog::where('status', 1)
            ->latest()
            ->limit(10)
            ->get();
        return response()->json(compact('latestblog'));
    }
    public function blogcategory($slug)
    {
        $blogcat = Blogcategory::where('slug', $slug)->first();
        $blogs = Blog::where(['status' => 1, 'blogcategory_id' => $blogcat->id])->get();
        return response()->json(compact('blogs', 'blogcat'));
    }
    public function blogdetails($id, $slug)
    {
        $details = Blog::with('blogcategory')->find($id);
        return response()->json(compact('details'), 200);
    }
    public function orderTrack(Request $request)
    {
        $this->validate($request, [
            'track_id' => 'required',
        ]);
        $orderfinds = Order::where('trackingId', $request->track_id)
            ->with('ordertype')
            ->first();
        if ($orderfinds) {
            return response()->json(['status' => 'success', 'orderstatus' => $orderfinds->ordertype->name, 'trackId' => $orderfinds->trackingId]);
        } else {
            return response()->json(['status' => 'error'], 402);
        }
    }
    public function districts()
    {
        $districts = District::where('status', 1)
            ->orderBy('name', 'ASC')
            ->get();
        return response()->json(compact('districts'), 200);
    }
    public function areas($district_id)
    {
        $areas = Area::where(['status' => 1, 'district_id' => $district_id])->get();
        return response()->json(compact('areas'), 200);
    }
    public function shippingfee($area_id)
    {
        $shippingfee = Area::find($area_id);
        return response()->json(compact('shippingfee'), 200);
    }

    public function coupon()
    {
        $couponcodes = Couponcode::where('status', 1)->get();
        return response()->json(compact('couponcodes'));
    }
    public function bannerRight()
    {
        $banneradsright = Advertisement::where(['status' => 1, 'adcategory_id' => 2])
            ->limit(2)
            ->get();

        return response()->json(compact('banneradsright'));
    }
    public function topSellAds()
    {
        $topsellads = Advertisement::where(['status' => 1, 'adcategory_id' => 1])
            ->limit(2)
            ->get();

        return response()->json(compact('topsellads'));
    }

    public function contactDataSave(Request $request)
    {
         $this->validate($request, [
            'name' => 'required',
            'email' => 'required',
        ]);
        
    	
        $data = [
            'customer_name' => $request->name,
            'customer_email' => $request->email,
            'customer_phone' => $request->phone,
            'customer_message' => $request->message,
            'email' => 'zadumia441@gmail.com',
        ];
        
        $send = Mail::send('frontEnd.emails.contact', $data, function ($textmsg) use ($data) {
            $textmsg->to($data['email']);
            $textmsg->subject('A New Mail Form Youth IT');
        });

        // $customer_complain = new CustomerComplain();
        // $customer_complain->title = $request->title;
        // $customer_complain->email = $request->email;
        // $customer_complain->phone = $request->phone;
        // $customer_complain->message = $request->message;
        // $customer_complain->answer = NULL;
        // $customer_complain->status = 0;
        // $customer_complain->save();

        return response()->json(['status' => 'success']);
    }
    public function pcbuilder(Request $request)
    {
        $corecomponents = Pcbuildercategory::where(['type' => 1, 'status' => 1])
            ->with('pcart.product', 'pcart.image')
            ->get();
        $peripheralscomponents = Pcbuildercategory::where(['type' => 2, 'status' => 1])
            ->with('pcart.product', 'pcart.image')
            ->get();
         
        $customer_id = $request->header('customerid');
        // dd ("ok");
        $totalamount = Pcbuilder::where(['customer_id' => $customer_id])->sum('price');
        $totalqty = Pcbuilder::where(['customer_id' => $customer_id])->count();
        return response()->json(compact('corecomponents', 'peripheralscomponents', 'totalamount', 'totalqty'));
    }
    public function pcbuilderitem(Request $request, $id)
    {
        $category = Pcbuildercategory::where('id', $id)->first();
        $products = Product::where(['status' => 1, 'proPcbuilder' => $category->id])
            ->with('image')
            ->select('id', 'slug', 'proName', 'proNewprice', 'proOldprice', 'proQuantity', 'choice_options', 'attributes');
        //  category end
        if ($request->minprice != null && $request->maxprice != null) {
            $products->where('proNewprice', '>=', $request->minprice)->where('proNewprice', '<=', $request->maxprice);
        }
        // price filter end
        switch ($request->sort) {
            case '1':
                $products->orderBy('proNewprice', 'ASC');
                break;
            case '2':
                $products->orderBy('proNewprice', 'DESC');
                break;
            default:
                $products->orderBy('proNewprice', 'DESC');
                break;
        }
        // sorting end
        if ($request->availability) {
            $products->where('availability', $request->availability);
        }
        //  search
        if ($request->keyword) {
            $products->where('proName', 'LIKE', '%' . $request->keyword . "%");
        }
        // availability end
        $paginate = $request->show ? $request->show : 20;
        $products = $products->paginate($paginate);

        $pc_categories = Pcbuildercategory::where(['status' => 1])->get();
        return response()->json(compact('products', 'pc_categories', 'category'));
    }
    public function cctvbuilder(Request $request)
    {
        $corecomponents = CctvbuilderCategory::where(['type' => 1, 'status' => 1])
            ->with('pcart.product', 'pcart.image')
            ->get();
        $peripheralscomponents = CctvbuilderCategory::where(['type' => 2, 'status' => 1])
            ->with('pcart.product', 'pcart.image')
            ->get();
        $customer_id = $request->header('customerid');
        $totalamount = Cctvbuilder::where(['customer_id' => $customer_id])->get()->sum(function ($total){
            return $total->price * $total->quantity;
        });
        $totalqty = Cctvbuilder::where(['customer_id' => $customer_id])->count();
        return response()->json(compact('corecomponents', 'peripheralscomponents', 'totalamount', 'totalqty'));
    }
    public function cctvbuilderitem(Request $request, $id)
    {
        $category = CctvbuilderCategory::where('id', $id)->first();
        $products = Product::where(['status' => 1, 'proCctvbuilder' => $category->id])
            ->with('image')
            ->select('id', 'slug', 'proName', 'proNewprice', 'proOldprice', 'proQuantity', 'choice_options', 'attributes');
        //  category end
        if ($request->minprice != null && $request->maxprice != null) {
            $products->where('proNewprice', '>=', $request->minprice)->where('proNewprice', '<=', $request->maxprice);
        }
        // price filter end
        switch ($request->sort) {
            case '1':
                $products->orderBy('proNewprice', 'ASC');
                break;
            case '2':
                $products->orderBy('proNewprice', 'DESC');
                break;
            default:
                $products->orderBy('proNewprice', 'DESC');
                break;
        }
        // sorting end
        //  search
        if ($request->keyword) {
            $products->where('proName', 'LIKE', '%' . $request->keyword . "%");
        }
        if ($request->availability) {
            $products->where('availability', $request->availability);
        }
        // availability end
        $paginate = $request->show ? $request->show : 20;
        $products = $products->paginate($paginate);

        return response()->json(compact('products', 'category'));
    }
}
