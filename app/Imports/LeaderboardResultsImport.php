<?php

namespace App\Imports;

use App\LeaderboardResult;
use Maatwebsite\Excel\Concerns\ToModel;

class LeaderboardResultsImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        if($row[0] != 'Primary User User Id' && $row[0] != ''){
            if($row[15]){
                $score = $row[15];
            }else{
                $score = 0;
            }
            return new LeaderboardResult([
                'user_id'     => $row[0],
                'First_Name'    => $row[2], 
                'Last_Name'    => $row[3], 
                'quiz_zone'    => $row[6], 
                'Test_Id'    => $row[14], 
                'Email_ID'    => $row[4], 
                'City'    => $row[8], 
                'Score'    => $score, 
                'Time_Taken_Seconds'    => $row[16],
            ]);
        }
    }
}
