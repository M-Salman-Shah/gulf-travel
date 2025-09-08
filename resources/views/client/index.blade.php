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
                    <tbody id="listing">

{{--                            <td>--}}
{{--                                <div class="container">--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col">--}}
{{--                                             1st item--}}
{{--                                            @can("invoice.create")--}}
{{--                                                <a href="{{route("invoice.create",["client_id"=>$client->id])}}"--}}
{{--                                                   class="btn btn-primary btn-sm rounded-pill w-100 mt-2">--}}
{{--                                                    Generate Invoice--}}
{{--                                                </a>--}}
{{--                                            @endcan--}}
{{--                                             2nd item--}}
{{--                                            <a href="https://wa.me/{{preg_replace('/[^0-9]/', '', $client->phone)}}?text={{ urlencode("Dear {$client->name},\n\nThis is a friendly reminder regarding your outstanding payment with our company. According to our records:\n\nTotal Invoice Amount: " . number_format($client->invoices->sum('total_amount'), 2) . " AED\nTotal Amount Paid: " . number_format($client->invoices->sum(function($invoice) { return $invoice->payments->sum('amount'); }), 2) . " AED\nOutstanding Balance: " . number_format($client->due_payment, 2) . " AED\n\nTo maintain our excellent service and avoid any inconvenience, we kindly request you to settle this payment at your earliest convenience.\n\nYou can make the payment through any of the following methods:\n- Bank Transfer\n- Cash Payment at our office\n- Online Payment\n\nIf you have any questions or need assistance, please don't hesitate to contact us:\nPhone: 042-544-511\nEmail: info@yourcompany.com\n\nThank you for your prompt attention to this matter.\n\nBest regards,\nYour Company Name") }}"--}}
{{--                                               target="_blank"--}}
{{--                                               class="btn btn-info btn-sm rounded-pill w-100 mt-2">--}}
{{--                                                <i class="fab fa-whatsapp"></i> WhatsApp--}}
{{--                                            </a>--}}
{{--                                             3rd item--}}
{{--                                            <button--}}
{{--                                                class="btn btn-danger btn-sm rounded-pill w-100  mt-2 delete-client-btn"--}}
{{--                                                data-id="{{$client->id}}">--}}
{{--                                                Delete--}}
{{--                                            </button>--}}
{{--                                        </div>--}}
{{--                                        <div class="col">--}}
{{--                                             4th item--}}
{{--                                            <a href="{{route("clientDetails",["id"=>$client->id])}}"--}}
{{--                                               class="btn btn-dark btn-sm rounded-pill w-100 mt-2">--}}
{{--                                                Documents--}}
{{--                                            </a>--}}
{{--                                             5th item--}}
{{--                                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $client->email }}&su=Payment%20Reminder&body={{ urlencode(view('client.email_template', ['client' => $client])->render()) }}"--}}
{{--                                               target="_blank"--}}
{{--                                               class="btn btn-success btn-sm rounded-pill w-100 mt-2">--}}
{{--                                                <i class="fas fa-envelope"></i> Email--}}
{{--                                            </a>--}}
{{--                                             6th item--}}
{{--                                            <button--}}
{{--                                                class="btn btn-warning btn-sm rounded-pill w-100 edit-client-btn mt-2"--}}
{{--                                                data-id="{{$client->id}}">--}}
{{--                                                Edit--}}
{{--                                            </button>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col">--}}
{{--                                             7th item--}}
{{--                                            @if($client->due_payment > 0)--}}
{{--                                                <a href="{{ route('client.due.payment.template', ['id' => $client->id]) }}"--}}
{{--                                                   target="_blank"--}}
{{--                                                   class="btn btn-warning btn-sm rounded-pill w-100 mt-2">--}}
{{--                                                    <i class="fas fa-file-invoice-dollar"></i> Due Payment Template--}}
{{--                                                </a>--}}
{{--                                            @endif--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </td>--}}

                    </tbody>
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
