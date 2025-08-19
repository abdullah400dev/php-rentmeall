@extends('layouts.app')
@section('title', $user->full_name .'- Rent Me All')
@section('css')
<link rel="stylesheet" href="{{asset('css/profile.css')}}">
<link rel="stylesheet" href="{{asset('css/tabs.css')}}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
  @endsection
@section('js')
    <script src="{{asset('js/tabs.js')}}"></script>
@endsection
@section('content')

    <!-- main -->

    <div class="main">

        <div class="profile-details">
            <div class="profile-image">
                <img src="{{asset('images/avatar.webp')}}" alt="">
                <a href="">Edit Profile</a>
            </div>
            <div class="profile-name">
                <p class="name">{{$user->full_name}}</p>
                <p class="desc">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Enim itaque doloremque quos
                    cum nobis ducimus!</p>
            </div>
        </div>

        <div class="profile-tabs">
            <div class="tab">
                <div class="tab-buttons">
                    <button id="defaultOpen" class="tablinks" onclick="openCity(event, 'London')">Rental shop</button>
                    <button class="tablinks" onclick="openCity(event, 'Paris')">Reviews</button>
                </div>
            </div>

            <div id="London" class="tabcontent">
                <div class="category-blocks">
                    
                @if(count($user->items) > 0)
            <div class="category-blocks">
                @foreach($user->items as $item)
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
            </div>

            <div id="Paris" class="tabcontent">
                <!-- owner reviews -->

                <div class="owner-reviews">
                    @foreach($user->reviews as $review)
                    <div class="review">
                        <div class="review-profile">
                            <div class="review-left">
                                <div class="image">
                                    <img src="{{asset('images/avatar.webp')}}" alt="">
                                </div>
                            </div>
                            <div class="review-right">
                                <div class="name">
                                    <p>@if($review->user){{$review->user->full_name}} @endif</p>
                                </div>
                                <div class="ratings">
                                    @for($i=1; $i<=$review->review_score; $i++)
                                    <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                            </div>
                        </div>
                        <div class="review-text">
                            <p>{{$review->review}}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>

    </div>

    <!-- end main -->
@endsection