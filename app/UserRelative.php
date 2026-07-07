<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserRelative extends Model
{
    protected $guarded=[];
    protected $table='user_relations';

    public function user(){
        $this->belongsTo('App\User');
    }

    public function fullname(){
        if($this->middle_name){
            return $this->first_name.' '.$this->middle_name.' '.$this->last_name;
        }else{
            return $this->first_name.' '.$this->last_name;
        }
    }
    
    public function City(){
        return $this->hasOne('App\City','id','city');
    }

    public function State(){
        return $this->hasOne('App\State','id','state');
    }

    public function Zone(){
        return $this->hasOne('App\QuizZone','id','quiz_zone');
    }

    public function Relation(){
        return $this->hasOne('App\Relation','id','relation');
    }
}
