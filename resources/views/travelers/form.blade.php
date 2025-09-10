@extends('layouts.web-master')

@section('content')
    <div class="container">
        <form method="POST"
              action="{{ route('traveler.profile.update') }}"
              enctype="multipart/form-data">
        @csrf
        @if(isset($traveler))
            @method('PUT')
        @endif
        @include('travelers._form')
            <div class="col-sm-12 mt-3">
                <button class="btn {{ isset($traveler) ? 'btn-success' : 'btn-primary' }}">
                    {{ isset($traveler) ? 'Update' : 'Save' }}
                </button>
                <a href="{{ route('travelers.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
