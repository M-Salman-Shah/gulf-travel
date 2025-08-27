@extends('layouts.public')
@section('title','Contact – Gulf Travelers')
@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6">
                    <h1 class="fw-bold">Let’s talk</h1>
                    <p class="text-muted">Questions about pricing, onboarding, or custom needs? Send a message.</p>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('public.contact.submit') }}" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" rows="5" class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                            @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <button class="btn btn-primary">Send</button>
                    </form>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <div class="border rounded-3 p-4 bg-light h-100">
                        <h5 class="fw-semibold">Contact Details</h5>
                        <p class="text-muted mb-1">support@gulftravelers.com</p>
                        <p class="text-muted">+971 55 000 0000</p>
                        <hr>
                        <h6 class="fw-semibold">Office</h6>
                        <p class="text-muted">Dubai, UAE</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
