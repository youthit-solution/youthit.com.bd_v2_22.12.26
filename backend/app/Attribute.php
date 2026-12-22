<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    public function attribute_values()
    {
        return $this->hasMany('App\AttributeValue','attribute_id')->where('status',1)->select('id','name','attribute_id');
    }
}
