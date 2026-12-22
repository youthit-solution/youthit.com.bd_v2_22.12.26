<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [];
    
    public function menusubcategories()
    {
        return $this->hasMany('App\Subcategory')->where('status', 1)->select('subcategoryName','slug','category_id','id');
    }

    public function subcategories()
    {
        return $this->hasMany('App\Subcategory')->where('status', 1);
    }
    public function childcategories()
    {
        return $this->hasManyThrough('App\Childcategory', 'App\Subcategory');
    }
    public function products()
    {
        return $this->hasMany('App\Product', 'proCategory');
    }
    public function productcount()
    {
        return $this->hasMany('App\Product', 'proCategory')->where('status', 1);
    }
    public function colors()
    {
        return $this->belongsToMany('App\Color', 'productcolors')->distinct();
    }
    
    public function sizes()
    {
        return $this->belongsToMany('App\Size', 'productsizes')->distinct();
    }
    public function tags()
    {
        return $this->belongsToMany('App\Unit', 'producttags')->distinct();
    }
    public function attributes()
    {
        return $this->belongsToMany('App\AttributeCategory', 'attribute_categories');
    }

}
