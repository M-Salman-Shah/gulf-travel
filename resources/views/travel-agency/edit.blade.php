<form action="javascript:void(0)" onsubmit="updateAgency({{$agency->id}})" id="updateAgencyForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Update Agency</h5>
    </div>
    <div class="modal-body">
        @method('PUT')
        @csrf
        <div class="form-group">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" class="form-control" value="{{ $agency->name }}" required>
        </div>

    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Update Agency</button>
    </div>
</form>
