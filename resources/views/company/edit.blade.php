<form action="javascript:void(0)" onsubmit="updateCompany({{$company->id??0}})" id="updateCompanyForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">{{$id?'Update':'add'}} Company</h5>
    </div>
    <div class="modal-body">
        @method('PUT')
        @csrf
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $company->name??'' }}">
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="email" class="form-control" value="{{$company->email??''}}">
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label>Contact</label>
                    <input type="text" name="contact" class="form-control" value="{{$company->contact??''}}">
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="form-group">
                    <label for="partners">Partners</label>
                    <select class="form-control  " name="partners[]" multiple="multiple" id="partners" >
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
        <button type="submit" class="btn btn-primary">Update Partner</button>
    </div>
</form>
