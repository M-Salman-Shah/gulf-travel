<form action="javascript:void(0)" onsubmit="updatePermission({{$permission->id??0}})" id="updatePermissionsForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">{{$id?'Update':'add'}} Permission</h5>
    </div>
    <div class="modal-body">
        @csrf
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="permission" >Permission Name</label>
                    <input id="permission" type="text" name="permission" class="form-control" value="{{$permission->permission?? ''}}" required>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </div>
</form>
