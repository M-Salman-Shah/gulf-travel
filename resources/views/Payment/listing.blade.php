@foreach ($payments as $payment)
    <tr>
        <td>{{$loop->index+1}}</td>
        <td>{{$payment->amount}}</td>
        <td>{{$payment->paymentMode->mode}}</td>
        <td>{{$payment->transaction_id}}</td>
        <td>{{$payment->updated_at}}</td>
        <td>
            <button onclick="editPayment({{$payment->id}})" class="btn btn-primary btn-sm m-1 rounded-pill">Edit</button>
            <button onclick="deletePayment({{$payment->id}})" class="btn btn-danger btn-sm rounded-pill">Delete</button>
        </td>
    </tr>
@endforeach
