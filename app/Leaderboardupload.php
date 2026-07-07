<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Leaderboardupload extends Model
{
    protected $guarded=[];
    
     public function userData($email){
        
        if($email){
            $user=User::where('email',$email)->first();
            return $user;
        }else{
            return '';
        }
    }
    public function userRelativeData($id){
        
        if($id){
            $userrelative=UserRelative::where('user_id',$id)->first();
            return $userrelative;
        }else{
            return '';
        }
    }

    public function User(){
        return $this->hasOne('App\User','id','user_id');
    }

    public function UserRelative(){
        return $this->hasOne('App\UserRelative','user_id','user_id');
    }

    public function Test(){
        return $this->hasOne('App\Test','id','Test_Id');
    }

    public function Zone(){
        return $this->hasOne('App\QuizZone','id','quiz_zone');
    }
}
