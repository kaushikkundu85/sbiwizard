<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\User;
use App\Ip;
use App\City;
use App\State;
use App\QuizZone;
use App\Relation;
use App\Question;
use App\Course;
use App\PlayTest;
use App\EmailFilter;
use App\UserRelative;
use App\EligibilityTest;
use App\Leaderboard;
use App\Leaderboardupload;
use App\UserAnswer;
use Mail;
use Illuminate\Support\Carbon;
use App\Setting;
use PDF;
use DB;

class HomeController extends Controller
{
    public function index(Request $request){

        $reg_count = User::all()->count();
        $reg_count = $reg_count -1;
        $ip_count = Ip::all()->count();
        return view('front.home',compact('reg_count','ip_count'));
    }
    
    
    // for developer
    public function numberExport(){
        $all_user = User::where('marks',0)->get();
        $html = '';
        foreach($all_user as $item){
            $html .=$item->mobile.'<br>';
        }
        return $html;
    }
   
    public function login(Request $req)
    {
        if ($req->isMethod('POST'))
        {
           $credential = $req->validate(['email' => 'required|email', 'password' => 'required']);
        
            if (Auth::attempt(['email' => $req->email, 'password' => $req->password]))
            {
                $req->session()->regenerate();
               
                Auth::login(Auth::user(),$req->filled('remember_me'));
                
                if(Auth::user()->playTest() && Auth::user()->playTest()->if_quiz_started_to_play == 1 && Auth::user()->playTest()->play_started_time != NULL)
                {
                    return redirect('/result')->with('message', 'Successful Login');
                }
                
                return redirect()->route('front-quiz-condition')->with('message', 'Successful Login');
            }
            else
            {
                return redirect()->back()->with('messageError', 'Invalid credential - Either Player 1 / Primary Mail Id or password combination is wrong. Check Player 1 email id for login credentials.');
            }
        }
        return view('front.main.login');
        
    }
    public function signup(Request $req)
    {
        $email_filters = EmailFilter::first();
        if ($req->isMethod('POST'))
        {
            if(!$req->email){
                return back()->with('messageError', 'Invalid email address : '.$req->email.$email_filters->email_pattern);
            }
            if (filter_var($req->email, FILTER_VALIDATE_EMAIL)) {
                return back()->with('messageError', 'Invalid email address : '.$req->email.$email_filters->email_pattern);
            }

            if (str_contains($req->email, '@') || str_contains($req->email, $email_filters->email_pattern)) { 
                return back()->with('messageError', 'Invalid email address : '.$req->email.$email_filters->email_pattern);
            }
            
            if($req->email_domain == $email_filters->email_pattern){
                $email = $req->email.$req->email_domain;
            }else{
                $email = $req->email.$email_filters->email_pattern;
            }
            $check_email=User::where('email',$email)->first();
            if($check_email){
                return back()->with('messageError', 'Email id alredy exist.');
            }
           
            $setting=Setting::find(1);
        
            $validation=$req->validate([
            'first_name' => 'required|alpha|min:1|max:255',
             'last_name' => 'required|alpha|min:1|max:255',
            'mobile' => 'required|unique:users|numeric|regex:/^[6-9]\d{9}$/',
            'employee_id'=>'required|unique:users|min:3|alpha_num',
             'city'=>'required|string',
             'other_city'=>'nullable|required_if:city,Other|alpha|min:3|max:50',
             'quiz_zone'=>'required|string',
             'first_name2'=>'required|alpha|min:1|max:255',
             'last_name2' => 'required|alpha|min:1|max:255',
             'email2' => 'required|email|unique:user_relations,email|max:120',
             'relation'=>'required|string',
             'city2'=>'required|string',
             'other_city2'=>'nullable|required_if:city2,Other|alpha|min:3|max:50',
             'password'=>'required|min:5|confirmed',
             'other_relation'=>'nullable|required_if:relation,Other|alpha_dash|min:3|max:50',
             ]);
            
             $current_time=Carbon::now();
           if(!$current_time->between($setting->getTest()->reg_start, $setting->getTest()->reg_end)){
            return back()->with('messageError', 'Either Quiz Registration has not Started or Quiz registration is closed.');
           }
         
          $result =   User::create([
               'first_name'=>$req->first_name,
               'last_name'=>$req->last_name,
               'email'=>$email,
               'mobile'=>$req->mobile,
               'employee_id'=>$req->employee_id,
               'city'=>$req->city,
               'other_city'=>$req->other_city,
               'quiz_zone'=>$req->quiz_zone,
               'password'=>bcrypt($req->password),
               'org_password'=>$req->password,
               'other_city'=>$req->other_city,
               'active_test'=>$setting->active_test,
               ]);
            $result2= UserRelative::create([
                'first_name'=>$req->first_name2,
               'last_name'=>$req->last_name2,
               'email'=>$req->email2,
               'city'=>$req->city2,
               'other_city'=>$req->other_city2,
               'relation'=>$req->relation,
               'user_id'=>$result->id,
               'other_city'=>$req->other_city2,
               'other_relation'=>$req->other_relation,
          ]);
           
            $play_test = PlayTest::create([
                'user_id'=>$result->id,
                'test_id'=>$setting->active_test
            ]);


            $company_msg = '<p align="justify">Dear Sir/ Madam, <br/><br/>Congratulations for successfully registering to play <b>SBI Wizards Family Quiz-2025</b>. <br/>Your login is '.$result->email.'<br/> and password is '.$result->org_password.'<br/> <br/><br/>You may login to play the PRELIMINARY Round of the Quiz anytime within stipulated timeline.<br/><br/><br/>The Preliminary round will be active from 10 AM, 14th June-2025 till 06.00 PM of 20th June-2025.<br/><br/>However we advise you to attempt the Quiz well within the stipulated timeframe to avoid any unforeseen circumstances at the last moment.<br/><br/><br/>Participants are also advised to check for fast internet speeds, updated browser and modern system configuration.<br/><br/><br><br/>Organisers of SBI Wizards will not be responsible for any technical issues arising at the user end or due to server related issues.<br/><br/>In case of any inadvertent technical issues related to login you may write back to us on the same email or contact@sbiwizards.com ( for technical issues only). <br/><br/><br/><br/>For any server related issues at the time of login you are urged to visit the website after sometime as server related issues are not controlled by the the organisers and is dependent on third party interventions. <br/><br/><br/><br/>Quiz Login URL <a href="'.route('front-login').'">'.route('front-login').'</a>.
                <br/>So put on your thinking caps and let’s get Quizzing!!!!!<br/><br/>Best of Luck for the Quiz<br/><br/><br/><br>Regards <br/><b>Team SBI Wizards</b></p>';

            $__data=array('user'=>$result,'relative'=>$result2);
            $pdf = PDF::loadView('front.cms.sertificate',$__data);
            $data = ['to' => $result->email, 'subject' => 'SBI WIZARDS 2025 FAMILY QUIZ REGISTRATION SUCCESSFULLY DONE', 'content' => $company_msg, 'from' => env('MAIL_USERNAME') ];
            try{
                Mail::send([], [], function ($message) use ($data,$pdf)
                {
                    $message->from($data['from'], 'SBI Wizards');
                    $message->to($data['to']);
                    $message->subject($data['subject']);
                    $message->setBody($data['content'], 'text/html');
                    // $message->attachData($pdf->output(), 'certificate.pdf');
                    
                });
        
            }catch(\Exception $e){
                // Get error here
            } 

            return back()->with('message', 'Your registration has been successfully completed. Use the login credentials of the primary user (SBI employee) used at the time of registration. The login credential is case sensitive hence use correct spelling to get access to play the quiz.');
        }
        $cities = City::all();
        $states = State::all();
        $quiz_zones = QuizZone::all();
        $relations = Relation::all();

        return view('front.main.signup',compact('cities','states','quiz_zones','relations','email_filters'));
    }  
    public function zone_ajax(Request $request)
    {
        //  ajax : fetch zone
        if($request->state_id){
            $state_id = $request->state_id;
            $zone = State::where('id',$state_id)->with('hasZone')->get();
            $states = State::where('zone_id',$zone[0]->hasZone->id)->get();
        }else{
            $zone = [];
            $states = [];
        }
        return response()->json([
            'zone' => $zone,
            'states' => $states
        ]);

        
    }
    public function member_one_email_ajax(Request $request)
    {
        //  ajax : fetch zone
        if($request->team_member_one_email){
            $team_member_one_email_block = $this->emailFilterFun($request->team_member_one_email,1);
            if(!$team_member_one_email_block){
                return response()->json([
                    'email' => $request->team_member_one_email,
                    'status' => false,
                ]);
            }else{
                return response()->json([
                    'email' => $request->team_member_one_email,
                    'status' => true,
                ]);
            }
        }else{
            return response()->json([
                'email' => '',
                'status' => false,
            ]);
        }

        
    }
    public function member_two_email_ajax(Request $request)
    {
        //  ajax : fetch zone
        if($request->team_member_two_email){
            $team_member_two_email_block = $this->emailFilterFun($request->team_member_two_email,1);
            if(!$team_member_two_email_block){
                return response()->json([
                    'email' => $request->team_member_two_email,
                    'status' => false,
                ]);
            }else{
                return response()->json([
                    'email' => $request->team_member_two_email,
                    'status' => true,
                ]);
            }
        }else{
            return response()->json([
                'email' => '',
                'status' => false,
            ]);
        }

        
    }
    public function logout()
    {
        if(Auth::user()->playTest()->if_quiz_started_to_play == 1 && Auth::user()->playTest()->play_started_time != NULL && !Auth::user()->playTest()->is_played)
        {
            auth()->user()->playTest()->update(['is_logged_out'=>1,'is_played'=>true]); 
        }
        
        Auth::logout();
        return redirect('/')->with('message','Logout Successful');
        
    }
   
