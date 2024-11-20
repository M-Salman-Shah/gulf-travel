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
                <a href="{{url("/uploads/company/$company->license")}}" class="text-info text-decoration-none" title="License" target="_blank">License</a> <br>
            @endif
            @if($company->establishment_card)
                <a href="{{url("/uploads/company/$company->establishment_card")}}"  class="text-info text-decoration-none" target="_blank" title="Est_Card">Establishment Card</a> <br>
            @endif
        </td>

        <td>
            <button onclick="companyDocuments({{$company->id}})" class="btn btn-secondary btn-sm m-1">Documents</button>
            <button onclick="editCompany({{$company->id}})" class="btn btn-primary btn-sm m-1">Edit</button>
            <button onclick="deleteCompany({{$company->id}})" class="btn btn-danger btn-sm">Delete</button>
        </td>
    </tr>
@endforeach
