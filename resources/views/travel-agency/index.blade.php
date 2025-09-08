@extends('layouts.web-master')
@section('title','Travel Agencies')
@section('content')

    <div class="content">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Travel Agencies</h5>
                <button class="btn btn-primary"id="add-new-travel-agency-button">
                    Add Travel Agencies
                </button>
            </div>
            <div class="card-body">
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
{{--    <div class="modal fade" id="addTravelAgencyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"--}}
{{--         aria-hidden="true">--}}
{{--        <div class="modal-dialog modal-dialog-centered" role="document">--}}
{{--            <div class="modal-content">--}}
{{--                <form action="javascript:void(0)"  id="addTravelAgencyForm" method="POST">--}}
{{--                    <div class="modal-header">--}}
{{--                        <h5 class="modal-title" id="exampleModalLongTitle">Add Travel Agency</h5>--}}
{{--                    </div>--}}
{{--                    <div class="modal-body">--}}
{{--                        @csrf--}}
{{--                        <div class="form-group">--}}
{{--                            <label for="name">Name</label>--}}
{{--                            <input id="name" type="text" name="name" class="form-control" value="">--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                    <div class="modal-footer">--}}
{{--                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>--}}
{{--                        <button type="submit" class="btn btn-primary">Add Travel Agency</button>--}}
{{--                    </div>--}}
{{--                </form>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
    <div class="modal fade" id="addTravelAgencyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-modal="true" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="addTravelAgencyForm" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle">Add Travel Agency</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @csrf
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input id="name" type="text" name="name" class="form-control" value="">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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

{{--    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-modal="true"  aria-hidden="true">--}}

{{--    <div class="modal-dialog">--}}
{{--            <div class="modal-content">--}}
{{--                <div class="modal-header">--}}
{{--                    <h5 class="modal-title" id="exampleModalLabel">Confirm Delete</h5>--}}
{{--                    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" role="dialog" aria-modal="true">--}}

{{--                    </div>--}}
{{--                <div class="modal-body">--}}
{{--                    Are you sure you want to delete?--}}
{{--                </div>--}}
{{--                <div class="modal-footer">--}}
{{--                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>--}}

{{--                </div>--}}
{{--            </div> <button type="button" class="btn btn-danger"  value="" id="confirmDeleteBtn">Delete</button>--}}
{{--        </div>--}}
{{--    </div>--}}
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog"  aria-labelledby="exampleModalLabel" aria-modal="true" aria-hidden="true">
        <div class="modal-dialog" role="document">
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
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>

            </div>
        </div>
    </div>


@endsection
@vite(['resources/js/dashboard/travel-agency.js'])
