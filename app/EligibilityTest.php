<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EligibilityTest extends Model
{
    protected $guarded=[];

    public function Zone(){
        return $this->hasOne('App\QuizZone','id','zone');
    }
    public function Test(){
        return $this->hasOne('App\Test','id','test_id');
    }

    public function ActivateTest(){
        return $this->hasOne('App\Test','id','activate_test_id');
    }
}
