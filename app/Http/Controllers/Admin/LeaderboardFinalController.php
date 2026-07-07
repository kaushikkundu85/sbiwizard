<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Leaderboard;
use App\QuizZone;
use App\City;
use App\Leaderboardupload;
use App\LeaderboardResult;
use App\Exports\LeaderboardsExport;
use App\Exports\LeaderboarduploadsExport;
use App\Imports\LeaderboarduploadsImport;
use App\Imports\LeaderboardResultsImport;
use App\Imports\ChangeCircleImport;
use Illuminate\Support\Facades\Validator;

class LeaderboardFinalController extends Controller
{
     private $title='Final Leaderboard';
    
    public function index()
    {
        $title=$this->title;
        $result = [];
        $leaderboards=Leaderboardupload::select('Test_Id')->groupBy('Test_Id')->get();
        foreach($leaderboards as $leaderboard){
            $zone = [];
            $leaderboards_test_id_wise=Leaderboardupload::where('Test_Id',$leaderboard->Test_Id)->select('quiz_zone')->groupBy('quiz_zone')->get();
            foreach($leaderboards_test_id_wise as $leaderboard_test_id_wise){
                $leaderboards_zone_wise=Leaderboardupload::where('Test_Id',$leaderboard->Test_Id)->where('quiz_zone',$leaderboard_test_id_wise->quiz_zone)->get();
                $zone[] = [
                    'zone_id' => $leaderboard_test_id_wise->quiz_zone,
                    'zone_title' => $leaderboard_test_id_wise->quiz_zone,
                    'leaderboards' => $leaderboards_zone_wise
                ];
            }
            $result[] = [
                'test_id' => $leaderboard->Test_Id,
                'test_title'=> $leaderboard->Test->name,
                'zone' => $zone
            ];
            
        }
    

               
        return view('admin.leaderboard_final.list',compact('title','result'));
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

    
    public function leaderboardupload_import(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'leaderboarduploads_file'  => 'required|mimes:xls,xlsx'
        ]);
        $deleteLeaderboard = Leaderboardupload::truncate();

        $path1 = $request->file('leaderboarduploads_file')->store('temp'); 
        $path=storage_path('app').'/'.$path1; 
        \Excel::import(new LeaderboarduploadsImport,$path);
        \Session::put('success', 'Your file is imported successfully in database.');

        return redirect()->route('admin-leaderboard-final.index');

    }
    
    
    
    public function leaderboardResult_import(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'leaderboardResults_file'  => 'required|mimes:xls,xlsx'
        ]);
        $deleteLeaderboard = LeaderboardResult::truncate();

        $path1 = $request->file('leaderboardResults_file')->store('temp'); 
        $path=storage_path('app').'/'.$path1; 
        \Excel::import(new LeaderboardResultsImport,$path);
        \Session::put('success', 'Your file is imported successfully in database.');

        return redirect()->route('admin-leaderboard-final.index');

    }
    
        public function changecircle_import(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'changecircle_file'  => 'required|mimes:xls,xlsx'
        ]);

        $path1 = $request->file('changecircle_file')->store('temp'); 
        $path=storage_path('app').'/'.$path1; 
        \Excel::import(new ChangeCircleImport,$path);
        \Session::put('success', 'Your file is imported successfully in database.');

        return redirect()->route('admin-leaderboard-final.index');

    }
    
    
     public function leaderboardupload_export(Request $request)
    {
        $title=$this->title;
        $result = Leaderboardupload::get();

        if($request->download){
            return \Excel::download(new LeaderboarduploadsExport($result), 'leaderboardupload.'.$request->type);

        }
    
        

    }
    

}
