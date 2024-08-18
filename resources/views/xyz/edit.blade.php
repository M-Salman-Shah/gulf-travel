@extends('layouts.web-master')
@section('title','Roles')
@section('content')
    <!-- resources/views/xyz/edit.blade.php -->

    <h1>Edit XYZ</h1>
    <form action="{{ route('xyz.update', $xyz->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('xyz.form')
        <button type="submit">Update</button>
    </form>

@endsection
