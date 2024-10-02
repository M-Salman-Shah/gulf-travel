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
                </table>
                <div class="card-header">
                    <h5>Documents Details</h5>
                </div>
                    <table class="table table-striped table-bordered text-center">
                        <!-- Row 1: ID Card and Photo -->
                        <tr>
                            <th>ID Card</th>
                            <td>
                                @if (pathinfo($client->id_card_file, PATHINFO_EXTENSION) == 'pdf')
                                    <a href="{{ asset('uploads/' . $client->id_card_file) }}" target="_blank">
                                        <i class="fa-solid fa-file fa-8x text-info"></i>
                                    </a>
                                @elseif (in_array(pathinfo($client->id_card_file, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <a href="{{ asset('uploads/' . $client->id_card_file) }}" target="_blank">
                                        <img src="{{ asset('uploads/' . $client->id_card_file) }}" alt="{{ $client->id_card_file }}" class="img-fluid max-hw-200px" />
                                    </a>
                                @else
                                    <a href="{{ asset('uploads/' . $client->id_card_file) }}" target="_blank">
                                        <i class="fa-regular fa-file-lines fa-8x text-info"></i>
                                    </a>
                                @endif
                            </td>
                            <td>
                                <button onclick="showForm('id_card_file', 'ID card', 'id-card')" class="btn btn-secondary">Edit</button>
                            </td>

                            <th>Photo</th>
                            <td>
                                @if (pathinfo($client->image, PATHINFO_EXTENSION) == 'pdf')
                                    <a href="{{ asset('uploads/' . $client->image) }}" target="_blank">
                                        <i class="fa-solid fa-file fa-8x text-info"></i>
                                    </a>
                                @elseif (in_array(pathinfo($client->image, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <a href="{{ asset('uploads/' . $client->image) }}" target="_blank">
                                        <img src="{{ asset('uploads/' . $client->image) }}" alt="{{ $client->image }}" class="img-fluid max-hw-200px" />
                                    </a>
                                @else
                                    <a href="{{ asset('uploads/' . $client->image) }}" target="_blank">
                                        <i class="fa-regular fa-file-lines fa-8x text-info"></i>
                                    </a>
                                @endif
                            </td>
                            <td>
                                <button onclick="showForm('image', 'Photo', 'images')" class="btn btn-secondary">Edit</button>
                            </td>
                        </tr>

                        <!-- Row 2: Tour Visa and Passport -->
                        <tr>
                            <th>Tour Visa</th>
                            <td>
                                @if (pathinfo($client->tour_visa, PATHINFO_EXTENSION) == 'pdf')
                                    <a href="{{ asset('uploads/' . $client->tour_visa) }}" target="_blank">
                                        <i class="fa-solid fa-file fa-8x text-info"></i>
                                    </a>
                                @elseif (in_array(pathinfo($client->tour_visa, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <a href="{{ asset('uploads/' . $client->tour_visa) }}" target="_blank">
                                        <img src="{{ asset('uploads/' . $client->tour_visa) }}" alt="{{ $client->tour_visa }}" class="img-fluid max-hw-200px" />
                                    </a>
                                @else
                                    <a href="{{ asset('uploads/' . $client->tour_visa) }}" target="_blank">
                                        <i class="fa-regular fa-file-lines fa-8x text-info"></i>
                                    </a>
                                @endif
                            </td>
                            <td>
                                <button onclick="showForm('tour_visa', 'Tour Visa', 'tour-visa')" class="btn btn-secondary">Edit</button>
                            </td>

                            <th>Passport</th>
                            <td>
                                @if (pathinfo($client->passport_file, PATHINFO_EXTENSION) == 'pdf')
                                    <a href="{{ asset('uploads/' . $client->passport_file) }}" target="_blank">
                                        <i class="fa-solid fa-file fa-8x text-info"></i>
                                    </a>
                                @elseif (in_array(pathinfo($client->passport_file, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <a href="{{ asset('uploads/' . $client->passport_file) }}" target="_blank">
                                        <img src="{{ asset('uploads/' . $client->passport_file) }}" alt="{{ $client->passport_file }}" class="img-fluid max-hw-200px" />
                                    </a>
                                @else
                                    <a href="{{ asset('uploads/' . $client->passport_file) }}" target="_blank">
                                        <i class="fa-regular fa-file-lines fa-8x text-info"></i>
                                    </a>
                                @endif
                            </td>
                            <td>
                                <button onclick="showForm('passport_file', 'Passport File', 'passport_file')" class="btn btn-secondary">Edit</button>
                            </td>
                        </tr>

                        <!-- Row 3: Resident Visa and MD -->
                        <tr>
                            <th>Resident Visa</th>
                            <td>
                                @if (pathinfo($client->resident_visa, PATHINFO_EXTENSION) == 'pdf')
                                    <a href="{{ asset('uploads/' . $client->resident_visa) }}" target="_blank">
                                        <i class="fa-solid fa-file fa-8x text-info"></i>
                                    </a>
                                @elseif (in_array(pathinfo($client->resident_visa, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <a href="{{ asset('uploads/' . $client->resident_visa) }}" target="_blank">
                                        <img src="{{ asset('uploads/' . $client->resident_visa) }}" alt="{{ $client->resident_visa }}" class="img-fluid max-hw-200px" />
                                    </a>
                                @else
                                    <a href="{{ asset('uploads/' . $client->resident_visa) }}" target="_blank">
                                        <i class="fa-regular fa-file-lines fa-8x text-info"></i>
                                    </a>
                                @endif
                            </td>
                            <td>
                                <button onclick="showForm('resident_visa', 'Resident Visa', 'resident-visa')" class="btn btn-secondary">Edit</button>
                            </td>

                            <th>MD</th>
                            <td>
                                @if (pathinfo($client->md, PATHINFO_EXTENSION) == 'pdf')
                                    <a href="{{ asset('uploads/' . $client->md) }}" target="_blank">
                                        <i class="fa-solid fa-file fa-8x text-info"></i>
                                    </a>
                                @elseif (in_array(pathinfo($client->md, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <a href="{{ asset('uploads/' . $client->md) }}" target="_blank">
                                        <img src="{{ asset('uploads/' . $client->md) }}" alt="{{ $client->md }}" class="img-fluid max-hw-200px" />
                                    </a>
                                @else
                                    <a href="{{ asset('uploads/' . $client->md) }}" target="_blank">
                                        <i class="fa-regular fa-file-lines fa-8x text-info"></i>
                                    </a>
                                @endif
                            </td>
                            <td>
                                <button onclick="showForm('md', 'MD', 'md')" class="btn btn-secondary">Edit</button>
                            </td>
                        </tr>

                        <!-- Row 4: ST and Labour Card -->
                        <tr>
                            <th>ST</th>
                            <td>
                                @if (pathinfo($client->st, PATHINFO_EXTENSION) == 'pdf')
                                    <a href="{{ asset('uploads/' . $client->st) }}" target="_blank">
                                        <i class="fa-solid fa-file fa-8x text-info"></i>
                                    </a>
                                @elseif (in_array(pathinfo($client->st, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <a href="{{ asset('uploads/' . $client->st) }}" target="_blank">
                                        <img src="{{ asset('uploads/' . $client->st) }}" alt="{{ $client->st }}" class="img-fluid max-hw-200px" />
                                    </a>
                                @else
                                    <a href="{{ asset('uploads/' . $client->st) }}" target="_blank">
                                        <i class="fa-regular fa-file-lines fa-8x text-info"></i>
                                    </a>
                                @endif
                            </td>
                            <td>
                                <button onclick="showForm('st', 'ST', 'st')" class="btn btn-secondary">Edit</button>
                            </td>

                            <th>Labour Card</th>
                            <td>
                                @if (pathinfo($client->labour_card, PATHINFO_EXTENSION) == 'pdf')
                                    <a href="{{ asset('uploads/' . $client->labour_card) }}" target="_blank">
                                        <i class="fa-solid fa-file fa-8x text-info"></i>
                                    </a>
                                @elseif (in_array(pathinfo($client->labour_card, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <a href="{{ asset('uploads/' . $client->labour_card) }}" target="_blank">
                                        <img src="{{ asset('uploads/' . $client->labour_card) }}" alt="{{ $client->labour_card }}" class="img-fluid max-hw-200px" />
                                    </a>
                                @else
                                    <a href="{{ asset('uploads/' . $client->labour_card) }}" target="_blank">
                                        <i class="fa-regular fa-file-lines fa-8x text-info"></i>
                                    </a>
                                @endif
                            </td>
                            <td>
                                <button onclick="showForm('labour_card', 'Labour Card', 'labour-card')" class="btn btn-secondary">Edit</button>
                            </td>
                        </tr>
                    <!-- Row 5: Medical ID and Emirates ID -->
                    <tr>
                        <th>Medical ID</th>
                        <td>
                            @if (pathinfo($client->medical_id, PATHINFO_EXTENSION) == 'pdf')
                                <a href="{{ asset('uploads/' . $client->medical_id) }}" target="_blank">
                                    <i class="fa-solid fa-file fa-8x text-info"></i>
                                </a>
                            @elseif (in_array(pathinfo($client->medical_id, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                <a href="{{ asset('uploads/' . $client->medical_id) }}" target="_blank">
                                    <img src="{{ asset('uploads/' . $client->medical_id) }}" alt="{{ $client->medical_id }}" class="img-fluid max-hw-200px" />
                                </a>
                            @else
                                <a href="{{ asset('uploads/' . $client->medical_id) }}" target="_blank">
                                    <i class="fa-regular fa-file-lines fa-8x text-info"></i>
                                </a>
                            @endif
                        </td>
                        <td>
                            <button onclick="showForm('labour_card', 'Labour Card', 'labour-card')" class="btn btn-secondary">Edit</button>
                        </td>

                        <th>Emirates ID</th>
                        <td>
                            @if (pathinfo($client->emirates_id, PATHINFO_EXTENSION) == 'pdf')
                                <a href="{{ asset('uploads/' . $client->emirates_id) }}" target="_blank">
                                    <i class="fa-solid fa-file fa-8x text-info"></i>
                                </a>
                            @elseif (in_array(pathinfo($client->emirates_id, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                <a href="{{ asset('uploads/' . $client->emirates_id) }}" target="_blank">
                                    <img src="{{ asset('uploads/' . $client->emirates_id) }}" alt="{{ $client->emirates_id }}" class="img-fluid max-hw-200px" />
                                </a>
                            @else
                                <a href="{{ asset('uploads/' . $client->emirates_id) }}" target="_blank">
                                    <i class="fa-regular fa-file-lines fa-8x text-info"></i>
                                </a>
                            @endif
                        </td>
                        <td>
                            <button onclick="showForm('emirates_id', 'Emirates ID', 'emirates_id')" class="btn btn-secondary">Edit</button>
                        </td>
                    </tr>

                    <!-- Row 6: Degree and Visa Stamping Date -->
                    <tr>
                        <th>Degree</th>
                        <td>
                            @if (pathinfo($client->degree, PATHINFO_EXTENSION) == 'pdf')
                                <a href="{{ asset('uploads/' . $client->degree) }}" target="_blank">
                                    <i class="fa-solid fa-file fa-8x text-info"></i>
                                </a>
                            @elseif (in_array(pathinfo($client->degree, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                <a href="{{ asset('uploads/' . $client->degree) }}" target="_blank">
                                    <img src="{{ asset('uploads/' . $client->degree) }}" alt="{{ $client->degree }}" class="img-fluid max-hw-200px" />
                                </a>
                            @else
                                <a href="{{ asset('uploads/' . $client->degree) }}" target="_blank">
                                    <i class="fa-regular fa-file-lines fa-8x text-info"></i>
                                </a>
                            @endif
                        </td>
                        <td>
                            <button onclick="showForm('degree', 'Degree', 'degree')" class="btn btn-secondary">Edit</button>
                        </td>

                        <th>Visa Stamping</th>
                        <td>

                            @if (pathinfo($client->visa_stamping, PATHINFO_EXTENSION) == 'pdf')
                                <a href="{{ asset('uploads/' . $client->visa_stamping) }}" target="_blank">
                                    <i class="fa-solid fa-file fa-8x text-info"></i>
                                </a>
                            @elseif (in_array(pathinfo($client->visa_stamping, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                <a href="{{ asset('uploads/' . $client->visa_stamping) }}" target="_blank">
                                    <img src="{{ asset('uploads/' . $client->visa_stamping) }}" alt="{{ $client->visa_stamping }}" class="img-fluid max-hw-200px" />
                                </a>
                            @else
                                <a href="{{ asset('uploads/' . $client->visa_stamping) }}" target="_blank">
                                    <i class="fa-regular fa-file-lines fa-8x text-info"></i>
                                </a>
                            @endif
                        </td>
                        <td>
                            <button onclick="showForm('visa_stamping', 'Visa Stamping Date', 'visa_stamping')" class="btn btn-secondary">Edit</button>
                        </td>
                    </tr>
                </table>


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
