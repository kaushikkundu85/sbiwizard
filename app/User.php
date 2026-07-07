<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    // protected $fillable=['first_name','last_name','email','mobile','password','employee_id','org_password','circle','city'];
    protected $guarded=['is_admin'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function fullname(){
        if($this->middle_name){
            return $this->first_name.' '.$this->middle_name.' '.$this->last_name;
        }else{
            return $this->first_name.' '.$this->last_name;
        }
    }
 
    public function getTest(){
         $data=Setting::find(1);
         return Test::find($data->active_test);
    }
   
   public function userRelative(){
        return $this->hasOne('App\UserRelative','user_id','id');
    }
    public function userAnswer(){
        $data=UserAnswer::where('user_id',$this->id)->where('test_id',$this->active_test)->get();
        return $data;
        //return $this->hasMany('App\UserAnswer');
    }

    public function playTest(){
        $data=PlayTest::where('user_id',$this->id)->where('test_id',$this->active_test)->first();
        return $data;
    }
    public function Test(){
        $data=Test::find($this->active_test);
        return $data;
    }
    public function playTests(){
        return $this->hasMany('App\PlayTest','user_id','id');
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

    public function ActiveTest(){
        return $this->hasOne('App\Test','id','active_test');
    }

  
 
}
