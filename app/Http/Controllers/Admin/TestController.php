<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Test;
use Arr;
use App\Question;
use Carbon\Carbon;
class TestController extends Controller
{
    private $title='Test';
    public function index()
    {
     
         $result=Test::all();
         $title=$this->title;

        return view('admin.test.list',compact('result','title'));
    }

   
    public function create()
    {
        $title=$this->title;
        $questionTextCount = Question::where('quiz_type_id',1)->count();
        $questionImageCount = Question::where('quiz_type_id',2)->count();
        return view('admin.test.add',compact('title','questionTextCount','questionImageCount'));
    }

    public function store(Request $request)
    {
        $this->customValidate($request);
        $quiz=explode(' - ',$request->quiz_start_end);
         $reg=explode(' - ',$request->reg_start_end);
         $reg_start=Carbon::parse($reg[0]);
         $reg_end=Carbon::parse($reg[1]);
         $test_start=Carbon::parse($quiz[0]);
         $test_end=Carbon::parse($quiz[1]);
         $question_text = $request->question_text;
         $question_image = $request->question_image;
        Test::create($request->only('name','timer')+['reg_start'=>$reg_start,'reg_end'=>$reg_end,'test_start'=>$test_start,'test_end'=>$test_end,'question_text'=>$question_text]);
        return redirect()->route('admin-tests.index')->with('message','Successfully Inserted');
    }

    public function show($id)
    {
        $title=$this->title;
         $result=Test::find($id);
        return view('admin.test.edit',compact('result','title'));
    }

    public function edit($id)
    {
        $title=$this->title;
         $result=Test::find($id);
        $questionTextCount = Question::where('quiz_type_id',1)->count();
         $questionImageCount = Question::where('quiz_type_id',2)->count();
        return view('admin.test.edit',compact('result','title','questionTextCount','questionImageCount'));
    }

    public function update(Request $request, $id)
    {
        $this->customValidate($request);

        $quiz=explode(' - ',$request->quiz_start_end);
         $reg=explode(' - ',$request->reg_start_end);
         $reg_start=Carbon::parse($reg[0]);
         $reg_end=Carbon::parse($reg[1]);
         $test_start=Carbon::parse($quiz[0]);
         $test_end=Carbon::parse($quiz[1]);
         $question_text = $request->question_text;
         $question_image = $request->question_image;
         Test::find($id)->update($request->only('name','timer')+['reg_start'=>$reg_start,'reg_end'=>$reg_end,'test_start'=>$test_start,'test_end'=>$test_end,'question_text'=>$question_text]);
        return redirect()->route('admin-tests.index')->with('message','Successfully Updated');
    }

    public function destroy($id)
    {
        $result=Test::destroy($id);

        return back()->with('message','Test Deleted Succefully');
    }
    private function customValidate(Request $request){
        return $request->validate([
            'name'=>'required|max:255',
            'timer'=>'required|numeric',
            'quiz_start_end'=>'required',
            'reg_start_end'=>'required',
            ]);
    }
}
