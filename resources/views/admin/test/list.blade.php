@extends('admin.layout.admin')
@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>{{$title}} Management</h1>
    <ol class="breadcrumb">
        <li><a href="{{route('admin-dashboard')}}"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">{{$title}} Management</li>
    </ol>
</section>
<!-- Main content -->
<section class="content">
    <!-- Main row -->
    @if(Session::has('success'))
        <div class="callout callout-success"><p>{{ Session::get('success') }}</p></div>
    @endif
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">{{$title}} Management</h3>
                    <button type="button" class="btn btn-success" style="float: right;" onclick="location.href='{{route('admin-tests.create')}}';">Add</button>
                </div>
                <!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                    @if($result->count())
                    <table class="table table-hover">
                        <tbody>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Timer(minutes)</th>
                                <th>Questions</th>
                                <!--<th>Questions (Image)</th>-->
                                <th>Registration Time</th>
                                <th>Quiz Time</th>
                                <th>Action</th>
                                <!-- <th>Delete</th> -->
                            </tr>
                            @foreach($result as $row)
                            <tr>
                                <td>{{++$loop->index}}</td>
                                <td>{{$row->name}}</td>
                                 <td>{{$row->timer}}</td>
                                 <td>{{$row->question_text}}</td>
                                 <!--<td>{{$row->question_image}}</td>-->
                                 <td>{{$row->reg_start}} - {{$row->reg_end}}</td>
                                 <td>{{$row->test_start}} - {{$row->test_end}}</td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Action Menu">
                                        <a title="Edit" href="{{route('admin-tests.edit',$row->id)}}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                                    </div>
                                </td>
                                <td> <form action="{{route('admin-tests.destroy',$row)}}" method="post">@csrf @method('delete') <button type="submit" value="Delete" class="btn btn-sm btn-danger"><i class="fa fa-recycle" ></i></button> </form></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <div class="alert alert-info" >Nothing Found</div>
                    @endif
                </div>
                <!-- /.box-body -->
            </div>
            <!-- /.box -->
        </div>
    </div>
    <!-- /.row (main row) -->
</section>
<!-- /.content -->
@endSection