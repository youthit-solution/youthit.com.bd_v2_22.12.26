<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pcbuildercategory extends Model
{
    public function pcart()
    {   $request = request();
         return $this->hasOne('App\Pcbuilder','component_id','id')->where('customer_id',$request->header('customerid'))->latest();
    }
}
