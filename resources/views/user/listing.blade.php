@foreach ($users as $user)

    <tr>
        <td>{{$loop->index+1}}</td>
        <td>{{$user->name}}</td>
        <td>{{$user->email}}</td>
        <td>
        @foreach($user->roles as $role)
            {{ $role->name }}
        @endforeach
        </td>
        <td>
            <button onclick="editUser({{$user->id}})" class="btn btn-primary btn-sm m-1 rounded-pill">Edit</button>
            <a href="{{route("userDetails",["id"=>$user->id])}}" class="btn btn-info btn-sm m-1 rounded-pill">Details</a>
            <button onclick="deleteUser({{$user->id}})" class="btn btn-danger btn-sm rounded-pill">Delete</button>
        </td>
    </tr>
@endforeach
