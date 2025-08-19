@extends('layouts.app')
@section('title', 'LogIn - Rent Me All')
@section('css')
<link rel="stylesheet" href="{{asset('css/signup.css')}}">
@endsection
@section('content')
 <!-- main -->

 <div class="main">
        <div class="signin-form-page form-page">
            <div class="form-top">
                <p>SIGN IN</p>
            </div>
            <form method="POST" action="{{ route('login') }}">
                        @csrf
               <div class="inputs">
                    <div class="auth">
                        <div class="input">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="text" placeholder="Email" class="@error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                            @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
                    </div>
                    <div class="passwords">
                        <div class="input">
                            <i class="fa-solid fa-lock"></i>
                            <input class="password" type="password" placeholder="Password" class="@error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                            <i class="fa-solid fa-eye"></i>
                         @error('password')
                            <span class="invalid-feedback" role="alert">
                                 <strong>{{ $message }}</strong>
                               </span>
                           @enderror
                        </div>
                    </div>
                    <div class="account-link" style="margin-top:0px !important; text-align:right; ">
                    <a href="{{url('/password/reset')}}">Forgot Password!</a>
                </div>
                </div>
                <div class="form-button">
                    <button>SIGNIN</button>
                </div>
                <div class="account-link">
                    <a href="{{url('/register')}}">Don't have an account?</a>
                </div>
            </form>
        </div>
    </div>

    <!-- end main -->


@endsection
