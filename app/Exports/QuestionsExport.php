<?php

namespace App\Exports;

use App\Question;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\FromCollection;

class QuestionsExport implements FromCollection , WithHeadings, WithMapping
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
            'Test[Test1=1,Test2=2]',
            'Question Type[Text=1,Image=2]',
            'Name',
            'Option 1', 
            'Option 2', 
            'Option 3', 
            'Option 4', 
            'Answer[1,2,3,4]',
        ];
    }

    public function map($question): array
    {
        return [
            $question->test_id,
            $question->quiz_type_id,
            $question->name,
            $question->option_1,
            $question->option_2,
            $question->option_3,
            $question->option_4,
            $question->answer,
        ];
    }
}
