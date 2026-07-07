@extends('front.template.template')
@section('title','Quiz Format')
@push('meta')
 <meta name="title" content="Welcome to SBI Wizards Family Quiz-2025. Read the Quiz format before login.">
@endpush
@push('css')

@endpush
@section('content')
<section class="page_title">
	<h3 class="pagetitle">Quiz Format</h3>
	<!--<p>(Read carefully before participating) </p>-->
</section>
<section class="quiz_format">
    <div class="container">
        <p align="justify">
            <h4 align="center">Guidelines for participating in SBI Wizards-2025</h4><br/><br/>
                
                <p><span style="color: #ff0000;"><u>Preliminary Round:</u></span> This round will be hosted on <span style="color: #0000ff;"><a style="color: #0000ff;" href="http://www.sbiwizards.com"><strong>www.sbiwizards.com</strong></a></span> (Website accessible through internet) which will be active from <span style="background-color: #ffff00;"><strong>14<sup>th</sup> June,2025 10:00 am</strong></span></p>
                <p><span style="color: #ff0000;"><u>Registration &amp; Preliminary Rounds:</u></span> Needs to be done on the website by clicking the <strong>&ldquo;Registration&rdquo;</strong> tab from <span style="background-color: #ffff00;"><strong>14<sup>th</sup> June onwards</strong></span>. Registrations will be accepted from <span style="background-color: #ffff00;"><strong>14<sup>th</sup> June to 20<sup>th</sup> June 2025.</strong></span> Only registered teams will be able to play. Teams can play any day or time of their choice during this period.</p>
                <p><span style="color: #ff0000;"><u>Team Formation:</u></span> Each team will comprise of <strong>2 members of the</strong> <strong>same family</strong>. The <strong>captain of the team</strong> by default <strong>must be an SBI employee</strong> while the other member could be mother, father, spouse, child, siblings.</p>
                <p><span style="color: #ff0000;"><u>Quiz Time: </u></span><strong>10:00 am on 14<sup>th</sup> June to 10:00 pm on 20<sup>th</sup> June 2025.</strong></p>
                <p><span style="color: #ff0000;"><u>Result of Preliminary Rounds:</u></span><strong>25<sup>th</sup> June 2025</strong></p>
                <p><span style="color: #ff0000;"><u>Circle Physical Quarter Final:</u></span> (only for the top 6 qualifying teams from each Circle). The dates and other details for conducting rounds will be advised in due course by AGM (L&amp;D) of the concerned circle.</p>
                <p><span style="color: #ff0000;"><u>Login:</u></span> Only one Person from a team will Login. Dual login or multiple logins is not allowed.</p>
                <p><span style="color: #ff0000;"><u>How many times can I, login?</u></span>: Only One time. In case any team tries multiple logins, they will be automatically disqualified. <span style="background-color: #ffff00;">Any fake mail SBI domain/phone number details used for login purpose is to be disqualified immediately and suitable action will be taken against concerned official.</span></p>
                <p><span style="color: #ff0000;"><u>System Requirements:</u></span> Teams can take the quiz from any electronic device (Phone/Tablet) or Laptop or PC of modern make. Participants need to have an updated browser (preferably Google chrome) along with stable internet connection (preferably broadband)</p>
                <p><u>In case any participant gets logged out of the game due to unstable internet or the devices hangs midway they will not be able to re-log. The game is devised on a single login one time play architecture hence participants should check system viability in advance.</u></p>
                <p><span style="color: #ff0000;"><u>Subject:</u></span> Questions will be based on general knowledge, current affairs, personalities, sports, entertainment etc.</p>
                <p><span style="color: #ff0000;"><u>Circles:</u></span> SBI Wizards participation will be grouped into <span style="color: #3366ff;"><strong>16 SBI circles</strong></span> (MMR and Maharashtra has been merged as Mumbai circle). Employees posted in <span style="color: #3366ff;"><strong>CC/CC Establishments</strong></span> to select the Circle under whose <span style="color: #3366ff;"><strong>geographic jurisdiction</strong></span> their establishment falls.</p>
                <p><span style="color: #ff0000;"><u>Question Format:</u></span> Multiple choice questions wherein correct answer can be selected with the click of a mouse.</p>
                <p><span style="color: #ff0000;"><u>Session Time:</u></span> 25 MCQs to be answered in 20 minutes or lesser time.</p>
                <p><span style="color: #ff0000;"><u>Leaderboard:</u></span> <span style="color: #3366ff;"><strong>Top 6 teams from each of the 16 circles</strong></span> will qualify for the subsequent physical QF rounds. Leaderboard will be automatically created based on the number of correct answers in the least possible time. In case there is a tie between teams on the same score, teams who have submitted their answers in lesser time will go on top.</p><br/><br/>

        </p>

<section class="quiz_format">
    <div class="container">
        <center><img src="{{asset('Front/images2/format.jpeg')}}" height="auto" width="100%" class="quiz_format_img"/></center>
        <center><img src="{{asset('Front/images2/SBI Quiz 2025.png')}}" height="auto" width="100%" class="SBI Wizards 2023 3-min"/></center>
    </div>
</section>

@endsection
@push('javascript')
@endpush