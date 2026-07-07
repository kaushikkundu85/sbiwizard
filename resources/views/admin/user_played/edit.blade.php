@extends('admin.layout.admin')
@section('content')


<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>{{$title}} Management</h1>
        <!-- <small></small> -->
    
    <ol class="breadcrumb"> 
        <li><a href="{{route('admin-dashboard')}}"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">{{$title}} Management</li>
    </ol>
</section>
<!-- Main content -->
<section class="content">
    <div class="row">
    <!-- left column -->
        <div class="col-md-8">
            <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">{{$title}} Edit</h3>
                </div>
                
                <form role="form" enctype="multipart/form-data" action="{{route('admin-users.update',[$result->user_id])}}" method="post">
                    @method('put')
                    {{csrf_field()}}
                    <div class="box-body">
                        
                    <p style="color:#271E78">Team Member-1</p>
								<div class="form-group">
									    <label>First Name <span style="color:#FECC01">(*)</span></label>
									    <input type="text" class="form-control alphaOnly"  placeholder="First Name"  name="first_name" value="{{$result->first_name}}">
									    @error('first_name')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Middle Name</label>
									    <input type="text" class="form-control alphaOnly" placeholder="Middle Name"  name="middle_name" value="{{$result->middle_name}}">
									     @error('middle_name')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div> 
								<div class="form-group">
									    <label>Last Name</label>
									    <input type="text" class="form-control alphaOnly" placeholder="Last Name"  name="last_name" value="{{$result->last_name}}">
									     @error('last_name')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Email ID <span style="color:#FECC01">(*)</span></label>
										<input type="email" class="form-control emailOnly" placeholder="Enter Your Email ID"  name="email" value="{{$result->email}}">
									     @error('email')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Alternate Email ID </label>
										<input type="email" class="form-control emailOnly" placeholder="Enter Your Alternate Email ID"  name="alternate_email" value="{{$result->alternate_email}}">
									     @error('alternate_email')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Mobile Number <span style="color:#FECC01">(*)</span></label>
									      <div class="input-group mb-2">
									        <div class="input-group-prepend">
									          <div class="input-group-text"><img class="cod_flag" src="{{asset('Front/img/flag-3d-250.png')}}" width="28">+91</div>
									        </div>
									        <input type="text" class="form-control numOnly" id="inlineFormInputGroup" name="mobile" value="{{$result->mobile}}">
									         @error('mobile')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								      </div>
								</div>
								<div class="form-group">
									    <label>Employee Code Number <span style="color:#FECC01">(*)</span></label>
									    <input type="text" class="form-control" placeholder="Enter Your Employee Code Number"  name="employee_code_number" value="{{$result->employee_code_number}}">
									     @error('employee_code_number')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>IIBF Membership Number <span style="color:#FECC01">(*)(****)</span></label>
									    <input type="text" class="form-control" placeholder="Enter Your IIBF Membership Number"  name="iibf_membership_number" value="{{$result->iibf_membership_number}}">
									     @error('iibf_membership_number')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Bank Name</label>
									    <input type="text" class="form-control " placeholder="Bank Name"  name="bank_name" value="{{$result->bank_name}}">
									     @error('bank_name')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Bank Branch / Department Name <span style="color:#FECC01">(*) (**)</span></label>
									    <input type="text" class="form-control " placeholder="Bank Branch / Department Name"  name="bank_branch_dept_name" value="{{$result->bank_branch_dept_name}}">
									     @error('bank_branch_dept_name')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Bank Branch / Department Address <span style="color:#FECC01">(*)</span></label>
									    <input type="text" class="form-control " placeholder="Bank Branch / Department Address"  name="bank_branch_dept_address" value="{{$result->bank_branch_dept_address}}">
									     @error('bank_branch_dept_address')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
								      	<label for="inputState">Quiz Zone <span style="color:#FECC01">(*)</span></label>
									      <select class="form-control select2" name="quiz_zone">
									          @foreach($quiz_zones as $key=>$zones)
									          <option value="{{$zones->id}}" @if($result->quiz_zone ==$zones->id) selected @endif>{{$zones->name}}</option>
									          @endforeach
									       
										</select>	
										 @error('quiz_zone')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
								      	<label for="inputcity">City <span style="color:#FECC01">(*)</span></label>
									      <select class="form-control select2" name="city">
									        @foreach($cities as $key=>$city)
									          <option value="{{$city->id}}" @if($result->city==$city->id) selected @endif>{{$city->name}}</option>
									          @endforeach
									       <option value="Other">Other</option>
										</select>
										@error('city')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group @if(!$errors->first('other_city')) d-none @endif" id="other_city_div">
								      	<label>City</label>
									     <input type="text" name="other_city" class="form-control " placeholder="Entery Other City Name" value="{{$result->other_city}}" />
										@error('other_city')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								
								<div class="form-group">
								      	<label for="inputState">State <span style="color:#FECC01">(*)</span></label>
									      <select class="form-control select2" name="state">
									          @foreach($states as $key=>$state)
									          <option value="{{$state->id}}" @if($result->state==$state->id) selected @endif>{{$state->name}}</option>
									          @endforeach
									       
										</select>	
										 @error('state')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
							
								<div class="form-group">
									    <label>PinCode <span style="color:#FECC01">(*)</span></label>
									    <input type="text" class="form-control numOnly" placeholder="PinCode"  name="pin_code" value="{{$result->pin_code}}">
									     @error('pin_code')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
										  
								
							
								<p style="color:#271E78">Team Member-2</p>
								<div class="form-group">
									    <label>First Name</label>
									    <input type="text" class="form-control alphaOnly"  placeholder="First Name"  name="first_name2" value="{{$result->userRelative->first_name}}">
									    @error('first_name2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Middle Name</label>
									    <input type="text" class="form-control alphaOnly" placeholder="Middle Name"  name="middle_name2" value="{{$result->userRelative->middle_name}}">
									     @error('middle_name2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div> 
								<div class="form-group">
									    <label>Last Name</label>
									    <input type="text" class="form-control alphaOnly" placeholder="Last Name" name="last_name2" value="{{$result->userRelative->last_name}}">
									     @error('last_name2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Email ID</label>
									    <input type="email" class="form-control emailOnly" placeholder="Enter Your Email ID"  name="email2" value="{{$result->userRelative->email}}">
									     @error('email2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Alternate Email ID </label>
										<input type="email" class="form-control emailOnly" placeholder="Enter Your Alternate Email ID"  name="alternate_email2" value="{{$result->userRelative->alternate_email}}">
									     @error('alternate_email2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Mobile Number <span style="color:#FECC01">(*)</span></label>
									      <div class="input-group mb-2">
									        <div class="input-group-prepend">
									          <div class="input-group-text"><img class="cod_flag" src="{{asset('Front/img/flag-3d-250.png')}}" width="28">+91</div>
									        </div>
									        <input type="text" class="form-control numOnly" id="inlineFormInputGroup" name="mobile2" value="{{$result->userRelative->mobile}}">
									         @error('mobile2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								      </div>
								</div>
								<div class="form-group">
									    <label>Employee Code Number <span style="color:#FECC01">(*)</span></label>
									    <input type="text" class="form-control" placeholder="Enter Your Employee Code Number" name="employee_code_number2" value="{{$result->userRelative->employee_code_number}}">
									     @error('employee_code_number2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>IIBF Membership Number <span style="color:#FECC01">(*)(****)</span></label>
									    <input type="text" class="form-control" placeholder="Enter Your IIBF Membership Number"  name="iibf_membership_number2" value="{{$result->userRelative->iibf_membership_number}}">
									     @error('iibf_membership_number2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Bank Name</label>
									    <input type="text" class="form-control " placeholder="Bank Name"  name="bank_name2" value="{{$result->userRelative->bank_name}}">
									     @error('bank_name2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Bank Branch / Department Name <span style="color:#FECC01">(*) (**)</span></label>
									    <input type="text" class="form-control " placeholder="Bank Branch / Department Name"  name="bank_branch_dept_name2" value="{{$result->userRelative->bank_branch_dept_name}}">
									     @error('bank_branch_dept_name2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
									    <label>Bank Branch / Department Address <span style="color:#FECC01">(*)</span></label>
									    <input type="text" class="form-control " placeholder="Bank Branch / Department Address"  name="bank_branch_dept_address2" value="{{$result->userRelative->bank_branch_dept_address}}">
									     @error('bank_branch_dept_address2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
								      	<label for="inputState">Quiz Zone <span style="color:#FECC01">(*)</span></label>
									      	<select class="form-control select2" name="quiz_zone2">
										  		@foreach($quiz_zones as $key=>$zones)
									          		<option value="{{$zones->id}}" @if($result->userRelative->quiz_zone==$zones->id) selected @endif>{{$zones->name}}</option>
									          	@endforeach
									       
											</select>	
										 @error('quiz_zone2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								<div class="form-group">
								      	<label for="inputcity">City</label>
									      <select class="form-control select2" name="city2">
									        @foreach($cities as $key=>$city)
									          <option value="{{$city->id}}" @if($result->userRelative->city==$city->id) selected @endif>{{$city->name}}</option>
									          @endforeach
									          <option value="Other">Other</option>
										</select>	
										 @error('city2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
									<div class="form-group @if(!$errors->first('other_city2')) d-none @endif" id="other_city2_div">
									    <label>City Name</label>
									    <input type="text" class="form-control " placeholder="Enter City"  name="other_city2" value="{{$result->userRelative->other_city}}">
									     @error('other_city2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
							
								<div class="form-group">
								      	<label for="inputState">State <span style="color:#FECC01">(*)</span></label>
									      <select class="form-control select2" name="state2">
									          @foreach($states as $key=>$state)
									          <option value="{{$state->id}}" @if($result->userRelative->state==$state->id) selected @endif>{{$state->name}}</option>
									          @endforeach
									       
										</select>	
										 @error('state2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
							
								<div class="form-group">
									    <label>PinCode <span style="color:#FECC01">(*)</span></label>
									    <input type="text" class="form-control numOnly" placeholder="PinCode"  name="pin_code2" value="{{$result->userRelative->pin_code}}">
									     @error('pin_code2')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								
								<div class="form-group">
								      	<label for="inputState">Relation</label>
									      <select class="form-control select2" name="relation">
										  		@foreach($relations as $key=>$relation)
												<option value="{{$relation->id}}" @if($result->userRelative->relation==$relation->id) selected @endif>{{$relation->name}}</option>
												@endforeach
										  </select>		
										   @error('relation')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
								
									<div class="form-group @if(!$errors->first('other_relation')) d-none @endif" id="other_relation_div">
									    <label>Relation</label>
									    <input type="text" class="form-control " placeholder="Relation"  name="other_relation" value="{{$result->userRelative->other_relation}}" >
									     @error('other_relation')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
						
							
								<hr></hr>
								<div class="form-group">
									    <label for="exampleInputPassword1">Password</label>
									    <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password"  name="password"> 
									    @error('password')
									    <span class="text-danger">{{$message}}</span>
									    @enderror
								</div>
									  
								<div class="form-group">
									    <label for="exampleInputPassword1">Confirm Password</label>
									    <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Confirm Password"  name="password_confirmation">
									    @error('password_confirmation')
									    <span class="text-danger" class="text-danger">{{$message}}</span>
									    @enderror
								</div>
                        
                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
            <!-- /.box -->
        </div>
    </div>
</section>
<!-- /.content -->
@endSection

@push('js')
<script src="{{asset('Admin/js/selecr2.full.min.js')}}"></script>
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
});
$(function () {
        //Initialize Select2 Elements
            $('.select2').select2()
        });
</script>
@endpush