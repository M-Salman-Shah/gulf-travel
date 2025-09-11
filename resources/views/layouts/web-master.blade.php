<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="base-url" content="{{ url('/') }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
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



