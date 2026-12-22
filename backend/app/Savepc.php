<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Savepc extends Model
{
    public function coresavepc(){
        return $this->hasMany('App\SavepcDetails','savepc_id')->where('type',1);
    }
    public function perisavepc(){
        return $this->hasMany('App\SavepcDetails','savepc_id')->where('type',2);
    }
}
