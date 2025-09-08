<form action="javascript:void(0)" onsubmit="updateRequiredDocument({{$document->id}})" id="updateAgencyForm" method="POST">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Update Required Document</h5>
    </div>
    <div class="modal-body">
        @method('PUT')
        @csrf
        <div class="form-group">
            <label for="name">Name</label>
            <input id="name" type="text" name="title" class="form-control" value="{{ $document->title }}" required>
            <label for="select"></label>
            <select name="service_type_id" id="select"  class="form-control w-100 mt-1">
{{--                <option value="{{ $document->serviceType->name ?? 'N/A' }}">{{ $document->serviceType->name ?? 'N/A' }}</option>--}}
{{--                @foreach($serviceTypes as $serviceType)--}}
{{--                    <option value="{{ $serviceType->id }}">{{ $serviceType->name }}</option>--}}
{{--                @endforeach--}}

                <option value="">Select Service Type</option>
                @foreach($serviceTypes as $serviceType)
                    <option value="{{ $serviceType->id }}"
                        {{ $document->service_type_id == $serviceType->id ? 'selected' : '' }}>
                        {{ $serviceType->name }}
                    </option>
                @endforeach
            </select>
        </div>

    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Update Required Document</button>
    </div>
</form>
