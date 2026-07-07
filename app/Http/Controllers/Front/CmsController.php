<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Setting;
use App\Contact;
use App\User;
use App\Leaderboard;
use App\Leaderboardupload;
use App\LeaderboardResult;
use App\QuizZone;
use Illuminate\Support\Carbon;
use PDF;
use App\Question;
use Mail;


class CmsController extends Controller
{
    public function contactUs(Request $req){
        
        if ($req->isMethod('POST'))
        {
           
            $validation=$this->customValidation($req);
            // dd($validation);
            Contact::create($validation);
            $company_msg = 'Name: '.$req->name.'<br/>
                            Email: '.$req->email.'<br/>
                            Comment: '.$req->comment;
            $data = ['to' => env('MAIL_CONTACT'), 'subject' => 'Someone Are Contacting In SBI Wizard Quiz', 'content' => $company_msg, 'from' => env('MAIL_USERNAME')];  
            try{
                Mail::send([], [], function ($message) use ($data)
                {
                    $message->from($data['from'], 'SBI Wizard Quiz');
                    $message->to($data['to']);
                    $message->subject($data['subject']);
                    $message->setBody($data['content'], 'text/html');
                });
            }catch(\Exception $e){
                // dd($e);
            }          
            return back()->with('message','Your message receive succefully');
        }
        return view('front.cms.contactus');
    }
   
    public function privacyPolicy(){
         return view('front.cms.privacy-policy');
    }
    public function termsAndCondition(){
                return view('front.cms.terms-and-condition');
    }
     public function leaderboard(){
       $settings = Setting::first(); 
       
        if($settings->leaderboard_result == 0){
            $result = [];
            $leaderboards=Leaderboardupload::select('Test_Id')->groupBy('Test_Id')->get();
            foreach($leaderboards as $leaderboard){
                $zone = [];
                $leaderboards_test_id_wise=Leaderboardupload::where('Test_Id',$leaderboard->Test_Id)->orderByRaw('CONVERT(quiz_zone, SIGNED) asc')->select('quiz_zone')->groupBy('quiz_zone')->orderby('quiz_zone','asc')->get();
                foreach($leaderboards_test_id_wise as $leaderboard_test_id_wise){
                    $zone_data = QuizZone::find($leaderboard_test_id_wise->quiz_zone);
                    $leaderboards_zone_wise=Leaderboardupload::where('Test_Id',$leaderboard->Test_Id)->where('quiz_zone',$leaderboard_test_id_wise->quiz_zone)->orderby('id','asc')->get();
                    $zone[] = [
                        'zone_id' => $leaderboard_test_id_wise->quiz_zone,
                        'zone_title' => $zone_data->name,
                        'leaderboards' => $leaderboards_zone_wise
                    ];
                }
                $result[] = [
                    'test_id' => $leaderboard->Test_Id,
                    'test_title'=> $leaderboard->Test->name,
                    'zone' => $zone
                ];
                
            }
            return view('front.cms.leader-board',compact('result','settings'));
        }
        if($settings->leaderboard_result == 1){
            $result = [];
            $leaderboards=LeaderboardResult::select('Test_Id')->groupBy('Test_Id')->get();
            foreach($leaderboards as $leaderboard){
                $zone = [];
                $leaderboards_test_id_wise=LeaderboardResult::where('Test_Id',$leaderboard->Test_Id)->orderByRaw('CONVERT(quiz_zone, SIGNED) asc')->select('quiz_zone')->groupBy('quiz_zone')->get();
                foreach($leaderboards_test_id_wise as $leaderboard_test_id_wise){
                    $leaderboards_zone_wise=LeaderboardResult::where('Test_Id',$leaderboard->Test_Id)->where('quiz_zone',$leaderboard_test_id_wise->quiz_zone)->get();
                    $zone[] = [
                        'zone_id' => $leaderboard_test_id_wise->quiz_zone,
                        'zone_title' => $leaderboard_test_id_wise->Zone->name,
                        'leaderboards' => $leaderboards_zone_wise
                    ];
                }
                $result[] = [
                    'test_id' => $leaderboard->Test_Id,
                    'test_title'=> $leaderboard->Test->name,
                    'zone' => $zone
                ];
                
            }
            return view('front.cms.leader-board-result',compact('result','settings'));
        }        
    }

