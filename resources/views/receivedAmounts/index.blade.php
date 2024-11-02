@extends('layouts.web-master')
@section('title','Received Amounts')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Received Amount</h5>
            </div>
            <div class=" card-body">
                <div class="text-end">
                    @can('receivedAmount.edit')
                        <button onclick="editReceivedAmount(0,'/edit')" class="btn btn-primary my-3" style="margin: 5px">
                            Add New Received Amounts
                        </button>
                    @endcan
                </div>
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
                                    <button onclick="editReceivedAmount({{$receivedAmount->id}},'/edit')" class="btn btn-primary btn-sm m-1 rounded-pill">Edit
                                    </button>
                                @endcan
                                @can("receivedAmount.destroy")
                                    <button onclick="deleteReceivedAmount({{$receivedAmount->id}})" class="btn btn-danger btn-sm rounded-pill">Delete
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
                    <button type="button" class="btn btn-danger" onclick="confirmDeleteReceivedAmount(this.value)" value=""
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
                $('#receivedAmountsDateRange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
                $('#receivedAmountsDate').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            }
            $('#receivedAmountsDateRange').daterangepicker({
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

        const editReceivedAmount = (id,action) => {
            $.ajax({
                type: "GET",
                url: "{{ url('/')}}/receivedAmount/" + id + action,
                success: function (resp) {
                    $("#updateReceivedAmountsModal .modal-content").html(resp);
                    $("#updateReceivedAmountsModal").modal("show");
                },
            });
        }

        const updateReceivedAmount = (id) => {
            let form = $("#updateReceivedAmountsForm");
            let formData = new FormData(form[0]);
            $.ajax({
                type: "post",
                data: formData,
                processData: false,
                contentType: false,
                url: "{{ url('/')}}/receivedAmount/" + id + "/update",
                success: function (resp) {
                    resp = JSON.parse(resp);
                    displayMessages(resp.message);
                    $("#updateReceivedAmountsModal").modal("hide");
                    location.reload();
                },
            });
        }

        const deleteReceivedAmount = (id) => {
            $("#confirmDeleteModal #confirmDeleteBtn").val(id);
            $("#confirmDeleteModal").modal("show");
        }
        const confirmDeleteReceivedAmount = (id) => {
            $.ajax({
                type: "DELETE",
                url: "{{ url('/') }}/receivedAmount/" + id + "/destroy",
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
    </script>
@endsection




