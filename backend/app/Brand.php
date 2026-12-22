<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    
   public function colors()
    {
        return $this->belongsToMany('App\Color','productcolors')->distinct();
    }
   public function sizes()
    {
        return $this->belongsToMany('App\Size','productsizes')->distinct();
    }
}
