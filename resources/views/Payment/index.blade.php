@extends('layouts.web-master')
@section('title','Payments')
@section('content')

    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Payments</h5>
            </div>
            <div class=" card-body">
                <div class="text-end">
                    @can('payment.create')
                    <button onclick="editPayment(0,'/create')" class="btn btn-primary my-3" style="margin: 5px">
                        Add New Payments
                    </button>
                    @endcan
                </div>
                <table class="table table-hover table-bordered  ">
                    <thead>
                    <tr>
                        <th>Sr#</th>
                        <th>Amount</th>
                        <th>Payment Mode</th>
                        <th>Transaction Id</th>
                        <th>updated At</th>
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
    <div class="modal fade" id="updatePaymentsModal" tabindex="-1" role="dialog"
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
                    <button type="button" class="btn btn-danger" onclick="confirmDeletePayment(this.value)" value=""
                            id="confirmDeleteBtn">Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const invoiceId = {{ $invoiceId }};
        const getListing = () => {
            $.ajax({
                type: "GET",
                url: "{{ route("paymentListing") }}",
                data: {"invoiceId":invoiceId},
                success: function (resp) {
                    $("#listing").html(resp);
                },
            });
        }

        const editPayment = (id,action) => {
            $.ajax({
                type: "GET",
                url: "{{ url('/')}}/payment/" + id + action,
                success: function (resp) {
                    $("#updatePaymentsModal .modal-content").html(resp);
                    $("#updatePaymentsModal").modal("show");
                },
            });
        }

        const updatePayment = (id) => {
            let form = $("#updatePaymentsForm");
            let formData = new FormData(form[0]);
            formData.set("invoiceId",invoiceId)
            $.ajax({
                type: "post",
                url: "{{ url('/')}}/payment/" + id + "/update",
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    resp = JSON.parse(resp);
                    displayMessages(resp.message);
                    $("#updatePaymentsModal").modal("hide");
                    getListing();
                },
            });
        }

        const deletePayment = (id) => {
            $("#confirmDeleteModal #confirmDeleteBtn").val(id);
            $("#confirmDeleteModal").modal("show");
        }
        const confirmDeletePayment = (id) => {
            $.ajax({
                type: "DELETE",
                url: "{{ url('/') }}/payment/" + id + "/delete",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function (resp) {
                    $("#confirmDeleteModal").modal("hide");
                    displayMessages(resp.message)
                    getListing();
                },
            });
        }


        $(document).ready(function () {
            getListing();
        })
    </script>
@endsection
