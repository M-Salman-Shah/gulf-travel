<form action="javascript:void(0)"  id="updateClientForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">{{$id?'Update':'Add'}} Client</h5>
    </div>
    <div class="modal-body">
        @csrf
        <input type="hidden" id="client_id" value="{{$client->id??0}}" >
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
                    <label for="dob">Date of Birth</label>
                    <input type="date" name="dob" id="dob" class="form-control" value="{{$client->dob??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" class="form-control" value="{{$client->email??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" class="form-control" value="{{$client->phone??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="father_name">Father Name</label>
                    <input type="text" id="father_name" name="father_name" class="form-control" value="{{$client->father_name??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="company_id">Company</label>
                    <select class="form-control" id="company_id" name="company_id">
                        <option value="">Select Company</option>
                        @foreach($companies as $company)
                            <option {{$company->id==($client->company_id??0)?'selected':''}} value="{{$company->id}}">{{$company->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="id_card">ID Card</label>
                    <input type="text" id="id_card" name="id_card" class="form-control" value="{{$client->id_card??''}}">
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="passport">Passport</label>
                    <input type="text" id="passport" name="passport" class="form-control" value="{{$client->passport??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="passport_type">Passport Type</label>
                    <select id="passport_type" name="passport_type" class="form-control" required>
                        <option value="">Select Passport Type</option>
                        <option value="inside" {{ ($client->passport_type??'') == 'inside' ? 'selected' : '' }}>In Side</option>
                        <option value="outside" {{ ($client->passport_type??'') == 'outside' ? 'selected' : '' }}>Out Side</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="nationality">Nationality</label>
                    <input type="text" id="nationality" name="nationality" class="form-control" value="{{$client->nationality??''}}" required>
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
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="travel_agency">Travel Agency</label>
                    <select class="form-control" name="travel_agency_id" id="travel_agency" required>
                        <option value="">Select Travel Agency</option>
                        @foreach($travelAgencies as $travelAgency)
                            <option
                                @if($previousTravelAgency?->id == $travelAgency->id)
                                    selected
                                @endif
                                value="{{$travelAgency->id}}"
                            >
                                {{$travelAgency->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="service_type_id">Service Type</label>
                    <select name="service_type_id" id="service_type_id" class="form-control">
                        <option value="">Select Service Type</option>
                        @foreach($serviceTypes as $serviceType)
                            <option value="{{ $serviceType->id }}" {{ $serviceType->id == ($client->service_type_id ?? '') ? 'selected' : '' }}>
                                {{ $serviceType->name }}
                            </option>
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
