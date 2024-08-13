<form action="javascript:void(0)" onsubmit="updateUser({{$user->id??0}})" id="updateUserForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">{{$id?'Update':'add'}} User</h5>
    </div>
    <div class="modal-body">
        @csrf
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{$user->name?? ''}}" required>
                </div>
            </div>

            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{$user->email??''}}" required>
                </div>
            </div>


            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" value="{{$user->passwod??''}}">
                </div>
            </div>
        </div>

    </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form>

