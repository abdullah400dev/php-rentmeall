@extends('layouts.app')
@section('title', 'List New Item - Rent Me All')
@section('css')
<link rel="stylesheet" href="{{asset('css/addProduct.css')}}">
@endsection
@section('content')

    <!-- main -->

    <div class="main">

        <div class="add-product-form">
            <div class="form-top">
                <p>New Listing</p>
            </div>
            @if($errors->any())
               @foreach($errors->all() as $error)
               <div class="alert alert-danger" role="alert"> 
                <ul>
              <li>{{$error}}</li>
               </ul> 
               </div>
                  @endforeach
            @endif

            @if(Session::has('success'))
             <p style="color:green"><b>New Listing Added Successfully!</b></p>
            @endif
            <form action="{{url('user/item')}}" method="POST" enctype="multipart/form-data">
                 @csrf
                <div class="input">
                    <label for="">Listing title</label>
                    <input type="text" name="title" placeholder="Title 40 char max" value="{{old('title')}}" required>
                </div>
                <div class="select">
                    <label for="">Category</label>
                    <select name="category" required>
                      @foreach($categories as $category)
                       <option value="{{$category->id}}">{{$category->name}}</option>
                      @endforeach
                    </select>
                </div>
                <div class="images">
                    <label for="">Upload Images</label>
                    <input type="file"  name="pics[]" id="" multiple accept="image/*" value="{{old('pics')}}" required>
                </div>
                <div class="input">
                    <label for="">Description (Min: 50 Chars)</label>
                    <textarea id="" cols="30" rows="10" name="description" value="{{old('description')}}" required></textarea>
                </div>
                <div class="input">
                    <label for="">Postcode(Lahore)</label>
                    <input type="number" name="postcode" value="{{old('postcode')}}" required>
                </div>
                <div class="input">
                    <label for="">Address(Full)</label>
                    <input type="text" name="address" value="{{old('address')}}" required>
                </div>
                <div class="packages">
                    <p>Rental price (PKR) per:</p>
                    <div class="packages-input">
                        <div class="input">
                            <label for="">Day</label>
                            <input type="number" name="day_price" value="{{old('day_price')}}" required>
                        </div>
                        <div class="input">
                            <label for="">Week</label>
                            <input type="number" name="week_price" value="{{old('week_price')}}" required>
                        </div>
                        <div class="input">
                            <label for="">Month</label>
                            <input type="number" name="month_price" value="{{old('month_price')}}" required>
                        </div>
                    </div>
                </div>
                <div class="input">
                    <label for="">Item Value (PKR)</label>
                    <input type="number" name="item_value" value="{{old('item_value')}}" required>
                </div>
                <!--<div class="input">
                    <label for="">Quantity</label>
                    <input type="number" >
                </div>-->
                <div class="input">
                    <label for="">Minimum rental days</label>
                    <input type="number" name="rental_days" value="{{old('rental_days')}}" required>
                </div>
                <div class="add-item-button">
                    <button>List new item</button>
                </div>
            </form>
        </div>
    </div>

    <!-- end main -->
@endsection
