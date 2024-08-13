@foreach ($clients as $client)
    <tr>
        <td>{{$loop->index+1}}</td>
        <td>{{$client->name}}</td>
        <td>{{$client->father_name}}</td>
        <td>{{$client->email}}</td>
        <td>{{$client->passport}}</td>
        <td>{{$client->phone}}</td>
        <td>{{$client->dob}}</td>
        <td>{{$client->gender}}</td>
        <td>{{$client->company?->name}}</td>
        <td>
            <a href="{{route("createInvoice",["client_id"=>$client->id])}}" class="btn btn-primary btn-sm m-1 rounded-pill">Generate Invoice</a>
            <button onclick="editClient({{$client->id}})" class="btn btn-primary btn-sm m-1 rounded-pill">Edit</button>
            <a href="{{route("clientDetails",["id"=>$client->id])}}" class="btn btn-info btn-sm m-1 rounded-pill">Details</a>
            <button onclick="deleteClient({{$client->id}})" class="btn btn-danger btn-sm rounded-pill">Delete</button>
        </td>
    </tr>
@endforeach
