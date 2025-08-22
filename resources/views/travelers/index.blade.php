@extends('layouts.web-master')
@section('title','Traveler')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Travelers</h2>
                <a href="{{ route('travelers.create') }}" class="btn btn-primary">Add New Traveler</a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Contact No</th>
                        <th>Website</th>
                        <th>Admin</th>
                        <th>Logo</th>
                        <th>Signature</th>
                        <th>Stamp</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($travelers as $traveler)
                        <tr>
                            <td>{{ $traveler->name }}</td>
                            <td>{{ $traveler->email }}</td>
                            <td>{{ $traveler->address }}</td>
                            <td>{{ $traveler->contact_no }}</td>
                            <td>
                                @if($traveler->website)
                                    <a href="{{ $traveler->website }}" target="_blank">{{ $traveler->website }}</a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($traveler->users->count() > 0)
                                    <ul class="list-unstyled mb-0">
                                        @foreach($traveler->users as $user)
                                            <li>{{ $user->name }} ({{ $user->email }})</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">No users assigned</span>
                                @endif
                            </td>
                            <td>
                                @if($traveler->logo)
                                    <img src="{{ asset(STORAGE . $traveler->logo) }}" width="60"/>
                                @endif
                            </td>
                            <td>
                                @if($traveler->signature)
                                    <img src="{{ asset(STORAGE . $traveler->signature) }}" width="60"/>
                                @endif
                            </td>
                            <td>
                                @if($traveler->stamp)
                                    <img src="{{ asset(STORAGE . $traveler->stamp) }}" width="60"/>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('travelers.edit', $traveler) }}" class="btn btn-sm btn-warning m-1">Edit</a>
                                <form action="{{ route('travelers.destroy', $traveler) }}" method="POST" style="display:inline;" class="delete-form m-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteConfirmModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this Traveler?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Error Modal -->
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="errorModalLabel">Error</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="errorMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Success</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="successMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            let formToSubmit = null;

            $(".delete-form").on("submit", function (e) {
                e.preventDefault();
                formToSubmit = this;
                $("#deleteConfirmModal").modal("show");
            });

            $("#confirmDeleteBtn").on("click", function () {
                if (formToSubmit) {
                    $.ajax({
                        url     : $(formToSubmit).attr("action"),
                        type    : "POST",
                        data    : $(formToSubmit).serialize(),
                        success : function (response) {
                            $("#deleteConfirmModal").modal("hide");
                            $("#successMessage").text("Traveler deleted successfully.");
                            $("#successModal").modal("show");

                            // Reload the page after the success modal is closed
                            $("#successModal").on("hidden.bs.modal", function () {
                                location.reload();
                            });
                        },
                        error   : function (xhr) {
                            $("#deleteConfirmModal").modal("hide");
                            let errorMessage = "An error occurred while deleting the Traveler. Please try again.";

                            if (xhr.status === 409) {
                                errorMessage = xhr.responseJSON.message;
                            }

                            $("#errorMessage").text(errorMessage);
                            $("#errorModal").modal("show");
                        }
                    });
                }
            });
        });
    </script>
@endsection
