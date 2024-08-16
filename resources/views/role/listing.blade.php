@foreach ($roles as $role)
    <tr>
        <td>{{$loop->index+1}}</td>
        <td>{{$role->name}}</td>
        <td>{{$role->guard_name}}</td>
        <td>
            <button onclick="editRole({{$role->id}})" class="btn btn-primary btn-sm m-1 rounded-pill">Edit</button>
            <a href="{{route("roleDetails",["id"=>$role->id])}}" class="btn btn-info btn-sm m-1 rounded-pill">Details</a>
            <button onclick="deleteRole({{$role->id}})" class="btn btn-danger btn-sm rounded-pill">Delete</button>
        </td>
    </tr>
@endforeach
