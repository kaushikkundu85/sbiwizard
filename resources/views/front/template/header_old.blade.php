@php
    use Illuminate\Support\Carbon;
    use App\Setting;
    
    $setting=Setting::find(1);
    $current_time=Carbon::now();
    
@endphp

@unless($disableHeader ?? false)
<header class="header inner_header">
			<div class="container">
				<nav class="navbar navbar-expand-lg navbar-light bg-light">
				  <a class="navbar-brand" href="{{route('front-home')}}"><img src="{{asset('Front/img/SBI Wizards 2024.png')}}" width="100%" class="header_logo"/></a>
				  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				    <span class="navbar-toggler-icon"></span>
				  </button>

				  <div class="collapse navbar-collapse" id="navbarSupportedContent">
				    <ul class="main_menu">
				       @guest
				      <li class="nav-item">
				        <a class="nav-link" href="{{route('front-login')}}">Quiz Login </a>
				      </li>
					  <li class="nav-item">
				        <a class="nav-link" href="{{route('front-signup')}}">Registration </a>
				      </li>
				      @endguest
					  <li class="nav-item {{Route::currentRouteName()== 'front-about-us' ? '' : ''}}">
				        <a class="nav-link" href="{{route('front-about-us')}}">About Us</a>
				      </li>
					  
				      <li class="nav-item">
				        <a class="nav-link" href="{{route('front-quiz-format')}}">Quiz Format</a>
				      </li>

					<li class="nav-item">
				        <a class="nav-link" href="{{route('front-leaderboard')}}">Leader Board</a>
				      </li>
				      <li class="nav-item ">
				        <a class="nav-link" href="{{route('front-contactus')}}">Contact</a>
				      </li>
                        @auth
                       <li class="nav-item">
				        <a class="nav-link" href="{{route('front-logout')}}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout </a>
				      </li>
				      <form id="logout-form" action="{{ route('front-logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        @endauth
				    </ul>
				  </div>
				</nav>
			</div>
		</header>
		
		@endif