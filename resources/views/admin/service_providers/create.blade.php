@extends('layouts.web-master')

@section('content')
<div class="container">
    <h2>Add Service Provider</h2>

    <form method="POST" action="{{ route('service-providers.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Logo</label>
            <input type="file" name="logo" class="form-control">
            @error('logo') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary">Save</button>
        <a href="{{ route('service-providers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
