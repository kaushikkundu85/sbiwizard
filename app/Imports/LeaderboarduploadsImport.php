<?php

namespace App\Imports;

use App\Leaderboardupload;
use Maatwebsite\Excel\Concerns\ToModel;

class LeaderboarduploadsImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
            return new Leaderboardupload([
                //'quiz_zone' => $row[5],
                'Rank' => $row[1],
                'Player_1_Name'    => $row[2], 
                'Player_1_Email_ID'    => $row[3],
                //'Player_1_Employee_Id' => $row[3],
                'Player_1_City'    => $row[4], 
                'Player_2_Name'    => $row[6], 
                'Player_2_Email_ID'    => $row[7],
                'Player_2_City'    => $row[8], 
                'Test_Id'    => 1, 
                'Score'    => $row[9],
                'user_id' => $row[0]
            ]);
    }
}
