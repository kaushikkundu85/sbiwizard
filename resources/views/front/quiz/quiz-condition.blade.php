@extends('front.template.template')
@section('title','Quiz Condition')
@push('css')

@endpush
@section('content')

<section class="after_login quiz-condition">
    <div class="container">
        <h3 class="after_login_heading">Things to Remember: </h3><br/>
        <h4 class="after_login_heading">Read carefully before starting the Quiz:</h4><br/>
        <!--<h5>Read carefully before starting the Quiz:</h5>-->
        <div class="teams_content_wrapper">
            <ol class="teams_content_list">
                <li>
                    <p class="list_paragraph">
                        Your Quiz timer will start after clicking the "Start Quiz" button

                    </p>
                </li>
                
                <li>
                    <p class="list_paragraph">
                          <b>Only one Person from a team whose name was used as the first member (SBI Employee) of the team will Login.</b>
                    </p>
                </li>
                
                <li>
                    <p class="list_paragraph">
                         <b>Dual login/multiple login should be avoided at all cost. Resorting to more than one login attempt will lead to automatic disqualification of such teams.</b>
                    </p>
                </li>
                
                
                <li>
                    <p class="list_paragraph">
                          How many times can a team login to play? – <b>Only One time. SBI Wizards is designed on a single login one time play format.</b>
                    </p>
                </li>

                <li>
                    <p class="list_paragraph">
                     How many questions are there and what is the time limit? <b>25 Questions need to be answered in a maximum time of 15 minutes or lesser.</b>
                     </p>
                </li>
                
                <li>
                    <p class="list_paragraph">
                    Is there any negative marking? <b>There is no negative marking so, teams are encouraged to attempt all questions.</b>
                    </p>
                </li>
                
                <li>
                    <p class="list_paragraph">
                         Will my team get an assured qualification to the next round on achieving high marks or full marks? <b>Ranking will be based on highest marks in the least time. Teams who score higher marks in lesser time will qualify for the next level.</b>
                    </p>
                </li>
                
                <!--<li>
                    <p class="list_paragraph">
                     How many teams will qualify for the next level? - Top 25 teams from each of the 16 SBI Circle will qualify for the next level (Online Quarter final on the same website) of this competition.
                    </p>
                </li>-->
                
                <li>
                    <p class="list_paragraph">
                        <u>System requirements:</u> <b>Teams need to have an updated browser (preferably Google chrome) along with a stable internet connection (preferably broadband).</b>
                    </p>
                </li>
                
                <li>
                    <p class="list_paragraph">
                    <u>NB:</u> <b>In case any participant (team) gets logged out of the game midway or just after login due to unstable internet or any other technical issues they will not be able to re-log and continue in the game. To reiterate the game is devised on a single login one time play architecture hence participants are advised to check system viability and internet bandwidth in advance.</b>
                    </p>
                </li>
                <li>
                    <p class="list_paragraph">
                        <u>Subject:</u>  <b>Questions will be based on a broad based subject like general knowledge, current affairs, personalities, sports, entertainment etc.</b>
                    </p>
                </li>
                  <li>
                    <p class="list_paragraph">
                       <u>Question format:</u> <b>Multiple choice questions. Correct answer can be selected with the click of a mouse.</b>
                    </p>
                </li>
                  <li>
                    <p class="list_paragraph">
                        <u>Session time: </u> <b>25 MCQ to be answered within 15 minutes or lesser. In case all 25 questions are not answered within the maximum time allocated the session will automatically end after 15 minutes and teams will be scored till the question they attempted before the session time-out.</b>
                    </p>
                </li>
                  <li>
                    <p class="list_paragraph">
                        <u>Log-out:</u> <b>Do not log-out before completing the full contest. On doing so teams will not be able to log back for the second time.</b>
                    </p>
                </li>
                  <li>
                    <p class="list_paragraph">
                         <b>Avoid hitting the back button and the refresh button.</b>
                    </p>
                </li>
                <li>
                    <p class="list_paragraph">
                        <u> Results:</u> <b>Leaderboard will be published within 2 days of the contest completion.</b>
                    </p>
                </li>
</ol>
        </div>
        
        
        <div class="accept_panel">
            <form action="{{route('front-quiz')}}">
                  <input type="checkbox" id="accept" name="accept" value="accept">
                  <label for="accept"> I accept terms and conditions and privacy policy</label><br>
            </form>
        </div>
        
        <a href="javascript:void(0)" class="sli_b resgitration hvr-sweep-to-right" id="start_quiz">Start Quiz</a>
    </div>
</section>


@endsection