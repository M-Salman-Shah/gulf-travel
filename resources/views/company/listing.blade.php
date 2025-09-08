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
                <a href="{{asset(STORAGE . $company->license)}}" class="text-info text-decoration-none" title="License" target="_blank">License</a> <br>
            @endif
            @if($company->establishment_card)
                <a href="{{asset(STORAGE . $company->establishment_card)}}" class="text-info text-decoration-none" target="_blank" title="Est_Card">Establishment Card</a> <br>
            @endif
        </td>

        <td>
            <button class="btn btn-secondary btn-sm m-1 company-documents-btn" data-id="{{ $company->id }}">
                Documents
            </button>

            <button class="btn btn-primary btn-sm m-1 edit-company-btn" data-id="{{ $company->id }}">
                Edit
            </button>

            <button class="btn btn-danger btn-sm delete-company-btn" data-id="{{ $company->id }}">
                Delete
            </button>

        </td>
    </tr>
@endforeach
