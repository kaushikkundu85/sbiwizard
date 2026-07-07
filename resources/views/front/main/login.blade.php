@extends('front.template.template')
@section('title','Login')
@push('meta')
<meta name="title" content="Welcome to SBI Wizards Family Quiz-2025. Login Page | Login to play the Quiz">
@endpush
@section('content')			 
		<section class="main_body">
			<div class="container">
				<div class="login-form-wrapper">
					<h2 class="login_heading">Welcome to SBI Wizards!</h2>
					<!--<h3 class="login_heading">Please Register before logging into Quiz portal</h3>-->
					<div class="login_form">
						<form method="POST">
							@csrf
						  <div class="form-group">
						    <label for="exampleInputEmail1">Email address of Player 1</label>
							<input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" >
							@error('email')
                            <div class="text-danger">{{ $message }}</div>
                             @enderror
						    <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
						  </div>
						  <div class="form-group">
						    <label for="exampleInputPassword1">Password</label>
							<input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" name="password">
							@error('password')
                            <div class="text-danger">{{ $message }}</div>
                             @enderror
						  </div>
						  <div class="form-group form-check">
						    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="remember_me">
						    <label class="form-check-label" for="exampleCheck1">Remember me</label>
						  </div>
						  <input type="submit" value="Login"/>
						  <a class="forgot_password" href="{{route('front-forgot-password')}}">Forgot Password?</a>
  						</form>
					</div>
				</div>
			</div>
		</section>
@endsection