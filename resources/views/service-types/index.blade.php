@extends('layouts.web-master')
@section('title','Service Types')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Service Types</h3>
                        <div class="card-tools">
                            <a href="{{ route('service-types.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Add New Service Type
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <table class="table table-bordered table-striped">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Traveler</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($serviceTypes as $serviceType)
                                <tr>
                                    <td>{{ $serviceType->id }}</td>
                                    <td>{{ $serviceType->name }}</td>
                                    <td>{{ $serviceType->traveler->name ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('service-types.edit', $serviceType) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('service-types.destroy', $serviceType) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this service type?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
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
@endsection