    public function forgotPassword(Request $req)
    {
          
        if ($req->isMethod('POST'))
        {
             
            $req->validate(['email' => 'required|email']);
            $result = User::where('email', $req->email)->first();
            
            if ($result)
            
            {
                $link = route('front-reset-password',['id'=>md5($result->id)]);
                
                $company_msg = 'You have requested for change your password<br>Please click the below<br><a href="'.$link.'">Reset Password</a>';
                
                $pass = str_random(10);
                $result->password = bcrypt($pass);
                $result->org_password = $pass;
                $data = ['to' => $result->email, 'subject' => 'SBI Wizards Quiz Newly Password', 'content' => $company_msg, 'from' => env('MAIL_USERNAME') ];
                try{
                    Mail::send([], [], function ($message) use ($data)
                    {
                        $message->from($data['from'], 'Sbiwizards Quiz');
                        $message->to($data['to']);
                        $message->subject($data['subject']);
                        $message->setBody($data['content'], 'text/html');
                    });
                }catch(\Exception $e){
                    // Get error here
                    // dd($company_msg);
                } 
                if (!Mail::failures()) {
                    $result->save();
                    return back()->with('message', 'Successfully Sent Email to your account');
                }
                return back()->with('message', 'Password not changed. Please try again.');
                
            }
            else
            {
                return back()->with('messageError', 'Invalid Email Address');
            }

        }
        return view('front.main.forgot-password');
    }

