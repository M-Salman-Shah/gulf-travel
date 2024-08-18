@extends('layouts.web-master')
@section('title','Client Details')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Clients Details</h5>
            </div>
            <div class=" card-body">
                <table class="table table-striped table-bordered">
                    <tr>
                        <th>Name</th>
                        <td>{{$client->name}}</td>
                        <th>Father Name</th>
                        <td>{{$client->father_name}}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{$client->email}}</td>
                        <th>Passport</th>
                        <td>{{$client->passport}}</td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td>{{$client->phone}}</td>
                        <th>Date of Birth</th>
                        <td>{{$client->dob}}</td>
                    </tr>
                    <tr>
                        <th>Gender</th>
                        <td>{{$client->gender}}</td>
                        <th>Company</th>
                        <td>{{$client->company->name}}</td>
                    </tr>
                </table>
                <div class="card-header">

                    <h5>Documents Details</h5>
                </div>
                <table class="table table-striped table-bordered">
                    <tr>
                        <th>ID card</th>
                        <td>{{$client->id_card_file}}</td>
                        <td><button onclick="showForm()">Edit</button></td>

                        <th>Photo</th>
                        <td>{{$client->image}}</td>
                        <td><button onclick="showForm()">Edit</button></td>
                    </tr>
                    <tr>
                        <th>Tour Visa</th>
                        <td>{{$client->tour_visa}}</td>
                        <th>Passport</th>
                        <td>{{$client->passport}}</td>
                    </tr>
                    <tr>
                        <th>Resident Visa</th>
                        <td>{{$client->resident_visa}}</td>
                        <th>MD</th>
                        <td>{{$client->md}}</td>
                    </tr>
                    <tr>
                        <th>MD</th>
                        <td>{{$client->md}}</td>
                        <th>ST</th>
                        <td>{{$client->st}}</td>
                    </tr>
                    <tr>
                        <th>Labour Card</th>
                        <td>{{$client->labour_card}}</td>
                        <th>Medical ID</th>
                        <td>{{$client->medical_id}}</td>
                    </tr>
                    <tr>
                        <th>Emirates ID</th>
                        <td>{{$client->emirates_id}}</td>
                        <th>Degree</th>
                        <td>{{$client->degree}}</td>
                    </tr>
                    <tr>
                        <th>Visa Stamping Date</th>
                        <td>{{$client->visa_stamping}}</td>
                        <th>Degree</th>
                        <td>{{$client->degree}}</td>
                    </tr>
                </table>

                <div class="">
                    <h5 class="m-5 text-center">Update Files</h5>
                    <form action="/client/{{$client->id}}/file-upload"
{{--                          onsubmit="uploadFile({{$client->id??0}})" --}}
                          id="uploadFileForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                                <label for="id_card">ID Card:</label>
                            </div>
                            <div class="col-md-8 col-sm-12 form-group my-1">
                                    <input type="file" id="id_card" name="id_card" class="form-control">
                            </div>
                        </div>
                        <div class="col-12 m-5 text-center">
                            <button type="submit" class="btn btn-lg btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="updateDocumentModal" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <form action="/client/{{$client->id}}/file-upload"
                      id="uploadFileForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                            <label for="id_card">ID Card</label>
                        </div>
                        <div class="col-md-8 col-sm-12 form-group my-1">
                            <input type="file" id="id_card" name="id_card" class="form-control">
                        </div>
                    </div>
                    <div class="col-12 m-5 text-center">
                        <button type="submit" class="btn btn-lg btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Confirm Delete Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" onclick="confirmDeleteClient(this.value)" value=""
                            id="confirmDeleteBtn">Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    <script>
        function showForm() {

            $("#updateDocumentModal").modal("show");
        }

        const uploadFile = (id) => {
            let form = document.getElementById("uploadFileForm") ;
            // let form = $("#uploadFileForm");
            let formData = new FormData(form);
            $.ajax({
                type: "post",
                url: "{{ url('/')}}/client/" + id + "/file-upload",
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    resp = JSON.parse(resp)
                    displayMessages(resp.message);
                },
            })};


        {{--const getListing = () => {--}}
        {{--    $.ajax({--}}
        {{--        type: "GET",--}}
        {{--        url: "{{ route('clientListing') }}",--}}
        {{--        data: {},--}}
        {{--        success: function (resp) {--}}
        {{--            $("#listing").html(resp);--}}
        {{--        },--}}
        {{--    });--}}
        {{--}--}}

        {{--const editClient = (id) => {--}}
        {{--    console.log(id);--}}
        {{--    $.ajax({--}}
        {{--        type: "GET",--}}
        {{--        url: "{{ url('/')}}/client/" + id + "/edit",--}}
        {{--        success: function (resp) {--}}
        {{--            $("#updateClientModal .modal-content").html(resp);--}}
        {{--            $("#updateClientModal").modal("show");--}}
        {{--        },--}}
        {{--    });--}}
        {{--}--}}

        {{--const updateClient = (id) => {--}}
        {{--    let form = $("#updateClientForm");--}}
        {{--    let formData = new FormData(form[0]);--}}
        {{--    $.ajax({--}}
        {{--        type: "post",--}}
        {{--        url: "{{ url('/')}}/client/" + id + "/update",--}}
        {{--        data: formData,--}}
        {{--        processData: false,--}}
        {{--        contentType: false,--}}
        {{--        success: function (resp) {--}}
        {{--            resp = JSON.parse(resp);--}}
        {{--            displayMessages(resp.message);--}}
        {{--            $("#updateClientModal").modal("hide");--}}
        {{--            getListing();--}}
        {{--        },--}}
        {{--    });--}}

        // const deleteClient = (id) => {
        //     $("#confirmDeleteModal #confirmDeleteBtn").val(id);
        //     $("#confirmDeleteModal").modal("show");
        // }
        {{--const confirmDeleteClient = (id) => {--}}
        {{--    $.ajax({--}}
        {{--        type: "DELETE",--}}
        {{--        url: "{{ url('/') }}/client/" + id + "/delete",--}}
        {{--        data: {--}}
        {{--            _token: "{{ csrf_token() }}"--}}
        {{--        },--}}
        {{--        dataType: 'json',--}}
        {{--        success: function (resp) {--}}
        {{--            $("#confirmDeleteModal").modal("hide");--}}
        {{--            displayMessages(resp.message)--}}
        {{--            getListing();--}}
        {{--        },--}}
        {{--    });--}}
        {{--}--}}
        // $(document).ready(function () {
        //     getListing();
        // })


    </script>
@endsection
