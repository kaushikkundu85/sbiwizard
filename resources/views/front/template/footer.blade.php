@php
    use App\Setting;
    use Illuminate\Support\Carbon;
@endphp
@unless($disableFooter ?? false)

<footer class="footer_wrapper">
    <div class="container">
        <img src="{{asset('Front/images2/logo.png')}}" class="footer_logo" width="100%">
        <ul class="footer_menu">
            <li><a href="{{route('front-login')}}">Quiz Login</a></li>
            <li><a href="{{route('front-signup')}}">Registration</a></li>
            <li><a href="{{route('front-about-us')}}">About SBI Wizards</a></li>
            <li><a href="{{route('front-quiz-format')}}">Quiz Format</a></li>
            <li><a href="{{route('front-leaderboard')}}">Leader-Board</a></li>
            <li><a href="{{route('front-contactus')}}">Contact</a></li>
        </ul>
    </div>
</footer>
@endif

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script src="{{asset('Front/js/mfn.menu.js')}}"></script>
<!--<script src="{{asset('Front/js/jquery.plugins.js')}}"></script>-->
<script src="{{asset('Front/js/jquery.jplayer.min.js')}}"></script>
<script src="{{asset('Front/js/animations/animations.js')}}"></script>
<script src="{{asset('Front/js/translate3d.js')}}"></script>
<script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<!--<script src="{{asset('Front/js/scripts.js')}}"></script>-->

<script src="{{asset('Front/js/main.js')}}"></script>
<script src="{{asset('vcounter.php?p=js')}}"></script>     
<script src="{{asset('Front/js/script.js')}}"></script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-CNSDQTGFNG"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-CNSDQTGFNG');
</script>

