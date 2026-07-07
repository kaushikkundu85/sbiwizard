<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Leaderboard;
use App\City;
use App\Test;
use App\QuizZone;
use App\Leaderboardupload;
use App\Exports\LeaderboardsExport;
use App\Imports\LeaderboarduploadsImport;
use Illuminate\Support\Facades\Validator;

class LeaderboardController extends Controller
{
     private $title='Leaderboard';
    
    public function index()
    {
         $result=Leaderboard::all();
         $title=$this->title;
         $tests = Test::all();
         $zones = QuizZone::all();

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
        return view('admin.leaderboard.list',compact('result','title','resultRows','tests','zones'));
    }

   
    public function create()
    {
       
    }

    public function store(Request $request)
    {
            
    }

    public function show($id)
    {
         
    }

    public function edit($id)
    {
        
    }

    public function update(Request $request, $id)
    {
       
    }

    public function destroy($id)
    {
        
    }

    public function leaderboard_export(Request $request)
    {
        $limit = 1000;
        $title=$this->title;
        $tests = Test::all();
        $zones = QuizZone::all();
        $result = Leaderboard::whereNotNull('Score');
        if(@$request->rows){
            $result=$result->skip($request->rows)->take($limit);
        }
       
        if(@$request->test){
            $result=$result->where('Test_Id',$request->test);
        }
        if(@$request->zone){
            $result=$result->where('quiz_zone',$request->zone);
        }
        $result=$result->get();

        if($request->submit){
            $total = $result->count();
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
            return view('admin.leaderboard.list',compact('result','title','resultRows','tests','zones'));
        }
       
        if($request->download){
            return \Excel::download(new LeaderboardsExport($result), 'leaderboard.'.$request->type);

        }
    
        

    }
    

}
