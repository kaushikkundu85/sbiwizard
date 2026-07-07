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
                    <button type="button" class="btn btn-success" style="float: right;margin-right:1px;" data-toggle="modal" data-target="#leaderboardExportModal" >Filter</button>
                </div>
                <!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                    @if($result->count())
                    <table class="table table-hover">
                        <tbody>
                            <tr>
                                <th>Test</th>
                                <th>Zone</th>
                                <th>IIBF Membership Number</th>
                                <th>Employee Code Number</th>
                                <th>NAME OF PLAYER 1</th>
                                <th>Email (PLAYER 1)</th>
                                <th>NAME OF PLAYER 2</th>
                                <th>Email (PLAYER 2)</th>
                                <th>SCORE</th>
                                <th>TIMER (second)</th>
                            </tr>
                            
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

<!-- Modal -->
<div class="modal fade" id="leaderboarduploadImportModal" tabindex="-1" role="dialog" aria-labelledby="leaderboarduploadImportModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="leaderboarduploadImportModalLabel">Import Leaderboard Lists (Excel)</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form role="form" method="post" enctype="multipart/form-data" action="{{route('admin-leaderboardupload_import')}}">
       @csrf
      <div class="modal-body">
         <div class="form-group">
            <label for="">leaderboard Excel File</label>
            <input type="file" class="form-control" name="leaderboarduploads_file">
            @error('leaderboarduploads_file')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success">Upload</button>
      </div>
      </form>
    </div>
  </div>
</div>


<!-- Modal -->
<div class="modal fade" id="leaderboardExportModal" tabindex="-1" role="dialog" aria-labelledby="leaderboardExportModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="leaderboardExportModalLabel">Export Leaderboard Lists (Excel)</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form role="form" method="post" enctype="multipart/form-data" action="{{route('admin-leaderboard_export')}}">
       @csrf
      <div class="modal-body">
          <div class="form-group">
            <label for="">Test</label>
            <select class="form-control" name="test">
                <option></option>
                @foreach($tests as $key=>$test)
                    <option value="{{$test->id}}" @if(old('test')===$test->id) selected @endif>{{$test->name}}</option>
                @endforeach
            </select>
            @error('test')
                <div class="error">{{ $message }}</div>
            @enderror
          </div>
         <div class="form-group">
            <label for="">Zone</label>
            <select class="form-control" name="zone">
                <option></option>
                @foreach($zones as $key=>$zone)
                    <option value="{{$zone->id}}" @if(old('zone')===$zone->id) selected @endif>{{$zone->name}}</option>
                @endforeach
            </select>
            @error('zone')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="">Number of Leaderboards</label>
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
            @error('type')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" name="submit" value="submit" class="btn btn-success">Submit</button>
        <button type="submit" name="download" value="download" class="btn btn-success">Download</button>
      </div>
      </form>
    </div>
  </div>
</div>
@endSection