<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Bootstrap core CSS -->
    <link href="{!! url('assets/bootstrap/css/bootstrap.min.css') !!}" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link rel="stylesheet" href="{{url('assets/css/web.css')}}">
    <style>
        *, *::after, *::before{
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }
        .main{
            margin:auto;
            padding:8px;
            border: 1px solid #F5F5F5;
            border-radius:5px;
        }
        /*.line{*/
        /*    background: white;*/
        /*    padding: 7px;*/
        /*    position: relative;*/
        /*    display: inline;*/
        /*    top: 14px;*/
        /*}*/
        /*.border_line{*/
        /*    border-bottom: 1px solid black;*/
        /*}*/

    </style>
</head>
<body>
<div class="main shadow-sm rounded " style="margin: 5% 30%">
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <form method="post" action="{{ route('login') }}">

        <input type="hidden" name="_token" value="{{ csrf_token() }}"/>
        <img class="mb-4" src="{{url("theme/20.svg")}}" alt="" width="72" height="57">

        <h1 class="h3 mb-3 fw-normal">Login</h1>

        @error('invalid')
        <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        <div class="form-group form-floating mb-3">
            <input id="email" type="email" class="form-control" name="email" value=""
                   placeholder="email" required autofocus>
            <label for="email">Email</label>

        </div>

        <div class="form-group form-floating mb-3">
            <input id="password" type="password" class="form-control" name="password" value=""
                   placeholder="Password" required="required">
            <label for="password">Password</label>
            @error('password')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
{{--        <div class="form-group mb-3">--}}
{{--            <label for="remember">Remember me</label>--}}
{{--            <input type="checkbox" id="remember" name="remember" value="1">--}}
{{--        </div>--}}

        <button class="w-100 btn btn-lg btn-primary" type="submit">Login</button>
{{--        <div class="">--}}
{{--            <a href="#">Forget password?</a>--}}
{{--        </div>--}}
{{--        <div class="container my-3">--}}
{{--            <h4 class="line">OR</h4>--}}
{{--            <div class="border_line"></div>--}}
{{--        </div>--}}
{{--        <div class="sigh">--}}
{{--            <p>Do not have an account?</p>--}}
{{--            <a href="#" class="w-100 btn btn-lg btn-warning" type="submit">Sign Up</a>--}}
{{--        </div>--}}

        <div style="min-height: 200px"></div>
{{--                @include('auth.partials.copy')--}}
    </form>
</div>

</body>
</html>
