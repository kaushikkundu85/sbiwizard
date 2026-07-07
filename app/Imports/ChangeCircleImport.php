<?php

namespace App\Imports;

use App\User;
use App\Leaderboard;
use App\Leaderboardupload;
use App\PlayTest;
use Maatwebsite\Excel\Concerns\ToModel;

class ChangeCircleImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // if($row[0]!= '' && $row[7]!= ''){
        //     $userId = $row[7];
        //     dump($userId);
        //     $leaderboarduploads = Leaderboardupload::where('user_id',$userId)->where('Test_Id',2)->first();
        //     if($leaderboarduploads){
                
        //     }else{
        //         dd('..........................');
        //     }
    
            
        //     return $leaderboarduploads;
        // }
    }
}
