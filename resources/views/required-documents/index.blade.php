@extends('layouts.web-master')
@section('title', 'Required Documents')
@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Required Documents</h5>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="dashboard-sections-tab" data-toggle="tab" href="#dashboard-sections" role="tab" aria-controls="dashboard-sections" aria-selected="true">Dashboard Sections</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="required-documents-tab" data-toggle="tab" href="#required-documents" role="tab" aria-controls="required-documents" aria-selected="false">Required Documents</a>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="dashboard-sections" role="tabpanel" aria-labelledby="dashboard-sections-tab">

                        <div class="content">
                            <div class="card">
                                <div class="card-header text-right">
                                    <a href="{{ route('dashboard-sections.create') }}" class="btn btn-primary mb-3">+ New Section</a>
                                </div>
                                @include('dashboard-sections.index')
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="required-documents" role="tabpanel" aria-labelledby="required-documents-tab">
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
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
