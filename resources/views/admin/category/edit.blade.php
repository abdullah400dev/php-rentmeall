@extends('layouts.app')
@section('title', 'Update Category - Rent Me All')
@section('css')
<link rel="stylesheet" href="{{asset('css/signup.css')}}">
@endsection
@section('content')
<div class="main">
        <div class="form-page">
            <div class="form-top">
                <p>Update Category</p>
            </div>
            @include('error.error')
            <form action="{{url('admin/category')}}/{{$category->id}}" method="POST" enctype="multipart/form-data">
                 @csrf
                {{method_field('PUT')}}
                <div class="inputs">
                    <div class="names">
                        <div class="input">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" placeholder="Category Name" name="name" class="@error('name') is-invalid @enderror" value="{{$category->name}}" required autocomplete="name" autofocus>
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
                            <input type="file" placeholder="Pics" name="pics" class="@error('pics') is-invalid @enderror" >
                            @error('pics')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
                    </div>
                </div>
                <div class="form-button">
                    <button>Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- end main -->
@endsection