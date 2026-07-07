<?php

use Illuminate\Http\Request;
use App\UserAnswer;
use Illuminate\Support\Facades\DB;
use App\PlayTest;
use App\User;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
/*
Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
*/

Route::get('/{row}/{limit}',function(Request $request){
    $user_answers = DB::select('select user_id from user_answers group by user_id limit '.$request->row.','.$request->limit);
    $export = '';
    $export .= '
         <table border="1"> 
         <tr> 
         <th>user_id</th> 
         <th>question_id</th> 
         <th>question_repeats</th> 
         </tr>
         ';
    foreach($user_answers as $answer){
        
         $answerData = DB::select("SELECT COUNT('question_id') as question_repeats,question_id,user_id FROM user_answers WHERE test_id = 2 AND user_id = ".$answer->user_id." GROUP BY  question_id HAVING question_repeats>1");
        if (sizeof($answerData) ) { 
         //dump($answerData[0]);
         $export .= '
             <tr>
             <td>'.$answerData[0]->user_id.'</td> 
             <td>'.$answerData[0]->question_id.'</td> 
             <td>'.$answerData[0]->question_repeats.'</td> 
             </tr>
             ';        
        }
    
    }
    $export .= '</table>';
    header('Content-Type: application/xls');
    header('Content-Disposition: attachment; filename=answer.xls');
    echo $export;    
});

// Route::get('/play_test',function(Request $request){
//         $students = [];

//         if (($open = fopen(public_path() . "/Final-200-users-list.csv", "r")) !== FALSE) {

//             while (($data = fgetcsv($open, 1000, ",")) !== FALSE) {
//                 if(is_numeric($data[0])){
                    
//                     $user_id = $data[0];
//                     $students[] = $data[0];
//                     $checkUser = User::find($user_id);
//                     $checkUser->active_test = 2;
//                     $checkUser->save();
//                 }
//             }

//             fclose($open);
//         }

//         echo "<pre>";
//         print_r($students);
// });  

