@extends('admin.layout.admin')
@section('content')
<!-- Content Header (Page header) --> 
<section class="content-header">
    <h1>{{$title}} Management 
        <!-- <small></small> -->
    </h1>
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
                    <h3 class="box-title">{{$title}} Add</h3>
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form role="form" method="post" enctype="multipart/form-data" action="{{route('admin-questions.store')}}">
                    @csrf
                   <div class="box-body">
                        <div class="form-group">
                            <label>Test</label>
                            <select class="form-control select2" id="test" name="test">
                                <option></option>
                                @foreach($tests as $key=>$test)
					                <option value="{{$test->id}}" @if(old('test')===$test->id) selected @endif>{{$test->name}}</option>
					            @endforeach
                            </select>     
                        </div>
                        <div class="form-group">
                            <label>Quiz Type</label>
                            <select class="form-control select2"  onchange="quizTypeChange()" id="quiz_type" name="quiz_type">
                                <option></option>
                                @foreach($quiztypes as $key=>$quiztype)
                                    @if($quiztype->id == 1)
					                <option value="{{$quiztype->id}}" @if(old('quiztype')===$quiztype->id) selected @endif>{{$quiztype->title}}</option>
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
                        </div>
                        <div class="form-group">
                            <label for="">Name</label>
                            <input type="text" class="form-control" name="name">
                            @error('name')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                   
                        <div class="form-group">
                            <label for="">Enter Option 1</label>
                            <input type="text" class="form-control" name="option_1">
                            @error('option_1')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="">Enter Option 2</label>
                            <input type="text" class="form-control" name="option_2">
                            @error('option_2')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="">Enter Option 3</label>
                            <input type="text" class="form-control" name="option_3">
                            @error('option_3')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="">Enter Option 4</label>
                            <input type="text" class="form-control" name="option_4">
                            @error('option_4')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Enter Answer</label>
                            <select class="form-control select2"   id="answer" name="answer">
                                <option></option>
					            <option value="1" >1</option>
					            <option value="2" >2</option>
					            <option value="3" >3</option>
					            <option value="4" >4</option>
                            </select>     
                        </div>
                        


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
