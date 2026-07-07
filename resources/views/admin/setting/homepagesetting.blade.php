@extends('admin.layout.admin')
@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>Homepage Setting
        <!-- <small></small> -->
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{route('admin-dashboard')}}"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Homepage Setting</li>
    </ol>
</section>
<!-- Main content -->
<section class="content">
     @if(Session::has('success'))
        <div class="callout callout-success"><p>{{ Session::get('success') }}</p></div>
    @endif
    <div class="row">
    <!-- left column -->
        <div class="col-md-8">
            <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Homepage Setting</h3>
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form role="form" method="post" action="" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <div class="box-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Banner Content</label>
                            <input type="text" class="form-control" placeholder="" value="{{@$row->banner_content}}" name="banner_content">
                            @if ($errors->has('banner_content'))
                                <div class="error">{{ $errors->first('banner_content') }}</div>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Banner Image</label>
                            <input type="file" class="form-control" name="banner_image">
                            @if ($errors->has('banner_image'))
                                <div class="error">{{ $errors->first('banner_image') }}</div>
                            @endif
                        </div>
                        @if(@$row->banner_image)
                            <img style="width: 200px;" src="{{ asset('public/uploads/banner_image/'.$row->banner_image) }}">
                        @endif
                        <div class="form-group">
                            <label for="exampleInputEmail1">How it works</label>
                            <textarea class="form-control" name="description">{{@$row->how_it_work}}</textarea>
                            @if ($errors->has('how_it_work'))
                                <div class="error">{{ $errors->first('how_it_work') }}</div>
                            @endif
                        </div>
                    </div>
                    <!-- /.box-body -->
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