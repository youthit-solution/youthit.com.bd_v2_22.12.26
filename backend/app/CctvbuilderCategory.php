<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
class CctvbuilderCategory extends Model
{
    public function pcart()
    {
        $request = request();
         return $this->hasOne('App\Cctvbuilder','component_id','id')->where('customer_id',$request->header('customerid'))->latest();
    }
}
