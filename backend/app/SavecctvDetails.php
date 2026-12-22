<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SavecctvDetails extends Model
{
     public function component(){
        return $this->hasOne('App\CctvbuilderCategory','id','component_id')->select('id','component_name');
    }
    public function product(){
        return $this->hasOne('App\Product','id','product_id')->select('id','proName');
    }
}
