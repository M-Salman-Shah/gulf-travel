<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Visa Portal </title>

    <!-- Bootstrap core CSS -->
    <link href="{!! url('assets/bootstrap/css/bootstrap.min.css') !!}" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link rel="stylesheet" href="{{url('assets/css/web.css')}}">

    <!--     Bootstrap CSS for fonts/fonts-awesome    -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;500;600;700&family=Open+Sans:wght@300;400&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <style>
        .active {
            background-color: #ffb4c7;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container-fluid" style="font-size: 14px">
        <div class="row">
            <div class="sidebar-menu pl-0" id="sidebar_column">
                <div class="side-bar">
                    <div class="main-logo">
                        <img src="{{url('/theme/logo-mega.png')}}" alt="logo-mega">
                    </div>
                    <div class="main-logo">
                        <div>
                            Current User: {{ auth()->user()?->name ?? 'Guest' }}
                        </div>
                        <div>
                            Service Provider: {{ auth()->user()?->serviceProvider?->name ?? 'N/A' }}
                        </div>
                    </div>

                    @include('layouts.partials.side-menu')

                </div>
            </div>

            <div class="main-content-section" id="main_column">
                <div class="content position-relative">
                    <div id="toastContainer" class="p-3" style="position:fixed; top:0; right:0;z-index: 1;"></div>
                    @yield('content')
                </div>
                <footer>
                    <!-- footer content goes here -->
                </footer>
            </div>
        </div>
    </div>

    <script src="{{url('assets/jquery/jquery.3.5.1.min.js')}}"></script>

    {{--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>--}}

    {{-- umd/popper.min.js => its download link --}}
    <script src="{{url('assets/bootstrap/js/popper.min.js')}}"></script>

    <script src="{{url('assets/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{url('assets/js/main.js')}}"></script>
    <script src="{{url('assets/css/select2.css')}}"></script>
    <script src="{{url('assets/js/select2.js')}}"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>

        $("#toggle_bars").on("click", function () {
            $('#sidebar_column').toggleClass('mini-sidebar');

            $('#main_column').toggleClass('max-main-section');
        });


        $(document).on('click', '.menu-link', function () {
            $(this).next('.submenu').toggle();
            $('.submenu').not($(this).next('.submenu')).hide();
        });

    </script>
    @section("scripts")
    @show
</body>

</html>