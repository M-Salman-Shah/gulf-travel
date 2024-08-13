@extends('layouts.web-master')
@section('title','Permission Details')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Permission Details</h5>
            </div>
            <div class=" card-body">
                <table class="table table-striped table-bordered">
                    <tr>
                        <th>Permission Name</th>
                        <td>{{$permission->permission}}</td>
                    </tr>
                </table>

            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>

        const getListing = () => {
            $.ajax({
                type: "GET",
                url: "{{ route('permissionListing') }}",
                data: {},
                success: function (resp) {
                    $("#listing").html(resp);
                },
            });
        }

        const editPermission = (id) => {
            console.log(id);
            $.ajax({
                type: "GET",
                url: "{{ url('/')}}/permission/" + id + "/edit",
                success: function (resp) {
                    $("#updateUserModal .modal-content").html(resp);
                    $("#updateUserModal").modal("show");
                },
            });
        }

        const updatePermission = (id) => {
            let form = $("#updatePermissionForm");
            let formData = new FormData(form[0]);
            $.ajax({
                type: "post",
                url: "{{ url('/')}}/permission/" + id + "/update",
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    resp = JSON.parse(resp);
                    displayMessages(resp.message);
                    $("#updatePermissionModal").modal("hide");
                    getListing();
                },
            });
        }

        const deletePermission = (id) => {
            $("#confirmDeleteModal #confirmDeleteBtn").val(id);
            $("#confirmDeleteModal").modal("show");
        }
        const confirmDeletePermission = (id) => {
            $.ajax({
                type: "DELETE",
                url: "{{ url('/') }}/permission/" + id + "/delete",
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
