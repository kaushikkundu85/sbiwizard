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
                      
                <form role="form" method="post">
                  @csrf
                    <div class="box-body">
                        <div class="form-group">
                            <label>Circle</label>
                            <select class="form-control select2" name="zone">
                                <option></option>
                                @foreach($quiz_zones as $key=>$zone)
                                    <option value="{{$zone->id}}" @if(old('zone')===$zone->id) selected @endif>{{$zone->name}}</option>
                                @endforeach
                            </select>
                        </div>
                         <div class="form-group">
                            <label>Number of Users</label>
                            <select class="form-control" name="rows" id="">
                                <option></option>
                                @foreach($resultRows as $rows)
                                    <option value="{{$rows['skip']}}">{{$rows['skip']}} - {{$rows['upto']}}</option>
                                @endforeach
                            </select>                            
                        </div>
                        <div class="form-group">
                            <label for="">Excel Type</label>
                            <select class="form-control" name="type" id="">
                            <option value="xls">xls</option>
                            <option value="xlsx">xlsx</option>
                            <option value="csv">csv</option>
                            </select>
                        </div>
                    </div>
                     <div class="box-footer">
                        <button type="submit" class="btn btn-primary" name="show" value="submit">Submit</button>
                        <button type="submit" class="btn btn-primary" name="excel" value="excel">Download</button>
                    </div>
                </form>
                </div>
                <!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                    @if($result->count())
                    <table class="table table-hover">
                        <tbody>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>City</th>
                                <th>Parther Name</th>
                                <!-- <th>Action</th>
                                <th>Delete</th> --> 
                            </tr>
                           
                            @foreach($result as $row)
                            <tr>
                                <td>{{++$loop->index}}</td>
                                <td>{{$row->first_name}} {{$row->last_name}}</td>
                                <td>{{$row->email}}</td>
                                <td>@if($row->other_city) {{$row->other_city}} @else {{$row->city}} @endif</td>
                                <td>{{@$row->userRelative->first_name}} {{@$row->userRelative->last_name}}</td>

                                <!-- <td>
                                    <div class="btn-group" role="group" aria-label="Action Menu">
                                        <a title="Edit" href="{{route('admin-users.edit',$row->id)}}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                                    </div>
                                </td>
                                <td> <form action="{{route('admin-users.destroy',$row)}}" method="post">@csrf @method('delete') <button type="submit" value="Delete" class="btn btn-sm btn-danger"><i class="fa fa-recycle" ></i></button> </form></td> -->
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