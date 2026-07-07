<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded=[];
    public static function countEveryThing(){
       $users=User::count();
       $questions=Question::count();
       $tests=Test::count();
      $data= array('users'=>$users,'questions'=>$questions,'tests'=>$tests);
      return $data;
    }
    public function getTest(){
       return Test::find($this->active_test);
    }

}
