@extends('front.template.template')
@section('title','Quiz')
@push('css')

@endpush
@section('content')
<section class="page_title">
				<h3 class="pagetitle">{{auth()->user()->getTest()->name}}</h3>
			</section>


			<section class="" style="background: url('{{asset('Front/img/result_bg.png')}}');">
			<div class="container">
			    <div class="row align-items-center time_details">
			        <div class="col-md-6">
			            <div class="timer">
						<span id="demo" data-timer="" style="text-align: left; color: #FF0000; font-size: 40px; padding: 11px 0 0 0;"></span>
					    </div>
			        </div>
			        
			        <div class="col-md-3">
						<span class="q_num">Question:(<span id="q_num">@if($userAnswernum){{$userAnswernum+1}} @else 1 @endif </span>/<span id="q_total">20</span>)</span>
					
			        </div>
			        <div class="col-md-3">
			           <button class="quiz_submit" id="next">next</button>
			        </div>
			    </div>
			    
			    @foreach($questions as $question)
				<div class="quiz_list @if(!$loop->first) d-none @endif @if($loop->last) is_last @endif" data-id="{{$question->id}}" >
					<p>{{$loop->iteration+$userAnswernum}}. {!! $question->name !!}</p>
					<div class="funkyradio">      
					   <div class="funkyradio-info">
					        <input type="radio" name="question_{{$question->id}}" id="radio_{{$question->id}}_1" value="{{$question->option_1}}">
					      <label for="radio_{{$question->id}}_1">(A) {{$question->option_1}}</label>
					  </div>
					   
					   <div class="funkyradio-info">
					     <input type="radio" name="question_{{$question->id}}" id="radio_{{$question->id}}_2" value="{{$question->option_2}}">
					      <label for="radio_{{$question->id}}_2">(B) {{$question->option_2}}</label>
					    </div>
					   
					   <div class="funkyradio-info">
					     <input type="radio" name="question_{{$question->id}}" id="radio_{{$question->id}}_3" value="{{$question->option_3}}">
					      <label for="radio_{{$question->id}}_3">(C) {{$question->option_3}}</label>
					 </div>
					   
					   <div class="funkyradio-info">
					        <input type="radio" name="question_{{$question->id}}" id="radio_{{$question->id}}_4"  value="{{$question->option_4}}">
					      <label for="radio_{{$question->id}}_4">(D) {{$question->option_4}}</label>
					     </div>
		    		</div>
		    		 
		    		
				</div>
				@endforeach
				
			</div>
		</section>
@endsection
@push('javascript')
<script>
window.onbeforeunload = function() { return "Your work will be lost."; };
// history.pushState(null, null, document.title);
// window.addEventListener('popstate', function () {
//     history.pushState(null, null, document.title);
// });
let token="{{ csrf_token() }}";
let ajTimerStart=Date.parse(new Date());
let quiz_end_time="{{auth()->user()->getTest()->test_end}}";
$(document).ready(function(){
    var time_in_minutes = "{{$test_end_time}}";
        var current_time = Date.parse(new Date());
        var deadline = new Date(current_time + time_in_minutes*60*1000);
        run_clock('demo',deadline,time_in_minutes);
	$("#next").click(function(e){
	    e.preventDefault();
	    console.log('next clicked');
		if(!radioCheck()){
			alert('Please Choose a answer before click next');
			return false;
		}
		 let ajTimerEnd=Date.parse(new Date());
		 let ajTimerSend=Math.abs(new Date(ajTimerStart) - new Date(ajTimerEnd)) / 1000;
		 ajTimerStart=ajTimerEnd;
	    let checkedRadio=$(".quiz_list:visible").find("input[type='radio']:checked");
         var name=checkedRadio.attr('name');
		var answer=checkedRadio.val();
		var timer=ajTimerSend;
	    $.post("{{route('front-answer-submit')}}", {name:name,answer:answer,timer:timer,_token:token}).done(function(inner){
            console.log(inner);
             if(inner['error']=='yes'){
                 window.onbeforeunload=null;
                 window.location.href="{{route('front-result')}}";
             }
            });
    	if(!$(".quiz_list:visible").hasClass("is_last")){
			console.log('check');
			$("#q_num").html(parseInt($("#q_num").html())+1);
			
			if(parseInt($("#q_num").html()) == parseInt($("#q_total").html())){
			
				$("#next").html("Submit");
			}
			$(".quiz_list:visible").addClass("d-none").next(".quiz_list").removeClass("d-none");
		}
		
});
$('input[type="radio"]').on('change',function(){
	      var that=this;
	     	$('input[type="radio"]').each(function(){
	      	    $(this).parent().removeClass("bg-warning");
	      	});
	       $(that).parent().addClass('bg-warning');
	});
  
});
function radioCheck(){
	let radioCheck=false;
	$(".quiz_list:visible").find("input[type='radio']").each(function(){ 
            if($(this).is(':checked')){
				console.log($(this));
				radioCheck=true;
            }
        });
	return radioCheck;
}
 
function time_remaining(endtime){
// var isQuizEnd=new Date().getTime() >= new Date(quiz_end_time).getTime() ? true : false;
  var t = Date.parse(endtime) - Date.parse(new Date());
  var seconds = Math.floor( (t/1000) % 60 );
  var minutes = Math.floor( (t/1000/60) % 60 );
  var hours = Math.floor( (t/(1000*60*60)) % 24 );
  var days = Math.floor( t/(1000*60*60*24) );

  return {'total':t, 'days':days, 'hours':hours, 'minutes':minutes, 'seconds':seconds};
}

function run_clock(id,endtime,tim){
  var clock = document.getElementById(id);

  function update_clock(){
    var t = time_remaining(endtime);
	clock.dataset.timer=tim*60*1000-t.total;
	$("#intimer").val(clock.dataset.timer);
	clock.innerHTML = t.minutes+':'+t.seconds;
// 	if(t.total<=0 ||t.isquizend ){
    if(t.total<=0 ){
        clearInterval(timeinterval);
         let ajTimerEnd=Date.parse(new Date());
        let t= Math.abs(new Date(ajTimerStart) - new Date(ajTimerEnd)) / 1000;
            $.post("{{route('front-time-end')}}", {_token:token,timer:t}).done(function(inner){
                window.onbeforeunload=null;
              window.location.href="{{route('front-result')}}";
            });
        
        }
  }
  update_clock(); // run function once at first to avoid delay
  var timeinterval = setInterval(update_clock,1000);
}

</script>
@endpush