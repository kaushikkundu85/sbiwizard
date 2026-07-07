<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Setting;
use App\EmailFilter;
use App\Test;
use App\User;
use App\PlayTest;
use App\QuizZone;
use App\EligibilityTest;

class HomeController extends Controller
{
  
    public function index(Request $req){
    	if($req->isMethod('POST')){
        if(Auth::attempt(['email'=>$req->email,'password'=>$req->password,'is_admin'=>1])){
    		Auth::login(Auth::guard()->user());
    		return redirect()->route('admin-dashboard')->with('success','Welcome');
    		}else{
    		return redirect()->route('admin-login')->with('error','Invalid Credential');
    		}
    	}
    	return view('admin.admin_login');
    }
    public function dashboard(Request $req){
        $result=Setting::countEverything();
        $userp=PlayTest::where('timer','>','0')->count();
    	return view('admin.landing',compact('result','userp'));
    } 
    public function setting(Request $request){
    $row = Setting::find(1);
    $tests=Test::all();
    $zones=QuizZone::all();
    $emailfilters=EmailFilter::all();
    $eligibilitytests=EligibilityTest::all();
       
        if($request->isMethod('POST')){
            
            $validation=$this->customValidation($request);
            // dd($validation->except('site_logo'));
            
            $row->update($validation);
            if($request->hasFile('site_logo')){
                // $path = $request->site_logo->storeAs('images', 'filename.jpg');
                //unlink(public_path('uploads/site_logo/'.$row->site_logo));
                $files = $request->file('site_logo');
                $image = $files->getClientOriginalName();
                $name = time().'.'.$files->getClientOriginalExtension();
                $destinationPath = public_path('/uploads/site_logo');
                $imagePath = $destinationPath. "/".  $name;
                $files->move($destinationPath, $name);
                $row->site_logo = $name;
                $row->save();
            }
            
            return redirect()->back()->with('success','Successfully Updated');
        }
        return view('admin.setting.setting',compact('row','tests','emailfilters','zones','eligibilitytests'));
    }
    public function homesetting(Request $req){
    	return view('admin.setting.homesetting');
    }
    public function logout(){
    	Auth::logout();
        return redirect()->route('admin-login')->with('messageSucess','Successfully Logout');
    }

    
    public function emailblock(Request $request){
        $validation=$request->validate([
            'email_pattern'=>'required|string|max:255'
        ]);
        $result =   EmailFilter::create([
            'email_pattern'=>$request->email_pattern,
            'block_st'=>1
        ]);
        return redirect()->back()->with('success','Successfully Added');
    }



    public function emailblock_delete($id)
    {
        $result=EmailFilter::destroy($id);

        return back()->with('message','Deleted Succefully');
    }

    
    public function eligibility_test(Request $request){
        $validation=$request->validate([
            'test'=>'required|numeric',
            'zone'=>'required|numeric',
            'selected_users'=>'required|numeric',
            'activate_test'=>'required|numeric',
        ]);
        $result =   EligibilityTest::create([
            'test_id'=>$request->test,
            'zone'=>$request->zone,
            'selected_users'=>$request->selected_users,
            'activate_test_id'=>$request->activate_test
        ]);
        return redirect()->back()->with('success','Successfully Added');
    }



    public function eligibility_test_delete($id)
    {
        $result=EligibilityTest::destroy($id);

        return back()->with('message','Deleted Succefully');
    }

    

    private function customValidation($request){
       return  $request->validate([
                'address'=>'required|string|max:255',
                'email'=>'required|email|max:150',
                'site_logo'=>'mimes:jpeg,png,jpg',
                'phone'=>'required|',
                'publish_st'=>'required|',
                'active_test'=>'required|numeric',
            ]);
    }
 

}