<script>
    jQuery(document).ready(function(){
    jQuery("#start_quiz").click(function(){
        if(!jQuery("#accept").is(':checked')){
            alert('please accept terms and condition');
            return false;
        }else{
            window.location.href="{{route('front-quiz')}}";
        }
    });

    $('.offer_ul').each( function(){

			var slider = $(this);

			slider.slick({
				cssEase			: 'ease-out',
				dots			: false,
				infinite		: true,
				touchThreshold	: 10,
				speed			: 300,

				prevArrow		: '<a class="button button_large button_js slider_prev" href="#"><span class="button_icon"><i class="icon-up-open-big"></i></span></a>',
				nextArrow		: '<a class="button button_large button_js slider_next" href="#"><span class="button_icon"><i class="icon-down-open-big"></i></span></a>',

				adaptiveHeight	: true,
				//customPaging 	: pager,

				autoplay		: true,
				autoplaySpeed	: 5000,

				slidesToShow	: 1,
				slidesToScroll	: 1
			});

			// Pagination | Show (css)
			slider.siblings('.slider_pagination').addClass('show');

			// Pager | Set slide number after change
			slider.on( 'afterChange', function( event, slick, currentSlide, nextSlide ){
				slider.siblings('.slider_pagination').find('.current').text( currentSlide + 1 );
			});

		});


        /* ---------------------------------------------------------------------------
        * Responsive menu
        * --------------------------------------------------------------------------- */
        jQuery('.responsive-menu-toggle').click(function(e) {
            e.preventDefault();
            var el = jQuery(this)
            var menu = jQuery('#Top_bar #menu');
            var menuWrap = menu.closest('.menu_wrapper');
            el.toggleClass('active');
            if (el.hasClass('is-sticky') && el.hasClass('active')) {
                var top = 0;
                if (menuWrap.length) top = menuWrap.offset().top;
                jQuery('body,html').animate({
                    scrollTop: top
                }, 200);
            }
            menu.stop(true, true).slideToggle(200);
        });

        var mobile_init_W 	=  1240;

        function sideSlide(){
	
			var slide 				= $( '#Side_slide' );
			var overlay 			= $( '#body_overlay' );
			var ss_mobile_init_W 	= mobile_init_W;
			var pos 				= 'right';
		
			
			// constructor ----------
			
			var constructor = function(){
				if( ! slide.hasClass( 'enabled' ) ){
					$( 'nav#menu' ).detach().appendTo( '#Side_slide .menu_wrapper' );
					slide.addClass( 'enabled' );
				}
			};
			
			
			// destructor ----------
			
			var destructor = function(){
				if( slide.hasClass( 'enabled' ) ){
					close();
					$( 'nav#menu' ).detach().prependTo( '#Top_bar .menu_wrapper' );
					slide.removeClass( 'enabled' );
				}
			};
			
			
			// reload ----------
			
			var reload = function(){

				if( ( $(document).width() < ss_mobile_init_W ) ){
					constructor();
				} else {
					destructor();
				}
			};
			
			
			// init ----------
			
			var init = function(){
				if( slide.hasClass( 'left' ) ){
					pos = 'left';
				}

				if( $( 'body' ).hasClass( 'header-simple' ) ){
					ss_mobile_init_W = 9999;
				}

				reload();
			};
			
			
			// reset to default ----------
			
			var reset = function( time ){
				
				$( '.lang-active.active', slide ).removeClass('active').children('i').attr('class','icon-down-open-mini');
				$( '.lang-wrapper', slide ).fadeOut(0);
				
				$( '.icon.search.active', slide ).removeClass('active');
				$( '.search-wrapper', slide ).fadeOut(0);
				
				$( '.menu_wrapper, .social', slide ).fadeIn( time );
				
			};
			
			
			// menu button ----------
			
			var button = function(){
				
				// show
				if( pos == 'left' ){
					slide.animate({ 'left':0 },300);
					$('body').animate({ 'right':-125 },300);
				} else {
					slide.animate({ 'right':0 },300);
					$('body').animate({ 'left':-125 },300);
				}
				
				overlay.fadeIn(300);
				
				// reset
				reset(0);
				
			};

			
			// close ----------
			
			var close = function(){
				
				if( pos == 'left' ){
					slide.animate({ 'left':-250 },300);
					$('body').animate({ 'right':0 },300);
				} else {
					slide.animate({ 'right':-250 },300);
					$('body').animate({ 'left':0 },300);
				}
				
				overlay.fadeOut(300);
			};

			
			// search ----------
			
			$( '.icon.search', slide ).on( 'click', function(e){
				
				e.preventDefault();
				
				var el = $(this);
				
				if( el.hasClass('active') ){
					
					$( '.search-wrapper', slide ).fadeOut(0);
					$( '.menu_wrapper, .social', slide ).fadeIn(300);
					
				} else {
					
					$( '.search-wrapper', slide ).fadeIn(300);
					$( '.menu_wrapper, .social', slide ).fadeOut(0);
					
					$( '.lang-active.active', slide ).removeClass('active').children('i').attr('class','icon-down-open-mini');
					$( '.lang-wrapper', slide ).fadeOut(0);
					
				}
				
				el.toggleClass('active');
			});
			
			
			// search form submit ----------
			
			$( 'a.submit', slide ).on( 'click', function(e){
				e.preventDefault();
				$('#side-form').submit();
			});
			
			
			// lang menu ----------
			
			$( '.lang-active', slide ).on( 'click', function(e){
				e.preventDefault();
				
				var el = $(this);
				
				if( el.hasClass('active') ){
					
					$( '.lang-wrapper', slide ).fadeOut(0);
					$( '.menu_wrapper, .social', slide ).fadeIn(300);
					el.children('i').attr('class','icon-down-open-mini');
					
				} else {
					
					$( '.lang-wrapper', slide ).fadeIn(300);
					$( '.menu_wrapper, .social', slide ).fadeOut(0);
					el.children('i').attr('class','icon-up-open-mini');
					
					$( '.icon.search.active', slide ).removeClass('active');
					$( '.search-wrapper', slide ).fadeOut(0);
					
				}
				
				el.toggleClass('active');
			});
			
			
			// init, click, debouncedresize ----------
			
			// init
			
			init();
			
			// click | menu button
			
			$( '.responsive-menu-toggle' ).off( 'click' );
			
			$( '.responsive-menu-toggle' ).on( 'click', function(e){
				e.preventDefault();
				button();			
			});
			
			// click | close
			
			overlay.on( 'click', function(e){
				close();
			});
			
			$( '.close', slide ).on( 'click', function(e){
				e.preventDefault();
				close();
			});
			
			// click | below search or languages menu
			
			$( slide ).on( 'click', function(e){
				if( $( e.target ).is( slide ) ){
					reset(300);
				}
			});
			
			// debouncedresize
			
			$( window ).on( 'debouncedresize', reload );
			
			
		}
	
		if( $( 'body' ).hasClass( 'mobile-side-slide' ) ){
			sideSlide();
		}

        
});
</script>

@if(!auth()->guest() && auth()->user()->id != 1 && auth()->user()->playTest()->if_quiz_started_to_play == 1 && auth()->user()->playTest()->play_started_time != NULL && !auth()->user()->playTest()->is_played)

@php
        $setting=Setting::find(1);
        $current_time=Carbon::now();
        $timer = $setting->getTest()->timer; 
        $carbonmin= $current_time->diffInMinutes($setting->getTest()->test_end);
        $tmin=auth()->user()->playTest()->timer/60;
        $stimer=$carbonmin>$timer ? $timer-$tmin : $carbonmin-$tmin;
        $test_end_time=$stimer;
@endphp

<script>

let token="{{ csrf_token() }}";
let ajTimerStart=Date.parse(new Date());
let quiz_end_time="{{auth()->user()->getTest()->test_end}}";
let quiz_timer="{{auth()->user()->getTest()->timer}}";
let last_quiz_user_id ="{{auth()->user()->id}}";
let last_quiz_test_id ="{{auth()->user()->getTest()->id}}";