    public function resetPassword($id=null, Request $req)
   
    {
       
        $details = User::where(DB::raw('md5(id)'),$id)->first();
        
        if(!$details){
            return redirect()->route('front-login')->with('messageError', 'Link expired.');
        }
        
        if($req->all()){
            $req->validate(['password' => 'required|min:5|confirmed']);
            $update['password'] = bcrypt($req->password); 
            $update['org_password'] = $req->password; 
            User::where('id',$details->id)->update($update);
            return redirect()->route('front-login')->with('message', 'Please login with new password.');
        }
        $data = array();
        $data['title'] = 'SBI Wizards Quiz - Reset Password';
        return view('front.main.reset-password')->with($data);
    }

    public function profile(Request $req){
        $id = Auth::user()->id;
        $user = User::find($id);
        $cities = City::all();
        $states = State::all();
        $quiz_zones = QuizZone::all();
        $relations = Relation::all();

        if ($req->isMethod('POST'))
        {
            if(!is_numeric($req->iibf_membership_number) && $req->iibf_membership_number !== 'NA'){
                return back()->with('messageError', 'Player 1 :In case a membership number is not available kindly mention NA');
            }else{
                 $validation=$req->validate([
                    'iibf_membership_number'=>'required|unique:users,iibf_membership_number,'.$user->id.'|unique:user_relations,iibf_membership_number,'.$user->userRelative->id.'|string',
                ]);
            }
            if(!is_numeric($req->iibf_membership_number2) && $req->iibf_membership_number2 !== 'NA'){
                return back()->with('messageError', 'Player 2 :In case a membership number is not available kindly mention NA');
            }else{
                 $validation=$req->validate([
                    'iibf_membership_number2'=>'required|unique:users,iibf_membership_number,'.$user->id.'|unique:user_relations,iibf_membership_number,'.$user->userRelative->id.'|string',
                ]);
            }
            if($req->email == $req->email2){
                return back()->with('messageError', 'Please use diffrent Email Id for both players.');
            }
            $email_block = $this->emailFilterFun($req->email,1);
            // $email2_block = $this->emailFilterFun($req->email2,1);
            if(!$email_block){
                return back()->with('messageError', 'Player 1 : '.$req->email.' : Please use another Email Id.');
            }
            // if(!$email2_block){
            //     return back()->with('messageError', 'Player 2 : '.$req->email2.' : Please use another Email Id.');
            // }
            

            $setting=Setting::find(1);
        
            $validation=$req->validate([
             'first_name' => 'required|alpha|min:1|max:255',
             'last_name' => 'required|alpha|min:1|max:255',
             'bank_name' => 'required|min:1|max:255',
             'bank_branch_dept_name' => 'required|min:1|max:255',
             'aadhar_no'=>'required|min:12|max:12|unique:users,aadhar_no|unique:user_relations,aadhar_no',
            //  'ifsc_code'=>'required|min:11|max:11',
            //  'bank_branch_dept_address' => 'required|min:1|max:255',
             'city'=>'required|min:1|max:100',
             'pin_code'=>'required|min:1|max:6',
             'state'=>'required',
             'quiz_zone'=>'required',
             'employee_code_number'=>'required|unique:users,employee_code_number,'.$user->id.'|unique:user_relations,employee_code_number,'.$user->userRelative->id.'|string',
             'email' => 'required|email|unique:users,email,'.$user->id.'|unique:user_relations,email,'.$user->userRelative->id.'|max:120',
             'mobile' => 'required|unique:users,mobile,'.$user->id.'|unique:user_relations,mobile,'.$user->userRelative->id.'|numeric|regex:/^[6-9]\d{9}$/',
             'first_name2'=>'required|alpha|min:1|max:255',
              'last_name2' => 'required|alpha|min:1|max:255',
              'bank_name2' => 'required|min:1|max:255',
              'bank_branch_dept_name2' => 'required|min:1|max:255',
              'aadhar_no2'=>'required|min:12|max:12|unique:users,aadhar_no|unique:user_relations,aadhar_no',
            //   'ifsc_code2'=>'required|min:11|max:11',
            //   'bank_branch_dept_address2' => 'required|min:1|max:255',
              'city2'=>'required|min:1|max:100',
              'pin_code2'=>'required|min:1|max:6',
              'state2'=>'required',
              'quiz_zone2'=>'required',
              'employee_code_number2'=>'required|unique:users,employee_code_number,'.$user->id.'|unique:user_relations,employee_code_number,'.$user->userRelative->id.'|string',
              'email2' => 'required|email|unique:users,email,'.$user->id.'|unique:user_relations,email,'.$user->userRelative->id.'|max:120',
              'mobile2' => 'required|unique:users,mobile,'.$user->id.'|unique:user_relations,mobile,'.$user->userRelative->id.'|numeric|regex:/^[6-9]\d{9}$/',
              'correct_information'=>'required',
              'terms_condition'=>'required',
            ]);

            if($req->password){
                $validation=$req->validate([
                    'password'=>'required|min:5|confirmed',
                ]);
            }
   

            $updateUser= User::find($user->id);
            $updateUser->first_name = $req->first_name;
            $updateUser->middle_name = $req->middle_name;
            $updateUser->last_name = $req->last_name;
            $updateUser->bank_name = $req->bank_name;
            $updateUser->bank_branch_dept_name = $req->bank_branch_dept_name;
            $updateUser->aadhar_no = $req->aadhar_no;
            // $updateUser->ifsc_code = $req->ifsc_code;
            // $updateUser->bank_branch_dept_address = $req->bank_branch_dept_address;
            $updateUser->city = $req->city;
            $updateUser->pin_code = $req->pin_code;
            $updateUser->state = $req->state;
            $updateUser->quiz_zone = $req->quiz_zone;
            $updateUser->employee_code_number = $req->employee_code_number;
            $updateUser->iibf_membership_number = $req->iibf_membership_number;
            $updateUser->email  = $req->email ;
            $updateUser->alternate_email  = $req->alternate_email ;
            $updateUser->mobile = $req->mobile;
            $updateUser->correct_information = $req->correct_information;
            $updateUser->terms_condition = $req->terms_condition;
            if($req->password){
                $updateUser->password = bcrypt($req->password);
                $updateUser->org_password = $req->password;
            }
            $updateUser->save();
         

            $updateUserRelation= UserRelative::where('user_id',$user->id)->first();
            $updateUserRelation->first_name = $req->first_name2;
            $updateUserRelation->middle_name = $req->middle_name2;
            $updateUserRelation->last_name = $req->last_name2;
            $updateUserRelation->bank_name = $req->bank_name;
            $updateUserRelation->bank_branch_dept_name = $req->bank_branch_dept_name2;
            $updateUserRelation->aadhar_no = $req->aadhar_no2;
            // $updateUserRelation->ifsc_code = $req->ifsc_code2;
            // $updateUserRelation->bank_branch_dept_address = $req->bank_branch_dept_address2;
            $updateUserRelation->city = $req->city2;
            $updateUserRelation->pin_code = $req->pin_code2;
            $updateUserRelation->state = $req->state2;
            $updateUserRelation->quiz_zone = $req->quiz_zone2;
            $updateUserRelation->employee_code_number = $req->employee_code_number2;
            $updateUserRelation->iibf_membership_number = $req->iibf_membership_number2;
            $updateUserRelation->email  = $req->email2;
            $updateUserRelation->alternate_email  = $req->alternate_email2;
            $updateUserRelation->mobile  = $req->mobile2;
            $updateUserRelation->save();    
           

            return back()->with('message', 'User Profile Update Successful');
        }


        return view('front.main.profile',compact('user','cities','states','quiz_zones','relations'));
    }


