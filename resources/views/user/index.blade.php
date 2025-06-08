@extends('layouts.web-master')
@section('title','User')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Users</h5>
                <button onclick="editUser(0)" class="btn btn-primary">
                    Add New Users
                </button>
            </div>
            <div class="card-body">
                <table class="table table-hover table-bordered  ">
                    <thead>
                    <tr>
                        <th>Sr#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        @if(auth()->user()->roles->contains('name', 'super_admin'))
                            <th>Service Provider</th>
                        @endif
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
    <div class="modal fade" id="updateUsersModal" tabindex="-1" role="dialog"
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
                    <button type="button" class="btn btn-danger" onclick="confirmDeleteUser(this.value)" value=""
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
                url: "{{ route('user.listing') }}",
                data: {},
                success: function (resp) {
                    $("#listing").html(resp);
                },
            });
        }

        const editUser = (id) => {
            console.log(id);
            $.ajax({
                type: "GET",
                url: "{{ url('/')}}/user/" + id + "/edit",
                success: function (resp) {
                    $("#updateUsersModal .modal-content").html(resp);
                    $("#updateUsersModal").modal("show");
                },
            });
        }

        const updateUser = (id) => {
            let form = $("#updateUserForm");
            let formData = new FormData(form[0]);
            $.ajax({
                type: "post",
                url: "{{ url('/')}}/user/" + id + "/update",
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    resp = JSON.parse(resp);
                    displayMessages(resp.message);
                    $("#updateUsersModal").modal("hide");
                    getListing();
                },
            });
        }

        const deleteUser = (id) => {
            $("#confirmDeleteModal #confirmDeleteBtn").val(id);
            $("#confirmDeleteModal").modal("show");
        }
        const confirmDeleteUser = (id) => {
            $.ajax({
                type: "DELETE",
                url: "{{ url('/') }}/user/" + id + "/delete",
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
