<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $primaryKey = 'paymentIdPrimary';

    public function order(){
      return $this->hasOne('App\Order','orderIdPrimary','paymentIdPrimary');
    }
}
