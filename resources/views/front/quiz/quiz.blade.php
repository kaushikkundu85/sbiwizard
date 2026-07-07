<?php
if(isset($questions) && gettype($questions) == 'array' && count($questions) == 25 && !isset($questions[0]->id))
{
    header('location:quiz');
    exit;
}
?>
@extends('front.template.template')
@section('title','Quiz')
@push('css')

@endpush

@section('content')
        <section class="page_title">
			<h3 class="pagetitle">{{auth()->user()->getTest()->name}}</h3>
		</section>

@if(isset($questions))
        <section class="quiz-question">
			<div class="container">
			    <div class="row align-items-center time_details">
			        <div class="col-md-6">
			            <div class="timer">
			                <i class="fas fa-clock fa-lg"></i>
						    <span id="quiz_timer" data-timer="" style="text-align: left; color: #FF0000; font-size: 40px; padding: 11px 0 0 0;"></span>
					    </div>
			        </div>
			        
			        <div class="col-md-6 question-count">
						<span class="q_num">Question:(<span id="q_num">@if($userAnswernum){{$userAnswernum+1}} @else 1 @endif </span>/<span id="q_total">{{$totalQ}}</span>)</span>
					</div>
			    </div>
			    
			    @foreach($questions as $question)
				<div class="question-list quiz_list @if(!$loop->first) d-none @endif @if($loop->last) is_last @endif" data-id="{{$question->id}}" >
					<p>{{$loop->iteration+$userAnswernum}}. {!! $question->name !!}</p>
					<div class="funkyradio">      
					   <div class="funkyradio-info">
					        <input type="radio" name="question_{{$question->id}}" id="radio_{{$question->id}}_1" value="1">
					      <label for="radio_{{$question->id}}_1">(A) {{$question->option_1}}</label>
					  </div>
					   
					   <div class="funkyradio-info">
					     <input type="radio" name="question_{{$question->id}}" id="radio_{{$question->id}}_2" value="2">
					      <label for="radio_{{$question->id}}_2">(B) {{$question->option_2}}</label>
					    </div>
					   
					   <div class="funkyradio-info">
					     <input type="radio" name="question_{{$question->id}}" id="radio_{{$question->id}}_3" value="3">
					      <label for="radio_{{$question->id}}_3">(C) {{$question->option_3}}</label>
					 </div>
					   
					   <div class="funkyradio-info">
					        <input type="radio" name="question_{{$question->id}}" id="radio_{{$question->id}}_4"  value="4">
					      <label for="radio_{{$question->id}}_4">(D) {{$question->option_4}}</label>
					     </div>
		    		</div>
				</div>
				@endforeach
				
				<div class="next_btn">
		    		 <button class="quiz_submit btn btn-primary" id="next">next</button>
		    		</div>
				
			</div>
		</section>
		
		<div class="quiz-submitted text-center d-none">
		    <h2 class="red" style="color: #ff0000;">Submitting...</h2>
		</div>    
@endif		
@endsection

@push('scripts')
<script>
$(document).ready(function() {

@if(!isset($questions))

location.reload();

@endif
    
  if($('#quiz_timer').html() == '')
    {
        location.reload();
    }
    
});
    
  document.addEventListener("contextmenu", (event) => {
     event.preventDefault();
  });
  
  $(document).ready(function() {
     $('body').bind('cut copy paste', function(event) {
        event.preventDefault();
     });
 });
</script>

<script>
// Compile and run this code and see if it is easy to use F12 for developer tools or use the context menu to inspect an element
var addHandler = function (element, type, handler) {
	if (element.addEventListener) {
		element.addEventListener(type, handler, false);
	} else if (element.attachEvent) {
		element.attachEvent("on" + type, handler);
	} else {
		element["on" + type] = handler;
	}
};

var preventDefault = function (event) {
	if (event.preventDefault) {
		event.preventDefault();
	} else {
		event.returnValue = false;
	}
};

addHandler(window, "contextmenu", function (event) {
	preventDefault(event);
});
</script>

<script>
function disableF5(e) 
{  
    //console.log(e);
    if ((e.which == 116 || e.keyCode == 116) || (e.which == 82 || e.keyCode == 82) || (e.which == 154 || e.keyCode == 154)) 
    {
        e.preventDefault();
        e.stopPropagation(); 
        return false;
    };
    if (e.keyCode == 123) { // Prevent F12
		e.preventDefault();
		return false;
	}
	else if (e.ctrlKey && e.shiftKey && e.keyCode == 73) { // Prevent Ctrl+Shift+I        
		e.preventDefault();
		return false;
	}
	if (e.ctrlKey){
       e.preventDefault();
    }
}
$(document).ready(function(){
    //console.log("page is fully loaded");
    $(document).on("keydown", disableF5);
    window.stop();
});


