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
                
                <form role="form" enctype="multipart/form-data" action="{{route('admin-questions.update',[$result])}}" method="post">
                    @method('put')
                    {{csrf_field()}}
                    <div class="box-body">
                    <div class="form-group">
                            <label>Test</label>
                            <select class="form-control select2" id="test" name="test">
                                <option></option>
                                @foreach($tests as $key=>$test)
					                <option value="{{$test->id}}" @if($result->test_id==$test->id) selected @endif>{{$test->name}}</option>
					            @endforeach
                            </select>     
                    </div>
                    <div class="form-group">
                            <label>Quiz Type</label>
                            <select class="form-control select2"  onchange="quizTypeChange()" id="quiz_type" name="quiz_type">
                                <option></option>
                                @foreach($quiztypes as $key=>$quiztype)
                                    @if($quiztype->id == 1)
					                <option value="{{$quiztype->id}}" @if($result->quiz_type_id==$quiztype->id) selected @endif>{{$quiztype->title}}</option>
					                @endif
					            @endforeach
                            </select>     
                    </div>  
                    <div class="form-group" id="question-image" style="display:none;">
                            <label for="">Image</label>

                            <input type="file" class="form-control" name="image">
                            @error('image')
                                <div class="error">{{ $message }}</div>
                            @enderror
                            @if($result->questionImage($result->id))
                            <input type="hidden" name="image_old" value="{{$result->questionImage($result->id)}}">
                            <img src="{{asset('uploads/quiz').'/'.$result->questionImage($result->id)}}" style="width:200px;">
                            @endif
                    </div>                     
                    <div class="box-body">
                        
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" class="form-control" name="name" value="{{$result->name}}">
                             @error('name')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                      
                        <div class="form-group">
                            <label for="">Enter Option 1</label>
                            <input type="text" class="form-control" name="option_1" value="{{$result->option_1}}">
                            @error('option_1')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="">Enter Option 2</label>
                            <input type="text" class="form-control" name="option_2" value="{{$result->option_2}}">
                            @error('option_2')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="">Enter Option 3</label>
                            <input type="text" class="form-control" name="option_3" value="{{$result->option_3}}">
                            @error('option_3')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="">Enter Option 4</label>
                            <input type="text" class="form-control" name="option_4" value="{{$result->option_4}}">
                            @error('option_4')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                     
                        <div class="form-group">
                            <label>Enter Answer</label>
                            <select class="form-control select2"   id="answer" name="answer">
                                <option></option>
					            <option value="1" @if($result->answer==1) selected @endif>{{$result->option_1}}</option>
					            <option value="2" @if($result->answer==2) selected @endif>{{$result->option_2}}</option>
					            <option value="3" @if($result->answer==3) selected @endif>{{$result->option_3}}</option>
					            <option value="4" @if($result->answer==4) selected @endif>{{$result->option_4}}</option>
                            </select>     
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

<script>  
    var quiz_type = document.getElementById("quiz_type").value;
    if(quiz_type == 2){
        document.getElementById("question-image").style.display = 'block'; 
    }
    function quizTypeChange(){
        
        var quiz_type = document.getElementById("quiz_type").value;
        
        if(quiz_type == 2){
            document.getElementById("question-image").style.display = 'block'; 
        }else{
            document.getElementById("question-image").style.display = 'none';
        }
    }
    
</script> 

@endSection