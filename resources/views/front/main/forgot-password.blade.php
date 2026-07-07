@extends('front.template.template')
@section('title','Forgot Password')
@section('content')
<section class="main_body">
			<div class="container">
				<div class="login-form-wrapper">
					<h2 class="login_heading">Forgot Password?</h2>
					<p>Please enter your email id to receive password reset link</p>
					<div class="login_form">
						<form method="POST">
						    @csrf
						  <div class="form-group">
						    <label for="exampleInputEmail1">Enter Email Address of Player 1</label>
						    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter Email Address of Player 1" name="email">
						     @error('email')
							 <span class="text-danger">{{$message}}</span>
							@enderror
						    <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
						  </div>

						  <input type="submit" value="Send Password"/>
						  <input class="cancel" type="submit" value="Cancel"/>

  						</form>
					</div>
				</div>
			</div>
		</section>
@endsection
