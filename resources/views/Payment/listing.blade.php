@foreach ($payments as $payment)
    <tr>
        <td>{{$loop->index+1}}</td>
        <td>{{$payment->amount}}</td>
        <td>{{$payment->paymentMode->mode}}</td>
        <td>{{$payment->transaction_id}}</td>
        <td>{{$payment->updated_at}}</td>
        <td>
            @can("payment.edit")
                <button onclick="editPayment({{$payment->id}},'/edit')" class="btn btn-primary btn-sm m-1 rounded-pill">Edit
                </button>
            @endcan
            @can("payment.destroy")
                <button onclick="deletePayment({{$payment->id}})" class="btn btn-danger btn-sm rounded-pill">Delete
                </button>
            @endcan
        </td>
    </tr>
@endforeach
