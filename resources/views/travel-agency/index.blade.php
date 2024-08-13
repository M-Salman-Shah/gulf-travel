@extends('layouts.web-master')
@section('title','Travel Agencies')
@section('content')

    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Travel Agencies</h5>
            </div>
            <div class=" card-body">
                <div class="text-end">
                    <button class="btn btn-primary my-3" onclick="showModal('#addTravelAgencyModal')" style="margin: 5px">
                        Add Travel Agencies
                    </button>
                </div>
                <table class="table table-hover table-bordered  ">
                    <thead>
                    <tr>
                        <th>Sr#</th>
                        <th>Name</th>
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
    <div class="modal fade" id="addTravelAgencyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form action="javascript:void(0)" onsubmit="addTravelAgency()" id="addTravelAgencyForm" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Add Travel Agency</h5>
                    </div>
                    <div class="modal-body">
                        @csrf
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input id="name" type="text" name="name" class="form-control" value="">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add Travel Agency</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{--        edit modal --}}
    <div class="modal fade" id="updateAgencyModal" tabindex="-1" role="dialog"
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
                    <button type="button" class="btn btn-danger" onclick="confirmDeleteAgency(this.value)" value="" id="confirmDeleteBtn">Delete</button>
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
                url: "{{ route('travelAgencyListing') }}",
                data: {},
                success: function (resp) {
                    $("#listing").html(resp);
                },
                error: function () {
                    alert("Ajax Fail request")
                }
            });
        }

        const deleteAgency = (id) => {
            $("#confirmDeleteModal #confirmDeleteBtn").val(id);
            $("#confirmDeleteModal").modal("show");
        }
        const confirmDeleteAgency = (id) => {
            $.ajax({
                type: "DELETE",
                url: "{{ url('/') }}/travel-agency/" + id + "/delete",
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

        const addTravelAgency = () => {
            let form = $("#addTravelAgencyForm");
            let formData = new FormData(form[0]);
            $.ajax({
                type: "post",
                url: "{{ url('/travel-agency/store') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    resp = JSON.parse(resp);
                    $("#addTravelAgencyModal").modal("hide");
                    $("#addTravelAgencyForm")[0].reset();
                    displayMessages(resp.message);
                    getListing();
                },
            });

        }

        const editAgency = (id) => {
            $.ajax({
                type: "GET",
                url: "{{ url('/') }}/travel-agency/" + id + "/edit",
                data: {},
                success: function (resp) {
                    $("#updateAgencyModal .modal-content").html(resp);
                    $("#updateAgencyModal").modal("show");
                },
            });
        }

        const updateAgency = (id) => {
            let form = $("#updateAgencyForm");
            let formData = new FormData(form[0]);
            $.ajax({
                type: "post",
                url: "{{ url('/') }}/travel-agency/" + id + "/update",
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    resp = JSON.parse(resp);
                    $("#updateAgencyModal").modal("hide");
                    getListing();
                    displayMessages(resp.message);
                },
            });
        }

        $(document).ready(function () {
            getListing();
        });

    </script>
@endsection
