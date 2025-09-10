<div class="card-body">
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Name</th>
            <th>Sort Order</th>
            <th>Service Types</th>
            <th style="width: 180px">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($dashboardSections as $section)
            <tr>
                <td>{{ $section->name }}</td>
                <td>{{ $section->sort_order ?? '-' }}</td>
                <td>
                    @foreach($section->serviceTypes as $st)
                        <span class="badge bg-info text-dark">{{ $st->name }}</span>
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('dashboard-sections.edit', $section) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('dashboard-sections.destroy', $section) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Are you sure?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>




