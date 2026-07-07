@extends('front.template.template')
@section('title','Welcome to SBI Wizards Family Quiz-2025 | Contact Us')
@push('meta')
 <meta name="title" content="Welcome to SBI Wizards Family Quiz-2025 | Contact Us ">
@endpush
@section('content')
<section class="main_body_contact">
	<div class="container">
		<div class="login-form-wrapper">
			<h2 class="login_heading">Contact Us</h2>
			<p>Fill the form, It's easy.</p>
			<p>For any query please mail to us <a href="mailto:contact@sbiwizards.com">contact@sbiwizards.com</a></p>
			<div class="login_form">
				<form method="POST">
					@csrf
					<div class="form-group">
					<label for="exampleInputEmail1">Name*</label>
					<input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Name"  name="name">
					@error('name')
					<span class="text-danger">Please Enter valid Name</span>
					@enderror
					</div>
					<div class="form-group">
					<label for="exampleInputPassword1">Email address*</label>
					<input type="email" class="form-control" id="exampleInputPassword1" placeholder="Enter email"  name="email">
					@error('email')
					<span class="text-danger">{{$message}}</span>
					@enderror
					</div>
					
					<div class="form-group">
					<label for="exampleFormControlTextarea1">Enter your message(Technical Queries only related to Registration and Login)*</label>
					<textarea class="form-control" id="exampleFormControlTextarea1" rows="3" placeholder="Enter your message" name="comment" ></textarea>
					@error('comment')
					<span class="text-danger">{{$message}}</span>
					@enderror
					</div>
					<input type="submit" value="Send">
				</form>
			</div>
		</div>
	</div>
</section>
@endsection