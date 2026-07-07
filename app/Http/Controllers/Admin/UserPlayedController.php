<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\PlayTest;
use App\EmailFilter;
use App\UserRelative;
use App\Setting;
use App\City;
use App\State;
use App\Test;
use App\QuizZone;
use App\Exports\UserResultsExport;
use App\Exports\UserNotPlayedExport;

class UserPlayedController extends Controller
{
    
    private $title='Users Played';
    
    public function index(Request $req)
    {
        
         $result=PlayTest::all();
         $title=$this->title;
         $zones = QuizZone::all();
         $tests = Test::all();

         $total = $result->count();
         $limit = 1000;
         $pages = ceil($total / $limit);
         $resultRows = [];
         for($i=0; $i<$pages; $i++){
             $skip = $i*$limit;
             $resultRows[$i] = [
                 'skip'=> $skip,
                 'limit' => $limit,
                 'upto' => $limit+$skip
             ];
         } 
         
        return view('admin.user_played.list',compact('result','title','resultRows','zones','tests'));
    }

   public function store(Request $req){

        $title=$this->title;
        $zones = QuizZone::all();
        $tests = Test::all();
        $limit = 1000;
        $result=PlayTest::where('is_admin',0)
        ->join('users', 'users.id', '=', 'play_tests.user_id')
        ->orderBy('marks','DESC')
         ->orderBy('timer','ASC')
         ->orderBy('test_id','DESC');
        

        if(@$req->test){
            $result=$result->where('play_tests.test_id',$req->test);
        } 

        if(@$req->zone){
            $result=$result->where('quiz_zone',$req->zone);
        }    
        if(@$req->rows){
            $result=$result->skip($req->rows)->take($limit);
        }
        if(@$req->ex_type){
            if($req->ex_type=='RES'){
                $result=$result->where('is_played',1);
            }
            if($req->ex_type=='REGNOTPLAYED'){
                $result=$result->where('is_played',0);
            }
        }
               
        $result=$result->get();
        
        if(@$req->excel){           
            if($req->ex_type == "RES"){
                return \Excel::download(new UserResultsExport($result), 'users.'.$req->type);
            }else{
                return \Excel::download(new UserNotPlayedExport($result), 'users.'.$req->type);
            }
        }
        $total = $result->count();
        $limit = $limit;
        $pages = ceil($total / $limit);
        $resultRows = [];
        for($i=0; $i<$pages; $i++){
            $skip = $i*$limit;
            $resultRows[$i] = [
                'skip'=> $skip,
                'limit' => $limit,
                'upto' => $limit+$skip
            ];
        }         
        return view('admin.user_played.list',compact('result','title','resultRows','zones','tests'));
        
   }

    public function show($id)
    {
         $result=User::find($id);
         $title=$this->title;
         $cities = City::all();
         $tests = Test::all();
        return view('admin.user_played.edit',compact('result','title','cities','tests'));
    }

    public function edit($id)
    {
         $result=User::find($id);
         dd($result->id);
         $title=$this->title;
         $cities = City::all();
         $states = State::all();
         $tests = Test::all();
         $quiz_zones = QuizZone::all();
        return view('admin.user_played.edit',compact('result','title','cities','states','tests','quiz_zones'));
    }

    public function update(Request $req, $id)
    {
        $user = User::find($id);

        if($req->email == $req->email2){
            return back()->with('messageError', 'Please use diffrent Email Id for both players.');
        }
        $email_block = $this->emailFilterFun($req->email,1);
        $email2_block = $this->emailFilterFun($req->email2,1);
        if($email_block){
            return back()->with('messageError', 'Player 1 : '.$req->email.' : Please use another Email Id.');
        }
        if($email2_block){
            return back()->with('messageError', 'Player 2 : '.$req->email2.' : Please use another Email Id.');
        }
        

        $setting=Setting::find(1);
    
        $validation=$req->validate([
        'first_name' => 'required|alpha|min:1|max:255',
        'last_name' => 'required|alpha|min:1|max:255',
        'email' => 'required|email|unique:users,email,'.$user->id.'|unique:user_relations,email,'.$user->userRelative->id.'|max:120',
        'mobile' => 'required|unique:users,mobile,'.$user->id.'|numeric|regex:/^[6-9]\d{9}$/',
        'employee_id'=>'required|unique:users,employee_id,'.$user->id.'|min:3|alpha_num',
         'city'=>'required|string',
         'other_city'=>'nullable|required_if:city,Other|alpha|min:3|max:50',
         'circle'=>'required|string',
         'first_name2'=>'required|alpha|min:1|max:255',
         'last_name2' => 'required|alpha|min:1|max:255',
         'email2' => 'required|email|unique:users,email,'.$user->id.'|unique:user_relations,email,'.$user->userRelative->id.'|max:120',
         'relation'=>'required|string',
         'city2'=>'required|string',
         'other_city2'=>'nullable|required_if:city2,Other|alpha|min:3|max:50',
         'other_relation'=>'nullable|required_if:relation,Other|alpha_dash|min:3|max:50',
        ]);

        if($req->password){
            $validation=$req->validate([
                'password'=>'required|min:5|confirmed',
            ]);
        }
        
        $updateUser= User::find($user->id);
        $updateUser->first_name = $req->first_name;
        $updateUser->last_name = $req->last_name;
        $updateUser->email  = $req->email ;
        $updateUser->mobile = $req->mobile;
        $updateUser->employee_id = $req->employee_id;
        $updateUser->city = $req->city;
        $updateUser->other_city = $req->other_city;
        $updateUser->circle = $req->circle;
        if($req->password){
            $updateUser->password = bcrypt($req->password);
            $updateUser->org_password = $req->password;
        }
        $updateUser->circle = $req->circle;
        $updateUser->city = $req->city;
        $updateUser->other_city = $req->other_city;
        $updateUser->save();
     

        
        $updateUserRelation= UserRelative::where('user_id',$user->id)->first();
        $updateUserRelation->first_name = $req->first_name2;
        $updateUserRelation->last_name = $req->last_name2;
        $updateUserRelation->email  = $req->email2;
        $updateUserRelation->relation = $req->relation;
        $updateUserRelation->other_relation = $req->other_relation;
        $updateUserRelation->city = $req->city2;
        $updateUserRelation->other_city = $req->other_city2;
        $updateUserRelation->save(); 
        return redirect()->back()->with('message','Successfully Updated');
    }

    public function destroy($id)
    {
        $result=User::destroy($id);
        $result2=UserRelative::where('user_id', $id)->delete();

        return back()->with('message','Quiz Deleted Succefully');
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
