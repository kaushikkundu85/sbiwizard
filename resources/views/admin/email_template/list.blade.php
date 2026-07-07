@extends('admin.layout.admin')
@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>Email Template Management</h1>
    <ol class="breadcrumb">
        <li><a href="{{route('admin-dashboard')}}"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Email Template Management</li>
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
                    <h3 class="box-title">Email Template Management</h3>
                    <!-- <button type="button" class="btn btn-success" style="float: right;" onclick="location.href='';">Add</button> -->
                </div>
                <!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                    @if($result->count())
                    <table class="table table-hover">
                        <tbody>
                            <tr>
                                <th>ID</th>
                                <th>Subject</th>
                                <th>Action</th>
                            </tr>
                            @foreach($result as $row)
                            <tr>
                                <td>{{++$loop->index}}</td>
                                <td>{{$row->subject}}</td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Action Menu">
                                        <a title="Edit" href="{{route('emailTemplate-edit',$row->id)}}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- Paginate -->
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