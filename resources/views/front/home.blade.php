@extends('front.template.template')
@section('title','Home')
@push('meta')
<meta name="title" content="Welcome to SBI Wizards Family Quiz-2025. A Pan-India Quiz Event for Families and Staff Members of SBI">
@endpush
@push('css')
@endpush
@section('content')

<div class="section mcb-section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <div class="left-box">
                    <h1>Register for SBI <br>Wizards:</h1>
                    <p>A Pan-India Quiz event for families and staff members of SBI</p>
                    <div class="button-group">
                        <a href="{{route('front-signup')}}" class="btn register-btn">REGISTER</a>
                        <a href="{{route('front-login')}}" class="btn login-btn">LOGIN</a>
                    </div>
                    </div>
            </div>
            <div class="col-md-6">
                <div class="right-box">

                        <img src="{{asset('Front/content/agency7/images/agency7-slider-pic3.webp')}}" alt="Browser Icon" class="browser" />

                    <img src="{{asset('Front/content/agency7/images/agency7-slider-pic2.webp')}}" alt="Light Bulb" class="bulb" />
                    
                    <img src="{{asset('Front/content/agency7/images/agency7-slider-pic1.webp')}}" alt="Thinking Person" class="person" />

                    </div>
            </div>
            <div class="col-12">
                <div class="row"> 
                    <div class="col-md-12" style="padding:20px 20px 0px ;border-radius: 10px; border:#b2ccff 1px solid;">
                        <div class="row">
                            <div class="col-md-7">
                                <div class="column_attr clearfix mobile_align_center">
                                    <h6 style="padding:0;margin: 0;"><span><mark>Preliminary round leaderboard of top 6 qualifying teams from each circle is published</mark></span></h6> 
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="column_attr clearfix align_right mobile_align_center">
                                    <div class="button_align align_left"> 
                                    <a class="button button_size_2 button_theme" href="{{url('leaderboard')}}"><span class="button_label">Click here to check the leaderboard</span></a> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section mcb-section agency7-bordertop">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="column_attr clearfix mobile_align_center">
                    <h6 class="agency7-heading">QUICK SUMMARY</h6>
                    <hr class="no_line" style="margin: 0 auto 15px auto" />
                    <h3>Date and Time of SBI Wizards Quiz 2025</h3> </div>
            </div>
            <div class="col-12">
                <hr class="no_line" style="margin: 0 auto 20px auto" /> 
            </div>

            <div class="col-md-3">
                <div class="row">
                    <div class="col-12">
                        <div class="image_frame image_item no_link scale-with-grid no_border">
                            <div class="image_wrapper"><img class="scale-with-grid" src="{{asset('Front/content/agency7/images/agency7-icon1.webp')}}" alt="agency7-icon1" width="135" height="135" /> </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="column_attr clearfix">
                            <ul class="list_custom mt-4">
                                <li> 
                                    <i class="fa fa-caret-right" aria-hidden="true"></i> <b><u>SBI Wizards Preliminary Round</u></b>
                                </li>
                                <li> <i class="fa fa-caret-right" aria-hidden="true"></i> SBI Wizards Preliminary Round Quiz Registration and Quiz Play Starts from 14th June-2025- 10:00 AM </li>
                                <li> <i class="fa fa-caret-right" aria-hidden="true"></i> SBI Wizards Preliminary Round Quiz Registration and Quiz Play Ends on 20th June-2025- 10:00 PM </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="row">
                    <div class="col-12">
                        <div class="image_frame image_item no_link scale-with-grid no_border">
                            <div class="image_wrapper"><img class="scale-with-grid" src="{{asset('Front/content/agency7/images/agency7-icon2.webp')}}" alt="agency7-icon2" width="135" height="135" /> </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="column_attr clearfix">
                            <ul class="list_custom mt-4">
                                <li> <i class="fa fa-caret-right" aria-hidden="true"></i> <b><u>SBI Wizards Quarter Final Round</u></b> </li>
                                <li> <i class="fa fa-caret-right" aria-hidden="true"></i> Quarter finals will be circle level rounds that will be hosted in a physical format with top 6 teams from each of the 16 circle </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="row">
                    <div class="col-12">
                        <div class="image_frame image_item no_link scale-with-grid no_border">
                            <div class="image_wrapper"><img class="scale-with-grid" src="{{asset('Front/content/agency7/images/agency7-icon3.webp')}}" alt="agency7-icon3" width="135" height="135" /> </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="column_attr clearfix">
                            <ul class="list_custom mt-4">
                                <li> <i class="fa fa-caret-right" aria-hidden="true"></i> <b><u>SBI Wizards Semi Final Round </u></b></li>
                                <li> <i class="fa fa-caret-right" aria-hidden="true"></i> SBI Wizards Semi Final On Ground Round First Event for Top 8 Teams in Delhi(NCR) region</li>
                                <li> <i class="fa fa-caret-right" aria-hidden="true"></i> SBI Wizards Semi Final On Ground Round Second Event for Top 8 Teams in Delhi(NCR) region</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="row">
                    <div class="col-12">
                        <div class="image_frame image_item no_link scale-with-grid no_border">
                            <div class="image_wrapper"><img class="scale-with-grid" src="{{asset('Front/images2/answer_1055441.png')}}" alt="agency7-icon3" width="135" height="135" /> </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="column_attr clearfix">
                            <ul class="list_custom mt-4">
                                <li> <i class="fa fa-caret-right" aria-hidden="true"></i> <b><u>SBI Wizards Final Round. </u></b></li>
                                <li> <i class="fa fa-caret-right" aria-hidden="true"></i> SBI Wizards Final On Ground Round for Top 6 Teams in Mumbai </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-12">
                <div class="row">
                    <div class="col-12">
                        <hr class="no_line" style="margin: 0 auto 80px auto" /> </div>
                </div>
            </div>
            <div class="col-12" style="padding:20px 20px 0px ;border-radius: 10px; border:#b2ccff 1px solid;">
                <div class="row">
                    <div class="col-md-9">
                        <div class="column_attr clearfix mobile_align_center">
                            <h6 style="padding:0;margin: 0;"><span><mark>Preliminary Round Quiz has been extended till 10 PM of 20th June-2025</mark></span></h6> 
                        </div>
                    </div>
                    <div class="col-md-3 column-margin-0px">
                        <div class="column_attr clearfix align_right mobile_align_center">
                            <div class="button_align align_left"> 
                            <a class="button button_size_2 button_theme" href="{{route('front-login')}}"><span class="button_label">Start Now</span></a> </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class=" mcb-section no-margin-h no-margin-v full-width">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="image_frame image_item no_link scale-with-grid aligncenter stretch no_border">
                    <div class="image_wrapper"><img class="scale-with-grid" src="{{asset('Front/content/agency7/images/agency7-sep1.webp')}}" alt="agency7-sep1" width="1920" height="140" /> </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class=" mcb-section">
    <div class="container">
        <div class="row">
            <div class="col-md-2">
                <div class="placeholder"> &nbsp; </div>
            </div>
            <div class="col-md-8">
                <div class="column_attr clearfix align_center">
                    <h6 class="agency7-heading">About SBI Wizards</h6>
                    <hr class="no_line" style="margin: 0 auto 15px auto" />
                    <h3>Start your SBI Wizards Quiz 2025</h3> </div>
            </div>
            <div class="col-12">
                <hr class="no_line" style="margin: 0 auto 40px auto" /> </div>
            <div class="col-12 column_offer">
                <div class="offer">
                    <ul class="offer_ul">
                        <li class="offer_li">
                            <div class="image_wrapper"><img width="780" height="700" src="{{asset('Front/content/agency7/images/agency7-products-pic1.webp')}}" class="scale-with-grid wp-post-image" /> </div>
                            <div class="desc_wrapper align_left no-link">
                                <div class="desc">
                                    
                                    
                                    <hr class="no_line" style="margin: 0 auto 15px auto" />
                                    <h3>SBI Wizards is an online family Quiz contest which will be hosted on multi-tier format.</h3>
                                    <hr class="no_line" style="margin: 0 auto 15px auto" />
                                    <p> SBI wizards 2025 is a general Quiz which includes a wide variety of topics but not exclusive to current affairs, banking, finance, personalities, travel, history, sports, entertainment etc.
                                    Through this Quiz we hope to bring forward the spirit of team work and healthy competition. The contest is unique in its approach because it will not only engage SBI employees but will also reach their family members. </p>
                                    <hr class="no_line" style="margin: 0 auto 15px auto" /> <a class="button button_size_2 button_themecolor" href="{{route('front-about-us')}}" target="_blank"><span class="button_label">Learn More</span></a> </div>
                            </div>
                        </li>
                        
                    </ul>
                    <div class="slider_pagination"> <span class="current">1</span> / <span class="count">3</span> </div>
                </div>
            </div>
        </div>
    </div>
