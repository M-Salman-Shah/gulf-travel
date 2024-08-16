<form action="javascript:void(0)" onsubmit="updateCompany({{$company->id??0}})" id="updateCompanyForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">{{$id?'Update':'Add'}} Company</h5>
    </div>
    <div class="modal-body">
        @method('PUT')
        @csrf
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $company->name??'' }}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{$company->email??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Contact</label>
                    <input type="number" name="contact" class="form-control" value="{{$company->contact??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="partners">Partners</label>
                    <select class="form-control  " name="partners[]" multiple="multiple" id="partners"  required>
                        @foreach($partners as $partner)
                            <option {{in_array($partner->id,$partnerIds)?'selected':''}} value="{{$partner->id}}">{{$partner->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>License</label>
                    <input type="file" name="license" class="form-control" >
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Establishment Card</label>
                    <input type="file" name="establishment_card" class="form-control" >
                </div>
            </div>

        </div>

    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save Partner</button>
    </div>
</form>
