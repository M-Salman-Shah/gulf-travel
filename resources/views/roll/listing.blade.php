@foreach ($rolls as $roll)
    <tr>
        <td>{{$loop->index+1}}</td>
        <td>{{$roll->roll}}</td>
        <td>
            <button onclick="editRoll({{$roll->id}})" class="btn btn-primary btn-sm m-1 rounded-pill">Edit</button>
            <a href="{{route("rollDetails",["id"=>$roll->id])}}" class="btn btn-info btn-sm m-1 rounded-pill">Details</a>
            <button onclick="deleteRoll({{$roll->id}})" class="btn btn-danger btn-sm rounded-pill">Delete</button>
        </td>
    </tr>
@endforeach
