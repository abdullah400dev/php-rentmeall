@extends('layouts.app')
@section('title', 'Add new category - Rent Me All')
@section('css')
<link rel="stylesheet" href="{{asset('css/signup.css')}}">
@endsection
@section('content')
<div class="main">
        <div class="form-page">
            <div class="form-top">
                <p>Add New Category</p>
            </div>
            @include('error.error')
            <form action="{{url('admin/category')}}" method="POST" enctype="multipart/form-data">
                  @csrf
                <div class="inputs">
                    <div class="names">
                        <div class="input">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" placeholder="Category Name" name="name" class="@error('name') is-invalid @enderror" required autocomplete="name" autofocus>
                            @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
                    </div>
                    <div class="auth">
                        <div class="input">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="file" placeholder="Pics" name="pics" class="@error('pics') is-invalid @enderror" required >
                            @error('pics')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
                    </div>
                </div>
                <div class="form-button">
                    <button>Add Category</button>
                </div>
            </form>
        </div>
    </div>

    <!-- end main -->
@endsection
