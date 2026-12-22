<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cctvbuilder extends Model
{
     public function product()
    {
        return $this->belongsTo(Product::class)->select('id','proName','proNewprice','proOldprice','proQuantity');
    }
    public function image()
    {
      return $this->hasOne('App\Productimage', 'product_id', 'product_id')->latest();
    }
    public function pccategory()
    {
      return $this->hasOne('App\CctvbuilderCategory', 'id', 'component_id')->select('id','component_name','type')->latest();
    }
}
