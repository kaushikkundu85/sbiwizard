<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $guarded=[];

    public function quizTypeTitle($quiz_type_id){
        
        if($quiz_type_id){
            $quiz_type=QuizType::where('id',$quiz_type_id)->first();
            return $quiz_type->title;
        }else{
            return '';
        }
    }

    public function questionImage($question_id){
        
        if($question_id){
            $questionImage=QuestionImage::where('question_id',$question_id)->first();
            if($questionImage){
                return $questionImage->image;

            }else{
                return '';

            }
        }else{
            return '';
        }
    }

    public function test(){
        return $this->hasOne('App\Test','id','test_id');
    }
}
