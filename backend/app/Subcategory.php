<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
	public function category(){
    	return $this->belongsTo('App\Category');
    }
     public function menuchildcategories(){
    	return $this->hasMany('App\Childcategory')->where('status',1)->select('id','childcategoryName','slug','subcategory_id');
    }

    public function childcategories(){
    	return $this->hasMany('App\Childcategory')->where('status',1);
    }

    public function productcount(){
        return $this->hasMany('App\Product','proSubcategory')->where('status',1);
    }
    public function colors()
    {
        return $this->belongsToMany('App\Color','productcolors')->distinct();
    }
    public function sizes()
    {
        return $this->belongsToMany('App\Size','productsizes')->distinct();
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
