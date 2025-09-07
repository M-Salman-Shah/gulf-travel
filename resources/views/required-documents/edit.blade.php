@extends('layouts.web-master')
@section('title', 'Edit Required Document')
@section('content')
<div class="content">
    <div class="card">
        <div class="card-header">
            <h5>Edit Required Document</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('required-documents.update', $requiredDocument->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('required-documents._form')
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection
