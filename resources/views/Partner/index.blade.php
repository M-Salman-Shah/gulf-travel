@extends('layouts.web-master')
@section('title','Company')
@section('content')

    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Partner</h5>
            </div>
            <div class=" card-body">
                <div class="text-end">
                    <button class="btn btn-primary my-3" onclick="showModal('#addPartnerModal')" style="margin: 5px">
                        Add Partner
                    </button>
                </div>
                <table class="table table-hover table-bordered  ">
                    <thead>
                    <tr>
                        <th>Sr#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Contact Number</th>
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
    <div class="modal fade" id="addPartnerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form action="javascript:void(0)" onsubmit="addPartner()" id="addPartnerForm" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Add Partner</h5>
                    </div>
                    <div class="modal-body">

                        @csrf
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="" required autofocus>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input id="email" type="email" name="email" class="form-control" value="" required>
                            <span id="email-error" style="color:red;display:none;">Email already exists</span>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" name="address" class="form-control" value=""  required>
                        </div>
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="number" name="contact" class="form-control" value="" required>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="submit-btn" disabled>Add Partner</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{--        edit modal --}}
    <div class="modal fade" id="updatePartnerModal" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

            </div>
        </div>
    </div>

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
                    <button type="button" class="btn btn-danger" onclick="confirmDeletePartner(this.value)" value="" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    <script>
        const showModal = (selector) => {    // here  "selector" is a variable stores id of the Model.
            $(selector).modal("show");
        }
        const getListing = () => {

            $.ajax({
                type: "GET",
                url: "{{ route('partnerListing') }}",
                data: {},
                success: function (resp) {
                    $("#listing").html(resp);
                },
                error: function (data) {
                    alert("Ajax Fail request")
                }
            });
        }

        const deletePartner = (id) => {
            $("#confirmDeleteModal #confirmDeleteBtn").val(id);
            $("#confirmDeleteModal").modal("show");
        }
        const confirmDeletePartner = (id) => {
            $.ajax({
                type: "DELETE",
                url: "{{ url('/') }}/partner/" + id + "/delete",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function (resp) {
                    $("#confirmDeleteModal").modal("hide");
                    // resp = JSON.parse(resp);
                    displayMessages(resp.message)
                    getListing();
                },
            });
        }

        const addPartner = () => {
            let form = $("#addPartnerForm");
            let formData = new FormData(form[0]);
            $.ajax({
                type: "post",
                url: "{{ url('/partner/store') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    resp = JSON.parse(resp);
                    $("#addPartnerModal").modal("hide");
                    $("#addPartnerForm")[0].reset();
                    displayMessages(resp.message);
                    getListing();
                },
            });

        }

        const editPartner = (id) => {
            $.ajax({
                type: "GET",
                url: "{{ url('/') }}/partner/" + id + "/edit",
                data: {},
                success: function (resp) {
                    $("#updatePartnerModal .modal-content").html(resp);
                    $("#updatePartnerModal").modal("show");
                },
            });
        }

        const updatePartner = (id) => {
            let form = $("#updatePartnerForm");
            let formData = new FormData(form[0]);
            $.ajax({
                type: "post",
                url: "{{ url('/') }}/partner/" + id + "/update",
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    resp = JSON.parse(resp);
                    $("#updatePartnerModal").modal("hide");
                    getListing();
                    displayMessages(resp.message);
                },
            });
        }

        $(document).ready(function () {
            getListing();
        });

        $(document).ready(function() {
            $('#email').focusout(function() {
                let email = $(this).val();

                $.ajax({
                    url: '{{route('checkPartnerEmail')}}',
                    method: 'POST',
                    data: {
                        email: email,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if(response.exists) {
                            $('#email-error').show();  // Show error message
                            $('#submit-btn').prop('disabled', true);  // Disable submit button
                        } else {
                            $('#email-error').hide();  // Hide error message
                            $('#submit-btn').prop('disabled', false); // Enable submit button
                        }
                    }
                });
            });
        });


    </script>
@endsection

