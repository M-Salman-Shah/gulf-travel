<div class="row">
    <!-- Left Side: Form -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Required Document Form</h5>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="name">Title</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $requiredDocument->name ?? '' }}" required>
                </div>
                <div class="form-group">
                    <label for="service_type_id">Service Type</label>
                    <select name="service_type_id" id="service_type_id" class="form-control">
                        <option value="">Select Service Type</option>
                        @foreach ($serviceTypes as $serviceType)
                            <option value="{{ $serviceType->id }}" {{ (isset($requiredDocument) && $requiredDocument->service_type_id == $serviceType->id) ? 'selected' : '' }}>
                                {{ $serviceType->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="dashboard_section_id">Dashboard Section</label>
                    <select name="dashboard_section_id" id="dashboard_section_id" class="form-control">
                        <option value="">Select Dashboard Section</option>
                        @foreach ($dashboardSections as $dashboardSection)
                            <option value="{{ $dashboardSection->id }}" {{ (isset($requiredDocument) && $requiredDocument->dashboard_section_id == $dashboardSection->id) ? 'selected' : '' }}>
                                {{ $dashboardSection->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Side: Section CRUD -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Dashboard Sections</h5>
                <button type="button" class="btn btn-success btn-sm" onclick="showAddSectionModal()">Add New</button>
            </div>
            <div class="card-body">
                <ul class="list-group" id="dashboard-sections-list">
                    @foreach ($dashboardSections as $dashboardSection)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $dashboardSection->name }}
                            <button class="btn btn-danger btn-sm" onclick="deleteSection({{ $dashboardSection->id }})">Delete</button>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Add Section Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1" aria-labelledby="addSectionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addSectionModalLabel">Add New Dashboard Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                    <div class="form-group">
                        <label for="new_section_name">Section Name</label>
                        <input type="text" id="new_section_name"  class="form-control">
                    </div>
                    <button type="button" class="btn btn-primary mt-3" onclick="addSection()">Save</button>
            </div>
        </div>
    </div>
</div>

<script>
    function showAddSectionModal() {
        $('#addSectionModal').modal('show');
    }

    function addSection() {
        const name = document.getElementById('new_section_name').value;

        if (!name) {
            alert('Section name is required');
            return;
        }

        $.ajax({
            url: "{{ route('dashboard-sections.store') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                name: name
            },
            success: function (response) {
                const section = response.section;
                const list = document.getElementById('dashboard-sections-list');
                const listItem = document.createElement('li');
                listItem.className = 'list-group-item d-flex justify-content-between align-items-center';
                listItem.innerHTML = `
                    ${section.name}
                    <button class="btn btn-danger btn-sm" onclick="deleteSection(${section.id})">Delete</button>
                `;
                list.appendChild(listItem);

                const select = document.getElementById('dashboard_section_id');
                const option = document.createElement('option');
                option.value = section.id;
                option.text = section.name;
                select.appendChild(option);
                select.value = section.id;

                $('#addSectionModal').modal('hide');
                document.getElementById('new_section_name').value = '';
            },
            error: function () {
                alert('Error adding section');
            }
        });
    }

    function deleteSection(sectionId) {
        if (!confirm('Are you sure you want to delete this section?')) return;

        $.ajax({
            url: `/dashboard-sections/${sectionId}`,
            type: "DELETE",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function () {
                const list = document.getElementById('dashboard-sections-list');
                const listItem = list.querySelector(`button[onclick="deleteSection(${sectionId})"]`).parentElement;
                listItem.remove();

                const select = document.getElementById('dashboard_section_id');
                const option = select.querySelector(`option[value="${sectionId}"]`);
                if (option) option.remove();
            },
            error: function () {
                alert('Error deleting section');
            }
        });
    }
</script>
