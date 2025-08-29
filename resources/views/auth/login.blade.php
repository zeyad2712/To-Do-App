@extends('layouts.app')

@section('content')



    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <h1 class="mb-4 text-center">
            Login
        </h1>

        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                value="{{ old('email') }}" required autocomplete="email"> @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                name="password" required autocomplete="new-password"> @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
        </div>

        <div>
            <span>
                Don’t have an Account? <a href="{{ route('register') }}">Signup</a>
            </span>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>


    <style>
        .container {
            min-height: 85vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>

@endsection