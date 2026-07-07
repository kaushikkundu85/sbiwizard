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
                            <label>Test</label>
                            <select class="form-control select2" name="test">
                                <option></option>
                                @foreach($tests as $key=>$test)
                                    <option value="{{$test->id}}" @if(old('test')===$test->id) selected @endif>{{$test->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Circle</label>
                            <select class="form-control select2" name="zone">
                                <option></option>
                                @foreach($zones as $key=>$zone)
                                    <option value="{{$zone->id}}" @if(old('zone')===$zone->id) selected @endif>{{$zone->name}}</option>
                                @endforeach
                            </select>
                        </div>
                       
                        <div class="form-group">
                            <label>Type</label>
                            <select class="form-control select2" name="ex_type">
                                <option></option>
                               <option value="REG" selected>Registration Data</option>
                               <option value="REGNOTPLAYED" >Registered (Not Played)</option>
                                <option value="RES">Result Data</option>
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
                           <!-- <input type="number" name="rows" class="form-control"/> -->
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
                                <th>Test</th>
                                <th>Circle</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>City</th>
                                <th>Marks</th>
                                <th>Timer</th>
                                <th>Is Played</th>
                                <!-- <th>Action</th>
                                <th>Delete</th> -->
                            </tr>
                            @foreach($result as $row)
                            <tr>
                                <td>{{++$loop->index}}</td>
                                @if($row->test_id == 2)
                                    <td class="btn-info">{{$row->test->name}}</td>
                                @else
                                    <td class="btn-primary">{{$row->test->name}}</td>
                                @endif
                                <td>{{$row->user['Zone']['name']}}</td>
                                <td>{{$row->user['first_name']}} {{$row['user']['last_name']}}</td>
                                <td>{{$row->user['email']}}</td>
                                <td>@if($row->user['other_city']) {{$row->user['other_city']}} @else {{$row['user']['city']}} @endif</td>
                                <td>{{$row->marks}}</td>
                                <td>{{$row->timer}}</td>
                                @if($row->is_played == 1)
                                    <td class="btn-success">Played</td>
                                @else
                                    <td class="btn-warning">Not Played</td>
                                @endif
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