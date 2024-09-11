    <form action="{{route("updateInvoice",["invoice_id"=>$invoice->id])}}" id="createInvoice" method="GET">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Generate Invoice</h5>
        </div>
        <div class="modal-body">
            @csrf
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" class="form-control" value="{{$client->name?? ''}}" id="name" disabled>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="passport">Passport</label>
                        <input type="text" name="passport" class="form-control" value="{{$client->passport??''}}"
                             id="passport"  disabled>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="travel_agency">Travel Agency</label>
                        <select class="form-control" name="travel_agency_id" id="travel_agency" required>
{{--                            <option value="{{ $pervious_travel_agency->id }}" >{{ $pervious_travel_agency->name }}</option>--}}
                            @foreach($travel_agencies as $travel_agency)
                                <option
                                    @if($previous_travel_agency->id = $travel_agency->id)
                                        selected
                                    @endif
                                    value="{{$travel_agency->id}}"
                                >
                                    {{$travel_agency->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="totalPayment">Total Payment</label>
                        <input type="number" step="0.01" name="total_amount" class="form-control"
                              id="totalPayment" value="{{ $invoice->total_amount }}" required>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" name="invoice_date" class="form-control"
                              id="date" value="{{ $invoice->invoice_date }}" required>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Update Invoice</button>
        </div>
    </form>
