@extends('admin.layout.admin')
@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>Site Setting
        <!-- <small></small> -->
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{route('admin-dashboard')}}"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Site Setting</li>
    </ol>
</section>
<!-- Main content -->
<section class="content">
     @if(Session::has('success'))
        <div class="callout callout-success"><p>{{ Session::get('success') }}</p></div>
    @endif
    <div class="row">
    <!-- left column -->
        <div class="col-md-6">
            <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Site Setting</h3>
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form role="form" method="post"  enctype="multipart/form-data">
                    @csrf
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Address</label>
                            <input type="text" class="form-control" value="{{@$row->address}}" name="address">
                            @if ($errors->has('address'))
                                <div class="error">{{ $errors->first('address') }}</div>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Admin Email</label>
                            <input type="text" class="form-control" value="{{@$row->email}}" name="email">
                            @if ($errors->has('email'))
                                <div class="error">{{ $errors->first('email') }}</div>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Admin Phone No</label>
                            <input type="text" class="form-control" value="{{@$row->phone}}" name="phone">
                            @if ($errors->has('phone'))
                                <div class="error">{{ $errors->first('phone') }}</div>
                            @endif
                        </div>
                        <div class="form-group">
                            <label >Select Test</label><br/>
                            <select name="active_test" class="form-control">
                                @forelse ($tests as $sample)
                                <option value="{{$sample->id}}" @if(@$row->active_test && $sample->id==$row->active_test) selected @endif>{{ $sample->name }}</option>
                                @empty
                                    <option value="">No Test</option>
                                @endforelse
                            </select>
                             @error('active_test')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label >Publish Status</label>
                            <select class="form-control" name="publish_st">
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                           @error('publish_st')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label >Site Logo</label>
                            <input type="file" class="form-control" name="site_logo">
                           @error('site_logo')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                        @if(@$row->site_logo)
                            <img style="width: 200px;" src="{{ asset('uploads/site_logo/'.$row->site_logo) }}">
                        @endif
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
            <!-- /.box -->
        </div>
        <!-- right column -->
        <div class="col-md-6">
                <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Accept Email</h3>
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form role="form" method="post" action="{{ route('admin-emailblock') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="box-body">
                        <div class="form-group">
                            <label for="">Email Pattern</label>
                            <input type="text" class="form-control" name="email_pattern" required >
                            @if ($errors->has('email_pattern'))
                                <div class="error">{{ $errors->first('address') }}</div>
                            @endif
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary">Add</button>
                        </div>
                </form>

                <!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                    @if($emailfilters->count())
                    <table class="table table-hover">
                        <tbody>
                            <tr>
                                <th>ID</th>
                                <th>Email Pattern</th>
                                <th>Delete</th>
                            </tr>
                            @foreach($emailfilters as $row)
                            <tr>
                                <td>{{++$loop->index}}</td>
                                <td>{{$row->email_pattern}}</td>
                                <td> <form action="{{route('admin-emailblock-delete',$row->id)}}" method="post">@csrf @method('delete') <button type="submit" value="Delete" class="btn btn-sm btn-danger"><i class="fa fa-recycle" ></i></button> </form></td>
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
    <div class="row">
        <!-- right column -->
        <div class="col-md-6">
                <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Quiz Eligibility</h3>
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form role="form" method="post" action="{{ route('admin-eligibility-test') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="box-body">
                        <div class="form-group">
                            <label for="">Test</label>
                            <select name="test" class="form-control">
                                @forelse ($tests as $test)
                                <option value="{{$test->id}}" >{{ $test->name }}</option>
                                @empty
                                <option value="">No Test</option>
                                @endforelse
                            </select>                            
                            @if ($errors->has('test'))
                                <div class="error">{{ $errors->first('test') }}</div>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="">Circle</label>
                            <select name="zone" class="form-control">
                                @forelse ($zones as $zone)
                                <option value="{{$zone->id}}" >{{ $zone->name }}</option>
                                @empty
                                <option value="">No Circle</option>
                                @endforelse
                            </select>                            
                            @if ($errors->has('zone'))
                                <div class="error">{{ $errors->first('zone') }}</div>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="">Eligible total users</label>
                            <input type="text" class="form-control" name="selected_users" required >
                            @if ($errors->has('selected_users'))
                                <div class="error">{{ $errors->first('selected_users') }}</div>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="">Next Activate Test</label>
                            <select name="activate_test" class="form-control">
                                @forelse ($tests as $test)
                                <option value="{{$test->id}}" >{{ $test->name }}</option>
                                @empty
                                <option value="">No Test</option>
                                @endforelse
                            </select>                            
                            @if ($errors->has('activate_test'))
                                <div class="error">{{ $errors->first('activate_test') }}</div>
                            @endif
                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary">Add</button>
                        </div>
                </form>

                <!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                    @if($eligibilitytests->count())
                    <table class="table table-hover">
                        <tbody>
                            <tr>
                                <th>Test</th>
                                <th>Zone</th>
                                <th>Eligible Users</th>
                                <th>Next Test</th>
                                <th>Delete</th>
                            </tr>
                            @foreach($eligibilitytests as $row)
                            <tr>
                            <td>{{$row->Test->name}}</td>
                            <td>{{$row->Zone->name}}</td>
                            <td>{{$row->selected_users}}</td>
                            <td>{{$row->ActivateTest->name}}</td>
                                <td> <form action="{{route('admin-eligibility-test-delete',$row->id)}}" method="post">@csrf @method('delete') <button type="submit" value="Delete" class="btn btn-sm btn-danger"><i class="fa fa-recycle" ></i></button> </form></td>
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
</section>
<!-- /.content -->
@endSection