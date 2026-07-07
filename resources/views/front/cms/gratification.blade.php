@extends('front.template.template')
@section('title','Gratification')
@push('css')
@endpush
@section('content')


	
<section class="innerpage-banner">
		<div class="innerpage-banner-inner section-inner">			
			<h1 class="page-title">Gratification</h1>
		</div>		
	</section>
	
	<section class="main-body">
		<div class="section-inner">
			<div class="main-body-part">
				
				<h3 class="main-body-title">The TOP 2 teams at the National Level shall be awarded Cash Prizes as under:</h3>
			
			<div class="prize-list">
					<div class="prize-details">
						<img src="{{asset('Front/asset/images/100000.jpg')}}" width="100%">
						<h3 class="prize-list-title">First Prize	Rs. 1,00,000</h3>
					</div>
					
					<div class="prize-details">
						<img src="{{asset('Front/asset/images/75000.jpg')}}" width="100%">
						<h3 class="prize-list-title">Second Prize	Rs.    75,000</h3>
					</div>
					
					
				</div>
				
				<h3 class="main-body-title">The TOP 3 teams at the Zonal Semi Final Level from each zone will be awarded Cash Prizes as under:</h3>
			
			<div class="prize-list">
					<div class="prize-details">
						<img src="{{asset('Front/asset/images/25000.jpg')}}" width="100%">
						<h3 class="prize-list-title">First Prize	Rs. 25,000/-</h3>
					</div>
					
					<div class="prize-details">
						<img src="{{asset('Front/asset/images/15000.jpg')}}" width="100%">
						<h3 class="prize-list-title">Second Prize	Rs. 15,000/-</h3>
					</div>
					
					<div class="prize-details">
						<img src="{{asset('Front/asset/images/10000.jpg')}}" width="100%">
						<h3 class="prize-list-title">Third Prize	Rs. 10,000/-</h3>
					</div>
				</div>
				
				<h3 class="main-body-title">The TOP 3 teams at the Quarter Final Level from each zone will be awarded Cash Prizes as under:</h3>
				
				<div class="prize-list">
					<div class="prize-details">
						<img src="{{asset('Front/asset/images/5000.jpg')}}" width="100%">
						<h3 class="prize-list-title">First Prize	Rs. 5,000/-</h3>
					</div>
					
					<div class="prize-details">
						<img src="{{asset('Front/asset/images/2000.jpg')}}" width="100%">
						<h3 class="prize-list-title">Second Prize	Rs. 2,000/-</h3>
					</div>
					
					<div class="prize-details">
						<img src="{{asset('Front/asset/images/1000.jpg')}}" width="100%">
						<h3 class="prize-list-title">Third Prize	Rs. 1,000/-</h3>
					</div>
				</div>
			
			</div>	
		</div>		
	</section>

	@include('front.template.sponsor')

@endsection
@push('javascript')
@endpush