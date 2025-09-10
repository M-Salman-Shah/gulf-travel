<div class="row">
    <!-- Left Side: Form -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="form-group">
                    <label for="name">Title</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $requiredDocument->name ?? '' }}" required>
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
                <div class="form-group">
                    <label for="sort_order">Sort Order</label>
                    <input type="number" name="sort_order" id="sort_order" class="form-control"
                           value="{{ $requiredDocument->sort_order ?? 0 }}">
                </div>
                <div class="form-group text-center">
                    <button type="submit" class="btn btn-primary mt-3">Save</button>
                </div>
            </div>
        </div>
    </div>
</div>
