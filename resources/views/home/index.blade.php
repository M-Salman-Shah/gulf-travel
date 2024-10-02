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
        <div class="text-center">
            <div class="row mb-4">
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm" style="background-color: #ffadad;">
                        <div class="card-header bg-dark text-light">
                            Pending Passports
                        </div>
                        <div class="card-body">
                            <p class="display-6 text-dark">{{ $pendingPassports }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm" style="background-color: #ffd6a5;">
                        <div class="card-header bg-dark text-light">
                            Pending ID Cards
                        </div>
                        <div class="card-body">
                            <p class="display-6 text-dark">{{ $pendingIDCards }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm" style="background-color: #fdffb6;">
                        <div class="card-header bg-dark text-light">
                            Pending Images
                        </div>
                        <div class="card-body">
                            <p class="display-6 text-dark">{{ $pendingImages }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm" style="background-color: #caffbf;">
                        <div class="card-header bg-dark text-light">
                            Pending Tour Visas
                        </div>
                        <div class="card-body">
                            <p class="display-6 text-dark">{{ $pendingTourVisas }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm" style="background-color: #9bf6ff;">
                        <div class="card-header bg-dark text-light">
                            Pending Resident Visas
                        </div>
                        <div class="card-body">
                            <p class="display-6 text-dark">{{ $pendingResidentVisas }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm" style="background-color: #a0c4ff;">
                        <div class="card-header bg-dark text-light">
                            Pending MDs
                        </div>
                        <div class="card-body">
                            <p class="display-6 text-dark">{{ $pendingMDs }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm" style="background-color: #bdb2ff;">
                        <div class="card-header bg-dark text-light">
                            Pending STs
                        </div>
                        <div class="card-body">
                            <p class="display-6 text-dark">{{ $pendingSTs }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm" style="background-color: #ffc6ff;">
                        <div class="card-header bg-dark text-light">
                            Pending Labour Cards
                        </div>
                        <div class="card-body">
                            <p class="display-6 text-dark">{{ $pendingLabourCards }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm" style="background-color: #fffffc;">
                        <div class="card-header bg-dark text-light">
                            Pending Medical IDs
                        </div>
                        <div class="card-body">
                            <p class="display-6 text-dark">{{ $pendingMedicalIDs }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm" style="background-color: #fdfd96;">
                        <div class="card-header bg-dark text-light">
                            Pending Emirates IDs
                        </div>
                        <div class="card-body">
                            <p class="display-6 text-dark">{{ $pendingEmiratesIDs }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm" style="background-color: #ffb6b9;">
                        <div class="card-header bg-dark text-light">
                            Pending Degrees
                        </div>
                        <div class="card-body">
                            <p class="display-6 text-dark">{{ $pendingDegrees }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm" style="background-color: #dcedc1;">
                        <div class="card-header bg-dark text-light">
                            Pending Visa Stampings
                        </div>
                        <div class="card-body">
                            <p class="display-6 text-dark">{{ $pendingVisaStampings }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
