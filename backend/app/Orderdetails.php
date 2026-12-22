<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Orderdetails extends Model
{
     protected $primaryKey = 'orderDetails';

     public function order() {
          return $this->hasOne('App\Order', 'orderIdPrimary', 'orderId');
     }
     public function image(){
      return $this->hasOne('App\Productimage','product_id','ProductId');
    }
     public function product(){
      return $this->hasOne('App\Product','id','ProductId');
    }
     public function productinvoice(){
      return $this->hasOne('App\Product','id','ProductId')->select('id', 'proCode', 'homedelivery');
    }
}