$(window).bind('beforeunload', function(e) { 
    return "Unloading this page may lose data. What do you want to do...";
    window.stop();
    e.preventDefault();
});

/*window.onbeforeunload = function(e) { 
    window.stop();
    e.preventDefault();
    return "sorry, Your some work will be lost - really sorry."; 
    
};*/

//document.addEventListener('touchstart', touchstartHandler, {passive: false});
//document.addEventListener('touchmove', touchmoveHandler, {passive: false});
</script>

<script>
function preventBack(event) { 
    window.history.forward();
}
setTimeout("preventBack(event)", 0);
window.onunload = function () { null };

window.addEventListener('popstate', () => {
  console.log('User clicked back button');
});
    
$(function(){
    $('.main_menu li a,.footer_wrapper li a,a.navbar-brand').click(function(e){
        e.preventDefault();
    })
})    
</script>
<script>
document.onkeydown = function(e) 
{
    var message = "Content is protected\nYou cannot view the page source.";
    if (e.ctrlKey && (e.keyCode === 67 || e.keyCode === 86 || e.keyCode === 85 || e.keyCode === 117)) {
    //alert(message);
        return false;
    } else {
        return true;
    }
};
$(document).keypress("u",function(e) 
{
    if(e.ctrlKey)
    {
        return false;
    }
    else
    {
        return true;
    }
});

//=============================================================
//disable F12 Key and Ctrl + shift + I combination

$(document).keydown(function (event) {
var message = "Content is protected\nYou cannot view the Dev Tools.";
if (event.keyCode == 123) { // Prevent F12
//alert(message);
return false;
} else if (event.ctrlKey && event.shiftKey && event.keyCode == 73) { // Prevent Ctrl+Shift+I
//alert(message);
return false;
}
});
</script>
<!--<script>
window.onbeforeunload = function() { return "Your work will be lost."; };
let token="{{ csrf_token() }}";
let ajTimerStart=Date.parse(new Date());
let quiz_end_time="{{auth()->user()->getTest()->test_end}}";
let quiz_timer="{{auth()->user()->getTest()->timer}}";
let last_quiz_user_id ="{{auth()->user()->id}}";
let last_quiz_test_id ="{{auth()->user()->getTest()->id}}";
$(document).ready(function(){
	var time_in_minutes = "{{$test_end_time}}";  
	var lastPlayTestTimeSec = "{{$lastPlayTestTimeSec}}";  
	if(sessionStorage.getItem('last_quiz_time')){
	    if(lastPlayTestTimeSec > 0){
		    var time_in_minutes = sessionStorage.getItem('last_quiz_time')/(60*1000);
	    }
		var time_in_sec = ((quiz_timer*60) - (time_in_minutes*60));
		$.post("{{route('front-time-submit')}}", {_token:token,timer:time_in_sec}).done(function(inner){
			sessionStorage.removeItem('last_quiz_time');   
		});
		
		setInterval(function() {
		    var time_in_minutes = sessionStorage.getItem('last_quiz_time')/(60*1000);
		    var time_in_sec = ((quiz_timer*60) - (time_in_minutes*60));
		   	$.post("{{route('front-time-submit')}}", {_token:token,timer:time_in_sec}).done(function(inner){
    			sessionStorage.removeItem('last_quiz_time');   
    		}); 
		}, 2000);
		
	}
	sessionStorage.removeItem('last_quiz_time');  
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
					sessionStorage.removeItem('last_quiz_time');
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
	sessionStorage.setItem('last_quiz_time', t.total);
	clock.dataset.timer=tim*60*1000-t.total;
	$("#intimer").val(clock.dataset.timer);
	clock.innerHTML = t.minutes+':'+t.seconds;
    // 	if(t.total<=0 ||t.isquizend ){
    if(t.total<=0 ){
        clearInterval(timeinterval);
         let ajTimerEnd=Date.parse(new Date());
        let t= Math.abs(new Date(ajTimerStart) - new Date(ajTimerEnd)) / 1000;
            $.post("{{route('front-time-end')}}", {_token:token,timer:t}).done(function(inner){
				sessionStorage.removeItem('last_quiz_time');
                window.onbeforeunload=null;
                window.location.href="{{route('front-result')}}";
            });
        
        }
  }
  update_clock(); // run function once at first to avoid delay
  var timeinterval = setInterval(update_clock,1000);
}

</script>-->
@endpush