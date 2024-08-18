@extends('layouts.web-master')
@section('title','Roles')
@section('content')
    <!-- resources/views/xyz/create.blade.php -->

    <h1>Create XYZ</h1>
    <form action="{{ route('xyz.store') }}" method="POST">
        @include('xyz.form')
        <button type="submit">Save</button>
    </form>


@endsection
