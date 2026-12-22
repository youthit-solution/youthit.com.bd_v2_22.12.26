<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{    
  protected $casts = [
      'created_at'  => 'date:d-m-Y',
    ];
    public function district(){
      return $this->hasOne('App\District','id','district');
    }
}
