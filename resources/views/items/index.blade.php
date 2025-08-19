@extends('layouts.app')
 @section('title', 'Explore All Items - Rent Me All')
 @section('css')
 <link rel="stylesheet" href="{{asset('css/category.css?v=1.1')}}">
 @endsection
 @section('js')
 <script src="{{asset('js/dropdown.js')}}"></script>
 @endsection
@section('content')
   
    <!-- main -->

    <div class="main">
        <!-- category -->

        <div class="category">
            <div class="category-top">
                <p>Browse Everything in your area</p>
            </div>
             <form action="">
                <div class="products-search">
                    <div class="inputs">
                        <div class="search-input">
                            <input type="text" value="{{ app('request')->input('title') }}" placeholder="Search..." name="title">
                        </div>
                        <!--surround the select box with a "custom-select" DIV element. Remember to set the width:-->
                        <div class="custom-select">
                            <select name="category">
                                <option value="">Select category:</option>
                                @foreach($categories as $category)
                                <option value="{{$category->id}}"  @if(app('request')->input('category') == $category->id) selected @endif>{{$category->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="custom-select">
                            <select>
                                <option value="0">Select Location:</option>
                                <option value="1">Pakistan</option>
                                <option value="2">Lahore</option>
                                <option value="3">Cavalry ground</option>
                                <option value="4">Dharampura</option>
                            </select>
                        </div>
                    </div>
                    <div class="search-button">
                        <button>Search</button>
                    </div>

                </div>
            </form>
            @if(count($items) > 0)
            <div class="category-blocks">
                @foreach($items as $item)
                <div class="category-block">
                    <a href="{{url('items/')}}/{{$item->id}}">
                        <div class="category-image">
                            <?php $images = json_decode($item->pics); ?>
                            <img src="{{url('/')}}/uploads/items/{{$images[0]}}" alt="">
                        </div>
                        <div class="category-details">
                            <div class="category-owner">
                                <p>{{$item->owner->name}}</p>
                            </div>
                            <div class="category-ratings">
                                <p><i class="fa-solid fa-star"></i> @if($item->reviews->avg('review_score')) ({{$item->reviews->avg('review_score')}}) @else N/A @endif</p>
                                <p>{{$item->reviews->count('review_score')}}</p>
                            </div>
                        </div>
                        <div class="category-name">
                            <p>{{$item->title}}</p>
                        </div>
                        <div class="category-price">
                            <p>Rs {{$item->day_price}}/day</p>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            @else
              <h3><center><b><u>No Listing Found Related To This!</u></b></center></h3>
            @endif
        </div>

        <!-- end category -->

    </div>

    <!-- end main -->
@endsection
