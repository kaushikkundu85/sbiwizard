<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LeaderboardResult extends Model
{
    protected $guarded=[];
    protected $table = 'leaderboard_results';

    public function Test(){
        return $this->hasOne('App\Test','id','Test_Id');
    } 
    
    public function Zone(){
        return $this->hasOne('App\QuizZone','id','quiz_zone');
    }
    
    public function User(){
        return $this->hasOne('App\User','id','user_id');
    }
    
    public function UserRelative(){
        return $this->hasOne('App\UserRelative','user_id','user_id');
    }
}
