@foreach ($permissions as $permission)
    <tr>
        <td>{{$loop->index+1}}</td>
        <td>{{$permission->permission}}</td>
        <td>
            <button onclick="editPermission({{$permission->id}})" class="btn btn-primary btn-sm m-1 rounded-pill">Edit</button>
            <a href="{{route("permissionDetails",["id"=>$permission->id])}}" class="btn btn-info btn-sm m-1 rounded-pill">Details</a>
            <button onclick="deletePermission({{$permission->id}})" class="btn btn-danger btn-sm rounded-pill">Delete</button>
        </td>
    </tr>
@endforeach
