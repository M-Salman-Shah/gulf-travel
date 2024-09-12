<form action="javascript:void(0)" onsubmit="updatePayment({{$payment->id??0}})" id="updatePaymentsForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">{{$id?'Update':'Add'}} Payment</h5>
    </div>
    <div class="modal-body">
        @csrf
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <input id="id" type="hidden" name="id" class="form-control" value="{{$payment->id?? ''}}" >
                    <label for="amount" >Amount</label>
                    <input id="amount" type="number" name="amount" class="form-control" value="{{$payment->amount?? ''}}" required>
                    <label for="payment_mode" >Payment Mode</label>
                    <select id="payment_mode" class="form-control" name="payment_mode_id" required>
                        <option value="">Please Select Payment Mode</option> $payment->payment_mode_id
                        @foreach($paymentModes as $paymentMode)
                            <option @if($payment->payment_mode_id =  $paymentMode->id  ) selected @endif
                                value="{{ $paymentMode->id }}">{{ $paymentMode->mode }}</option>
                        @endforeach
                    </select>
{{--                    <input id="payment_mode" type="text" name="payment_mode" class="form-control" value="{{$payment->payment_mode?? ''}}" required>--}}
                    <label for="transaction_id" >Transaction Id</label>
                    <input id="transaction_id" type="text" name="transaction_id" class="form-control" value="{{$payment->transaction_id?? ''}}" required>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </div>
</form>
