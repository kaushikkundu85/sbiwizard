<?php

namespace App\Exports;

use App\User;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\FromCollection;

class UserResultsExport implements FromCollection , WithHeadings, WithMapping
{

    private $play_tests;

    public function __construct($play_tests)
    {
        $this->play_tests = $play_tests;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->play_tests;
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
            'Quiz Circle',
            'City',
            
            'First Name (Secondary User)',
            'Last Name (Secondary User)',
            'Email ID (Secondary User)',
            'City',
            'Relation',
            
            'Test',
            'is_played',
            'Certificate',
            'Score',
            'Time Taken',
        ];
    }

    public function map($play_test): array
    {
        if($play_test->is_played == 1){
            $is_played = 'YES';
        }else{
            $is_played = 'NO';
        }
        if($play_test->certificate_send == 1){
            $certificate_send = 'YES';
        }else{
            $certificate_send = 'NO';
        }
        
        if($play_test->user->other_city){
            $city = $play_test->user->other_city;
        }else{
            $city = $play_test->user->city;
        }
        
        if($play_test->user->userRelative->other_city){
            $relative_city = $play_test->user->userRelative->other_city;
        }else{
            $relative_city = $play_test->user->userRelative->city;
        }
      
        return [
            $play_test->user->id,
            $play_test->user->employee_id,
            $play_test->user->first_name,
            $play_test->user->last_name,
            $play_test->user->email,
            $play_test->user->mobile,
            $play_test->user->Zone->name,
            $city,  
            
            $play_test->user->userRelative->first_name,
            $play_test->user->userRelative->last_name,
            $play_test->user->userRelative->email,
            $relative_city, 
            $play_test->user->userRelative->relation, 
            
            $play_test->test->name,           
            $is_played,
            $certificate_send,
            $play_test->marks,
            $play_test->timer,
        ];
    }
}
