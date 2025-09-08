<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ url('/') }}">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- Bootstrap JS (اگر آپ Bootstrap 5 use کر رہے ہیں) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>

    <title>@yield('title') | Gulf Travelers</title>
    <link rel="icon" href="{{ asset('storage/images/logos/gulf-travel.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="container-fluid" style="font-size: 14px">
    <div class="row">
        <div class="sidebar-menu pl-0" id="sidebar_column">
            <div class="side-bar">
                <div class="main-logo">
                    <img src="{{url(LOGO_PATH)}}" alt="logo-gulf-traveler">
                </div>
                @include('layouts.partials.side-menu')
            </div>
        </div>
        <div class="main-content-section" id="main_column">
            <div class="content position-relative">
                <div id="toastContainer" class="p-3 text-center">
                    <div class="toast-container position-fixed p-3" style="z-index: 1100; top: 20px; right: 20px;">
                        <div id="liveToast" class="toast align-items-center text-white bg-success border-0"
                             role="alert" aria-live="assertive" aria-atomic="true">
                            <div class="d-flex">
                                <div class="toast-body" id="toastMessage">
                                    <!-- Message goes here -->
                                    this is my message
                                </div>
                                <button type="button" class="ml-2 mb-1 close text-danger" data-dismiss="toast" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @yield('content')
            </div>
            <footer>
                <!-- footer content goes here -->
            </footer>
        </div>
    </div>
</div>
<script>
    window.baseUrl = '{{ url('/')}}';
</script>
@yield('scripts')
</body>
</html>

{{--    <link href="{!! url('assets/css/select2.css') !!}" rel="stylesheet">--}}

{{--    <link rel="preconnect" href="https://fonts.googleapis.com">--}}
{{--    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>--}}
{{--    <link--}}
{{--        href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;500;600;700&family=Open+Sans:wght@300;400&display=swap"--}}
{{--        rel="stylesheet">--}}
{{--    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"--}}
{{--          integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="--}}
{{--          crossorigin="anonymous" referrerpolicy="no-referrer"/>--}}
{{--    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css"/>--}}




{{--<script src="{{url('assets/js/select2.js')}}"></script>--}}
{{--<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>--}}
{{--<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>--}}



