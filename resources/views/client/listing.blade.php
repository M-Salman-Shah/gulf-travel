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
            @can("invoice.create")
            <a href="{{route("invoice.create",["client_id"=>$client->id])}}" class="btn btn-primary btn-sm m-1 rounded-pill">Generate Invoice</a>
            @endcan
            <button onclick="editClient({{$client->id}})" class="btn btn-primary btn-sm m-1 rounded-pill">Edit</button>

            <a href="{{route("clientDetails",["id"=>$client->id])}}" class="btn btn-info btn-sm m-1 rounded-pill">Details</a>

            <button onclick="deleteClient({{$client->id}})" class="btn btn-danger btn-sm rounded-pill">Delete</button>
        </td>
    </tr>
@endforeach
@php
   echo $clients->links()
 @endphp
