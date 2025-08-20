@extends('layouts.web-master')

@section('content')
    <div class="bg-light p-4 rounded">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="mb-0">Roles</h1>
            <a href="{{ route('roles.create') }}" class="btn btn-primary">Add role</a>
        </div>
        <div class="lead">
            Manage your roles here.
        </div>

        <div class="mt-2">
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        <table class="table table-bordered">
          <tr>
             <th width="1%">No</th>
             <th>Name</th>
             @if(auth()->user()->roles->contains('name', 'super_admin'))
                <th>Traveler</th>
             @endif
             <th width="3%" colspan="3">Action</th>
          </tr>
            @foreach ($roles as $key => $role)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $role->name }}</td>
                @if(auth()->user()->roles->contains('name', 'super_admin'))
                    <td>{{ $role->traveler ? $role->traveler->name : 'System Role' }}</td>
                @endif
                <td>
                    <a class="btn btn-info btn-sm" href="{{ route('roles.show', $role->id) }}">Show</a>
                </td>
                <td>
                    <a class="btn btn-primary btn-sm" href="{{ route('roles.edit', $role->id) }}">Edit</a>
                </td>
                <td>
                    <form action="{{ route('roles.destroy', $role->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this role?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>

        <div class="d-flex">
            {!! $roles->links() !!}
        </div>

    </div>
@endsection
