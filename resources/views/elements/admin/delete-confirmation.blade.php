<div class="modal modal-danger fade" id="modal-danger-{{$resource}}-{{$id}}">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">Delete {{ucwords($resource)}}!</span></button>
                <h4 class="modal-title"></h4>
            </div>
            <div class="modal-body">
                <p>Do You realy want to delete {{ucwords($resource)}}?</p>
            </div>
            <div class="modal-footer">
                <form action="{{route("{$ns}{$resource}.destroy",['id' => $id])}}" method="post"> 
                    {{ method_field('DELETE') }}
                    {{csrf_field()}}
                    <button type="button" class="btn btn-outline pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-outline">Delete</button>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>