    <form action="javascript:void(0)" onsubmit="updateUser({{$user->id??0}})" id="updateUserForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">{{$id?'Update':'add'}} User</h5>
    </div>
    <div class="modal-body">
        @csrf
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input id="name" type="text" name="name" class="form-control" value="{{$user->name?? ''}}" required>
                </div>
            </div>

            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" class="form-control" value="{{$user->email??''}}" required>
                </div>
            </div>

            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" class="form-control" value="" placeholder="{{$id?'Type new password if you want to change it':'Type new password'}}">
                </div>
            </div>

            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" class="form-control">
                        <option value="" >Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}"
                                    @if(in_array($role->name,$userRoles))
                                        selected
                                @endif
                            >{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

    </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form>

