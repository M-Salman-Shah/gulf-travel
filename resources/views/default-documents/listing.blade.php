@foreach ($documents as $document)
    <tr>
        <td>{{$loop->index+1}}</td>
        <td>{{$document->title}}</td>
        <td>{{$document->serviceType->name ?? 'N/A'}}</td>
        <td>
            <button onclick="editRequiredDocument({{$document->id}})" class="btn btn-primary btn-sm">Edit</button>
            <button onclick="deleteRequiredDocument({{$document->id}})" class="btn btn-danger btn-sm">Delete</button>
            <br>
        </td>
    </tr>
@endforeach
