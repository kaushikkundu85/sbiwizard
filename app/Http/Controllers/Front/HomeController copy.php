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
use App\Course;
use App\PlayTest;
use App\EmailFilter;
use App\UserRelative;
use App\EligibilityTest;
use App\Leaderboard;
use App\Leaderboardupload;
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
                return redirect()->route('front-quiz-condition')->with('message', 'Successful Login');
            }
            else
            {
                return redirect()->back()->with('messageError', 'Invalid credential');
            }
        }
        return view('front.main.login');
        
    }
    public function signup(Request $req)
    {
            
        if ($req->isMethod('POST'))
        {
            
            if(!is_numeric($req->team_member_one_iibf_membership_number) && $req->team_member_one_iibf_membership_number !== 'NA'){
                return back()->with('messageError', 'Player 1 :In case a membership number is not available kindly mention NA');
            }else{
                if($req->team_member_one_iibf_membership_number == 'NA'){
                    
                    $member_one_iibf_membership_number = 'NA';
                }else{
                     $validation=$req->validate([
                        'team_member_one_iibf_membership_number'=>'required|min:1|unique:users,iibf_membership_number|unique:user_relations,iibf_membership_number|string',
                    ]);
                    $member_one_iibf_membership_number = $req->team_member_one_iibf_membership_number;
                }
            }
            if(!is_numeric($req->team_member_two_iibf_membership_number) && $req->team_member_two_iibf_membership_number !== 'NA'){
                return back()->with('messageError', 'Player 2 :In case a membership number is not available kindly mention NA');
            }else{
                if($req->team_member_two_iibf_membership_number == 'NA'){
                    
                    $member_two_iibf_membership_number = 'NA';
                }else{
                      $validation=$req->validate([
                           'team_member_two_iibf_membership_number'=>'required|min:1|unique:users,iibf_membership_number|unique:user_relations,iibf_membership_number|string',
                      ]);
                    $member_two_iibf_membership_number = $req->team_member_two_iibf_membership_number;
                }
               
            }
            if(!$req->team_member_one_email || !$req->team_member_two_email){
                return back()->with('messageError', 'Please use Email Id for both players.');
            }

            if($req->team_member_one_email == $req->team_member_two_email){
                return back()->with('messageError', 'Please use diffrent Email Id for both players.');
            }
            $team_member_one_email_block = $this->emailFilterFun($req->team_member_one_email,1);
            // $team_member_two_email_block = $this->emailFilterFun($req->team_member_two_email,1);
            if(!$team_member_one_email_block){
                return back()->with('messageError', 'Player 1 : '.$req->team_member_one_email.' : Please use another Email Id.');
            }
            // if(!$team_member_two_email_block){
            //     return back()->with('messageError', 'Player 2 : '.$req->team_member_two_email.' : Please use another Email Id.');
            // }
            
            if($req->team_member_one_alternate_email){
                if($req->team_member_one_alternate_email == $req->team_member_one_email or $req->team_member_one_alternate_email == $req->team_member_two_email or $req->team_member_one_alternate_email == $req->team_member_two_alternate_email){
                     return back()->with('messageError', 'Please use diffrent Email Id for both players.');
                }
                $validation=$req->validate([
                    'team_member_one_alternate_email' => 'required|email|unique:users,email|unique:users,alternate_email|unique:user_relations,email|unique:user_relations,alternate_email|max:120',
                ]);
            }
            
            if($req->team_member_two_alternate_email){
                if($req->team_member_two_alternate_email == $req->team_member_one_email or $req->team_member_two_alternate_email == $req->team_member_two_email or $req->team_member_two_alternate_email == $req->team_member_one_alternate_email){
                     return back()->with('messageError', 'Please use diffrent Email Id for both players.');
                }
                $validation=$req->validate([
                    'team_member_two_alternate_email' => 'required|email|unique:users,email|unique:users,alternate_email|unique:user_relations,email|unique:user_relations,alternate_email|max:120',
                ]);
            }
            
            if($req->team_member_one_aadhar_no == $req->team_member_two_aadhar_no){
                return back()->with('messageError', 'Please use diffrent Aadhar no for both players.');
            }
            
            // if($req->team_member_one_ifsc_code == $req->team_member_two_ifsc_code){
            //     return back()->with('messageError', 'Please use diffrent Ifsc code for both players.');
            // }
            
            $setting=Setting::find(1);
        
            $validation=$req->validate([
                'team_member_one_first_name' => 'required|alpha|min:1|max:255',
                'team_member_one_last_name' => 'required|alpha|min:1|max:255',
                'team_member_one_bank_name' => 'required|min:1|max:255',
                'team_member_one_bank_branch_dept_name' => 'required|min:1|max:255',
                'team_member_one_aadhar_no'=>'required|min:12|max:12|unique:users,aadhar_no|unique:user_relations,aadhar_no',
                // 'team_member_one_ifsc_code'=>'required|min:11|max:11',
                // 'team_member_one_bank_branch_dept_address' => 'required|min:1|max:255',
                'team_member_one_city'=>'required|min:1|max:100',
                'team_member_one_pin_code'=>'required|numeric|digits:6',
                'team_member_one_state'=>'required',
                'team_member_one_quiz_zone'=>'required',
                'team_member_one_employee_code_number'=>'required|string',
                'team_member_one_email' => 'required|email|unique:users,email|unique:users,alternate_email|unique:user_relations,email|unique:user_relations,alternate_email|max:120',
                'team_member_one_mobile' => 'required|unique:users,mobile|unique:user_relations,mobile|numeric|digits:10|regex:/^[6-9]\d{9}$/',
                'team_member_two_first_name'=>'required|alpha|min:1|max:255',
                'team_member_two_last_name' => 'required|alpha|min:1|max:255',
                'team_member_two_bank_name' => 'required|min:1|max:255',
                 'team_member_two_bank_branch_dept_name' => 'required|min:1|max:255',
                 'team_member_two_aadhar_no'=>'required|min:12|max:12|unique:users,aadhar_no|unique:user_relations,aadhar_no',
                //  'team_member_two_ifsc_code'=>'required|min:11|max:11',
                //  'team_member_two_bank_branch_dept_address' => 'required|min:1|max:255',
                 'team_member_two_city'=>'required|min:1|max:100',
                 'team_member_two_pin_code'=>'required|numeric|digits:6',
                 'team_member_two_state'=>'required',
                 'team_member_two_quiz_zone'=>'required',
                 'team_member_two_employee_code_number'=>'required|string',
                 'team_member_two_email' => 'required|email|unique:users,email|unique:users,alternate_email|unique:user_relations,email|unique:user_relations,alternate_email|max:120',
                 'team_member_two_mobile' => 'required|unique:users,mobile|unique:user_relations,mobile|numeric|digits:10|regex:/^[6-9]\d{9}$/',
                 'password'=>'required|min:5|confirmed',
                 'correct_information'=>'required',
                 'terms_condition'=>'required',
            ]);
          
            
            $current_time=Carbon::now();
                if(!$current_time->between($setting->getTest()->reg_start, $setting->getTest()->reg_end)){
             return back()->with('messageError', 'Quiz registration closed');
            }

         
          $result = User::create([
               'first_name'=>$req->team_member_one_first_name,
               'middle_name'=>$req->team_member_one_middle_name,
               'last_name'=>$req->team_member_one_last_name,
               'bank_name'=>$req->team_member_one_bank_name,
              'bank_branch_dept_name'=>$req->team_member_one_bank_branch_dept_name,
               'aadhar_no'=>$req->team_member_one_aadhar_no,
            //   'ifsc_code'=>$req->team_member_one_ifsc_code,
            //   'bank_branch_dept_address'=>$req->team_member_one_bank_branch_dept_address,
               'city'=>$req->team_member_one_city,
               'pin_code'=>$req->team_member_one_pin_code,
               'state'=>$req->team_member_one_state,
               'quiz_zone'=>$req->team_member_one_quiz_zone,
               'employee_code_number'=>$req->team_member_one_employee_code_number,
               'iibf_membership_number'=>$member_one_iibf_membership_number,
               'email'=>$req->team_member_one_email,
               'alternate_email'=>$req->team_member_one_alternate_email,
               'mobile'=>$req->team_member_one_mobile,
               'correct_information'=>$req->correct_information,
               'terms_condition'=>$req->terms_condition,
               'active_test'=>$setting->active_test,
               'password'=>bcrypt($req->password),
               'org_password'=>$req->password,
               ]);


            $result2= UserRelative::create([
                'first_name'=>$req->team_member_two_first_name,
                'middle_name'=>$req->team_member_two_middle_name,
                'last_name'=>$req->team_member_two_last_name,
                'bank_name'=>$req->team_member_two_bank_name,
                'bank_branch_dept_name'=>$req->team_member_two_bank_branch_dept_name,
                'aadhar_no'=>$req->team_member_two_aadhar_no,
                // 'ifsc_code'=>$req->team_member_two_ifsc_code,
                // 'bank_branch_dept_address'=>$req->team_member_two_bank_branch_dept_address,
                'city'=>$req->team_member_two_city,
                'pin_code'=>$req->team_member_two_pin_code,
                'state'=>$req->team_member_two_state,
                'quiz_zone'=>$req->team_member_two_quiz_zone,
                'employee_code_number'=>$req->team_member_two_employee_code_number,
                'iibf_membership_number'=>$member_two_iibf_membership_number,
                'email'=>$req->team_member_two_email,
                'alternate_email'=>$req->team_member_two_alternate_email,
                'mobile'=>$req->team_member_two_mobile,
                'user_id'=>$result->id,
          ]);

            $play_test = PlayTest::create([
                'user_id'=>$result->id,
                'test_id'=>$setting->active_test
            ]);
           

            $company_msg = 'Thanks for registering to play Sbiwizards Quiz. Your login is '.$result->email.'<br/> and password is '.$result->org_password.'<br/> Kindly login to play the PRELIMINARY Round. Quiz Login URL <a href="'.route('front-login').'">'.route('front-login').'</a>.
                <br/>The Online Preliminary Round Quiz Starts from 15th August, 2022 at 10 AM and Quiz Ends on 20th August, 2022 at 11:59 PM. You can play the Quiz anytime between this. <br/>Best of Luck for the Quiz';

            $__data=array('user'=>$result,'relative'=>$result2);
            $pdf = PDF::loadView('front.cms.sertificate',$__data);
            $data = ['to' => $result->email, 'subject' => 'Sbiwizards Registration Successfully completed', 'content' => $company_msg, 'from' => env('MAIL_USERNAME') ];
            try{
                Mail::send([], [], function ($message) use ($data,$pdf)
                {
                    $message->from($data['from'], 'Sbiwizards Quiz');
                    $message->to($data['to']);
                    $message->subject($data['subject']);
                    $message->setBody($data['content'], 'text/html');
                    // $message->attachData($pdf->output(), 'certificate.pdf');
                });
       
            }catch(\Exception $e){
                // Get error here
            } 

            return back()->with('message', 'Your registration has been successfully completed');
        }
        $cities = City::all();
        $states = State::all();
        $quiz_zones = QuizZone::all();
        $relations = Relation::all();

        return view('front.main.signup',compact('cities','states','quiz_zones','relations'));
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
                $data = ['to' => $result->email, 'subject' => 'Sbiwizards Quiz Newly Password', 'content' => $company_msg, 'from' => env('MAIL_USERNAME') ];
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
                } 
                if (!Mail::failures()) {
                    $result->save();
                    return back()->with('message', 'Successfully Send Email to your account');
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
        $data['title'] = 'Sbiwizards Quiz - Reset Password';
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
   

}
