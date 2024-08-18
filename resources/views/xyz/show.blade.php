@extends('layouts.web-master')
@section('title','Roles')
@section('content')
    <!-- resources/views/xyz/show.blade.php -->

    <h1>{{ $xyz->description }}</h1>
    <p><strong>Active:</strong> {{ $xyz->is_active ? 'Yes' : 'No' }}</p>
    <p><strong>JSON Data:</strong> {{ $xyz->json_data }}</p>
    <a href="{{ route('xyz.edit', $xyz->id) }}">Edit</a>

@endsection
