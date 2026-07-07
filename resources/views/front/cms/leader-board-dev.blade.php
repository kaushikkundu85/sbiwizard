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
		<h2 class="registration">ALL QUALIFIED TEAMS WILL BE CONTACTED BY SBI WIZARDS TEAM SHORTLY
</h2>
		
		<div class="cart_table">
			@if(count($result) > 0 && $settings->publish_st == 0)
				@foreach($result as $testwise)
				<h3 class="main-body-title">{{$testwise['test_title']}}</h3>
					@foreach($testwise['zone'] as $zonewise)
						<h5 class="main-body-title">{{$zonewise['zone_title']}}</h5>
						<table id="cart" class="table table-hover table-condensed">
								<thead>
									<tr>
										<th>SL No.</th>
										<th>Player 1 Name</th>
										<th>Player 1 Email ID</th>
										<th>Player 1 City</th>
										<th>Player 2 Name</th>
										<th>Player 2 Email ID</th>
										<th>Score</th>
										<!--<th>Time Taken(Sec)</th>-->
										<!--<th>Mobile No Team Member-1</th>-->
									</tr>
								</thead>
								<tbody>
									@if(@$zonewise && $zonewise['leaderboards'])
										@foreach($zonewise['leaderboards'] as $row)
											<tr>
												<td data-th="RANK">
													<p>{{++$loop->index}}</p>
												</td>
												<td data-th="NAME OF PLAYER 1">
													<p>
													{{$row->User->first_name}} 
													{{@$row->User->middle_name}} 
													{{$row->User->last_name}}
													</p>	
												</td>
												<td data-th="NAME OF PLAYER 1">
													<p>
													{{$row->User->email}}
													</p>	
												</td>
												<td data-th="NAME OF PLAYER 1">
													<p>
													@if($row->User->other_city){{$row->User->other_city}} @else {{$row->User->city}}@endif
													</p>	
												</td>
												<td class="actions" data-th="NAME OF PLAYER 2">
													<p>
													{{$row->UserRelative->first_name}} 
													{{@$row->UserRelative->middle_name}} 
													{{$row->UserRelative->last_name}}
													</p>							
												</td>
												<td class="actions" data-th="NAME OF PLAYER 2">
													<p>
													{{$row->UserRelative->email}}
													</p>							
												</td>
												
												<td data-th="SCORE"><p>{{$row->Score}}</p></td>
												<!--<td data-th="TIMER"><p>{{$row->Time_Taken_Seconds}}</p></td>-->
												<!--<td data-th="TIMER"><p>{{'xxxxx'.substr($row->User->mobile, 5, 5)}}</p></td>-->
											</tr>
										@endforeach
									@endif
								</tbody>
							</table>
						@endforeach
					@endforeach
				@else
				<div class="alert alert-info" >Nothing Found</div>
				@endif
		</div>
	</div>
</section>



@endsection
@push('javascript')
@endpush