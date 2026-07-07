<?php

namespace App\Exports;

use App\Leaderboardupload;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\FromCollection;

class LeaderboarduploadsExport implements FromCollection, WithHeadings, WithMapping
{
    private $questions;

    public function __construct($questions)
    {
        $this->questions = $questions;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->questions;
    }

    public function headings(): array
    {
        return [
            'Primary User User Id',
            'Primary User Employee Id',
            'First Name (Primary User)',
            'Last Name (Primary User)',
            'Email ID (Primary User)',
            'Mobile Number',
            'Quiz Circle Id',
            'Quiz Circle',
            'City',
            
            'First Name (Second User)',
            'Last Name (Second User)',
            'Email ID (Second User)',
            'City',
            'Relation',
            
            'Test Id',
            'Score',
            'Time Taken Seconds',
        ];
    }
    
    public function map($question): array
    {
        if($question->user->other_city){
            $city = $question->user->other_city;
        }else{
            $city = $question->user->city;
        }
        
        if($question->user->userRelative->other_city){
            $relative_city = $question->user->userRelative->other_city;
        }else{
            $relative_city = $question->user->userRelative->city;
        }
        
        return [
            $question->user_id,
            $question->user->employee_id,
            $question->First_Name,
            $question->Last_Name,
            $question->user->email,
            $question->user->mobile,
            $question->user->Zone->id,
            $question->user->Zone->name,
            $city, 
            
            $question->user->userRelative->first_name,
            $question->user->userRelative->last_name,
            $question->user->userRelative->email,
            $relative_city,
            $question->user->userRelative->relation,
            
            $question->Test_Id, 
            $question->Score,
            $question->Time_Taken_Seconds,
        ];
    }
}
