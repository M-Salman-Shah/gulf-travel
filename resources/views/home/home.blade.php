@extends('layouts.public')
@section('title','Gulf Travelers – All-in-one Portal for Travel Agencies')
@section('content')
    <section class="hero py-5">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <h1 class="fw-bold display-5">Run your travel agency on one portal.</h1>
                    <p class="lead text-muted mt-3">
                        Clients, invoices, payments, travelers, and documents—organized and automated for Gulf market workflows.
                    </p>
                    <div class="mt-4 d-flex gap-2">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Start Free</a>
                        <a href="{{ route('public.pricing') }}" class="btn btn-outline-primary btn-lg">See Pricing</a>
                    </div>
                    <div class="mt-3 text-muted small">No credit card required · Cancel anytime</div>
                </div>
                <div class="col-lg-6">
                    <div class="ratio ratio-16x9 shadow-soft rounded-3 border">
                        <img src="{{ asset('storage/images/web/dashboard.jpg') }}" class="w-100 h-100 object-fit-cover rounded-3" alt="Dashboard preview">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-4">
                <h2 class="fw-bold">Everything you need</h2>
                <p class="text-muted">Purpose-built for travel agencies in the Gulf.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-4 h-100 border rounded-3">
                        <h5 class="fw-semibold">Client & Traveler CRM</h5>
                        <p class="text-muted">Profiles, documents, and history in one view. Quick search and filters.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 h-100 border rounded-3">
                        <h5 class="fw-semibold">Invoices & Payments</h5>
                        <p class="text-muted">Issue invoices, track received amounts, and view payment history instantly.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 h-100 border rounded-3">
                        <h5 class="fw-semibold">Roles & Permissions</h5>
                        <p class="text-muted">Granular access control for admins, agents, and finance teams.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6 order-lg-2">
                    <img src="{{ asset('images/feature-automation.png') }}" class="img-fluid rounded-3 border shadow-soft" alt="">
                </div>
                <div class="col-lg-6">
                    <h3 class="fw-bold">Fast document handling</h3>
                    <p class="text-muted">Upload once, neatly organized by year/month/week. Stamp, signatures, and logos supported in PDFs.</p>
                    <ul class="text-muted mb-3">
                        <li>Auto-structured storage</li>
                        <li>PDF exports for invoices</li>
                        <li>Clean audit trail</li>
                    </ul>
                    <a href="{{ route('public.pricing') }}" class="btn btn-outline-primary">Compare plans</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container text-center">
            <h3 class="fw-bold mb-3">Ready to streamline your agency?</h3>
            <p class="text-muted">Start free, invite your team, and see the difference in a day.</p>
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Create Account</a>
        </div>
    </section>
@endsection
