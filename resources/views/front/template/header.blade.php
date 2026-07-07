@php
    use Illuminate\Support\Carbon;
    use App\Setting;
    
    $setting=Setting::find(1);
    $current_time=Carbon::now();
    
@endphp

@unless($disableHeader ?? false)
<div id="Header_wrapper">
    <header id="Header">
        <div id="Top_bar">
            <div class="container">
                <div class="column one">
                    <div class="top_bar_left clearfix">
                        <div class="logo">
                            <a id="logo" href="{{route('front-home')}}" data-height="60" data-padding="15">
                                <img class="logo-main scale-with-grid" src="{{asset('Front/images2/logo.png')}}">
                            </a>
                        </div>
                        <div class="menu_wrapper">
                            <nav id="menu">
                                <ul id="menu-main-menu" class="menu menu-main">
                                    @guest
                                    <li class="{{(request()->segment(1) == '/')?'current-menu-item page_item current_page_item':''}}"> 
                                        <a href="{{route('front-login')}}">
                                            <span>Quiz Login</span>
                                        </a> 
                                    </li>
                                    <li class="{{(request()->segment(1) == 'signup')?'current-menu-item page_item current_page_item':''}}"> 
                                        <a href="{{route('front-signup')}}"><span>Quiz Registration</span></a> 
                                    </li>
                                    @endguest
                                    <li class="{{(request()->segment(1) == 'about-us')?'current-menu-item page_item current_page_item':''}}"> 
                                        <a href="{{route('front-about-us')}}"><span>About SBI Wizards</span></a> 
                                    </li>
                                    <li class="{{(request()->segment(1) == 'quiz-format')?'current-menu-item page_item current_page_item':''}}">
                                        <a href="{{route('front-quiz-format')}}"><span>Quiz Format</span></a> 
                                
                                    </li>
                                    <li class="{{(request()->segment(1) == 'leaderboard')?'current-menu-item page_item current_page_item':''}}"> <a href="{{route('front-leaderboard')}}"><span>Leaderboard</span></a> </li>
                                    <li class="{{(request()->segment(1) == 'contact-us')?'current-menu-item page_item current_page_item':''}}"> <a href="{{route('front-contactus')}}"><span>Contact</span></a> </li>
                                    @auth
                                    <li>
                                        <a href="{{route('front-logout')}}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><span>Logout</span></a>
                                    </li>
                                    <form id="logout-form" action="{{ route('front-logout') }}" method="POST" style="display: none;">@csrf</form>
                                    @endauth
                                </ul>
                            </nav>
                            <a class="responsive-menu-toggle" href="#" aria-label="Mobile menu">
                                <i class="fa fa-bars" aria-hidden="true"></i>
                            </a> 
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </header>
</div>
@endif