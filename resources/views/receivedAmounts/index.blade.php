@extends('layouts.web-master')
@section('title','Received Amounts')
@section('content')


    <div class="content">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Received Amount</h5>
                @can('receivedAmount.edit')
                    <button id="add-new-received-amount-button" class="btn btn-primary">
                        Add New Received Amounts
                    </button>
                @endcan
            </div>
            <div class="card-body">
                <div class="container my-3">
                    <form id="searchForm" class="row g-3 align-items-end" action="{{ route('receivedAmounts.search') }}">
                        <div class="col-md-4">
                            <label for="receivedAmountsDateRange" class="form-label">Date (Range):</label>
                            <div id="receivedAmountsDateRange"
                                 class="form-control d-flex align-items-center justify-content-between"
                                 style="cursor: pointer; padding: 5px 10px;">
                                <i class="fa fa-calendar"></i>&nbsp;
                                <span></span>
                                <i class="fa fa-caret-down"></i>
                            </div>
                        </div>
                        <input type="hidden" id="receivedAmountsDate" name="receivedAmountsDate" value="">
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">
                                Filter
                            </button>
                        </div>
                    </form>
                </div>

                <table class="table table-hover table-bordered  ">
                    <thead>
                    <tr>
                        <th>Sr#</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody id="listing">
                    @php $total = 0 @endphp
                    @foreach ($receivedAmounts as $receivedAmount)
                        @php $total += $receivedAmount->amount @endphp
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{$receivedAmount->amount}}</td>
                            <td>{{$receivedAmount->date}}</td>
                            <td>
                                @can("receivedAmount.edit")
                                    <button class="btn btn-warning  rounded-pill  edit-received-amount"
                                            data-id="{{ $receivedAmount->id }}">
                                        Edit
                                    </button>
                                @endcan
                                @can("receivedAmount.destroy")
                                    <button class="btn btn-danger btn-sm rounded-pill delete-received-amount"
                                            data-id="{{ $receivedAmount->id }}">
                                        Delete
                                    </button>
                                @endcan

                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td><b>Total</b></td>
                        <td><b>{{$total}}</b></td>
                        <td></td>
                        <td></td>
                    </tr>
                    </tbody>
                </table>
                <!-- Pagination links -->
                {{ $receivedAmounts->links() }}
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="updateReceivedAmountsModal" tabindex="-1" role="dialog"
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
                    <button type="button" class="btn btn-danger" value=""
                            id="confirmDeleteBtn">Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@vite(['resources/js/dashboard/receivedAmounts.js'])


