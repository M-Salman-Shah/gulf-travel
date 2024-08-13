<form action="javascript:void(0)" onsubmit="updateRoll({{$roll->id??0}})" id="updateRollsForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">{{$id?'Update':'add'}} Roll</h5>
    </div>
    <div class="modal-body">
        @csrf
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="roll" >Roll Name</label>
                    <input id="roll" type="text" name="roll" class="form-control" value="{{$roll->roll?? ''}}" required>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </div>
</form>
