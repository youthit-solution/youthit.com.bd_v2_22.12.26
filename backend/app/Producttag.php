<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Producttag extends Model
{
     public function tag(){
      return $this->hasOne('App\Unit','id','unit_id');
    }
}
