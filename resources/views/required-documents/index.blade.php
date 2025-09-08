@extends('layouts.web-master')
@section('title', 'Required Documents')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Required Documents</h5>
                <a href="{{ route('required-documents.create') }}" class="btn btn-primary">Add New</a>
            </div>
            <div class="card-body">
                <table class="table table-hover table-bordered">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Service Type</th>
                        <th>Dashboard Section</th>
                        <th>Sort Order</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($requiredDocuments as $document)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $document->name }}</td>
                            <td>{{ $document->serviceType->name ?? '' }}</td>
                            <td>{{ $document->dashboardSection->name ?? '' }}</td>
                            <td>{{ $document->sort_order }}</td>
                            <td>
                                <a href="{{ route('required-documents.edit', $document->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('required-documents.destroy', $document->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
