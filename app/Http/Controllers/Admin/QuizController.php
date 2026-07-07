<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Question;
use App\QuestionImage;
use App\QuizType;
use App\Test;
use App\Exports\QuestionsExport;
use App\Imports\QuestionsImport;
use Illuminate\Support\Facades\Validator;

class QuizController extends Controller
{
     private $title='Question';
    
    public function index()
    {
        $result=Question::all();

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
        //dd($resultRows);
        $title=$this->title;
        $quiztypes = QuizType::all();
        $tests=Test::all();


        return view('admin.question.list',compact('result','title','resultRows','quiztypes','tests'));
    }

   
    public function create()
    {
        $title=$this->title;
        $quiztypes = QuizType::all();
        $tests=Test::all();

        return view('admin.question.add',compact('title','quiztypes','tests'));
    }

    public function store(Request $request)
    {

            $validate = $request->validate([
                'name'=>'required',
                'option_1'=>'required|max:255',
                'option_2'=>'required|max:255',
                'option_3'=>'required|max:255',
                'option_4'=>'required|max:255',
                'answer'=>'required|max:255',
                'test'=>'required|max:255'
            ]);

            if($request->quiz_type == 2){
                $validate = $request->validate([
                    'image'=>'required',
                ]);
            }
         

            $question = Question::create([
                'name'=> $request->name,
                'option_1'=> $request->option_1,
                'option_2'=> $request->option_2,
                'option_3'=> $request->option_3,
                'option_4'=> $request->option_4,
                'answer'=> $request->answer,
                'quiz_type_id'=>$request->quiz_type,
                'test_id'=>$request->test,
            ]);

            if($request->quiz_type == 2){
                $questionImage = new QuestionImage();
                   if($request->hasFile('image')){
                    $files = $request->file('image');
                    $image = $files->getClientOriginalName();
                    $name = $image.'_'.time().'.'.$files->getClientOriginalExtension();
                    $destinationPath = public_path('/uploads/quiz');
                    $imagePath = $destinationPath. "/".  $name;
                    $files->move($destinationPath, $name);
                    $questionImage->image = $name;
                   } 
                $questionImage->question_id =  $question->id;                 
                $questionImage->save();
            }
            return redirect()->route('admin-questions.create')->with('message','Successfully Inserted');
    }

    public function show($id)
    {
        $result=Question::find($id);
        $title=$this->title;
        $tests=Test::all();

        return view('admin.question.edit',compact('result','title','tests'));
    }

    public function edit($id)
    {
        $title=$this->title;
        $result=Question::find($id);
        $quiztypes = QuizType::all();
        $tests=Test::all();

        return view('admin.question.edit',compact('result','title','quiztypes','tests'));
    }

    public function update(Request $request, $id)
    {

        $validate = $request->validate([
            'quiz_type'=>'required',
            'name'=>'required',
            'option_1'=>'required|max:255',
            'option_2'=>'required|max:255',
            'option_3'=>'required|max:255',
            'option_4'=>'required|max:255',
            'answer'=>'required|max:255',
            'test'=>'required|max:255'
        ]);

      

        $question = Question::find($id);
        $question->name =  $request->name;                 
        $question->option_1 =  $request->option_1;                 
        $question->option_2 =  $request->option_2;                 
        $question->option_3 =  $request->option_3;                 
        $question->option_4 =  $request->option_4;                 
        $question->answer =  $request->answer;                 
        $question->quiz_type_id =  $request->quiz_type;                 
        $question->test_id =  $request->test;                 
        $question->save();

        
        if($request->quiz_type == 2){
            $questionImage = QuestionImage::where('question_id',$id)->first();
            if(!$questionImage){
                $questionImage = new QuestionImage();
                $questionImage->question_id =  $id;                 
            }
            if($request->hasFile('image')){
                $files = $request->file('image');
                $image = $files->getClientOriginalName();
                $name = $image.'_'.time().'.'.$files->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/quiz');
                $imagePath = $destinationPath. "/".  $name;
                $files->move($destinationPath, $name);
                $questionImage->image = $name;
            }
            $questionImage->save();
        }else{
            $questionImage = QuestionImage::where('question_id',$id)->first();
            if($questionImage){
                $destinationPath = public_path('/uploads/quiz');
                $imagePath = $destinationPath. "/".  $questionImage->image;
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
                $questionImage->delete();
            }
        }


        return redirect()->back()->with('message','Successfully Updated');

    }

    public function destroy($id)
    {
        $result=Question::destroy($id);
        
        $questionImage = QuestionImage::where('question_id',$id)->first();
        if($questionImage){
            $destinationPath = public_path('/uploads/quiz');
            $imagePath = $destinationPath. "/".  $questionImage->image;
            if (file_exists($imagePath)) {
                @unlink($imagePath);
            }
            $questionImage->delete();
        }
        return redirect()->route('admin-questions.index')->with('message','Question Deleted Succefully');
    }
    public function validateV(Request $request){
        return $request->validate([
            'name'=>'required',
            'option_1'=>'required|max:255',
            'option_2'=>'required|max:255',
            'option_3'=>'required|max:255',
            'option_4'=>'required|max:255',
            'answer'=>'required|max:255'
            ]);
            
    }
    
    public function question_import(Request $request)
    {

        
        $validate = $request->validate([
            'questions_file'  => 'required|mimes:xls,xlsx'
        ]);

        // $path = $request->file('questions_file')->getRealPath();
        $path1 = $request->file('questions_file')->store('temp'); 
        $path=storage_path('app').'/'.$path1; 
        \Excel::import(new QuestionsImport,$path);
        \Session::put('success', 'Your file is imported successfully in database.');
        
        $title=$this->title;

  

        return redirect()->route('admin-questions.index')->with('message','Question Imported Succefully');


        //return view('admin.question.list',compact('result','title','resultRows','quiztypes','tests'));
    }
    public function question_export(Request $request)
    { 
        $limit = 1000;
        $title=$this->title;
        $result = Question::orderBy('id','ASC');
        if(@$request->test){
            $result=$result->where('test_id',$request->test);
        }
        if(@$request->quiz_type){
            $result=$result->where('quiz_type_id',$request->quiz_type);
        }
        if(@$request->rows){
            $result=$result->skip($request->rows)->take($limit);
        }
       
        if(@$request->start_date && $request->end_date){
            $result=$result->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }
        $result=$result->get();

        if($request->submit){
            $total = Question::count();   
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
            $quiztypes = QuizType::all();
            $tests=Test::all();

            return view('admin.question.list',compact('result','title','resultRows','quiztypes','tests'));
        }
       
        if($request->download){
            return \Excel::download(new QuestionsExport($result), 'questions.'.$request->type);

        }
    
        

    }
    

}