function radioCheck(){
	let radioCheck=false;
	jQuery(".quiz_list:visible").find("input[type='radio']").each(function(){ 
        if(jQuery(this).is(':checked')){
			//console.log(jQuery(this));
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
  update_clock(); // run function once at first to avoid delay
  var timeinterval = setInterval(update_clock,1000);
  
  function update_clock(){
    
    var t = time_remaining(endtime);
	sessionStorage.setItem('last_quiz_time', t.total);
	sessionStorage.setItem('last_quiz_user', last_quiz_user_id);
	//console.log('timer running',t.total);
	
	if(jQuery('#quiz_timer').length > 0)
	{
	    clock.dataset.timer=tim*60*1000-t.total;
	    jQuery("#intimer").val(clock.dataset.timer);
	    if(t.minutes >= 0 && t.seconds >= 0)
	    {
	        clock.innerHTML = t.minutes+':'+t.seconds;    
	    }
	    
	}
	
	
    // 	if(t.total<=0 ||t.isquizend ){
    if(t.total<=0 ){
        clearInterval(timeinterval);
         let ajTimerEnd=Date.parse(new Date());
        let t= Math.abs(new Date(ajTimerStart) - new Date(ajTimerEnd)) / 1000;
            jQuery.post("{{route('front-time-end')}}", {_token:token,timer:t}).done(function(inner){
				sessionStorage.removeItem('last_quiz_time');
				sessionStorage.removeItem('last_quiz_user');
                window.onbeforeunload=null;
                window.location.href="{{route('front-result')}}";
            });
        
        }
  }
}

</script>

<script>  
//console.log('runninggggg');
var time_in_minutes = "{{$test_end_time}}";    
if(sessionStorage.getItem('last_quiz_time') && sessionStorage.getItem('last_quiz_user') == last_quiz_user_id)
{
    var time_in_minutes = sessionStorage.getItem('last_quiz_time')/(60*1000);
    var time_in_sec = ((quiz_timer*60) - (time_in_minutes*60));
    
    jQuery.ajax({
        url:"{{route('front-time-submit')}}",
        data:{_token:token,timer:time_in_sec},
        method:'POST',
        success:function(inner){
            sessionStorage.removeItem('last_quiz_time'); 
            sessionStorage.removeItem('last_quiz_user');
        }
    })
}
else
{
    //var time_in_minutes = time_in_minutes/(60*1000);
    var time_in_sec = ((quiz_timer*60) - (time_in_minutes*60));
}



sessionStorage.removeItem('last_quiz_time');  
sessionStorage.removeItem('last_quiz_user');

var current_time = Date.parse(new Date());
var deadline = new Date(current_time + time_in_minutes*60*1000);
run_clock('quiz_timer',deadline,time_in_minutes);

jQuery(".quiz-question #next").click(function(e){
    e.preventDefault();
    //console.log('next clicked');
    if(!radioCheck()){
    	alert('Please Choose a answer before click next');
    	return false;
    }
    let ajTimerEnd=Date.parse(new Date());
    let ajTimerSend=Math.abs(new Date(ajTimerStart) - new Date(ajTimerEnd)) / 1000;
    ajTimerStart=ajTimerEnd;
    let checkedRadio=jQuery(".quiz_list:visible").find("input[type='radio']:checked");
    var name=checkedRadio.attr('name');
    var answer=checkedRadio.val();
    var timer=ajTimerSend;
        /*jQuery.post("{{route('front-answer-submit')}}", {name:name,answer:answer,timer:timer,_token:token}).done(function(inner){
            console.log(inner);
            if(inner['error']=='yes'){
    			sessionStorage.removeItem('last_quiz_time');
                jQuery(window).unbind('beforeunload');
                window.location.href="{{route('front-result')}}";
            }
        });*/
    
    if(jQuery("#next").text() == 'Submit')
    {
        jQuery('.quiz-question').addClass('d-none');
        jQuery('.quiz-submitted').removeClass('d-none');
    }
        
        
        jQuery.ajax({
            url:"{{route('front-answer-submit')}}",
            data:{name:name,answer:answer,timer:timer,_token:token},
            method:'POST',
            success:function(inner){
                //console.log(inner);
                if(inner['error']=='yes'){
        			sessionStorage.removeItem('last_quiz_time');
        			sessionStorage.removeItem('last_quiz_user');
                    jQuery(window).unbind('beforeunload');
                    window.location.href="{{route('front-result')}}";
                }
            }
        })
    	if(!jQuery(".quiz_list:visible").hasClass("is_last")){
    		//console.log('check');
    		jQuery("#q_num").html(parseInt(jQuery("#q_num").html())+1);
    		if(parseInt(jQuery("#q_num").html()) == parseInt(jQuery("#q_total").html())){
    	
    			jQuery("#next").html("Submit");
    		}
    		jQuery(".quiz_list:visible").addClass("d-none").next(".quiz_list").removeClass("d-none");
    	}

});
jQuery('.question-list input[type="radio"]').on('change',function(){
    var that=this;
 	jQuery('input[type="radio"]').each(function(){
  	    jQuery(this).parent().removeClass("bg-warning");
  	});
    jQuery(that).parent().addClass('bg-warning');
});	
		
</script>
@endif
@stack('scripts')