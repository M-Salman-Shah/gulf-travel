@extends('layouts.web-master')
@section('title','Invoice')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Invoices</h5>
            </div>
            <div class="d-flex justify-content-start align-items-center m-3">
                <form id="searchForm" class="d-flex align-items-center" action="{{ route("searchInvoices") }}">

                    <div class="me-3 col-md-3">
                        <label for="client_name" class="form-label">Name:</label>
                        <input type="text" name="client_name" id="client_name" placeholder="Client Name"
                               class="form-control">
                    </div>

                    <div class="me-3 col-md-4">
                        <label for="invoiceDateRange" class="form-label invoice">Invoice Date(Range):</label>
                        <div id="invoiceDateRange"
                             style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">

                            <i class="fa fa-calendar"></i>&nbsp;
                            <span></span> <i class="fa fa-caret-down"></i>
                        </div>
                    </div>

                    <input type="hidden" id="invoiceDate" name="invoiceDate" value="">


                    <div class="me-3 col-md-4">
                        <label for="createdDateRange" class="form-label invoice">Created Date(Range):</label>
                        <div id="createdDateRange"
                             style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">

                            <i class="fa fa-calendar"></i>&nbsp;
                            <span></span> <i class="fa fa-caret-down"></i>
                        </div>
                    </div>

                    <input type="hidden" id="createdDate" name="createdDate" value="">

                    <div>
                        <button type="submit" class="btn btn-primary mt-4">
                            Search
                        </button>
                    </div>
                </form>
            </div>
            <div class=" card-body">
                <table class="table table-hover table-bordered  ">
                    <thead>
                    <tr>
                        <th rowspan="2" class="align-content-center">
                            Invoice #
                        </th>
                        <th rowspan="2" class="align-content-center">
                            Clint Name
                        </th>
                        <th rowspan="2" class="align-content-center">
                            Passport
                        </th>
                        <th rowspan="2" class="align-content-center">
                            Travel Agency
                        </th>
                        <th rowspan="2" class="align-content-center">
                            total Payment
                        </th>
                        <th colspan="4" style="text-align: center">
                            Payments
                        </th>
                        <th rowspan="2" class="align-content-center">
                            Due Payment
                        </th>
                        <th rowspan="2" class="align-content-center">
                            Invoice Date
                        </th>
                        <th rowspan="2" class="align-content-center">
                            Action
                        </th>
                    </tr>
                    <tr>
                        <th class="align-content-center">
                            Method
                        </th>
                        <th class="align-content-center">
                            Paid
                        </th>
                        <th class="align-content-center" colspan="2">
                            TID:
                        </th>
                    </tr>
                    </thead>
                    <tbody id="listing">

                    <?php $totalAmountPaid = $DuePayment = 0 ?>
                    @foreach ($invoices as $invoice)
                        <tr>
                            <td>{{$prefix . $invoice->id}}</td>
                            <td>{{$invoice->client?->name}}</td>
                            <td>{{$invoice->client?->passport}}</td>
                            <td>{{$invoice->travelAgency?->name}}</td>
                            <td>{{$invoice->total_amount}}</td>
                            <td colspan="4">
                                <table class="table table-hover table-bordered">
                                    <tbody>
                                        <?php $totalAmount = 0 ?>
                                    @foreach($invoice->payments as $payment)
                                            <?php $totalAmount += $payment->amount ?>
                                        <tr>
                                            <td style="width: 33%">{{ $payment->paymentMode->mode }}</td>
                                            <td style="width: 33%">{{ $payment->amount }}</td>
                                            <td style="width: 34%" colspan="2">{{ $payment->transaction_id }}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <th>Total</th>
                                        <td>{{ $totalAmount }}</td>
                                        <td></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </td>
                            <td>{{$invoice->total_amount-$totalAmount}}</td>
                            <td>{{$invoice->invoice_date}}</td>

                            <td>
                                <a href="{{route("previewInvoice",["invoice_id"=>$invoice->id])}}"
                                   class="btn btn-info btn-sm p-1 m-1" target="_blank">View</a>
                                <a href="{{route("downloadInvoice",["invoice_id"=>$invoice->id])}}"
                                   class="btn btn-info btn-sm p-1  m-1">Download </a>
                                @can("invoice.edit")
                                    <button onclick="editInvoice({{$invoice->id}})"
                                            class="btn btn-primary btn-sm p-1  m-1">Edit
                                    </button>
                                @endcan
                                @can("invoice.delete")
                                    <button onclick="deleteInvoice({{$invoice->id}})"
                                            class="btn btn-danger btn-sm p-1 m-1">Delete
                                    </button>
                                @endcan
                                <a href="{{route("payments",["invoice_id"=>$invoice->id])}}"
                                   class="btn btn-info btn-sm p-1  m-1">Payments</a>
                            </td>
                        </tr>
                            <?php $totalAmountPaid += $totalAmount ?>
                            <?php $DuePayment += $invoice->total_amount ?>
                    @endforeach
                    <tr>
                        <td colspan="4"><b>Grand Total</b></td>
                        <td>{{ $DuePayment }}</td>
                        <td colspan="4" class="text-center">{{ $totalAmountPaid }}</td>
                        <td>{{ $DuePayment - $totalAmountPaid }}</td>
                        <td colspan="2"></td>
                    </tr>
                    </tbody>
                </table>
                <!-- Pagination links -->
                {{ $invoices->links() }}
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="updateInvoiceModal" tabindex="-1" role="dialog"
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
                    <button type="button" class="btn btn-danger" onclick="confirmDeletePartner(this.value)" value=""
                            id="confirmDeleteBtn">Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')

    <script>
        $(function () {

            var start = moment().subtract(29, "days");
            var end   = moment();

            function cb(start, end) {
                $("#invoiceDateRange span").html(start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY"));
                $("#invoiceDate").val(start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY"));
            }

            $("#invoiceDateRange").daterangepicker({
                startDate : start,
                endDate   : end,
                ranges    : {
                    "Today"        : [moment(), moment()],
                    "Yesterday"    : [moment().subtract(1, "days"), moment().subtract(1, "days")],
                    "Last 7 Days"  : [moment().subtract(6, "days"), moment()],
                    "Last 30 Days" : [moment().subtract(29, "days"), moment()],
                    "This Month"   : [moment().startOf("month"), moment().endOf("month")],
                    "Last Month"   : [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")]
                }
            }, cb);

            cb(start, end);

        });

        $(function () {

            var start = moment().subtract(29, "days");
            var end   = moment();

            function cb(start, end) {
                $("#createdDateRange span").html(start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY"));
                $("#createdDate").val(start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY"));
            }

            $("#createdDateRange").daterangepicker({
                startDate : start,
                endDate   : end,
                ranges    : {
                    "Today"        : [moment(), moment()],
                    "Yesterday"    : [moment().subtract(1, "days"), moment().subtract(1, "days")],
                    "Last 7 Days"  : [moment().subtract(6, "days"), moment()],
                    "Last 30 Days" : [moment().subtract(29, "days"), moment()],
                    "This Month"   : [moment().startOf("month"), moment().endOf("month")],
                    "Last Month"   : [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")]
                }
            }, cb);

            cb(start, end);

        });

        const editInvoice = (id) => {
            $.ajax({
                type    : "GET",
                url     : "{{ url('/')}}/invoice/" + id + "/edit",
                success : function (resp) {
                    $("#updateInvoiceModal .modal-content").html(resp);
                    $("#updateInvoiceModal").modal("show");
                }
            });
        };

        const updateInvoice = (id) => {
            let form     = $("#updateInvoiceForm");
            let formData = new FormData(form[0]);
            $.ajax({
                type        : "post",
                url         : "{{ url('/')}}/invoice/" + id + "/update",
                data        : formData,
                processData : false,
                contentType : false,
                success     : function (resp) {
                    resp = JSON.parse(resp);
                    displayMessages(resp.message);
                    $("#updateInvoiceModal").modal("hide");
                    // getListing();
                }
            });
        };

        const deleteInvoice        = (id) => {
            $("#confirmDeleteModal #confirmDeleteBtn").val(id);
            $("#confirmDeleteModal").modal("show");
        };
        const confirmDeletePartner = (id) => {
            $.ajax({
                type     : "DELETE",
                url      : "{{ url('/') }}/invoice/" + id + "/delete",
                data     : {
                    _token : "{{ csrf_token() }}"
                },
                dataType : "json",
                success  : function (resp) {
                    $("#confirmDeleteModal").modal("hide");
                    displayMessages(resp.message);
                    // Refresh the page after deletion
                    window.location.reload();
                }
            });
        };

        $(document).ready(function () {
            getListing();
        });
    </script>
@endsection