    public function leaderboardTest()
    {
        $settings = Setting::first(); 
       
        if($settings->leaderboard_result == 0){
            $result = [];
            $leaderboards=Leaderboardupload::select('Test_Id')->groupBy('Test_Id')->get();
            foreach($leaderboards as $leaderboard){
                $zone = [];
                $leaderboards_test_id_wise=Leaderboardupload::where('Test_Id',$leaderboard->Test_Id)->orderByRaw('CONVERT(quiz_zone, SIGNED) asc')->select('quiz_zone')->groupBy('quiz_zone')->orderby('quiz_zone','asc')->get();
                foreach($leaderboards_test_id_wise as $leaderboard_test_id_wise){
                    $zone_data = QuizZone::find($leaderboard_test_id_wise->quiz_zone);
                    $leaderboards_zone_wise=Leaderboardupload::where('Test_Id',$leaderboard->Test_Id)->where('quiz_zone',$leaderboard_test_id_wise->quiz_zone)->orderby('id','asc')->get();
                    $zone[] = [
                        'zone_id' => $leaderboard_test_id_wise->quiz_zone,
                        'zone_title' => $zone_data->name,
                        'leaderboards' => $leaderboards_zone_wise
                    ];
                }
                $result[] = [
                    'test_id' => $leaderboard->Test_Id,
                    'test_title'=> $leaderboard->Test->name,
                    'zone' => $zone
                ];
                
            }
            return view('front.cms.leader-board-test',compact('result','settings'));
        }
        if($settings->leaderboard_result == 1){
            $result = [];
            $leaderboards=LeaderboardResult::select('Test_Id')->groupBy('Test_Id')->get();
            foreach($leaderboards as $leaderboard){
                $zone = [];
                $leaderboards_test_id_wise=LeaderboardResult::where('Test_Id',$leaderboard->Test_Id)->orderByRaw('CONVERT(quiz_zone, SIGNED) asc')->select('quiz_zone')->groupBy('quiz_zone')->get();
                foreach($leaderboards_test_id_wise as $leaderboard_test_id_wise){
                    $leaderboards_zone_wise=LeaderboardResult::where('Test_Id',$leaderboard->Test_Id)->where('quiz_zone',$leaderboard_test_id_wise->quiz_zone)->get();
                    $zone[] = [
                        'zone_id' => $leaderboard_test_id_wise->quiz_zone,
                        'zone_title' => $leaderboard_test_id_wise->Zone->name,
                        'leaderboards' => $leaderboards_zone_wise
                    ];
                }
                $result[] = [
                    'test_id' => $leaderboard->Test_Id,
                    'test_title'=> $leaderboard->Test->name,
                    'zone' => $zone
                ];
                
            }
            return view('front.cms.leader-board-result',compact('result','settings'));
        }
    }
    
