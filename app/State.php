<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $guarded=[];

    public function hasZone(){
        return $this->hasOne('App\QuizZone', 'id','zone_id');
    }
}

