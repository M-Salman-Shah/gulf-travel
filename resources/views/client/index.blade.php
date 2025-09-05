@extends('layouts.web-master')
@section('title','Client')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Clients</h5>
                <button onclick="editClient(0)" class="btn btn-primary">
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
                    @foreach ($clients as $client)
                        <tr>
                            <td>{{$loop->index+1}}</td>

                            {{--        Client --}}
                            <td>
                                <b>Name: </b>
                                {{$client->name}} <br>

                                <b>F Name: </b>
                                {{$client->father_name}} <br>

                                <b>ID Card: </b>
                                {{$client->id_card}} <br>

                                <b>Gender: </b>
                                {{$client->gender}} <br>

                                <b>D.O.B: </b>
                                {{$client->dob}} <br>

                                <b>Service Type:</b>
                                {{ $client->serviceType?->name ?? '' }}
                            </td>


                            {{--        Details --}}
                            <td>
                                <b>Passport: </b>
                                {{$client->passport}} <br>

                                <b>Company: </b>
                                {{$client->company?->name}} <br>

                                <b>Email: </b>
                                {{$client->email}} <br>

                                <b>Phone: </b>
                                {{$client->phone}} <br>

                                <b>Visa Expiry Date: </b>
                                {{$client->visa_expiry_date}}
                            </td>

                            <td>
                                <b>Sales Person: </b>
                                {{$client->user?->name}} <br>

                                <b>Travel Agency: </b>
                                {{$client->travelAgency?->name}} <br>

                                <b class="text-danger">Payment Summary: </b><br>
                                <table>
                                    <tr>
                                        <th>Total Invoice:</th>
                                        <td>{{number_format($client->invoices->sum('total_amount'), 2)}} AED</td>
                                    </tr>
                                    <tr>
                                        <th>Total Paid:</th>
                                        <td>{{number_format($client->invoices->sum(function($invoice) { return $invoice->payments->sum('amount'); }), 2)}} AED</td>
                                    </tr>
                                    <tr>
                                        <th>Due Payment:</th>
                                        <td>{{number_format($client->due_payment, 2)}} AED</td>
                                    </tr>
                                </table>
                            </td>

                            <td>
                                <div class="d-flex flex-column gap-2">
                                    <div class="row g-2">
                                        <div class="col-12">
                                            @can("invoice.create")
                                                <a href="{{route("invoice.create",["client_id"=>$client->id])}}" class="btn btn-primary btn-sm rounded-pill w-100">Generate Invoice</a>
                                            @endcan
                                        </div>
                                        <div class="col-6">
                                            <button onclick="editClient({{$client->id}})" class="btn btn-primary btn-sm rounded-pill w-100">Edit</button>
                                        </div>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <a href="{{route("clientDetails",["id"=>$client->id])}}" class="btn btn-info btn-sm rounded-pill w-100">Documents</a>
                                        </div>
                                        <div class="col-6">
                                            <button onclick="deleteClient({{$client->id}})" class="btn btn-danger btn-sm rounded-pill w-100">Delete</button>
                                        </div>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            @if($client->email)
                                                <a href="mailto:{{$client->email}}?subject=Payment%20Reminder&body={{ urlencode(view('client.email_template', ['client' => $client])->render()) }}" target="_blank" class="btn btn-success btn-sm rounded-pill w-100">
                                                    <i class="fas fa-envelope"></i> Email
                                                </a>
                                            @endif
                                        </div>
                                        <div class="col-6">
                                            @if($client->phone)
                                                <a href="https://wa.me/{{preg_replace('/[^0-9]/', '', $client->phone)}}?text={{ urlencode("Dear {$client->name},\n\nThis is a friendly reminder regarding your outstanding payment with our company. According to our records:\n\nTotal Invoice Amount: " . number_format($client->invoices->sum('total_amount'), 2) . " AED\nTotal Amount Paid: " . number_format($client->invoices->sum(function($invoice) { return $invoice->payments->sum('amount'); }), 2) . " AED\nOutstanding Balance: " . number_format($client->due_payment, 2) . " AED\n\nTo maintain our excellent service and avoid any inconvenience, we kindly request you to settle this payment at your earliest convenience.\n\nYou can make the payment through any of the following methods:\n- Bank Transfer\n- Cash Payment at our office\n- Online Payment\n\nIf you have any questions or need assistance, please don't hesitate to contact us:\nPhone: 042-544-511\nEmail: info@yourcompany.com\n\nThank you for your prompt attention to this matter.\n\nBest regards,\nYour Company Name") }}"
                                                   target="_blank" class="btn btn-success btn-sm rounded-pill w-100">
                                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    @if($client->due_payment > 0)
                                        <div class="row g-2">
                                            <div class="col-12">
                                                <a href="{{ route('client.due.payment.template', ['id' => $client->id]) }}" target="_blank" class="btn btn-warning btn-sm rounded-pill w-100">
                                                    <i class="fas fa-file-invoice-dollar"></i> Due Payment Template
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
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
                    <button type="button" class="btn btn-danger" onclick="confirmDeleteClient(this.value)" value=""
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
                $("#reportRange span").html(start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY"));
                $("#dateRange").val(start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY"));
            }

            $("#reportRange").daterangepicker({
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

        const getListing   = () => {
            $.ajax({
                type    : "GET",
                url     : "{{ route('clientListing') }}",
                data    : {},
                success : function (resp) {
                    $("#listing").html(resp);
                }
            });
        };
        const clientSearch = () => {
            $.ajax({
                type    : "GET",
                url     : "{{ route('clientSearch') }}",
                data    : {
                    client_name : $("#client_name").val(),
                    father_name : $("#father_name").val()
                },
                success : function (resp) {
                    $("#listing").html(resp);
                }
            });
        };

        const editClient = (id) => {
            console.log(id);
            $.ajax({
                type    : "GET",
                url     : "{{ url('/')}}/client/" + id + "/edit",
                success : function (resp) {
                    $("#updateClientModal .modal-content").html(resp);
                    $("#updateClientModal").modal("show");
                }
            });
        };

        const updateClient = (id) => {
            let form     = $("#updateClientForm");
            let formData = new FormData(form[0]);
            $.ajax({
                type        : "post",
                url         : "{{ url('/')}}/client/" + id + "/update",
                data        : formData,
                processData : false,
                contentType : false,
                success     : function (resp) {
                    resp = JSON.parse(resp);
                    displayMessages(resp.message);
                    $("#updateClientModal").modal("hide");
                    location.reload();
                }
            });
        };

        const deleteClient        = (id) => {
            $("#confirmDeleteModal #confirmDeleteBtn").val(id);
            $("#confirmDeleteModal").modal("show");
        };
        const confirmDeleteClient = (id) => {
            $.ajax({
                type     : "DELETE",
                url      : "{{ url('/') }}/client/" + id + "/delete",
                data     : {
                    _token : "{{ csrf_token() }}"
                },
                dataType : "json",
                success  : function (resp) {
                    $("#confirmDeleteModal").modal("hide");
                    displayMessages(resp.message);
                    location.reload();
                }
            });
        };

        //
        // $(document).ready(function () {
        //     getListing();
        // })
    </script>
@endsection
