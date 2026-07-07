<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class QuizZone extends Model
{
    protected $guarded=[];

    public function Zone(){
        return $this->hasOne('App\User','quiz_zone','id');
    }
}

