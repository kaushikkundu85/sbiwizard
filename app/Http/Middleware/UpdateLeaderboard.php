<?php

namespace App\Http\Middleware;

use Closure;

use App\PlayTest;
use App\EligibilityTest;
use App\Leaderboardupload;
use App\Setting;
use App\User;
use App\Leaderboard;
use Illuminate\Support\Carbon;
use App\Ip;

class UpdateLeaderboard
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        
        // update ip address start
        $ip = $request->ip();
        $checkip = Ip::where('address',$ip)->first();
        if(!$checkip){
            $newIp = new Ip;
            $newIp->address = $ip;
            $newIp->save();
        }
        // update ip address end
        
        $setting=Setting::find(1);
        if(!$setting->getTest()){
            return false;
        }
        $current_time=Carbon::now();
        // if($current_time->gt($setting->getTest()->test_end) ) {
        //     $deleteLeaderboard = Leaderboardupload::truncate();
        //     $eligibility_tests = EligibilityTest::where('test_id',$setting->active_test)->get();
        //     foreach($eligibility_tests as $eligible){
        //         //echo "test ::......".$eligible->test_id.".....zone::...".$eligible->zone."......users::..".$eligible->selected_users."..... <br>";
        //         $leaderboards = Leaderboard::where('quiz_zone',$eligible->zone)
        //         ->where('Test_Id',$eligible->test_id)
        //         ->limit($eligible->selected_users)
        //         ->orderBy('Score','DESC')
        //         ->orderBy('Time_Taken_Seconds','ASC')
        //         ->get();
                
        //         foreach($leaderboards as $leaderboard){
        //             //echo "score ....".$leaderboard->Score." ";
        //             //echo "User Id ....".$leaderboard->user_id."<br>";
        //             if($eligible->activate_test_id >= 1){
        //                 $userUpdate = User::find($leaderboard->user_id)->update(['active_test'=>$eligible->activate_test_id]);
        //                 $check_playtest = PlayTest::where('user_id',$leaderboard->user_id)->where('test_id',$eligible->activate_test_id)->first();
        //                 if(!$check_playtest){
        //                     $play_test = PlayTest::create([
        //                         'user_id'=>$leaderboard->user_id,
        //                         'test_id'=>$eligible->activate_test_id
        //                     ]);
        //                 }
        //                 $leaderboardcheck = Leaderboardupload::where('Email_ID',$leaderboard->Email_ID)->where('Test_Id',$leaderboard->Test_Id)->first();
        //                 if(!$leaderboardcheck){
        //                     Leaderboardupload::create([
        //                         'user_id'=> $leaderboard->user_id,
        //                         'First_Name'=> $leaderboard->First_Name,
        //                         'Last_Name'=> $leaderboard->Last_Name,
        //                         'quiz_zone'=> $leaderboard->quiz_zone,
        //                         'Test_Id'=> $leaderboard->Test_Id,
        //                         'Email_ID'=> $leaderboard->Email_ID,
        //                         'Score'=> $leaderboard->Score,
        //                         'Time_Taken_Seconds'=> $leaderboard->Time_Taken_Seconds,
        //                     ]);
        //                 }

        //             }
        //         }
        //         $setting->update(['active_test'=>$eligible->activate_test_id]);
        //     }
            
        // }
        return $next($request);
    }
}
