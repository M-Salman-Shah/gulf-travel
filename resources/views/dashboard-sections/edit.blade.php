@extends('layouts.web-master')
@section('title', 'Edit Dashboard Section')
@section('content')
    <div class="container">
        <h2>Edit Dashboard Section</h2>

        <form action="{{ route('dashboard-sections.update', $dashboardSection) }}" method="POST">
            @csrf @method('PUT')

            {{-- Hidden traveler_id --}}
            <input type="hidden" name="traveler_id" value="{{ auth()->user()->traveler_id }}">

            <div class="mb-3">
                <label class="form-label">Section Name</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $dashboardSection->name) }}" required>
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control"
                       value="{{ old('sort_order', $dashboardSection->sort_order) }}">
                @error('sort_order') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Service Types</label>
                <div class="row">
                    @foreach($serviceTypes as $st)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input type="checkbox" name="service_type_ids[]" value="{{ $st->id }}"
                                       class="form-check-input" id="st{{ $st->id }}"
                                    {{ in_array($st->id, $selectedIds) ? 'checked' : '' }}>
                                <label for="st{{ $st->id }}" class="form-check-label">{{ $st->name }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <button class="btn btn-success">Update</button>
            <a href="{{ route('dashboard-sections.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
