<?php

namespace App\Http\Controllers\Front;


use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\City;

use App\State;

use App\QuizZone;

use App\Relation;

use App\PlayTest;

use App\EmailFilter;

use App\UserRelative;

use App\EligibilityTest;

use App\Leaderboardupload;

use App\Question;

use App\Setting;

use App\UserAnswer;

use App\User;

use App\Leaderboard;

use App\Course;

use Illuminate\Support\Carbon;

use Mail;

use PDF;

use Session;
use Auth;


class QuizController extends Controller
{

     public function quizFormat(Request $req)
    {

        return view('front.quiz.quiz-format');

    }

     public function quizCondition(Request $req)
    {

        return view('front.quiz.quiz-condition');

    }



     public function quiz(Request $req)
    {

        $setting=Setting::find(1);

        if(!$setting->getTest()){

            return back()->with('messageError', 'Quiz not available.');

        }

        $user=auth()->user();

        

        $current_time=Carbon::now();

        if( !$current_time->between($setting->getTest()->test_start, $setting->getTest()->test_end)) {

            return back()->with('messageError', 'Sorry Quiz not started or the time has elapsed');

        }

        $timer = $setting->getTest()->timer; //in min

        $qText = $setting->getTest()->question_text;

        $qImage = $setting->getTest()->question_image;

        $totalQ = $qText + $qImage;

        

        $userAnswer=$user->userAnswer();

        $userAnswernum= $userAnswer->count();

        if(!$user->playTest()){

            return back()->with('messageError','You are not eligible for this Quiz.');

        }

        if($user->active_test != $setting->getTest()->id){

            return back()->with('messageError','You are not eligible for this Quiz.');

        }

        /*if($userAnswernum>=$totalQ || $user->playTest()->is_played){

            return redirect()->route('front-result')->with('messageError','You have already played the Quiz');

        }

        if($user->playTest()->timer > 0){

            $user->playTest()->update(['is_played'=>true]);

            return redirect()->route('front-result')->with('messageError','You have already played the Quiz');

        }*/
        
        if(Auth::user()->playTest()->if_quiz_started_to_play == 1 && Auth::user()->playTest()->play_started_time != NULL && !$user->playTest()->is_played && Auth::user()->playTest()->is_logged_out == 1)
        {
            return redirect('/result')->with('message', 'You are not permitted to play the Quiz again');        
            
        }
        if($userAnswernum>=$totalQ || $user->playTest()->is_played){
            return redirect()->route('front-result')->with('message','You have already played the Quiz');
        }
        
        $user->playTest()->update(['if_quiz_started_to_play'=>1,'play_started_time'=>date('Y-m-d H:i:s')]);

        $ids=$userAnswer->pluck('question_id');

        

        $active_test = $setting->getTest()->id;

      

        $questionsText = Question::where('test_id',$active_test)->where('quiz_type_id',1)->inRandomOrder();

        $questionsImage = Question::where('test_id',$active_test)->where('quiz_type_id',2)->inRandomOrder();

      if($ids){

        $questionsText= $questionsText->whereNotIn('id', $ids);

        $questionsImage= $questionsImage->whereNotIn('id', $ids);

      }

      if($userAnswernum){

        $questionsText= $questionsText->limit($qText-$userAnswernum);

        $questionsImage= $questionsImage->limit($qImage-$userAnswernum);

      }else{
          
        $questionsText= $questionsText->limit($qText);

        $questionsImage= $questionsImage->limit($qImage);

      }

      $questionsText=$questionsText->get();

      $questionsImage=$questionsImage->get();

      //echo '<pre>';
      //print_r($questionsText);
      //print_r($questionsImage);
      //echo '</pre>';


        if($user->set_questions){

            $question_list = json_decode($user->set_questions,true);

            $question_data = [];

            $j = 0;

            if(count($ids) > 0){

                foreach($question_list as $question){

                    $st = true;

                    foreach($ids as $id){

                        if(is_object($question))
                        {
                            if($id == $question->id){
                                $st = false;
                            }
                        }
                        else
                        {
                            if($id == $question['id']){
                                $st = false;
                            }
                        }

                    }

                    if($st){

                        $j++;

                        $question_data[$j] = $question; 

                    }

                }

                    $questions = $question_data;

            }else{

                    $questions = $question_list;

            }
            
            $questions = json_decode(json_encode($questions));

        }else{

          $questions = [];
          $i = 0;
          if(count($questionsText)>0)
          {
              foreach($questionsText as $question){
                 
                 $question =  $question->toArray();
                  $i++;
                  $each_question_options = [];
                  $ques_ans_text = $question['option_'.$question['answer']];
                  
                  
                  array_push($each_question_options,$question['option_1']);
                  array_push($each_question_options,$question['option_2']);
                  array_push($each_question_options,$question['option_3']);
                  array_push($each_question_options,$question['option_4']);
                  
                  
                  shuffle($each_question_options);
                  shuffle($each_question_options);
                  foreach($each_question_options as $e => $each_question_option)
                  {
                      $question['option_'.($e+1)] = $each_question_option;
                      
                      if($ques_ans_text == $each_question_option)
                      {
                          $question['answer'] = $e+1;
                      }
                  }
                  $questions[$i] = $question;
              }
          }
          
          if(count($questionsImage)>0)
          {
              foreach($questionsImage as $question)
              {
                  $question =  $question->toArray();
                  $i++;
                  
                  $each_question_options = [];
                  $ques_ans_image = $question['option_'.$question['answer']];
                  
                  
                  array_push($each_question_options,$question['option_1']);
                  array_push($each_question_options,$question['option_2']);
                  array_push($each_question_options,$question['option_3']);
                  array_push($each_question_options,$question['option_4']);
                  
                  
                  shuffle($each_question_options);
                  shuffle($each_question_options);
                  
                  foreach($each_question_options as $e => $each_question_option)
                  {
                      $question['option_'.($e+1)] = $each_question_option;
                      
                      if($ques_ans_image == $each_question_option)
                      {
                          $question['answer'] = $e+1;
                      }
                  }
                  
                  $questions[$i] = $question;
              }
          }
          
          shuffle($questions);
          
          $questionjson = json_encode($questions);
          
          $user->update(['set_questions'=>$questionjson]);
 

        }

    

        $carbonmin= $current_time->diffInMinutes($setting->getTest()->test_end);

        $tmin=$user->playTest()->timer/60;

        $lastPlayTestTimeSec = $user->playTest()->timer;

        $stimer=$carbonmin>$timer ? $timer-$tmin : $carbonmin-$tmin;

        $test_end_time=$stimer;

        return view('front.quiz.quiz',compact('questions','userAnswernum','test_end_time','totalQ','lastPlayTestTimeSec'));

    }

