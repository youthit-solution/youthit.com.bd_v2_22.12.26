<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pcbuilder extends Model
{
    public function product()
    {
        return $this->belongsTo(Product::class)->select('id','proName','proNewprice','proOldprice');
    }
    public function image()
    {
      return $this->hasOne('App\Productimage', 'product_id', 'product_id')->latest();
    }
    public function pccategory()
    {
      return $this->hasOne('App\Pcbuildercategory', 'id', 'component_id')->select('id','component_name','type')->latest();
    }
    
}
