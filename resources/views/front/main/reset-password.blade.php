@extends('front.template.template')
@section('title','Reset Password')
@section('content')<section class="main_body">
			<div class="container">
				<div class="login-form-wrapper">
					<h2 class="login_heading">Reset Password?</h2>
					<p>Please enter your new password</p>
					<div class="login_form">
						<form method="POST">
						    @csrf
						  <div class="form-group">
						    <label for="password">Password</label>
						    <input type="password" class="form-control" id="password" aria-describedby="emailHelp" placeholder="Enter password" name="password">
						     @error('password')
							 <span class="text-danger">{{$message}}</span>
							@enderror
						  </div>
						  <div class="form-group">
						    <label for="password_confirmation">Confirmation Password</label>
						    <input type="password" class="form-control" id="password_confirmation" aria-describedby="emailHelp" placeholder="Enter Confirmation password" name="password_confirmation">
						     @error('password_confirmation')
							 <span class="text-danger">{{$message}}</span>
							@enderror
						  </div>

						  <input type="submit" value="Submit"/>

  						</form>
					</div>
				</div>
			</div>
		</section>
@endsection