    public function result(Request $req)
    {

        $setting=Setting::find(1);

        $timer = $setting->getTest()->timer; //in min

        $qText = $setting->getTest()->question_text;

        $qImage = $setting->getTest()->question_image;

        $totalQ = $qText + $qImage;



         $user=auth()->user();

         $userAnswer=$user->userAnswer();

         $userAnswernum= $userAnswer->count();

         if(!$user->playTest()){

            return back()->with('message','You are not eligible for this Quiz.');

          }
          
          if(Auth::user()->playTest()->if_quiz_started_to_play == 0)
        {
            return redirect()->route('front-home')->with('message','You have not played yet.');
        }
          
        if(Auth::user()->playTest()->if_quiz_started_to_play == 1 && Auth::user()->playTest()->play_started_time != NULL && !$user->playTest()->is_played && Auth::user()->playTest()->is_logged_out == 0)
        {
            return redirect()->route('front-home')->with('message','Play full game');
        }  

         //if(!($userAnswernum>=$totalQ || $user->playTest()->is_played))

           // return redirect()->route('front-home')->with('message','Play full game');

        

         if(Auth::user()->playTest()->if_quiz_started_to_play == 1 && $user->playTest()->is_played && !$user->playTest()->certificate_send){

            

         $__data=array('user'=>$user,'relative'=>$user->userRelative);

         



         $pdf = PDF::loadView('front.cms.sertificate',$__data);
         
         
         $testId = $setting->active_test;
         $testName = $setting->getTest()->name;
         $subject = 'Successfully Completed '.$testName;
         //$content = 'Successfully completed '.$testName;
         
         $content = 'Dear user, <p><br>Congratulations on completing the preliminary round of SBI Wizards 2025.</p><p>Leaderboard with names of successful teams for the next physical round will be published on the website by 21st June.</p><p>Your participation e-certificate is attached in this email.</p><p>We, look forward to your continued interest going forward.</p><br><br>Warm Regards,<br>Team SBI Wizards';
         
         
         $data = ['to' => $user->email,  'subject' => $subject, 'content' => $content, 'from' => env('MAIL_USERNAME') ];
         $dataRelative = ['to' => $user->userRelative->email,  'subject' => $subject, 'content' => $content, 'from' => env('MAIL_USERNAME') ];

            /*try{

                Mail::send([], [], function ($message) use ($data,$pdf,$testId,$testName)
                {

                    $message->from($data['from'], $testName);

                    $message->to($data['to']);

                    $message->subject($data['subject']);
                    
                    $message->setBody($data['content'], 'text/html');

                    if($testId == 1){

                        $message->attachData($pdf->output(), 'SBI-Wizard-Quiz-Certificate.pdf');

                    }

                });
                
                Mail::send([], [], function ($message) use ($dataRelative,$pdf,$testId,$testName)
                {

                    $message->from($dataRelative['from'], $testName);

                    $message->to($dataRelative['to']);

                    $message->subject($dataRelative['subject']);

                    if($testId == 1){

                        $message->attachData($pdf->output(), 'SBI-Wizard-Quiz-Certificate.pdf');

                    }

                });



            }catch(\Exception $e){

                    // Get error here
                    dd($e->getMessage());

            }    

            if (!Mail::failures()) {

                $user->playTest()->update(['certificate_send'=>true]);

            }*/

                $leaderboard = Leaderboard::where('user_id',$user->id)->where('Email_ID',$user->email)->where('Test_Id',$user->active_test)->first();

                if($leaderboard && $leaderboard->id){



                }else{

                    Leaderboard::create([

                        'user_id'=> $user->id,

                        'First_Name'=> $user->first_name,

                        'Last_Name'=> $user->last_name,

                        'quiz_zone'=> $user->quiz_zone,

                        'Test_Id'=> $user->active_test,

                        'Email_ID'=> $user->email,
                        
                        'City'=> $user->city,

                        'Score'=> $user->playTest()->marks,

                        'Time_Taken_Seconds'=> $user->playTest()->timer,

                    ]);
                    
                    $timer = $user->playTest()->timer;
                    $user->playTest()->update(['timer'=>$timer]);

                }


        }

       

        

        return view('front.quiz.result');

    }
    
