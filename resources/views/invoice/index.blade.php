@extends('layouts.web-master')
@section('title','Invoice')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Invoices</h5>
            </div>
            <div class=" card-body">
{{--                <div class="text-end">--}}
{{--                    <button onclick=""  class="btn btn-primary my-3"  style="margin: 5px">--}}
{{--                        Add New Invoice--}}
{{--                    </button>--}}
{{--                </div>--}}
                <table class="table table-hover table-bordered  ">
                    <thead>
                    <tr>
                        <th>Sr#</th>
                        <th>Clint Name</th>
                        <th>Passport</th>
                        <th>Travel Agency</th>

                        <th>
                            <table >
                                <thead>
                                    <tr>
                                        <th>Payment Method</th>
                                        <th>Paid Payments</th>
                                        <th>Transaction ID</th>
                                    </tr>
                                </thead>
                            </table>
                        </th>

                        <th>Total Payment</th>
                        <th>Invoice Date</th>

                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody id="listing">

                    @foreach ($invoices as $invoice)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{$invoice->client?->name}}</td>
                            <td>{{$invoice->client?->passport}}</td>
                            <td>{{$invoice->travelAgency?->name}}</td>

                            <td>
                                <table class="table table-hover table-bordered  ">

                                    <tbody>
                                        <?php $totalAmount = 0 ?>
                                        @foreach($invoice->payments as $payment)
                                                <?php $totalAmount += $payment->amount ?>
                                            <tr>
                                                <td> {{ $payment->paymentMode->mode }}</td>
                                                <td>{{ $payment->amount }}</td>
                                                <td>{{ $payment->transaction_id }}</td>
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
                            <td>{{$invoice->total_amount}}</td>
                            <td>{{$invoice->invoice_date}}</td>

{{--                            <td>--}}
{{--                                @foreach($invoice->partners   as $partner)--}}
{{--                                    <button class="btn btn-sm btn-info m-1">{{$partner->name}}</button>--}}
{{--                                @endforeach--}}
{{--                            </td>--}}

                            <td>
                                <a href="{{route("previewInvoice",["invoice_id"=>$invoice->id])}}" class="btn btn-info btn-sm m-1" target="_blank">View</a>
                                <a href="{{route("downloadInvoice",["invoice_id"=>$invoice->id])}}"  class="btn btn-info btn-sm m-1">Download </a>
                                <button onclick="editInvoice({{$invoice->id}})" class="btn btn-primary btn-sm m-1">Edit</button>
                                <button onclick="deleteInvoice({{$invoice->id}})" class="btn btn-danger btn-sm">Delete</button>
                                <a href="{{route("payments",["invoice_id"=>$invoice->id])}}"  class="btn btn-info btn-sm m-1">Payments</a>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>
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
                    <button type="button" class="btn btn-danger" onclick="confirmDeletePartner(this.value)" value="" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    <script>
        const editInvoice = (id) => {
            $.ajax({
                type: "GET",
                url: "{{ url('/')}}/invoice/" + id + "/edit",
                success: function (resp) {
                    $("#updateInvoiceModal .modal-content").html(resp);
                    $("#updateInvoiceModal").modal("show");
                },
            });
        }

        const updateInvoice = (id) => {
            let form = $("#updateInvoiceForm");
            let formData = new FormData(form[0]);
            $.ajax({
                type: "post",
                url: "{{ url('/')}}/invoice/" + id + "/update",
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    resp = JSON.parse(resp)
                    displayMessages(resp.message);
                    $("#updateInvoiceModal").modal("hide");
                    getListing();
                },
            });
        }

        const deleteInvoice = (id) => {
            $("#confirmDeleteModal #confirmDeleteBtn").val(id);
            $("#confirmDeleteModal").modal("show");
        }
        const confirmDeletePartner = (id) => {
            $.ajax({
                type: "DELETE",
                url: "{{ url('/') }}/invoice/" + id + "/delete",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function (resp) {
                    $("#confirmDeleteModal").modal("hide");
                    displayMessages(resp.message);
                    getListing();
                },
            });
        }


        $(document).ready(function () {
            getListing();
            $('.select2').select2();
        })
    </script>
@endsection
