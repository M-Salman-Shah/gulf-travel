@foreach ($companies as $company)
    <tr>
        <td>{{$loop->index+1}}</td>
        <td>{{$company->name}}</td>
        <td>{{$company->email}}</td>
        <td>{{$company->contact}}</td>
        <td>
            @foreach($company->partners   as $partner)
                <button class="btn btn-sm btn-info m-1">{{$partner->name}}</button>
            @endforeach
        </td>
        <td>
            @if($company->license)
                <a href="{{url("uploads").'/'.$company->license}}" class="text-info text-decoration-none" title="License" target="_blank">license <i class="fa fa-file "></i></a> <br>
            @endif
            @if($company->establishment_card)
                <a href="{{url("uploads").'/'.$company->establishment_card}}"  target="_blank" title="Est_Card"><i class="fa fa-file "></i></a> <br>
            @endif
        </td>

        <td>
            <button onclick="companyDocuments({{$company->id}})" class="btn btn-secondary btn-sm m-1">Documents</button>
            <button onclick="editCompany({{$company->id}})" class="btn btn-primary btn-sm m-1">Edit</button>
            <button onclick="deleteCompany({{$company->id}})" class="btn btn-danger btn-sm">Delete</button>
        </td>
    </tr>
@endforeach