    public function answerSubmit(Request $req){
        $setting=Setting::find(1);
        $timer = $setting->getTest()->timer; //in min
        $qText = $setting->getTest()->question_text;
        $qImage = $setting->getTest()->question_image;
        $totalQ = $qText + $qImage;

      $questions=$req->except('_token');
      $user=auth()->user();
      $useranswer=$user->userAnswer();
       if($useranswer && $useranswer->count()>=$totalQ){
           $user->playTest()->update(['is_played'=>true]);
          return response()->json(['status'=>'failed','error'=>'yes']);
        }
      $question_id=explode('question_',$questions['name'])[1];
        //$cq=Question::find($question_id); old way
        
        $cq = json_decode($user->set_questions,true); /// new way
        
        $question_id = explode('_',$questions['name']);
        $question_id = $question_id[1];
        //echo '<pre>';
        //print_r($questions);
        //print_r($cq);
        //echo '</pre>';
        
        $mark = 0;
        foreach($cq as $initial_user_question)
        {
        
            if($initial_user_question['id'] == $question_id)
            {
                if($initial_user_question['answer']==$questions['answer']){
                    $mark = 1;
                    $save_marks = $user->playTest()->marks+$mark;
                    if($save_marks >= $totalQ){
                        $save_marks=$totalQ;
                    }
                    $user->playTest()->update(['marks'=>$save_marks]);
                }
            }
        }
        
        $timer_sec = $timer*60;
        $save_timer = $user->playTest()->timer+$questions['timer'];
        if($save_timer >= $timer_sec){
            $save_timer=$timer_sec;
        }
        $user->playTest()->update(['timer'=>$save_timer]);
        UserAnswer::create(['test_id'=>$user->active_test,'user_id'=>$user->id,'question_id'=>$question_id,'answer'=>$questions['answer'],'marks'=>$mark,'timer'=>$questions['timer']]);
         $useranswer=$user->userAnswer();
        if($useranswer && $useranswer->count()>=$totalQ){
             $user->playTest()->update(['is_played'=>true]);
          return response()->json(['status'=>'failed','error'=>'yes']);
        }
         return response()->json(['status'=>'success','error'=>'no']);
         }
      public function timeEnd(Request $req){
            $setting=Setting::find(1);
            $timer = $setting->getTest()->timer; //in min
            $timer_in_sec = $timer*60;

           $user=auth()->user();
            $user->playTest()->update(['timer'=>$timer_in_sec,'is_played'=>true]);
           return response()->json(['status'=>'success','error'=>'no']);
      } 
      public function timeSubmit(Request $req){
        $user=auth()->user();
        $setting=Setting::find(1);
        $timer = $setting->getTest()->timer; //in min
        $timer_sec = $timer*60;
        $save_timer=$req->timer;
        if($save_timer >= $timer_sec){
            $save_timer=$timer_sec;
        }
        $user->playTest()->update(['timer'=>$save_timer]);
       return response()->json(['status'=>'success','error'=>'no']);
  }

    

