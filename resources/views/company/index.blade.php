@extends('layouts.web-master')
@section('title','Company')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Companies</h5>
                <button onclick="editCompany(0)" class="btn btn-primary">
                    Add New Company
                </button>
            </div>
            <div class="card-body">
                <table class="table table-hover table-bordered  ">
                    <thead>
                    <tr>
                        <th>Sr#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Partner</th>
                        <th>Files</th>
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
    <div class="modal fade" id="updateCompanyModal" tabindex="-1" role="dialog"
         aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content"></div>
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

        const getListing = () => {
            $.ajax({
                type    : "GET",
                url     : "{{ route('companyListing') }}",
                data    : {},
                success : function (resp) {
                    $("#listing").html(resp);
                }
            });
        };

        const editCompany      = (id) => {
            $.ajax({
                type    : "GET",
                url     : "{{ url('/')}}/company/" + id + "/edit",
                success : function (resp) {
                    $("#updateCompanyModal .modal-content").html(resp);
                    $("#updateCompanyModal").modal("show");
                    $(".select2").select2();
                }
            });
        };
        const companyDocuments = (id) => {
            $.ajax({
                type    : "GET",
                url     : "{{ url('/')}}/company/" + id + "/documents",
                success : function (resp) {
                    $("#updateCompanyModal .modal-content").html(resp);
                    $("#updateCompanyModal").modal("show");
                }
            });
        };

        const updateCompany = (id) => {
            let form     = $("#updateCompanyForm");
            let formData = new FormData(form[0]);
            $.ajax({
                type        : "post",
                url         : "{{ url('/')}}/company/" + id + "/update",
                data        : formData,
                processData : false,
                contentType : false,
                success     : function (resp) {
                    resp = JSON.parse(resp);
                    displayMessages(resp.message);
                    $("#updateCompanyModal").modal("hide");
                    getListing();
                }
            });
        };

        const deleteCompany        = (id) => {
            $("#confirmDeleteModal #confirmDeleteBtn").val(id);
            $("#confirmDeleteModal").modal("show");
        };
        const confirmDeletePartner = (id) => {
            $.ajax({
                type     : "DELETE",
                url      : "{{ url('/') }}/company/" + id + "/delete",
                data     : {
                    _token : "{{ csrf_token() }}"
                },
                dataType : "json",
                success  : function (resp) {
                    $("#confirmDeleteModal").modal("hide");
                    displayMessages(resp.message);
                    getListing();
                }
            });
        };

        $(document).ready(function () {
            getListing();
        });
    </script>
@endsection
