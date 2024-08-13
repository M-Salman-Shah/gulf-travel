@foreach ($agencies as $agency)
    <tr>
        <td>{{$loop->index+1}}</td>
        <td>{{$agency->name}}</td>
        <td>
            <button onclick="editAgency({{$agency->id}})" class="btn btn-primary btn-sm">Edit</button>
            <button onclick="deleteAgency({{$agency->id}})" class="btn btn-danger btn-sm">Delete</button>
            <br>
        </td>
    </tr>
@endforeach
