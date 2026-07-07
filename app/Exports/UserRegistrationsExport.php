<?php

namespace App\Exports;

use App\User;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\FromCollection;

class UserRegistrationsExport implements FromCollection , WithHeadings, WithMapping
{


    private $users;

    public function __construct($users)
    {
        $this->users = $users;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->users;
    }
    public function headings(): array
    {
        return [
            'Primary User User Id',
            'Primary User Employee Id',
            'First Name (Primary User)',
            'Last Name (Primary User)',
            'City',
            'Quiz Circle',
            'Email ID (Primary User)',
            'Mobile (Primary User)',
            'Active Test',

            'First Name (Second User)',
            'Last Name (Second User)',
            'City',
            'Email ID (Second User)',
            'Relation',
        ];
    }

    public function map($user): array
    {
        
        
        if($user->other_city){
            $city = $user->other_city;
        }else{
            $city = $user->city;
        }
        
        if($user->userRelative->other_city){
            $relative_city = $user->userRelative->other_city;
        }else{
            $relative_city = $user->userRelative->city;
        }
        
        return [
            $user->id,
            $user->employee_id,
            $user->first_name,
            $user->last_name,
            $city,
            $user->Zone->name,
            $user->email,
            $user->mobile,
            $user->ActiveTest->name,


            $user->userRelative->first_name,
            $user->userRelative->last_name,
            $relative_city,
            $user->userRelative->email,
            $user->userRelative->relation,

        ];
    }
}