    function emailFilterFun($email,$block){
        $email_filters = EmailFilter::where('block_st',$block)->get();
        foreach ($email_filters as $email_filter){ 
            if (str_contains($email, $email_filter->email_pattern)) { 
                return true;
            } 
  
        }
        return false;
    }
    
    function update_timer(Request $req){
        $leaderboards = Leaderboard::where('test_id',2)->get();
        foreach($leaderboards as $leaderboard){
            $play_tests = PlayTest::where('user_id',$leaderboard->user_id)->where('test_id',2)->first();
            $user_answers = UserAnswer::where('user_id',$leaderboard->user_id)->where('test_id',2)->sum('timer');
            // dump($play_tests->timer);
            // dump($play_tests);
            // dump($leaderboard->user_id);
            // dump($leaderboard->Time_Taken_Seconds);
            if($leaderboard->Time_Taken_Seconds != $user_answers){
                //dump('...');
                //dump($user_answersC);
                // dump($user_answers);
                // dump($leaderboard->Time_Taken_Seconds);
                // dump($play_tests->timer);
                // $play_tests->timer = $user_answers;
                // $play_tests->save();
                
                // $leaderboardUpdate = Leaderboard::where('user_id',$leaderboard->user_id)->where('Test_Id',2)->first();
                // $leaderboardUpdate->Time_Taken_Seconds = $user_answers;
                // $leaderboardUpdate->save();
            }
        }
        
        
        
        // $user_answers = UserAnswer::where('test_id',2)->where('question_id',34)->get();
        // foreach($user_answers as $user_answer){
        //     if($user_answer->answer == 3){
        //         $marks = UserAnswer::where('user_id',$user_answer->user_id)->where('test_id',2)->where('marks',1)->count();
        //         dump($marks);
        //         if($marks){
        //             $answerUpdate = UserAnswer::find($user_answer->id);
        //             if($answerUpdate){
        //                 $answerUpdate->marks = 1;
        //                 $answerUpdate->save();
        //             }
                    
        //             $play_tests = PlayTest::where('user_id',$user_answer->user_id)->where('test_id',2)->first();
        //             if($play_tests){
        //                 $play_tests->marks = $marks;
        //                 $play_tests->save();
        //             }
                    
        //             $leaderboardUpdate = Leaderboard::where('user_id',$user_answer->user_id)->where('Test_Id',2)->first();
        //             if($leaderboardUpdate){
        //                 $leaderboardUpdate->Score = $marks;
        //                 $leaderboardUpdate->save();
        //             }
        //         }
        //     }
        // }
    }
    
   

}
