@can("user.listing")
    @foreach ($users as $user)
        <tr>
            <td>{{$loop->index+1}}</td>
            <td>{{$user->name}}</td>
            <td>{{$user->email}}</td>
            <td>
                @foreach($user->roles as $role)
                    {{ $role->name }} <br>
                @endforeach
            </td>
            @if(auth()->user()->roles->contains('name', 'super_admin'))
                <td>
                    {{ $user->traveler ? $user->traveler->name : '' }}
                </td>
            @endif
            <td>
                @can("user.edit")
                    <button class="btn btn-primary btn-sm m-1 rounded-pill edit-user-btn" data-id="{{ $user->id }}">Edit</button>
                @endcan
                @can("user.details")
                    <a href="{{route("user.details",["id"=>$user->id])}}" class="btn btn-info btn-sm m-1 rounded-pill">Details</a>
                @endcan
                @can("user.destroy")
                    <button class="btn btn-danger btn-sm rounded-pill delete-user-btn" data-id="{{ $user->id }}">Delete</button>
                @endcan
            </td>
        </tr>
    @endforeach
@endcan