    public function leaderboards(){
       $settings = Setting::first(); 
       
        if($settings->leaderboard_result == 0){
            $result = [];
            $leaderboards=Leaderboardupload::select('Test_Id')->groupBy('Test_Id')->get();
            foreach($leaderboards as $leaderboard){
                $zone = [];
                $leaderboards_test_id_wise=Leaderboardupload::where('Test_Id',$leaderboard->Test_Id)->orderByRaw('CONVERT(quiz_zone, SIGNED) asc')->select('quiz_zone')->groupBy('quiz_zone')->orderby('quiz_zone','asc')->get();
                foreach($leaderboards_test_id_wise as $leaderboard_test_id_wise){
                    $leaderboards_zone_wise=Leaderboardupload::where('Test_Id',$leaderboard->Test_Id)->where('quiz_zone',$leaderboard_test_id_wise->quiz_zone)->orderby('id','asc')->get();
                    $zone[] = [
                        'zone_id' => $leaderboard_test_id_wise->quiz_zone,
                        'zone_title' => $leaderboard_test_id_wise->quiz_zone,
                        'leaderboards' => $leaderboards_zone_wise
                    ];
                }
                $result[] = [
                    'test_id' => $leaderboard->Test_Id,
                    'test_title'=> $leaderboard->Test->name,
                    'zone' => $zone
                ];
                
            }
            return view('front.cms.leader-board',compact('result','settings'));
        }
        if($settings->leaderboard_result == 1){
            $result = [];
            $leaderboards=LeaderboardResult::select('Test_Id')->groupBy('Test_Id')->get();
            foreach($leaderboards as $leaderboard){
                $zone = [];
                $leaderboards_test_id_wise=LeaderboardResult::where('Test_Id',$leaderboard->Test_Id)->orderByRaw('CONVERT(quiz_zone, SIGNED) asc')->select('quiz_zone')->groupBy('quiz_zone')->get();
                foreach($leaderboards_test_id_wise as $leaderboard_test_id_wise){
                    $leaderboards_zone_wise=LeaderboardResult::where('Test_Id',$leaderboard->Test_Id)->where('quiz_zone',$leaderboard_test_id_wise->quiz_zone)->get();
                    $zone[] = [
                        'zone_id' => $leaderboard_test_id_wise->quiz_zone,
                        'zone_title' => $leaderboard_test_id_wise->Zone->name,
                        'leaderboards' => $leaderboards_zone_wise
                    ];
                }
                $result[] = [
                    'test_id' => $leaderboard->Test_Id,
                    'test_title'=> $leaderboard->Test->name,
                    'zone' => $zone
                ];
                
            }
            return view('front.cms.leader-board-result',compact('result','settings'));
        }        
    }
    public function leaderboard_dev(){
        $settings = Setting::first(); 
        if($settings->leaderboard_result == 0){
            $result = [];
            $leaderboards=Leaderboardupload::select('Test_Id')->groupBy('Test_Id')->get();
            foreach($leaderboards as $leaderboard){
                $zone = [];
                $leaderboards_test_id_wise=Leaderboardupload::where('Test_Id',$leaderboard->Test_Id)->orderByRaw('CONVERT(quiz_zone, SIGNED) asc')->select('quiz_zone')->groupBy('quiz_zone')->get();
                foreach($leaderboards_test_id_wise as $leaderboard_test_id_wise){
                    $leaderboards_zone_wise=Leaderboardupload::where('Test_Id',$leaderboard->Test_Id)->where('quiz_zone',$leaderboard_test_id_wise->quiz_zone)->get();
                    $zone[] = [
                        'zone_id' => $leaderboard_test_id_wise->quiz_zone,
                        'zone_title' => $leaderboard_test_id_wise->Zone->name,
                        'leaderboards' => $leaderboards_zone_wise
                    ];
                }
                $result[] = [
                    'test_id' => $leaderboard->Test_Id,
                    'test_title'=> $leaderboard->Test->name,
                    'zone' => $zone
                ];
                
            }
            return view('front.cms.leader-board-dev',compact('result','settings'));
        }
        if($settings->leaderboard_result == 1){
            $result = [];
            $leaderboards=LeaderboardResult::select('Test_Id')->groupBy('Test_Id')->get();
            foreach($leaderboards as $leaderboard){
                $zone = [];
                $leaderboards_test_id_wise=LeaderboardResult::where('Test_Id',$leaderboard->Test_Id)->orderByRaw('CONVERT(quiz_zone, SIGNED) asc')->select('quiz_zone')->groupBy('quiz_zone')->get();
                foreach($leaderboards_test_id_wise as $leaderboard_test_id_wise){
                    $leaderboards_zone_wise=LeaderboardResult::where('Test_Id',$leaderboard->Test_Id)->where('quiz_zone',$leaderboard_test_id_wise->quiz_zone)->get();
                    $zone[] = [
                        'zone_id' => $leaderboard_test_id_wise->quiz_zone,
                        'zone_title' => $leaderboard_test_id_wise->Zone->name,
                        'leaderboards' => $leaderboards_zone_wise
                    ];
                }
                
                $result[] = [
                    'test_id' => $leaderboard->Test_Id,
                    'test_title'=> $leaderboard->Test->name,
                    'zone' => $zone
                ];
                
            }
            return view('front.cms.leader-board-result-dev',compact('result','settings'));
        }        
        
        
    }   
    public function aboutUs(){
        return view('front.cms.about-us');
    }
    public function gratification(){
        return view('front.cms.gratification');
    }
  
    public function sponsor_corner(){
        return view('front.cms.sponsor_corner');
    }
    public function disclaimer(){
        return view('front.cms.disclaimer');
    }
    
    public function sertificate(){
        
        $result = User::orderBy('id','DESC')->first();
        
        $__data=array('user'=>$result,'relative'=>$result);
       $pdf = PDF::loadView('front.cms.sertificate',$__data);
       $pdf->setPaper('a4', 'portrait');
        return $pdf->stream();
    }
    public function positivity(){
         return view('front.cms.positivity');
    }
    private function customValidation($request){
        return $request->validate([
            'email' => 'required|email|max:150', 
            'name' => 'required|max:255', 
            'comment' => 'required|string'
        ]);
    }
}
