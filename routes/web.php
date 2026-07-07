<?php
 
/** Front Start **/
Route::group(['namespace'=>'Front','as'=>'front-'],function(){
	/** CMS page Start **/
		Route::get('/', 'HomeController@index')->name('home');//done
		Route::get('/update_timer', 'HomeController@update_timer')->name('update_timer');//done
        Route::match(['get','post'],'contact-us','CmsController@contactUs')->name('contactus');//done
        Route::get('privacy-policy','CmsController@privacyPolicy')->name('privacy-policy');//done
        Route::get('positivity','CmsController@positivity')->name('positivity');//done
        Route::get('leaderboard','CmsController@leaderboard')->name('leaderboard');//done
        Route::get('leaderboard-test','CmsController@leaderboardTest')->name('leaderboard-test');//done
        Route::get('leaderboards','CmsController@leaderboards')->name('leaderboards');//done
        Route::get('leaderboard/dev','CmsController@leaderboard_dev')->name('leaderboard-dev');//done
        Route::get('terms-and-condition','CmsController@termsAndCondition')->name('terms-and-condition');//done
        Route::get('about-us','CmsController@aboutUs')->name('about-us');//done
        Route::get('gratification','CmsController@gratification')->name('gratification');//done 
        Route::get('disclaimer','CmsController@disclaimer')->name('disclaimer');//done 
        Route::get('sertificate','CmsController@sertificate')->name('sertificate');//done
        Route::get('sponsor-corner','CmsController@sponsor_corner')->name('sponsor-corner');//done
        Route::group(['middleware'=>'guest'],function(){
        Route::match(['get','post'],'login','HomeController@login')->name('login');
		Route::match(['get','post'],'signup','HomeController@signup')->name('signup');
		Route::match(['post'],'zone/ajax','HomeController@zone_ajax')->name('zone-ajax');
		Route::match(['post'],'member/one/email/ajax','HomeController@member_one_email_ajax')->name('member-one-email-ajax');
		Route::match(['post'],'member/two/email/ajax','HomeController@member_two_email_ajax')->name('member-two-email-ajax');
        Route::match(['get','post'],'forgot-password','HomeController@forgotPassword')->name('forgot-password');
        });
        Route::any('reset-password/{id}', 'HomeController@resetPassword')->name('reset-password');
        Route::get('quiz-format','QuizController@quizFormat')->name('quiz-format');
        Route::group(['middleware'=>'auth'],function(){
            Route::post('time-end', 'QuizController@timeEnd')->name('time-end');	
            Route::post('time-submit', 'QuizController@timeSubmit')->name('time-submit');	
            Route::post('answer-submit', 'QuizController@answerSubmit')->name('answer-submit');
            Route::get('quiz-condition','QuizController@quizCondition')->name('quiz-condition');
            Route::post('logout','HomeController@logout')->name('logout');
            Route::get('quiz','QuizController@quiz')->name('quiz');
            Route::get('result','QuizController@result')->name('result');
            Route::match(['get','post'],'profile','HomeController@profile')->name('profile');
        });
           
        // for developer
        // Route::get('number/export', 'HomeController@numberExport');
	    
	    // Clear application cache:
        Route::get('/clear-cache', function() {
            Artisan::call('cache:clear');
            return 'Application cache has been cleared';
        });
        
        //Clear route cache:
        Route::get('/route-cache', function() {
        Artisan::call('route:cache');
            return 'Routes cache has been cleared';
        });
        
        //Clear config cache:
        Route::get('/config-cache', function() {
          Artisan::call('config:cache');
        return 'Config cache has been cleared';
        }); 
        
        // Clear view cache:
        Route::get('/view-clear', function() {
            Artisan::call('view:clear');
        return 'View cache has been cleared';
        });
});
/** Front End **/

/** Admin  start **/
Route::match(['get','post'],'admin/login', ['as' => 'admin-login', 'uses' =>'Admin\HomeController@index'])->middleware('guest'); 

Route::group(['middleware'=>['auth','admin'],'prefix'=>'admin/','namespace'=>'Admin','as'=>'admin-'],function(){
    Route::match(['get','post'],'setting', ['as' => 'setting', 'uses' =>'HomeController@setting']);
    Route::post('emailblock', ['as' => 'emailblock', 'uses' =>'HomeController@emailblock']);
    Route::delete('emailblock-delete/{id}', ['as' => 'emailblock-delete', 'uses' =>'HomeController@emailblock_delete']);
    Route::post('eligibility-test', ['as' => 'eligibility-test', 'uses' =>'HomeController@eligibility_test']);
    Route::delete('eligibility-test-delete/{id}', ['as' => 'eligibility-test-delete', 'uses' =>'HomeController@eligibility_test_delete']);
    Route::match(['get','post'],'logout', ['as' => 'logout', 'uses' =>'HomeController@logout']);
    Route::get('dashboard','HomeController@dashboard')->name('dashboard');
    Route::resource('users',UserController::class);
    Route::resource('users-played',UserPlayedController::class);
    Route::resource('questions',QuizController::class);
    Route::post('question_import', ['as' => 'question_import', 'uses' =>'QuizController@question_import']);
    Route::post('question_export', ['as' => 'question_export', 'uses' =>'QuizController@question_export']);
    Route::resource('tests',TestController::class);
    Route::resource('leaderboard',LeaderboardController::class);
    Route::resource('leaderboard-final',LeaderboardFinalController::class);
    Route::post('leaderboardupload_import', ['as' => 'leaderboardupload_import', 'uses' =>'LeaderboardFinalController@leaderboardupload_import']);
    Route::post('leaderboardupload_export', ['as' => 'leaderboardupload_export', 'uses' =>'LeaderboardFinalController@leaderboardupload_export']);
    Route::post('leaderboardResult_import', ['as' => 'leaderboardResult_import', 'uses' =>'LeaderboardFinalController@leaderboardResult_import']);
    Route::post('changecircle_import', ['as' => 'changecircle_import', 'uses' =>'LeaderboardFinalController@changecircle_import']);
    Route::post('leaderboard_export', ['as' => 'leaderboard_export', 'uses' =>'LeaderboardController@leaderboard_export']);
});
/** Admin  End **/
