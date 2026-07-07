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
                    <button type="button" class="btn btn-success" style="float: right;margin-right:1px;" data-toggle="modal" data-target="#questionImportModal" >Upload</button>
                    <button type="button" class="btn btn-success" style="float: right;margin-right:1px;" data-toggle="modal" data-target="#questionExportModal" >Filter</button>
                    <button type="button" class="btn btn-success" style="float: right;margin-right:1px;" onclick="location.href='{{route('admin-questions.create')}}';">Add</button>
                </div>
                <!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                    @if($result->count())
                    <table class="table table-hover">
                        <tbody>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Test</th>
                                <th>Type</th>
                                <th>Date</th>
                                
                                 <th>Action</th>
                                <th>Delete</th>
                            </tr>                    
                            @foreach($result as $row)
                            <tr>
                                <td>{{++$loop->index}}</td>
                                <td>
                                  {{$row->name}}
                                  @if($row->questionImage($row->id))
                                  <br>
                                  <img src="{{asset('uploads/quiz').'/'.$row->questionImage($row->id)}}" style="width:200px;">
                                  @endif
                                </td>
                                <td>@if($row->test) {{$row->test->name}} @endif</td>
                                <td>{{$row->quizTypeTitle($row->quiz_type_id)}} </td>
                                <td>{{date('d-m-Y', strtotime($row->created_at))}}</td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Action Menu">
                                        <a title="Edit" href="{{route('admin-questions.edit',$row->id)}}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                                    </div>
                                </td>
                                <td> <form action="{{route('admin-questions.destroy',$row)}}" method="post">@csrf @method('delete') <button type="submit" value="Delete" class="btn btn-sm btn-danger"><i class="fa fa-recycle" ></i></button> </form></td>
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

<!-- Modal -->
<div class="modal fade" id="questionImportModal" tabindex="-1" role="dialog" aria-labelledby="questionImportModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="questionImportModalLabel">Import Question Lists (Excel)</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form role="form" method="post" enctype="multipart/form-data" action="{{route('admin-question_import')}}">
       @csrf
      <div class="modal-body">
         <div class="form-group">
            <label for="">Questions Excel File</label>
            <input type="file" class="form-control" name="questions_file">
            @error('questions_file')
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
<div class="modal fade" id="questionExportModal" tabindex="-1" role="dialog" aria-labelledby="questionExportModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="questionExportModalLabel">Export Question Lists (Excel)</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form role="form" method="post" enctype="multipart/form-data" action="{{route('admin-question_export')}}">
       @csrf
      <div class="modal-body">
          <div class="form-group">
            <label for="">Test</label>
            <select class="form-control" name="test" id="">
            <option></option>
              @foreach($tests as $key=>$test)
              <option value="{{$test->id}}" >{{$test->name}} </option>
              @endforeach
            </select>
          </div> 
          <div class="form-group">
            <label for="">Quiz Type</label>
            <select class="form-control" name="quiz_type" id="">
            <option></option>
            @foreach($quiztypes as $key=>$quiztype)
                @if($quiztype->id == 1)
                <option value="{{$quiztype->id}}">{{$quiztype->title}}</option>
                @endif
            @endforeach
            </select>
          </div>        
         <div class="form-group">
            <label for="">Start Date</label>
            <input type="date" class="form-control" name="start_date">
            @error('start_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
         <div class="form-group">
            <label for="">End Date</label>
            <input type="date" class="form-control" name="end_date">
            @error('end_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="">Number of Questions</label>
            <select class="form-control" name="rows" id="">
            <option></option>
            @foreach($resultRows as $rows)
                <option value="{{$rows['skip']}}">{{$rows['skip']}} - {{$rows['upto']}}</option>
            @endforeach
            </select>
            <!-- <input type="number" class="form-control" name="rows"> -->
            @error('rows')
                <div class="error">{{ $message }}</div>
            @enderror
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