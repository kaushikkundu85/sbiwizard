@extends('front.template.template')
@section('title','Welcome to SBI Wizards Family Quiz-2025. Registration Page-Do the Registration')
@push('meta')
<meta name="title" content=" Welcome to SBI Wizards Family Quiz-2025. Registration Page-Do the Registration">
@endpush
@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@section('content')


		<section class="sign_up_wrapper">
			<div class="container-fluid">
				<div class="row no-gutters">
					<div class="col-md-12 register_form_wrapper">
						<div class="register_form">
													
							<form method="POST">
							    @csrf
								<p style="color:#FECC01">All fields are mandatory</p>
								<p style="color:#016601">SBI Wizards participation will be grouped into 16 SBI circles (MMR and Maharashtra has been merged as Mumbai circle).</p>
								<p style="color:#016601">Employees posted in CC/CC Establishments to select the circle under whose geographic jurisdiction their establishment falls.</p>
								<p style="color:#271E78"><strong>Player 1 (Captain has to be a SBI Employee)</strong></p>
								<div class="form-group">
									    <label>First Name</label>
									    <input type="text" class="form-control alphaOnly"  placeholder="First Name"  name="first_name" value="{{old('first_name') ?? ''}}">
									    @error('first_name')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
									  
								<div class="form-group">
									    <label>Last Name</label>
									    <input type="text" class="form-control alphaOnly" placeholder="Last Name"  name="last_name" value="{{old('last_name') ?? ''}}">
									     @error('last_name')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
									  
								<div class="form-group">
									    <label>Mobile Number</label>
									      <div class="input-group mb-2">
									        <div class="input-group-prepend">
									          <div class="input-group-text"><img class="cod_flag" src="{{asset('Front/img/flag-3d-250.png')}}" width="28">+91</div>
									        </div>
									        <input type="text" class="form-control numOnly" id="inlineFormInputGroup"  name="mobile" value="{{old('mobile') ?? ''}}">
									         @error('mobile')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								      </div>
								</div>
									  
								<div class="form-group">
									    <label>Email ID</label>
									    <div class="input-group">
											<input type="text" class="form-control" placeholder="example"  name="email" value="{{old('email') ?? ''}}">
											<input type="text" readonly class="form-control" placeholder="{{@$email_filters->email_pattern}}"  name="email_domain" value="{{@$email_filters->email_pattern}}">
										</div>
										<p style="color:#FECC01;font-size:0.7rem;">Enter your official @sbi.co.in email id. of the primary player. This ID will be used for login. e.g. mukesh.singh@sbi.co.in mail id user should put only mukesh.singh in the box</p>
									     @error('email')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
									  
								<div class="form-group">
									    <label>Employee ID</label>
									    <input type="text" class="form-control" placeholder="Enter Your Employee ID"  name="employee_id" value="{{old('employee_id') ?? ''}}">
									     @error('employee_id')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
									  
								<div class="form-group">
								      	<label for="inputState">Circle</label>
									      <select class="form-control select2" name="quiz_zone" required>
									          <option value="">Select One</option>
									          @foreach($quiz_zones as $key=>$quiz_zone)
									          <option value="{{$quiz_zone->id}}" >{{$quiz_zone->name}}</option>
									          @endforeach
									       
										</select>	
										 @error('quiz_zone')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								   	  
								<div class="form-group">
								      	<label for="inputcity">City</label>
									      <select class="form-control select2" name="city" required>
									        <option value="">Select One</option>
									        @foreach($quiz_zones as $key=>$quiz_zone)
									          <option value="{{$quiz_zone->name}}" >{{$quiz_zone->name}}</option>
									          @endforeach
									       <option value="Other">Other</option>
										</select>
										@error('city')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
									<div class="form-group @if(!$errors->first('other_city')) d-none @endif" id="other_city_div">
								      	<label>City</label>
									     <input type="text" name="other_city" class="form-control alphaOnly" placeholder="Entery Other City Name" />
										@error('other_city')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
									  
									  <p style="color:#271E78">Player 2</p>
								<div class="form-group">
									    <label>First Name</label>
									    <input type="text" class="form-control alphaOnly"  placeholder="First Name"  name="first_name2" value="{{old('first_name2') ?? ''}}">
									    @error('first_name2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
									  
								<div class="form-group">
									    <label>Last Name</label>
									    <input type="text" class="form-control alphaOnly" placeholder="Last Name"  name="last_name2" value="{{old('last_name2') ?? ''}}">
									     @error('last_name2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								
								<div class="form-group">
									    <label>Email ID</label>
									    <input type="email" class="form-control" placeholder="Enter Your Email" name="email2" value="{{old('email2') ?? ''}}">
									     @error('email2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								
								<div class="form-group">
								      	<label for="inputState">Relation</label>
									      <select class="form-control select2" name="relation">
									        <option value="" selected>Select Relaion</option>
			                                <option value="Spouse">Spouse</option>
									        <option value="Father">Father</option>
									        <option value="Child">Child</option>
									        <option value="Mother">Mother</option>
									        <option value="Sibling">Sibling</option>
										  </select>		
										   @error('relation')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								
									<div class="form-group @if(!$errors->first('other_relation')) d-none @endif" id="other_relation_div">
									    <label>Relation</label>
									    <input type="text" class="form-control alphaOnly" placeholder="Relation"  name="other_relation">
									     @error('other_relation')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
								      	<label for="inputcity">City</label>
									      <select class="form-control select2" name="city2" required >
									        <option value="">Select One</option>
									        @foreach($quiz_zones as $key=>$quiz_zone)
									          <option value="{{$quiz_zone->name}}" >{{$quiz_zone->name}}</option>
									          @endforeach
									          <option value="Other">Other</option>
										</select>	
										 @error('city2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
									<div class="form-group @if(!$errors->first('other_city2')) d-none @endif" id="other_city2_div">
									    <label>City Name</label>
									    <input type="text" class="form-control alphaOnly" placeholder="Enter City"  name="other_city2">
									     @error('other_city2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div></div>
								<div></div>
								<hr></hr>
								<div class="form-group">
									    <label for="exampleInputPassword1">Password</label>
									    <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password"  name="password"> 
									    @error('password')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
									    <p style="color:#FECC01;font-size:0.7rem;">Minimum 5 characters</p>
								</div>
									  
								<div class="form-group">
									    <label for="exampleInputPassword1">Confirm Password</label>
									    <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Confirm Password"  name="password_confirmation">
									    @error('password_confirmation')
									    <span class="text-danger" class="text-danger">{{$message}}</span>
									    @enderror
									    <p style="color:#FECC01;font-size:0.7rem;">Minimum 5 characters</p>
								</div>
									  
								<div class="content">
									  	<p>By clicking "signup" you agree to our</p>
									  	<a href="{{route('front-terms-and-condition')}}">Terms of Service</a> & <a href="{{route('front-privacy-policy')}}">Privacy Policy</a>
								</div>
								   	  
									  <input type="submit" class="register_btn" value="Sign Up for Free"/>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function(){
   
    $(document.body).on("change",".select2",function(){
        let sbox=$(this).attr('name');
        let atvalue=$(this).val();
      
        if(sbox=='city'){
            if(atvalue==='Other'){
                $("#other_city_div").removeClass("d-none");
            }else{
                if(!$("#other_city_div").hasClass("d-none"))
                $("#other_city_div").addClass("d-none");
            }
        }
        if(sbox=='city2'){
             if(atvalue==='Other'){
                $("#other_city2_div").removeClass("d-none");
            }else{
                if(!$("#other_city2_div").hasClass("d-none"))
                $("#other_city2_div").addClass("d-none");
            }
        }
        if(sbox=='relation'){
             if(atvalue==='Other'){
                $("#other_relation_div").removeClass("d-none");
            }else{
                if(!$("#other_relation_div").hasClass("d-none"))
                $("#other_relation_div").addClass("d-none");
            }
        }
        
    });
     $('.alphaOnly').on('input',function(event){
        this.value=this.value.replace(/[0-9!@#\$%\^\&*\)\(+=._-]/g,'');
    });
    $('.numOnly').on('input',function(event){
        this.value=this.value.replace(/[A-z!@#\$%\^\&*\)\(+=._-]/g,'');
    });
    
    
})

$(document).ready(function() {
    $('.select2').select2();
})

</script>
@endpush