    /*public function answerSubmit(Request $req){

        $setting=Setting::find(1);

        $timer = $setting->getTest()->timer; //in min

        $qText = $setting->getTest()->question_text;

        $qImage = $setting->getTest()->question_image;

        $totalQ = $qText + $qImage;



      $questions=$req->except('_token');

      $user=auth()->user();

      $useranswer=$user->userAnswer();

       if($useranswer && $useranswer->count()>=$totalQ){

           $user->playTest()->update(['is_played'=>true]);

          return response()->json(['status'=>'failed','error'=>'yes']);

        }

      $question_id=explode('question_',$questions['name'])[1];

        $cq=Question::find($question_id);

        $mark = 0;

        if($cq->answer==$questions['answer']){

            $mark = 1;

            $save_marks = $user->playTest()->marks+$mark;

            if($save_marks >= $totalQ){

                $save_marks=$totalQ;

            }

            $user->playTest()->update(['marks'=>$save_marks]);

        }

        $timer_sec = $timer*60;

        $save_timer = $user->playTest()->timer+$questions['timer'];

        if($save_timer >= $timer_sec){

            $save_timer=$timer_sec;

        }

        $user->playTest()->update(['timer'=>$save_timer]);

        UserAnswer::create(['test_id'=>$user->active_test,'user_id'=>$user->id,'question_id'=>$question_id,'answer'=>$questions['answer'],'marks'=>$mark,'timer'=>$questions['timer']]);

         $useranswer=$user->userAnswer();

        if($useranswer && $useranswer->count()>=$totalQ){

             $user->playTest()->update(['is_played'=>true]);

          return response()->json(['status'=>'failed','error'=>'yes']);

        }

         return response()->json(['status'=>'success','error'=>'no']);

         }

      public function timeEnd(Request $req){

            $setting=Setting::find(1);

            $timer = $setting->getTest()->timer; //in min

            $timer_in_sec = $timer*60;



           $user=auth()->user();

            $user->playTest()->update(['timer'=>$timer_in_sec,'is_played'=>true]);

           return response()->json(['status'=>'success','error'=>'no']);

      } 

      public function timeSubmit(Request $req){

        $user=auth()->user();

        $setting=Setting::find(1);

        $timer = $setting->getTest()->timer; //in min

        $timer_sec = $timer*60;

        $save_timer=$req->timer;

        if($save_timer >= $timer_sec){

            $save_timer=$timer_sec;

        }

        $user->playTest()->update(['timer'=>$save_timer]);

       return response()->json(['status'=>'success','error'=>'no']);

  }    */
  
  
  

      



}

