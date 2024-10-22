@extends('layouts.web-master')
@section('title','Client Invoice')
@section('content')
    <form action="{{route("invoice.store",["client_id"=>$client->id])}}" onsubmit="" id="createInvoice" method="POST">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Generate Invoice</h5>
        </div>
        <div class="modal-body">
            @csrf
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{$client->name?? ''}}" disabled>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label>Passport</label>
                        <input type="text" name="passport" class="form-control" value="{{$client->passport??''}}"
                               disabled>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label>Travel Agency</label>
                        <select class="form-control" name="travel_agency_id" required>
                            <option value="">Select Travel Agency</option>
                            @foreach($travel_agencies as $travel_agency)
                                <option value="{{$travel_agency->id}}">{{$travel_agency->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label>Payment Method</label>
                        <select class="form-control" name="payment_method" required>
                            <option value="">Select Payment Method</option>
                            @foreach($paymentModes as $paymentMode)
                                <option value="{{ $paymentMode->id }}">{{ $paymentMode->mode }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="invoice_date" class="form-control" value="" required>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label>Total Payment</label>
                        <input type="number" step="0.01" name="total_amount" class="form-control" value="" required>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label>Paid Amount</label>
                        <input type="number" step="0.01" name="paid_amount" class="form-control" value="" required>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label>Transaction Id</label>
                        <input type="text" name="transaction_id" class="form-control" value="" >
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Create Invoice</button>
        </div>
    </form>
@endsection
