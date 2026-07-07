@extends('admin.layout.admin')
@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Dashboard
        <small>Control panel</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
    </ol>
</section>

<!-- Main content -->
<section class="content">

<!-- Small boxes (Stat box) -->
<div class="row">
  <div class="col-lg-3 col-xs-6">
    <!-- small box -->
    <div class="small-box bg-red">
      <div class="inner">
        <h3>{{$result['tests']}}</h3>

        <p>Test</p>
      </div>
      <div class="icon">
        <i class="fa fa-shopping-cart"></i>
      </div>
      <a href="{{route('admin-tests.index')}}" class="small-box-footer">
        More info <i class="fa fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
  <!-- ./col -->
 <div class="col-lg-3 col-xs-6">
    <!-- small box -->
    <div class="small-box bg-green">
      <div class="inner">
        <h3>{{$result['users']}}</h3>

        <p>Users P:{{$userp}}   U:{{$result['users']-$userp}}</p>
         
      </div>
      <div class="icon">
        <i class="fa fa-shopping-cart"></i>
      </div>
      <a href="{{route('admin-users.index')}}" class="small-box-footer">
        More info <i class="fa fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
  <div class="col-lg-3 col-xs-6">
    <!-- small box -->
    <div class="small-box bg-yellow">
      <div class="inner">
        <h3>{{$result['questions']}}</h3>

        <p>Questions</p>
      </div>
      <div class="icon">
        <i class="fa fa-shopping-cart"></i>
      </div>
      <a href="{{route('admin-questions.index')}}" class="small-box-footer">
        More info <i class="fa fa-arrow-circle-right"></i>
      </a>
    </div>
  </div>
 

</div>
    <style type="text/css">
    	.small-box>.small-box-footer {
    		    width: 32%;
            float: left;
           margin: 5px 2px;
    	}
    	.small-box.bg-aqua {
    		    width: 100%;
    float: left;
    padding-bottom: 10px;

    	}

    	.small-box p {
    font-size: 18px;
    margin: 10px 0;
    font-weight: 600;
}
    </style>

</section>
<!-- /.content -->
@endSection