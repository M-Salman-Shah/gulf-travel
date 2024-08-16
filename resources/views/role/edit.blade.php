<form action="javascript:void(0)" onsubmit="updateRole({{$role->id??0}})" id="updateRolesForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">{{$id?'Update':'add'}} Role</h5>
    </div>
    <div class="modal-body">
        @csrf
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="name" >Role Name</label>
                    <input id="name" type="text" name="name" class="form-control" value="{{$role->name?? ''}}" required>

                    <label for="guard_name" >Guard Name</label>
                    <input id="guard_name" type="text" name="guard_name" class="form-control" value="{{$role->guard_name?? ''}}" required>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </div>
</form>
