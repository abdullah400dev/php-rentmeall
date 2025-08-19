@extends('layouts.app')

@section('content')
@extends('layouts.app')
@section('title', 'Reset Password - Rent Me All')
@section('css')
<link rel="stylesheet" href="{{asset('css/signup.css')}}">
@endsection
@section('content')
 <div class="main">
        <div class="signin-form-page form-page">
            <div class="form-top">
                <p>SIGN IN</p>
            </div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                          <div class="input">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="text" placeholder="Email" class="@error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                            @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
                       <div class="input">
                            <i class="fa-solid fa-key"></i>
                                <input id="password" type="password" placeholder="New Password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>

                        <div class="input">
                            <i class="fa-solid fa-key"></i>
                                <input id="password-confirm" type="password" placeholder="New Confirm Password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                   <div class="form-button">
                    <button>Reset Your Password</button>
                </div>                    
            </form>
               </div>
            </div>
    </div>
@endsection
