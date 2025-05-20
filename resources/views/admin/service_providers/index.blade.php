@extends('layouts.web-master')

@section('content')
<div class="container">
    <h2>Service Providers</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('service-providers.create') }}" class="btn btn-primary mb-3">Add New Provider</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Logo</th>
                <th>Assigned Users</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($providers as $provider)
                <tr>
                    <td>{{ $provider->name }}</td>
                    <td>{{ $provider->email }}</td>
                    <td>
                        @if($provider->logo)
                            <img src="{{ asset('storage/' . $provider->logo) }}" width="60" />
                        @endif
                    </td>
                    <td>
                        @if($provider->users->count() > 0)
                            <ul class="list-unstyled mb-0">
                                @foreach($provider->users as $user)
                                    <li>{{ $user->name }} ({{ $user->email }})</li>
                                @endforeach
                            </ul>
                        @else
                            <span class="text-muted">No users assigned</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('service-providers.edit', $provider) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('service-providers.destroy', $provider) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this provider?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
