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
                    <button type="button" class="btn btn-success" style="float: right;margin-right:1px;" data-toggle="modal" data-target="#leaderboardResultImportModal" >Upload Result</button>
                    <button type="button" class="btn btn-success" style="float: right;margin-right:1px;" data-toggle="modal" data-target="#leaderboarduploadImportModal" >Upload</button>
                    <!--<button type="button" class="btn btn-success" style="float: right;margin-right:1px;" data-toggle="modal" data-target="#changeCircleImportModal" >Change Circle</button>-->
                    <button type="button" class="btn btn-success" style="float: right;margin-right:1px;" data-toggle="modal" data-target="#leaderboarduploadExportModal" >Filter</button>
                </div>
                <!-- /.box-header -->
                <div class="box-body table-responsive no-padding" style="margin:10px;">
                      @if(count($result) > 0)
                      @foreach($result as $testwise)
                        <h3 class="btn-primary" style="padding:10px;">{{$testwise['test_title']}}</h3>
                        @foreach($testwise['zone'] as $zonewise)
                          <h5 class="btn-success" style="padding:10px;">{{$zonewise['zone_title']}}</h5>

                          <table id="cart" class="table table-hover table-condensed">
                            <thead>
                              <tr>
                                <th>NAME OF PLAYER 1</th>
                                <th>Email (PLAYER 1)</th>
                                <th>NAME OF PLAYER 2</th>
                                <th>Email (PLAYER 2)</th>
                                <th>SCORE</th>
                              </tr>
                            </thead>
                            <tbody>
                              @foreach($zonewise['leaderboards'] as $row)
                              <tr>
                                <td data-th="NAME OF PLAYER 1">
                                  <p>
                                    {{$row->Player_1_Name}}
                                  </p>	
                                </td>
                                <td data-th="NAME OF PLAYER 1">
                                  {{$row->Player_1_Email_ID}}	
                                </td>
                                <td class="actions" data-th="NAME OF PLAYER 2">
                                  <p>
                                    {{$row->Player_2_Name}} 
                                  </p>							
                                </td>
                                <td data-th="NAME OF PLAYER 2">
                                  {{$row->Player_2_Email_ID}}	
                                </td>
                                
                                <td data-th="SCORE"><p>{{$row->Score}}</p></td>
                              </tr>
                              @endforeach
                            </tbody>
                          </table>
                          
                        @endforeach
                      @endforeach
                    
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
<div class="modal fade" id="leaderboardResultImportModal" tabindex="-1" role="dialog" aria-labelledby="leaderboardResultImportModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="leaderboardResultImportModalLabel">Import Leaderboard Lists (Excel)</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form role="form" method="post" enctype="multipart/form-data" action="{{route('admin-leaderboardResult_import')}}">
       @csrf
      <div class="modal-body">
         <div class="form-group">
            <label for="">leaderboard Excel File</label>
            <input type="file" class="form-control" name="leaderboardResults_file">
            @error('leaderboardResults_file')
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
<div class="modal fade" id="changeCircleImportModal" tabindex="-1" role="dialog" aria-labelledby="changeCircleImportModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="changeCircleImportModalLabel">Change Circle (Excel)</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form role="form" method="post" enctype="multipart/form-data" action="{{route('admin-changecircle_import')}}">
       @csrf
      <div class="modal-body">
         <div class="form-group">
            <label for="">Circle Excel File</label>
            <input type="file" class="form-control" name="changecircle_file">
            @error('changecircle_file')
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
<div class="modal fade" id="leaderboarduploadExportModal" tabindex="-1" role="dialog" aria-labelledby="leaderboarduploadExportModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="leaderboarduploadExportModalLabel">Export Leaderboard Upload Lists (Excel)</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form role="form" method="post" enctype="multipart/form-data" action="{{route('admin-leaderboardupload_export')}}">
       @csrf
      <div class="modal-body">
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
        <button type="submit" name="download" value="download" class="btn btn-success">Download</button>
      </div>
      </form>
    </div>
  </div>
</div>

@endSection