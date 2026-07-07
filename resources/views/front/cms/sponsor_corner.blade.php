@extends('front.template.template')
@section('title','Sponsor Corner')
@push('css')
@endpush
@section('content')


<section class="innerpage-banner">
		<div class="innerpage-banner-inner section-inner">			
			<h1 class="page-title">Sponsor corner</h1>
		</div>		
	</section>
	
	<section class="logo-grid">
	    <div class="innerpage-banner-inner section-inner">
	        <img class="fist-logo" src="{{asset('Front/asset/images/SBI English Logo Approved-01.jpg')}}">
	        <div class="bottom-logo">
	            <span><img class="secound-logo" src="{{asset('Front/asset/images/karnataka logo.jpg')}}"> </span>
	            <span><img class="secound-logo" src="{{asset('Front/asset/images/canada.jpg')}}"></span>
	            <span><img class="secound-logo" src="{{asset('Front/asset/images/PNB-Logo.png')}}"></span>
	            <span><img class="secound-logo" src="{{asset('Front/asset/images/Bank-of-India-1.png')}}"></span>
	        </div>
	    </div>
	</section>
	

	<section id="SponsorCorners" class="sponser">
		<div class="sponser-inner section-inner">			
			
			<div class="image-slider">
				<div class="img-slider-inner">
					<div class="slider-items">
						<img src="{{asset('Front/asset/images/SBI English Logo Approved-01.jpg')}}" width="100%">
					</div>
					
					<div class="slider-items">
						<img src="{{asset('Front/asset/images/karnataka logo.jpg')}}" width="100%">
					</div>
					
					<div class="slider-items">
						<img src="{{asset('Front/asset/images/canada.jpg')}}" width="100%">
					</div>
					
					<div class="slider-items">
						<img src="{{asset('Front/asset/images/PNB-Logo.png')}}" width="100%">
					</div>
					
					<div class="slider-items">
						<img src="{{asset('Front/asset/images/Bank-of-India-1.png')}}" width="100%">
					</div>
					
					<div class="slider-items">
						<img src="{{asset('Front/asset/images/SBI English Logo Approved-01.jpg')}}" width="100%">
					</div>
					
					<div class="slider-items">
						<img src="{{asset('Front/asset/images/karnataka logo.jpg')}}" width="100%">
					</div>
					
					<div class="slider-items">
						<img src="{{asset('Front/asset/images/canada.jpg')}}" width="100%">
					</div>
					
					<div class="slider-items">
						<img src="{{asset('Front/asset/images/PNB-Logo.png')}}" width="100%">
					</div>
					
					<div class="slider-items">
						<img src="{{asset('Front/asset/images/Bank-of-India-1.png')}}" width="100%">
					</div>
					
				</div>
			</div>
			
			
		</div>
	</section>

    


@endsection
@push('javascript')
@endpush