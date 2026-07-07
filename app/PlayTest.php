<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PlayTest extends Model
{
    protected $guarded=[];

    public function user(){
        return $this->hasOne('App\User','id','user_id');
    }

    public function test(){
        return $this->hasOne('App\Test','id','test_id');
    }
}

