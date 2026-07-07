@extends('front.template.template')
@section('title','Result')
@section('content')

			<section class="mainresult" style="background: url('{{asset('Front/img/result_bg.png')}}');">
			<div class="container">
				<div class="reuslt-wrapper">
					<div class="row">
						<div class="col-md-8">
							<div class="quiz_header">
								<span>Quiz Name</span>
								<h2>{{auth()->user()->getTest()->name}}</h2>
							</div>
							<div class="quiz_body">
								<span class="avater_quiz">
									<img src="{{asset('Front/img/avatar.png')}}" width="100">
								</span>
								<div class="quiz_content">
									<h3>{{auth()->user()->fullname()}}</h3>
									<p><i>{{auth()->user()->email}}</i></p>
									<p><i>Circle:- {{auth()->user()->Zone->name}}</i></p>
									<p><i>City:- @if(auth()->user()->other_city) {{auth()->user()->other_city}} @else {{auth()->user()->city}} @endif</i></p>
									<h3>&</h3>
									<h3>{{auth()->user()->userRelative->fullname()}}</h3>
									<p><i>{{auth()->user()->userRelative->email}}</i></p>
									<p><i>City:- @if(auth()->user()->userRelative->other_city) {{auth()->user()->userRelative->other_city}} @else {{auth()->user()->userRelative->city}} @endif</i></p>
								</div>
							</div>
							
							<div class="quiz_footer">
								<ul>
								<!--<h3 data-timer="{{auth()->user()->playTest()->timer}}" id="timer">{{auth()->user()->playTest()->timer}}</h3>-->
									<h3>{{auth()->user()->playTest()->marks}} <span>Scored</span></h3>
									
									<!--<li><span  data-timer="{{auth()->user()->playTest()->timer}}" id="timer">{{auth()->user()->playTest()->timer}} s</span><span>Time Spent</span></li>-->
								</ul>
							</div>
							
						</div>
						
						<div class="col-md-4">
							<img class="award_img" src="{{asset('Front/img/result.png')}}">	
						</div>
					</div>
				</div>
			</div>
		</section>
@endsection
@push('scripts')
<script>
history.pushState(null, null, location.href);
    window.onpopstate = function () {
        history.go(1);
    };

function time_conversion(t){
   let minutes=Math.floor(t/60);
   let seconds=Math.floor(t%60);
  return {'minutes':minutes, 'seconds':seconds};
}
$(document).ready(function(){
  let time_in_seconds=$("#timer").data('timer');
  let gettime=time_conversion(time_in_seconds);
  $("#timer").html(gettime.minutes+"m:"+gettime.seconds+"s:");
  
});
</script>
@endpush