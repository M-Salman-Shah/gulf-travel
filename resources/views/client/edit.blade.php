<form action="javascript:void(0)" onsubmit="updateClient({{$client->id??0}})" id="updateClientForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">{{$id?'Update':'Add'}} Client</h5>
    </div>
    <div class="modal-body">
        @csrf
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{$client->name?? ''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select name="gender" id="gender" class="form-control" required>
                        <option value="">Select Gender</option>
                        <option value="male" {{ $client->gender??'' == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ $client->gender??'' == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ $client->gender??'' == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" class="form-control" value="{{$client->dob??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="email" class="form-control" value="{{$client->email??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{$client->phone??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Father Name</label>
                    <input type="text" name="father_name" class="form-control" value="{{$client->father_name??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label >Company</label>
                    <select class="form-control" name="company_id" required>
                        @foreach($companies as $company)
                            <option {{$company->id==($client->company_id??0)?'selected':''}} value="{{$company->id}}">{{$company->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Id Card</label>
                    <input type="text" name="id_card" class="form-control" value="{{$client->id_card??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Passport</label>
                    <input type="text" name="passport" class="form-control" value="{{$client->passport??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Passport Type</label>
                    <select name="passport_type" class="form-control" required>
                        <option value="">Select Passport Type</option>
                        <option value="inside" {{ ($client->passport_type??'') == 'inside' ? 'selected' : '' }}>In Side</option>
                        <option value="outside" {{ ($client->passport_type??'') == 'outside' ? 'selected' : '' }}>Out Side</option>
                    </select>
                 </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Nationality</label>
                    <input type="text" name="nationality" class="form-control" value="{{$client->nationality??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Total Payment</label>
                    <input type="number" step="0.01" name="total_payment" class="form-control" value="{{$client->total_payment??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Paid</label>
                    <input type="number" step="0.01" name="paid" class="form-control" value="{{$client->paid??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="visa_expiry_date">Visa Expiry Date</label>
                    <input type="date" name="visa_expiry_date" class="form-control" value="{{$client->visa_expiry_date??''}}" id="visa_expiry_date">
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="sales_person">Sales Person</label>
                    <select name="sales_person" id="sales_person" class="form-control" required>
                        <option value="">Select a Sales Person</option>
                    @foreach($salesPerson as $person)
                            <option value="{{ $person->id }}"
                                    @if($person->id === $client?->sales_person_id ) selected @endif
                            >{{ $person->name }}</option>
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
