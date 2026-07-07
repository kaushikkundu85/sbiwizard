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
										<th>Rank</th>
										<th>Name Team Member-1</th>
										<th>Name Team Member-2</th>
										<th>Marks Scored</th>
										<!--<th>Time Taken(Sec)</th>-->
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
													{{$row->Name_Team_Member_1}}
													</p>	
												</td>
												<td class="actions" data-th="NAME OF PLAYER 2">
													<p>
													{{$row->Name_Team_Member_2}} 
													</p>							
												</td>
												
												<td data-th="SCORE"><p>{{$row->Marks_Scored}}</p></td>
												<!--<td data-th="TIMER"><p>{{$row->Time_Taken}}</p></td>-->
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