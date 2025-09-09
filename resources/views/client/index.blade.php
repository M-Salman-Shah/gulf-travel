@extends('layouts.web-master')
@section('title','Client')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Clients</h5>
                <button id="add-new-client-button" class="btn btn-primary">
                    Add New Client
                </button>
            </div>
            <div class=" card-body">
                <div class="d-flex justify-content-start align-items-center mb-3">
                    <form action="{{ route('clientSearch') }}" id="searchForm" class="d-flex align-items-center">

                        <div class="me-3 col-md-3">
                            <label for="client_name" class="form-label">Name:</label>
                            <input type="text" name="client_name" id="client_name" placeholder="Client Name"
                                   class="form-control">
                        </div>

                        <div class="me-3 col-md-6">
                            <label for="reportRange" class="form-label">Date Range(Created date) :</label>
                            <div id="reportRange"
                                 style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">

                                <i class="fa fa-calendar"></i>&nbsp;
                                <span></span> <i class="fa fa-caret-down"></i>
                            </div>
                        </div>

                        <input type="hidden" id="dateRange" name="dateRange" value="">


                        {{--                        <div class="me-3">--}}
                        {{--                            <label for="reportRange" class="form-label">Date Range:</label>--}}
                        {{--                            <div id="reportRange"--}}
                        {{--                                 style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">--}}

                        {{--                                <i class="fa fa-calendar"></i>&nbsp;--}}
                        {{--                                <span></span> <i class="fa fa-caret-down"></i>--}}
                        {{--                            </div>--}}
                        {{--                        </div>--}}

                        {{--                        <input type="hidden" id="dateRange" name="dateRange" value="">--}}

                        <div>
                            <button type="submit" class="btn btn-primary mt-4">
                                Search
                            </button>
                        </div>
                    </form>
                </div>
                <table class="table table-hover table-bordered  ">
                    <thead>
                    <tr>
                        <th>Sr#</th>

                        <th> Client</th>

                        <th> Details</th>

                        <th> Other</th>

                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody id="listing"></tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Pagination links -->
    {{ $clients->links() }}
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
                    <button type="button" class="btn btn-danger"
                            id="confirmDeleteBtn">Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection
@vite(['resources/js/dashboard/client.js'])
