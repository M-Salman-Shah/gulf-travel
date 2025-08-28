@extends('layouts.public')
@section('title','Pricing – Gulf Travelers')
@section('content')
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h1 class="fw-bold">Simple, transparent pricing</h1>
                <p class="text-muted">Choose a plan that fits your agency.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="border rounded-3 p-4 h-100">
                        <h5 class="fw-semibold">Starter</h5>
                        <div class="display-6 fw-bold">AED 99<span class="fs-6 fw-normal">/mo</span></div>
                        <ul class="mt-3 text-muted">
                            <li>Up to 2 users</li>
                            <li>Clients & Travelers</li>
                            <li>Invoices & Payments</li>
                            <li>Email support</li>
                        </ul>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">Start Free</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded-3 p-4 h-100 position-relative">
                        <span class="badge text-bg-primary position-absolute top-0 start-50 translate-middle">Popular</span>
                        <h5 class="fw-semibold mt-3">Professional</h5>
                        <div class="display-6 fw-bold">AED 249<span class="fs-6 fw-normal">/mo</span></div>
                        <ul class="mt-3 text-muted">
                            <li>Up to 10 users</li>
                            <li>Advanced permissions</li>
                            <li>Document automation</li>
                            <li>Email + chat support</li>
                        </ul>
                        <a href="{{ route('register') }}" class="btn btn-primary w-100">Choose Professional</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded-3 p-4 h-100">
                        <h5 class="fw-semibold">Business</h5>
                        <div class="display-6 fw-bold">AED 499<span class="fs-6 fw-normal">/mo</span></div>
                        <ul class="mt-3 text-muted">
                            <li>Unlimited users</li>
                            <li>API & integrations</li>
                            <li>Priority support</li>
                            <li>Dedicated success manager</li>
                        </ul>
                        <a href="{{ route('public.contact') }}" class="btn btn-outline-primary w-100">Talk to Sales</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
