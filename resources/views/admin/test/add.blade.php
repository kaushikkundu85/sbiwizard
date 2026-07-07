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
                <form role="form" method="post" enctype="multipart/form-data" action="{{route('admin-tests.store')}}">
                    @csrf
                    <div class="box-body">
                    <div class="form-group">
                            <label for="exampleInputEmail1">Name</label>
                            <input type="text" class="form-control" name="name" >
                             @error('name')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="">Timer in minutes</label>
                            <input type="number" class="form-control" name="timer" >
                            @error('timer')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label>Quiz Start and End date and Time</label>

                            <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-clock-o"></i>
                            </div>
                            <input type="text" name="quiz_start_end" class="form-control pull-right daterange-picker" id="quiz_start_end">
                            </div>
                            <!-- /.input group -->
                        </div>
                        <div class="form-group">
                            <label>Reg Start and End Date and Time</label>
                            <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-clock-o"></i>
                            </div>
                            <input type="text" name="reg_start_end" class="form-control pull-right daterange-picker" id="reg_start_end">
                            </div>
                            <!-- /.input group -->
                        </div>
                        <div class="form-group">
                            <label for="">Total Question (Text)</label>
                            <p>Available Questions (Text) : {{$questionTextCount}}</p>
                            <input type="number" class="form-control" name="question_text">
                            @error('question_text')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                          
                        <!--<div class="form-group">-->
                        <!--    <label for="">Total Question (Image)</label>-->
                        <!--    <p>Available Questions (Image) : {{$questionImageCount}}</p>-->
                        <!--    <input type="number" class="form-control"  name="question_image">-->
                        <!--    @error('question_image')-->
                        <!--        <div class="error">{{ $message }}</div>-->
                        <!--    @enderror-->
                        <!--</div>-->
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

<script type="text/javascript">
$(document).ready(function(){
    /*
    $('#reg_start_end').daterangepicker({
            timePicker: true,
            startDate: moment().startOf('hour'),
            endDate: moment().startOf('hour').add(32, 'hour'),
            locale: {
            format: 'M/DD/YYYY hh:mm A'
            }
        });
     */
});

</script>
@endpush