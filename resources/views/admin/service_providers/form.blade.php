@extends('layouts.web-master')

@section('content')
    <div class="container">
        <h2>{{ isset($service_provider) ? 'Edit' : 'Add' }} Service Provider</h2>

        <form method="POST"
            action="{{ isset($service_provider) ? route('service-providers.update', $service_provider) : route('service-providers.store') }}"
            enctype="multipart/form-data">
            @csrf
            @if(isset($service_provider))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $service_provider->name ?? '') }}"
                    required>
                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                    value="{{ old('email', $service_provider->email ?? '') }}" required>
                @error('email') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Assigned Users</label>
                    <select name="assigned_user_ids[]" class="form-control" multiple>
                        @foreach($users as $user)
                            @if(isset($service_provider) && $user->service_provider_id == $service_provider->id)
                                <option value="{{ $user->id }}" selected>{{ $user->name }} ({{ $user->email }})</option>
                            @endif
                        @endforeach
                    </select>
                    @if(!isset($service_provider) || $users->where('service_provider_id', $service_provider->id)->isEmpty())
                        <p class="text-muted">No users assigned yet.</p>
                    @else
                        <small class="text-muted">Select users to unassign from this service provider</small>
                    @endif
                </div>

                <div class="col-md-6">
                    <label>Assign New Users</label>
                    <select name="user_ids[]" class="form-control" multiple>
                        @foreach($users as $user)
                            @if($user->service_provider_id === null || (isset($service_provider) && $user->service_provider_id != $service_provider->id))
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endif
                        @endforeach
                    </select>
                    <small class="text-muted">Hold Ctrl or Cmd to select multiple users to assign</small>
                    @error('user_ids') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label>Logo</label><br>
                @if(!empty($service_provider?->logo))
                    <img src="{{ asset('storage/' . $service_provider->logo) }}" width="60" class="mb-2"><br>
                @endif
                <input type="file" name="logo" class="form-control">
                @error('logo') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <button class="btn {{ isset($service_provider) ? 'btn-success' : 'btn-primary' }}">
                {{ isset($service_provider) ? 'Update' : 'Save' }}
            </button>
            <a href="{{ route('service-providers.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection