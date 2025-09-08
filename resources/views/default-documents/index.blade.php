@extends('layouts.web-master')
@section('title','Default Documents')
@section('content')

    <div class="content">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Default Documents</h5>
                <button class="btn btn-primary" onclick="showModal('#addDefaultDocuments')">
                    Add Default Documents
                </button>
            </div>
            <div class="card-body">
                <table class="table table-hover table-bordered  ">
                    <thead>
                    <tr>
                        <th>Sr#</th>
                        <th>Title</th>
                        <th>Service Type</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody id="listing">

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal ==> AddDefaultDocuments-->
    <div class="modal fade" id="addDefaultDocuments" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form action="javascript:void(0)" onsubmit="addDefaultDocuments()" id="addDefaultDocumentsForm" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Add Default Documents</h5>
                    </div>
                    <div class="modal-body">
                        @csrf
                        <div class="form-group">
                            <label for="name">Document Name</label>
                            <input id="name" type="text" name="title" class="form-control" value="" required>
                        </div>

                        <div class="form-group">
                            <label for="select"></label>
                                <select name="service_type_id" id="select"  class="form-control w-100 mt-1">
                                    <option value="">Select Service Type</option>
                                    @foreach($serviceTypes as $serviceType)
                                        <option value="{{ $serviceType->id }}">{{ $serviceType->name }}</option>
                                    @endforeach
                                </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add Default Documents</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{--        edit modal --}}
    <div class="modal fade" id="updateDefaultDocuments" tabindex="-1" role="dialog"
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
                    <button type="button" class="btn btn-danger" onclick="confirmDeleteRequiredDocument(this.value)" value="" id="confirmDeleteBtn">Delete</button>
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
                url: "{{ route('default-documents.listing') }}",
                data: {},
                success: function (resp) {
                    $("#listing").html(resp);
                },
                error: function () {
                    alert("Ajax Fail request")
                }
            });
        }

        const deleteRequiredDocument = (id) => {
            $("#confirmDeleteModal #confirmDeleteBtn").val(id);
            $("#confirmDeleteModal").modal("show");
        }
        const confirmDeleteRequiredDocument = (id) => {
            //console.log(id);
            $.ajax({
                type: "DELETE",
                url: "{{ route('default-documents.destroy', ':id') }}".replace(':id', id),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (resp) {
                    $("#confirmDeleteModal").modal("hide");
                    displayMessages(resp.message)
                    getListing();
                },
            });
        }

        const editRequiredDocument = (id) => {
            $.ajax({
                type: "GET",
                url: "{{ route('default-documents.edit', ':id') }}".replace(':id', id),
                data: {},
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (resp) {
                    $("#updateDefaultDocuments .modal-content").html(resp);
                    $("#updateDefaultDocuments").modal("show");
                },
            });
        }

        const updateRequiredDocument = (id) => {
            let form = $("#updateDefaultDocuments");
            let formData = new FormData(form[0]);
            $.ajax({
                type: "post",
                url: "{{ route('default-documents.update', ':id') }}".replace(':id', id),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    resp = JSON.parse(resp);
                    $("#updateDefaultDocuments").modal("hide");
                    getListing();
                    displayMessages(resp.message);
                },
            });
        }

        const addDefaultDocuments = () => {
            let form = $("#addDefaultDocumentsForm");
            let formData = new FormData(form[0]);

            $.ajax({
                type: "post",
                url: "{{ route('default-documents.store') }}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    let data = resp;

                    if (typeof resp === "string") {
                        let jsonStart = resp.indexOf("{");
                        if (jsonStart !== -1) {
                            data = JSON.parse(resp.substring(jsonStart));
                        }
                    }

                    $("#addDefaultDocuments").modal("hide");
                    $("#addDefaultDocumentsForm")[0].reset();

                    displayMessages(data.message);
                    getListing();
                },
            });

        }

        $(document).ready(function () {
            getListing();
        });

    </script>
@endsection
