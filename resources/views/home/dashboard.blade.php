@extends('layouts.web-master')
@section('title','Home')
@section('content')
    <div class="content">
        <div class="card border-0 shadow-sm mb-4" style="background-color: #f8f9fa;">
            <div class="card-header bg-secondary text-light">
                <h5 class="mb-0">Welcome Home</h5>
            </div>
            <div class="card-body">
                <p class="mb-3">You are logged in as: <span class="text-info">{{ auth()->user()->name }}</span></p>
                @if ($showWelcomeMessage)
                    <div class="alert alert-primary d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <span>Glad to see you again, <strong>{{ Auth::user()->name }}</strong>!</span>
                    </div>
                @endif
            </div>
        </div>
        <div class="row text-center">
            @foreach($cards as $card)
                @if($card['count'] === 'line')
                    </div>
                    <div class="col-12 mb-4">
                        <h3 class="text-dark border-bottom pb-2">{{ $card['title'] }}</h3>
                    </div>
                    <div class="row text-center">
                @else
                    <div class="col-md-4 col-lg-3 mb-4">
                        <div class="card border-0 shadow-sm" style="background-color:{{ $card['bgColor'] }};">
                            <div class="card-header bg-dark text-light">
                                {{ $card['title'] }}
                            </div>
                            <div class="card-body">
                                <p class="display-6 text-dark">{{ $card['count'] }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@endsection
