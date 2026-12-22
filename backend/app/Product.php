<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   
    

    public function sizes()
    {
        return $this->belongsToMany('App\Size', 'productsizes')->withPivot('category_id','subcategory_id','childcategory_id','brand_id');
    }

    public function colors()
    {
        return $this->belongsToMany('App\Color', 'productcolors')->withPivot('category_id','subcategory_id','childcategory_id','brand_id');
    }
    public function units()
    {
        return $this->belongsToMany('App\Unit', 'producttags')->withTimestamps();
    }

    public function image()
    {
        return $this->hasOne('App\Productimage', 'product_id', 'id');
    }
    public function images()
    {
        return $this->hasMany('App\Productimage', 'product_id');
    }
    public function reviews()
    {
        return $this->hasMany('App\Review', 'product_id');
    }
    public function category()
    {
        return $this->hasOne('App\Category', 'id', 'proCategory');
    }
    public function subcat()
    {
        return $this->hasOne('App\Subcategory', 'id', 'proSubcategory');
    }
    public function childcat()
    {
        return $this->hasOne('App\Childcategory', 'id', 'proChildCategory');
    }
    public function categories()
    {
        return $this->belongsTo('App\Category', 'proCategory');
    }
    public function brand()
    {
        return $this->hasOne('App\Brand', 'id', 'proBrand');
    }
    public function seller()
    {
        return $this->hasOne('App\Seller', 'id', 'seller_id')->select('id', 'sellerName', 'shopName', 'slug', 'shopcode');
    }
}
