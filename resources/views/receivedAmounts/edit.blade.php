<form action="javascript:void(0)" onsubmit="updateReceivedAmount({{$receivedAmount->id??0}})" id="updateReceivedAmountsForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">{{$receivedAmount?->id?'Update':'Add'}} Received Amount</h5>
    </div>
    <div class="modal-body">
        @csrf
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
{{--                    <input id="id" type="hidden" name="id" class="form-control" value="{{$receivedAmount->id?? ''}}" >--}}
                    <input id="id" type="hidden" name="id"
                           class="form-control"
                           value="{{ $receivedAmount->id ?? 0 }}">

                    <label for="amount" >Amount:</label>
                    <input id="amount" type="number" name="amount" class="form-control" value="{{$receivedAmount->amount?? ''}}" required>
                    <label for="date" >Date:</label>
                    <input id="date" type="date" name="date" class="form-control" value="{{$receivedAmount->date?? ''}}" required>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </div>
</form>
