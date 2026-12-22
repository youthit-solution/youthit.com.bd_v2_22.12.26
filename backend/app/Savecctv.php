<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Savecctv extends Model
{
    public function coresavecctv(){
        return $this->hasMany('App\SavecctvDetails','savecctv_id')->where('type',1);
    }
    public function perisavecctv(){
        return $this->hasMany('App\SavecctvDetails','savecctv_id')->where('type',2);
    }
}
