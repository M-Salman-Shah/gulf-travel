<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{url('assets/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{url('assets/bootstrap/js/bootstrap.bundle.min.js')}}" rel="stylesheet">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
        h2{ text-align: center; }
    </style>

</head>
<body>
@if ($message = Session::get('success'))
    <div class="alert alert-secondary alert-block">
        <strong>{{ $message }}</strong>
    </div>
@endif
<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-6">
            <div class="card mt-3 p-3">
                <h2>Add New Partner</h2>
                <form action="/partner/store" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus >
                        @if($errors->has('name'))
                            <span class="text-danger">{{$errors->first('name')}}</span>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                         @if($errors->has('email'))
                            <span class="text-danger">{{$errors->first('email')}}</span>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address') }}" required>
                        @if($errors->has('address'))
                            <span class="text-danger">{{$errors->first('address')}}</span>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Contact Number</label>
                        <input type="number" name="contact" class="form-control" value="{{ old('contact') }}"  required>
                        @if($errors->has('contact'))
                            <span class="text-danger">{{$errors->first('contact')}}</span>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-dark mt-2">Submit</button>

                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
