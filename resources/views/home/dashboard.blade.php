@extends('layouts.web-master')
@section('title','Home')
@section('content')
    <style>
        .dashboard-menu-color {
            color : #3f5d83 !important;
        }
    </style>
    <div class="content">
        <div class="card border-0 shadow-sm mb-4" style="background-color: #f8f9fa;">
            <div class="card-header bg-secondary text-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Welcome Home</h5>
                <div>
                    <div class="dropdown d-inline">
                        <button class="btn btn-light btn-sm dropdown-toggle fw-bolder dashboard-menu-color mr-2"
                                type="button" id="serviceTypeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Service Types
                        </button>
                        <ul class="dropdown-menu p-2" aria-labelledby="serviceTypeDropdown">
                            <form action="{{ route('dashboard') }}" method="GET">
                                <input type="hidden" name="filters_submitted" value="1">
                                @foreach($serviceTypes as $serviceType)
                                    <li class="form-check">
                                        <input class="form-check-input" type="checkbox" name="service_type_id[]" value="{{ $serviceType->id }}"
                                            {{ in_array($serviceType->id, $serviceTypeIds ?? []) ? 'checked' : '' }} id="serviceType{{ $serviceType->id }}">
                                        <label class="form-check-label fw-bolder dashboard-menu-color" for="serviceType{{ $serviceType->id }}">
                                            {{ $serviceType->name }}
                                        </label>
                                    </li>
                                @endforeach
                                <li class="mt-2">
                                    <button type="submit" class="btn btn-sm btn-primary w-100">Apply</button>
                                </li>
                            </form>
                        </ul>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-light btn-sm mr-5 fw-bolder dashboard-menu-color">Profile</a>
                </div>
            </div>
            <div class="card-body p-0">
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
            <h3 class="text-dark border-bottom pb-2 text-center">{{ $card['title'] }}</h3>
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
    <script>
        document.querySelectorAll('.dropdown-menu form').forEach((form) => {
            form.addEventListener('click', function (e) {
                e.stopPropagation();
            });
        });
    </script>
@endsection

