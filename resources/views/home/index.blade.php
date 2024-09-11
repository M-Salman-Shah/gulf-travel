@extends('layouts.web-master')
@section('title','Home')
@section('content')
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h5>Home</h5>
            </div>
            <div  class=" card-body">
                {{ auth()->user()?->name }}
                @if ($showWelcomeMessage)
                    <div class="alert alert-success">
                        Welcome back, {{ Auth::user()->name }}!
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
