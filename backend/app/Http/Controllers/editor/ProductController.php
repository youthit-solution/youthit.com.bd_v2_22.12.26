<?php

namespace App\Http\Controllers\editor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Input;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Str;
use App\Category;
use App\Subcategory;
use App\Childcategory;
use App\Product;
use App\Productimage;
use App\Size;
use App\Color;
use App\Productcolor;
use App\Productsize;
use App\Seller;
use App\Unit;
use App\Attribute;
use App\AttributeValue;
use App\Producttag;
use App\CctvbuilderCategory;
use App\Pcbuildercategory;
use App\Pcbuilder;
use App\Storage;
use DB;
use Alert;
class ProductController extends Controller
{
    // ajax code
    public function getSubcategory(Request $request)
    {
        $category = DB::table("subcategories")
            ->where("category_id", $request->category_id)
            ->pluck('subcategoryName', 'id');
        return response()->json($category);
    }
    public function getChildcategory(Request $request)
    {
        $childcategory = DB::table("childcategories")
            ->where("subcategory_id", $request->category_id)
            ->pluck("childcategoryName", "id");
        return response()->json($childcategory);
    }
    // ajax code
    public function addchoice(Request $request){
        $all_attribute_values = AttributeValue::with('attribute')->where('attribute_id', $request->attribute_id)->get();
        $html = '';
        foreach ($all_attribute_values as $row) {
         
            $html .= '<option value="' . $row->id . '">' . $row->name . '</option>';
        }

        echo json_encode($html);
    }
    public function add()
    {
        $categories = Category::where('status', 1)->get();
        $pcbuilders = Pcbuildercategory::where('status', 1)->get();
        $cctvbuilders = CctvbuilderCategory::where('status', 1)->get();
        $attributes = Attribute::where('status', 1)->get();
        return view('backEnd.product.add', compact('categories','pcbuilders','cctvbuilders','attributes'));
    }
    public function store(Request $request)
    {
        
        $this->validate($request, [
            'proCategory' => 'required',
            'proName' => 'required',
            'proPurchaseprice' => 'required',
            'proNewprice' => 'required',
            'image' => 'required',
            'proDescription' => 'required',
            'status' => 'required',
        ]);
        
      
        foreach($request->choice_attributes as $attribute){
             $attributes[] = $attribute;
            
        }
        $choice_options = array();
        if ($request->has('choice_no')) {
            foreach ($request->choice_no as $key => $no) {
                $name = 'choice_options_' . $no;
                $data = array();
                // foreach (json_decode($request[$name][0]) as $key => $item) {
                foreach ($request[$name] as $key => $item) {
                    
                    // array_push($data, $item->value);
                    array_push($data, $item);
                    
                }
                $data = [
                            'attribute_id'=> $no,
                            'values'=>$data
                        ];
                array_push($choice_options, $data);
            }
        }
        $lastId = Product::Select('id')->latest()->first()->id;
        $uniqId =  $lastId+1;
        
        $store_data = new Product();
        $store_data->proCategory          =   $request->proCategory;
        $store_data->proSubcategory       =   $request->proSubcategory;
        $store_data->proChildcategory     =   $request->proChildcategory;
        $store_data->proBrand             =   $request->proBrand;
        $store_data->proPcbuilder         =   $request->proPcbuilder;
        $store_data->proCctvbuilder       =   $request->proCctvbuilder;
        $store_data->proName              =   $request->proName;
        $store_data->proCode              =   $request->proCode;
        $store_data->slug                 =   trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($request->proName)), '-').'-'.$uniqId;
        $store_data->proPurchaseprice     =   $request->proPurchaseprice;
        $store_data->proOldprice          =   $request->proOldprice;
        $store_data->proNewprice          =   $request->proNewprice;
        $store_data->proDescription       =   $request->proDescription;
        $store_data->shortDescription     =   $request->shortDescription;
        $store_data->specification        =   $request->specification;
        $store_data->proQuantity          =   $request->proQuantity;
        $store_data->unit                 =   $request->unit;
        $store_data->aditionalshipping    =   $request->aditionalshipping;
        $store_data->deliveryarea         =   $request->deliveryarea;
        $store_data->homedelivery         =   $request->homedelivery;
        $store_data->video                =   $request->video;
        $store_data->returnwarranty       =   $request->returnwarranty;
        $store_data->codavailable         =   $request->codavailable;
        $store_data->warranty             =   $request->warranty;
        $store_data->video                =   $request->video;
        $store_data->combo                =   $request->combo;
        $store_data->featured             =   $request->featured;
        $store_data->topSell              =   $request->topSell;
        $store_data->availability         =   $request->availability;
        $store_data->attributes           =   json_encode($attributes);
        $store_data->choice_options       =   json_encode($choice_options);
        $store_data->status               =   $request->status;
        $store_data->save();

        $productId = $store_data->id;
        $images = $request->file('image');
        foreach ($images as $image) {
            // image01 upload
            $name = time() . '-' . $image->getClientOriginalName();
            $uploadpath = 'public/uploads/product/';
            $image->move($uploadpath, $name);
            $imageUrl = $uploadpath . $name;

            $proimage = new Productimage();
            $proimage->product_id = $productId;
            $proimage->image = $imageUrl;
            $proimage->save();
        }
       
        Toastr::success('message', 'Product information upload successfully!');
        return redirect('/editor/product/add');
    }
    public function manage()
    {
        $show_data = Product::with('category', 'subcat', 'childcat', 'image', 'colors', 'sizes', 'brand')->orderBy('id','DESC')
            ->get();
        // return $show_data;
        return view('backEnd.product.manage', compact('show_data'));
    }
    public function edit($id)
    {
        $edit_data = Product::with('images')->find($id);
        
        $category = Category::where('status', 1)->get();
        $categoryId = Product::find($id)->proCategory;
        $subcategory = Subcategory::where('category_id', '=', $categoryId)->get();
        $subcategoryId = Product::find($id)->proSubcategory;
        $childcategory = Childcategory::where('subcategory_id', '=', $subcategoryId)->get();

        $pcbuilders = Pcbuildercategory::where('status', 1)->get();
        $cctvbuilders = CctvbuilderCategory::where('status', 1)->get();
        $attributes = Attribute::where('status', 1)->get();
        return view('backEnd.product.edit', compact('category', 'subcategory', 'edit_data', 'childcategory','pcbuilders','cctvbuilders','attributes'));
    }
    public function update(Request $request)
    {
        $this->validate($request, [
            'proCategory' => 'required',
            'proName' => 'required',
            'proPurchaseprice' => 'required',
            'proNewprice' => 'required',
            'proDescription' => 'required',
            'status' => 'required',
        ]);
        
        $update_data = Product::find($request->hidden_id);
        if($request->choice_attributes){
            foreach($request->choice_attributes as $attribute){
                 $attributes[] = $attribute;
                
            }
        }else{
            $attributes = $update_data->attributes;
        }
        $choice_options = array();
        if ($request->has('choice_no')) {
            foreach ($request->choice_no as $key => $no) {
                $name = 'choice_options_' . $no;
                $data = array();
                // foreach (json_decode($request[$name][0]) as $key => $item) {
                foreach ($request[$name] as $key => $item) {
                    
                    // array_push($data, $item->value);
                    array_push($data, $item);
                    
                }
                $data = [
                            'attribute_id'=> $no,
                            'values'=>$data
                        ];
                array_push($choice_options, $data);
                
            }
        }
        $update_data->proCategory                = $request->proCategory;
        $update_data->proSubcategory             = $request->proSubcategory;
        $update_data->proChildcategory           = $request->proChildcategory;
        $update_data->proBrand                   = $request->proBrand;
        $update_data->proPcbuilder               = $request->proPcbuilder;
        $update_data->proCctvbuilder             = $request->proCctvbuilder;
        $update_data->proName                    = $request->proName;
        $update_data->proCode                    = $request->proCode;
        $update_data->slug                       = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($request->proName)), '-').'-'.$update_data->id;
        $update_data->proPurchaseprice           = $request->proPurchaseprice;
        $update_data->proOldprice                = $request->proOldprice;
        $update_data->proNewprice                = $request->proNewprice;
        $update_data->proDescription             = $request->proDescription;
        $update_data->shortDescription           = $request->shortDescription;
        $update_data->specification              = $request->specification;
        $update_data->proQuantity                = $request->proQuantity;
        $update_data->unit                       = $request->unit;
        $update_data->aditionalshipping          = $request->aditionalshipping;
        $update_data->deliveryarea               = $request->deliveryarea;
        $update_data->homedelivery               = $request->homedelivery;
        $update_data->video                      = $request->video;
        $update_data->returnwarranty             = $request->returnwarranty;
        $update_data->codavailable               = $request->codavailable;
        $update_data->warranty                   = $request->warranty;
        $update_data->video                      = $request->video;
        $update_data->combo                      = $request->combo;
        $update_data->featured                   = $request->featured;
        $update_data->topSell                    = $request->topSell;
        $update_data->availability               = $request->availability;
        $update_data->attributes                 = json_encode($attributes);
        $update_data->choice_options             = json_encode($choice_options);
        $update_data->status                     = $request->status;
        $update_data->save();

        $productId = $update_data->id;
        $update_images = Productimage::where('product_id', $productId)->get();
        $images = $request->file('image');
        if ($images) {
            foreach ($images as $image) {
                // image01 upload
                $name = time() . '-' . $image->getClientOriginalName();
                $uploadpath = 'public/uploads/product/';
                $image->move($uploadpath, $name);
                $imageUrl = $uploadpath . $name;

                $proimage = new Productimage();
                $proimage->product_id = $productId;
                $proimage->image = $imageUrl;
                $proimage->save();
            }
        } else {
            foreach ($update_images as $update_image) {
                $uimage = $update_image->image;
                $update_image->image = $uimage;
                $update_image->save();
            }
        }
    
        Toastr::success('message', 'Product information update successfully!');
        return redirect('/editor/product/manage');
    }
    public function inactive(Request $request)
    {
        $Unpublished_data = Product::find($request->hidden_id);
        $Unpublished_data->status = 0;
        $Unpublished_data->save();
        Toastr::success('message', 'Product unpublished successfully!');
        return redirect('editor/product/manage');
    }
    public function active(Request $request)
    {
        $published_data = Product::find($request->hidden_id);
        $published_data->status = 1;
        $published_data->save();
        Toastr::success('message', 'Product published successfully!');
        return redirect('editor/product/manage');
    }
    public function productimgdel($id)
    {
        $delete_img = Productimage::find($id);
        $delete_img->delete();
        Toastr::success('message', 'advertisments image  delete successfully!');
        return redirect()->back();
    }
    public function destroy(Request $request)
    {
        $delete_data = Product::find($request->hidden_id);
        $delete_data->delete();
        Toastr::success('message', 'Product delete successfully!');
        return redirect('editor/product/manage');
    }
}
