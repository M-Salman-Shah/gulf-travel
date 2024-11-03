@extends('layouts.web-master')
@section('title','Client')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Clients</h5>
            </div>
            <div class=" card-body">
                <div class="text-end">
                    <button onclick="editClient(0)" class="btn btn-primary my-3" style="margin: 5px">
                        Add New Client
                    </button>
                </div>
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

                        <th> Client  </th>

                        <th> Details </th>

                        <th> Other </th>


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

                                <b>Gender: </b>
                                {{$client->gender}} <br>

                                <b>D.O.B: </b>
                                {{$client->dob}}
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
                                {{$client->travelAgency?->name}}
                            </td>

                            <td>
                                @can("invoice.create")
                                    <a href="{{route("invoice.create",["client_id"=>$client->id])}}" class="btn btn-primary btn-sm m-1 rounded-pill">Generate Invoice</a>
                                @endcan
                                <button onclick="editClient({{$client->id}})" class="btn btn-primary btn-sm m-1 rounded-pill">Edit</button>

                                <a href="{{route("clientDetails",["id"=>$client->id])}}" class="btn btn-info btn-sm m-1 rounded-pill">Details</a>

                                <button onclick="deleteClient({{$client->id}})" class="btn btn-danger btn-sm rounded-pill">Delete</button>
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

             var start = moment().subtract(29, 'days');
            var end = moment();

            function cb(start, end) {
                $('#reportRange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
                $('#dateRange').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            }

            $('#reportRange').daterangepicker({
                startDate: start,
                endDate: end,
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            }, cb);

            cb(start, end);

        });

        const getListing = () => {
            $.ajax({
                type: "GET",
                url: "{{ route('clientListing') }}",
                data: {},
                success: function (resp) {
                    $("#listing").html(resp);
                },
            });
        }
        const clientSearch = () => {
            $.ajax({
                type: "GET",
                url: "{{ route('clientSearch') }}",
                data: {
                    client_name: $("#client_name").val(),
                    father_name: $("#father_name").val()
                },
                success: function (resp) {
                    $("#listing").html(resp);
                }
            });
        };

        const editClient = (id) => {
            console.log(id);
            $.ajax({
                type: "GET",
                url: "{{ url('/')}}/client/" + id + "/edit",
                success: function (resp) {
                    $("#updateClientModal .modal-content").html(resp);
                    $("#updateClientModal").modal("show");
                },
            });
        }

        const updateClient = (id) => {
            let form = $("#updateClientForm");
            let formData = new FormData(form[0]);
            $.ajax({
                type: "post",
                url: "{{ url('/')}}/client/" + id + "/update",
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    resp = JSON.parse(resp);
                    displayMessages(resp.message);
                    $("#updateClientModal").modal("hide");
                    location.reload();
                },
            });
        }

        const deleteClient = (id) => {
            $("#confirmDeleteModal #confirmDeleteBtn").val(id);
            $("#confirmDeleteModal").modal("show");
        }
        const confirmDeleteClient = (id) => {
            $.ajax({
                type: "DELETE",
                url: "{{ url('/') }}/client/" + id + "/delete",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function (resp) {
                    $("#confirmDeleteModal").modal("hide");
                    displayMessages(resp.message)
                    location.reload();
                },
            });
        }

        //
        // $(document).ready(function () {
        //     getListing();
        // })
    </script>
@endsection
