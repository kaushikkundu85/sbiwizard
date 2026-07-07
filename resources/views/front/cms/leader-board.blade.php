@extends('front.template.template')
@section('title','Welcome to SBI Wizards Family Quiz-2025. Check the Leader Board.')
@push('meta')
 <meta name="title" content="Welcome to SBI Wizards Family Quiz-2025. Check the Leader Board.">
@endpush
@push('css')

@endpush
@section('content')

<section class="page_title">
<h3 class="pagetitle">Leaderboard<br></h3>
</section>



<section class="cart_page">
	<div class="container">
	    <!--<h2 class="registration">Only successful teams can play the Quarter Final Round Quiz from 5th March (10:00 AM) to 7th March (06:00 PM) <p>Every team should use their preliminary round login credentials</p><p>Login url is <a href="https://sbiwizards.com/login">https://sbiwizards.com/login</a></p></h2>-->
		<h2 class="registration">Leaderboard with Top 6 Teams Who Will Play The Next Physical Round(Quarter Final Round) at their Respective Circles</h2>
		<h4>PS: In case any of the top 6 teams back out the next best team will be chosen</h4><br/><br/>
		<!--<h2 class="registration">LEADERBOARD CONTAINING NAMES OF TOP 40 QUALIFYING TEAMS FROM EACH OF THE 16 CIRCLES WILL BE PUBLISHED AFTER 26TH JANUARY-2023
</h2>-->
        <!--<h2 class="registration">Leaderboard containing names of top 6 teams from each of the 16 Circles.<br/>However only ONE top winning team from each circle will be invited to play the National Semi- Finals.<br/> In case the top team is unable to participate the next best team as per the below ranking will be considered</h2>-->
		<!--<h2 class="registration">ALL QUALIFIED TEAMS WILL BE CONTACTED BY SBI WIZARDS TEAM SHORTLY
</h2>-->
		
		<div class="cart_table">
			@if(count($result) > 0 && $settings->publish_st)
				@foreach($result as $testwise)
				<!--<h3 class="main-body-title">{{$testwise['test_title']}}</h3>-->
				
					@foreach($testwise['zone'] as $zonewise)
						<h3 class="main-body-title">{{$zonewise['zone_title']}}</h3>
						<table id="cart" class="table table-hover table-condensed">
								<thead>
									<tr>
										<th>Rank</th>
										<th>Player-1 Name</th>
										<th>Player-1 Email ID</th>
										<th>Player-1 City</th>
										<th>Player-2 Name</th>
										<th>Player-2 Email ID</th>
                                        <th>Player-2 City</th>
										<th>Score</th>
									</tr>
								</thead>
								<tbody>
									@if(@$zonewise && $zonewise['leaderboards'])
										@foreach($zonewise['leaderboards'] as $row)
											<tr>
												<td data-th="RANK">
													<p>{{$row->Rank}}</p>
												</td>
												<td data-th="NAME OF PLAYER 1">
													<p>
													{{$row->Player_1_Name}} 
													</p>	
												</td>
												<td data-th="PLAYER 1 EMAIL ID">
													<p>
													{{$row->Player_1_Email_ID}}
													</p>	
												</td>
												<td data-th="PLAYER 1 CITY">
													<p>
													{{$row->Player_1_City}}
													</p>	
												</td>
												<td class="actions" data-th="NAME OF PLAYER 2">
													<p>
													{{$row->Player_2_Name}} 
													</p>							
												</td>
                                                <td data-th="PLAYER 2 EMAIL ID">
													<p>
													{{$row->Player_2_Email_ID}}
													</p>	
												</td>
												<td data-th="PLAYER 2 CITY">
													<p>
													{{$row->Player_2_City}}
													</p>	
												</td>
												<td data-th="SCORE"><p>{{$row->Score}}</p></td>
											</tr>
										@endforeach
									@endif
								</tbody>
							</table>
						@endforeach
					@endforeach
				@else
				<div class="alert alert-info" >Quiz not Started Yet, after preliminary round Leadboard data will show here.</div>
				@endif
		</div>
	</div>
</section>



@endsection
@push('javascript')
@endpush