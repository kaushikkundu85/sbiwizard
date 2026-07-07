<?php

namespace App\Imports;

use App\Question;
use App\QuizType;
use App\Test;
use Maatwebsite\Excel\Concerns\ToModel;

class QuestionsImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
            $check_quiz_type = QuizType::find($row[1]);
            $check_test = Test::find($row[0]);
               
            if($row[2] != 'Name' && $row[2] != '' && $check_quiz_type && $check_test && $row[7]>=1 && $row[7] <= 4 ){
                return new Question([
                    'test_id'     => $row[0],
                    'quiz_type_id'     => $row[1],
                    'name'     => $row[2],
                    'option_1'    => $row[3], 
                    'option_2'    => $row[4], 
                    'option_3'    => $row[5], 
                    'option_4'    => $row[6], 
                    'answer'    => $row[7], 
                ]);
            }
        
    }
}
