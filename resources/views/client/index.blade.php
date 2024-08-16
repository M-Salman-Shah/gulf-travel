@extends('layouts.web-master')
@section('title','Client')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Clients</h5>
            </div>
            <div class=" card-body">
                <div class="text-end">
                    <button onclick="editClient(0)" class="btn btn-primary my-3" style="margin: 5px">
                        Add New Client
                    </button>
                </div>
                <table class="table table-hover table-bordered  ">
                    <thead>
                    <tr>
                        <th>Sr#</th>
                        <th>Name</th>
                        <th>Father Name</th>
                        <th>Email</th>
                        <th>Passport</th>
                        <th>Contact</th>
                        <th>D-O-B</th>
                        <th>Gender</th>
                        <th>Company</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody id="listing">

                    </tbody>
                </table>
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
