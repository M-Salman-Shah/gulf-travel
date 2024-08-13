<form action="javascript:void(0)" onsubmit="updatePartner({{$partner->id}})" id="updatePartnerForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Update Partner</h5>
    </div>
    <div class="modal-body">
        @method('PUT')
        @csrf
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $partner->name }}" required autofocus >
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{$partner->email}}" required>
        </div>
        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" class="form-control" value="{{$partner->address}}" required>
        </div>
        <div class="form-group">
            <label>Contact Number</label>
            <input type="number" name="contact" class="form-control" value="{{$partner->contact}}" required>
        </div>

    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Update Partner</button>
    </div>
</form>
