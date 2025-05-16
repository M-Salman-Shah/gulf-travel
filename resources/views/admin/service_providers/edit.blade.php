@extends('layouts.web-master')

@section('content')
<div class="container">
    <h2>Edit Service Provider</h2>

    <form method="POST" action="{{ route('service-providers.update', $service_provider) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $service_provider->name }}" required>
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $service_provider->email }}" required>
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Logo</label><br>
            @if($service_provider->logo)
                <img src="{{ asset('storage/' . $service_provider->logo) }}" width="60" class="mb-2"><br>
            @endif
            <input type="file" name="logo" class="form-control">
            @error('logo') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('service-providers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
