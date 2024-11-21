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
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $company->name??'' }}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{$company->email??''}}" required>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="contact">Contact</label>
                    <input type="number" name="contact" id="contact" class="form-control" value="{{$company->contact??''}}" required>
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
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>EJARI</label>
                    <input type="file" name="EJARI" class="form-control" >
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>MEMORANDUM</label>
                    <input type="file" name="MEMORANDUM" class="form-control" >
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>LOCAL PASSPORT</label>
                    <input type="file" name="LocalPassport" class="form-control" >
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>LOCAL ID</label>
                    <input type="file" name="LocalID" class="form-control" >
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>PARTNER PASSPORT</label>
                    <input type="file" name="PartnerPassport" class="form-control" >
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>PARTNER ID</label>
                    <input type="file" name="PartnerID" class="form-control" >
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>PARTNER PASSPORT 2</label>
                    <input type="file" name="PartnerPassport2" class="form-control" >
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>PARTNER ID 2</label>
                    <input type="file" name="PartnerID2" class="form-control" >
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form>