</div>



<div class="mcb-section">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="column_attr clearfix mobile_align_center">
                    <h6 class="agency7-heading">Quiz Format</h6>
                    <hr class="no_line" style="margin: 0 auto 15px auto" />
                    <h3><span class="highlight highlight-underline" style="background-color:#47cd2b;"><span class="highlight-word">Check<span class="highlight-border" style="background-color:#47cd2b;"></span></span> <span class="highlight-word">our<span class="highlight-border" style="background-color:#47cd2b;"></span></span></span>  SBI Wizards Quiz 2025 Format. Read the Document carefully.</h3> 
                </div>
            </div>
    
        </div>
    </div>
</div>

<div class="section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 text-center">
                <div class="quize">
                    <img src="{{asset('Front/images2/format.jpeg')}}">
                </div>
            </div>
            <div class="col-md-6 text-right">
                <div class="quize-r">
                    <img src="{{asset('Front/images2/image-7.png')}}">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 text-center">
                <div class="circle-box">
                    <img src="{{asset('Front/images2/image-5.png')}}">
                </div>
            </div>
            <div class="col-md-6 text-left">
                <div class="quize-rcon-box">
                    <div class="left-box">
                    <h1>Contact Us</h1>
                        <p>For any query please mail to us contact@sbiwizards.com</p>
                        <div class="button-group">
                            <a href="{{url('contact-us')}}" class="btn register-btn">Contact Us</a>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection