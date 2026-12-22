<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Childcategory extends Model
{
    public function subcategory(){
    	return $this->hasOne('App\Subcategory', 'id', 'subcategory_id')->where('status',1);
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
     public function productcount(){
        return $this->hasMany('App\Product','proChildcategory')->where('status',1);
    }
    public function attributes()
    {
        return $this->belongsToMany('App\AttributeCategory', 'attribute_categories');
    }

    
}
