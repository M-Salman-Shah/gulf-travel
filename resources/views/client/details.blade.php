@extends('layouts.web-master')
@section('title','Client Details')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Clients Details</h5>
            </div>
            <div class=" card-body">
                @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif
                <table class="table table-striped table-bordered">
                    <tr>
                        <th>Name</th>
                        <td>{{$client->name}}</td>
                        <th>Father Name</th>
                        <td>{{$client->father_name}}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{$client->email}}</td>
                        <th>Passport</th>
                        <td>{{$client->passport}}</td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td>{{$client->phone}}</td>
                        <th>Date of Birth</th>
                        <td>{{$client->dob}}</td>
                    </tr>
                    <tr>
                        <th>Gender</th>
                        <td>{{$client->gender}}</td>
                        <th>Company</th>
                        <td>{{$client->company->name}}</td>
                    </tr>
                    <tr>
                        <th>Visa Expiry Date</th>
                        <td>{{$client->visa_expiry_date}}</td>
                        <th></th>
                        <td></td>
                    </tr>
                </table>
                <div class="card-header">
                    <h5>Documents Details</h5>
                </div>
                <div class="row text-center">
                    @foreach($documents as $document)
                        <div class="col-md-6 col-xl-4 mb-2">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-header bg-info ">
                                    {{$document["title"]}}
                                </div>
                                <div class="card-body">
                                    @if (in_array(pathinfo($document["file"], PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png','PNG', 'gif', 'webp']))
                                        <a href="{{ asset('uploads/' . $document["file"]) }}" target="_blank">
                                            <img src="{{ asset('uploads/' . $document["file"]) }}" alt="Image" class="img-fluid max-hw-200px" />
                                        </a>
                                    @elseif($document["file"])
                                        <a href="{{ asset('uploads/' . $document["file"]) }}" target="_blank">
                                            <i class="fa-solid fa-file fa-8x text-info"></i>
                                        </a>
                                    @else
                                        <i>No File</i>
                                    @endif
                                </div>
                                <div class="card-footer bg-secondary">
                                    <button onclick="showForm('{{$document["column"]}}', '{{$document["title"]}}', '{{$document["path"]}}')" class="btn btn-warning" title="Edit"><i class="fas fa-edit"></i></button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="updateDocumentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <form action="/client/{{$client->id}}/file-upload" id="uploadFileForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="column-name" name="column_name" value="">
                    <input type="hidden" id="file-path" name="file_path" value="">
                    <div id="data" class="row p-5" >
                        <div class="col-md-4 col-sm-12 form-group my-1 text-end">
                            <label id="file-label" for="file-input" class="">Label Name</label>
                        </div>
                        <div class="col-md-8 col-sm-12 form-group my-1">
                            <input type="file" id="file-input" name="file" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-12 m-5 text-center">
                        <button type="submit" class="btn btn-lg btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Confirm Delete Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" onclick="confirmDeleteClient(this.value)" value=""
                            id="confirmDeleteBtn">Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    <script>
        function showForm(column , label , path = '' ) {
            // column-name
            document.getElementById("column-name").setAttribute("value", column);
            // file-path
            document.getElementById("file-path").setAttribute("value", path);
            // label
            document.getElementById("file-label").innerText= label ;
            // Show the modal
            $("#updateDocumentModal").modal("show");
        }

        const uploadFile = (id) => {
            let form = document.getElementById("uploadFileForm") ;
            // let form = $("#uploadFileForm");
            let formData = new FormData(form);
            $.ajax({
                type: "post",
                url: "{{ url('/')}}/client/" + id + "/file-upload",
                data: formData,
                processData: false,
                contentType: false,
                success: function (resp) {
                    resp = JSON.parse(resp)
                    displayMessages(resp.message);
                },
            })};
    </script>
@endsection
