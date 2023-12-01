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

                <div class="">
                    <h5 class="m-5 text-center">Update Files</h5>
                    <form action="javascript:void(0)" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                                <label>ID Card:</label>
                            </div>
                            <div class="col-md-8 col-sm-12 form-group my-1">
                                    <input type="file" name="id_card" class="form-control">
                            </div>
                            <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                                <label>Photo:</label>
                            </div>
                            <div class="col-md-8 col-sm-12 form-group my-1">
                                    <input type="file" name="image" class="form-control" >
                            </div>
                            <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                                <label>Tour Visa:</label>
                            </div>
                            <div class="col-md-8 col-sm-12 form-group my-1">
                                    <input type="file" name="tour_visa" class="form-control" >
                            </div>
                            <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                                <label>Resident Visa:</label>
                            </div>
                            <div class="col-md-8 col-sm-12 form-group my-1">
                                <div class="form-group">
                                    <input type="file" name="resident_visa" class="form-control" >
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                                <label>MD:</label>
                            </div>
                            <div class="col-md-8 col-sm-12 form-group my-1">
                                <div class="form-group">
                                    <input type="file" name="md" class="form-control" >
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                                <label>MD:</label>
                            </div>
                            <div class="col-md-8 col-sm-12 form-group my-1">
                                <div class="form-group">
                                    <input type="file" name="md" class="form-control" >
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                                <label>ST:</label>
                            </div>
                            <div class="col-md-8 col-sm-12 form-group my-1">
                                <div class="form-group">
                                    <input type="file" name="st" class="form-control" >
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                                <label>Labour Card:</label>
                            </div>
                            <div class="col-md-8 col-sm-12 form-group my-1">
                                <div class="form-group">
                                    <input type="file" name="labour_card" class="form-control" >
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                                <label>Medical ID:</label>
                            </div>
                            <div class="col-md-8 col-sm-12 form-group my-1">
                                <div class="form-group">
                                    <input type="file" name="medical_id" class="form-control" >
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                                <label>Emirates ID:</label>
                            </div>
                            <div class="col-md-8 col-sm-12 form-group my-1">
                                <div class="form-group">
                                    <input type="file" name="emirates_id" class="form-control" >
                                </div>
                            </div>


                            <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                                <label>Degree:</label>
                            </div>
                            <div class="col-md-8 col-sm-12 form-group my-1">
                                <div class="form-group">
                                    <input type="file" name="degree" class="form-control" >
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                                <label>Visa Stamping Date:</label>
                            </div>
                            <div class="col-md-8 col-sm-12 form-group my-1">
                                <div class="form-group">
                                    <input type="file" name="visa_stamping_date" class="form-control" >
                                </div>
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
    <div class="modal fade" id="updateClientModal" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content"></div>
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

        const getListing = () => {
            $.ajax({
                type: "GET",
                url: "{{ route('clientListing') }}",
                data: {},
                success: function (resp) {
                    $("#listing").html(resp);
                },
            });
        }

        const editClient = (id) => {
            console.log(id);
            $.ajax({
                type: "GET",
                url: "{{ url('/')}}/client/" + id + "/edit",
                success: function (resp) {
                    $("#updateClientModal .modal-content").html(resp);
                    $("#updateClientModal").modal("show");
                },
            });
        }

        const updateClient = (id) => {
            let form = $("#updateClientForm");
            let formData = new FormData(form[0]);
            $.ajax({
                type: "post",
                url: "{{ url('/')}}/client/" + id + "/update",
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    resp = JSON.parse(resp);
                    displayMessages(resp.message);
                    $("#updateClientModal").modal("hide");
                    getListing();
                },
            });
        }

        const deleteClient = (id) => {
            $("#confirmDeleteModal #confirmDeleteBtn").val(id);
            $("#confirmDeleteModal").modal("show");
        }
        const confirmDeleteClient = (id) => {
            $.ajax({
                type: "DELETE",
                url: "{{ url('/') }}/client/" + id + "/delete",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function (resp) {
                    $("#confirmDeleteModal").modal("hide");
                    displayMessages(resp.message)
                    getListing();
                },
            });
        }


        $(document).ready(function () {
            getListing();
        })
    </script>
@endsection
