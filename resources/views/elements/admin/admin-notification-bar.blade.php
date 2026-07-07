@if(session()->has('message'))
<div class="alert alert-success alert-dismissable">
    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
    <h4><i class="fa fa-check-circle"></i> Success!</h4>
    <b>{{session('message')}}</b>
</div>
@endif

@if(session()->has('messageError'))
<div class="alert alert-danger alert-dismissable">
    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
    <h4><i class="fa fa-exclamation"></i> Failure!</h4>
    <b>{{session('messageError')}}</b>
</div>
@endif

@if(session()->has('messageWarn'))
<div class="alert alert-warning alert-dismissable">
    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
    <h4> <i class="fa fa-warning"></i>Warning!</h4>
    <b>{{session('messageWarn')}}</b>
</div>
@endif

@if(session()->has('messageInfo'))
<div class="alert alert-info alert-dismissable">
    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
    <h4><i class="fa fa-info-circle"></i> Info!</h4>
    <b>{{session('messageInfo')}}</b>
</div>
@endif