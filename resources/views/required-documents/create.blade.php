@extends('layouts.web-master')
@section('title', 'Add Required Document')
@section('content')
<div class="content">
    <div class="card">
        <div class="card-header">
            <h5>Add Required Document</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('required-documents.store') }}" method="POST">
                @csrf
                @include('required-documents._form')
                <button type="submit" class="btn btn-primary mt-4">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection
