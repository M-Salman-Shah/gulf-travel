@foreach ($partners as $partner)
    <tr>
        <td>{{$loop->index+1}}</td>
        <td>{{$partner->name}}</td>
        <td>{{$partner->email}}</td>
        <td>{{$partner->address}}</td>
        <td>{{$partner->contact}}</td>
        <td>
            <button onclick="editPartner({{$partner->id}})" class="btn btn-primary btn-sm">Edit</button>
            <button onclick="deletePartner({{$partner->id}})" class="btn btn-danger btn-sm">Delete</button>
        </td>
    </tr>
@endforeach
