@extends('layouts.public')
@section('title','About – Gulf Travelers')
@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-7">
                    <h1 class="fw-bold">Built for Gulf travel agencies</h1>
                    <p class="text-muted">Gulf Travelers is crafted to solve real back-office problems—document chaos, scattered payments, and slow reporting. We unify your operations so your team focuses on service, not spreadsheets.</p>
                    <ul class="text-muted">
                        <li>Multi-role access (admin, Managers, Accountants, Agents)</li>
                        <li>Traveler profiles, documents, stamping & signatures</li>
                        <li>Invoices, received amounts, and history</li>
                        <li>Fast onboarding and clean UI</li>
                    </ul>
                </div>
                <div class="col-lg-5">
                    <div class="border rounded-3 p-4 bg-light">
                        <h5 class="fw-semibold">Our mission</h5>
                        <p class="text-muted">Give every agency—small or large—the tools to operate like a modern, data-driven business.</p>
                        <a href="{{ route('public.contact') }}" class="btn btn-primary">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
