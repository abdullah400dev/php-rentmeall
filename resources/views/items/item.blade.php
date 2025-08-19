@extends('layouts.app')
@section('title', 'Explore All Items - Rent Me All')
@section('css')
<link rel="stylesheet" href="{{asset('css/product.css')}}">
   <!-- font awesome -->
   <script src="https://use.fontawesome.com/releases/v6.1.2/js/all.js" data-auto-replace-svg="nest"></script>
    <!-- swiper slider -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
@endsection
@section('js')
 <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <!-- Swiper JS file -->
    <script src="{{asset('js/swiper.js?v=1.1')}}"></script>
@endsection
@section('content')

  @if($item->status == 1)
    <!-- main -->
    <div class="main">
        <div class="product">
            <div class="product-left">
                <!-- product images -->
                <div class="product-images">
                    <!-- Swiper -->
                    <div style="--swiper-navigation-color: #fff; --swiper-pagination-color: #fff"
                        class="swiper mySwiper2">
                        <div class="swiper-wrapper">
                          @foreach(json_decode($item->pics) as $pic)
                            <div class="swiper-slide">
                                <img src="{{url('/uploads/items')}}/{{$pic}}" />
                            </div>
                          @endforeach
                        </div>
                    </div>
                    <div thumbsSlider="" class="swiper mySwiper-3">
                        <div class="swiper-wrapper">
                        @foreach(json_decode($item->pics) as $pic)
                            <div class="swiper-slide">
                                <img src="{{url('/uploads/items')}}/{{$pic}}" />
                            </div>
                          @endforeach
                        </div>
                    </div>
                    <!-- end slider -->
                </div>

                <!-- end product images -->

                <!-- product book details for mobile -->

                <div class="product-right-details product-details-mobile">
                    <div class="product-name">
                        <p>{{$item->title}}</p>
                    </div>
                    <div class="product-booking">
                        <div class="owner">
                            <div class="owner-left">
                                <span>Usman</span>
                                <span>in</span>
                                <span>Lahore</span>
                            </div>
                            <div class="owner-right">
                                <span>5.0</span>
                                <span><i class="fa-solid fa-star"></i></span>
                                <span>(4)</span>
                            </div>
                        </div>
                        <div class="product-packages">
                            <div class="package">
                                <div class="days">
                                    <p>Daily</p>
                                </div>
                                <div class="price">
                                    <span>PKR {{$item->day_price}}</span>/Day
                                </div>
                            </div>
                            <div class="package">
                                <div class="days">
                                    <p>7 Days +</p>
                                </div>
                                <div class="price">
                                    <span>PKR {{$item->week_price}}</span>/Day
                                </div>
                            </div>
                            <div class="package">
                                <div class="days">
                                    <p>30 Days +</p>
                                </div>
                                <div class="price">
                                    <span>PKR {{$item->month_price}}</span>/Day
                                </div>
                            </div>
                        </div>
                        <form action="{{route('book.item', [$item->id])}}" method="POST">
                        <div class="date-inputs">
                             @csrf
                            <div class="from">
                                <label for="">From</label>
                                <input type="datetime-local" name="from" required>
                            </div>
                            <div class="to">
                                <label for="">To</label>
                                <input type="datetime-local" name="to" required>
                            </div>
                        </div>
                        <div class="product-book-button">
                            <button type="submit" >Book the Item</button>
                        </div>
                        </form>
                    </div>
                </div>

                <!-- end product book details for mobile -->

                <!-- product description -->
                <div class="product-description">
                    <div class="description-top">
                        <p>Description</p>
                    </div>
                    <div class="description-text">
                        <p>{{$item->description}}</p>
                    </div>
                </div>

                <!-- end product description -->

                <!-- product location -->

                <div class="product-location">
                    <div class="location-top">
                        <p>Location</p>
                        <p>{{$item->postcode}} ({{$item->address}})</p>
                    </div>
                    <div class="location-map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d108812.28357798338!2d74.336738!3d31.541078350000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3919056aebcf7d45%3A0xed35417c588bf806!2sLahore%2C%20Punjab%2054000!5e0!3m2!1sen!2s!4v1662638505182!5m2!1sen!2s" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <!-- end product location -->

                <!-- product owner -->

                <div class="product-owner">
                    <div class="owner-top">
                        <p>Product owned by {{$item->owner->full_name}}</p>
                    </div>
                    <div class="owner-details">
                        <div class="owner-left">
                            <div class="image">
                                <img src="{{asset('images/avatar.webp')}}" alt="">
                            </div>
                        </div>
                        <div class="owner-right">
                            <div class="ratings">
                                <span>5.0</span>
                                <span><i class="fa-solid fa-star"></i></span>
                                <span>(4)</span>
                            </div>
                            <div class="owner-desc">
                                <p>{{$item->owner->description}}</p>
                            </div>
                            <div class="owner-link">
                                <a href="{{url('user')}}/{{$item->owner->id}}">See {{$item->owner->name}}'s profile</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- end product owner -->

                <!-- owner reviews -->
                 @if(count($item->reviews) > 0)
                <div class="owner-reviews">
                    <div class="reviews-top">
                        <p>{{$item->title}} reviews</p>
                    </div>
                    @foreach($item->reviews as $review)
                    <div class="review">
                        <div class="review-profile">
                            <div class="review-left">
                                <div class="image">
                                    <img src="{{asset('images/avatar.webp')}}" alt="">
                                </div>
                            </div>
                            <div class="review-right">
                                <div class="name">
                                    <p>{{$review->user->name}}</p>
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
                  <!--  <div class="reviews-link">
                        <a href="">See all reviews</a>
                    </div>-->
                </div>
                @endif
            </div>

            <!-- end owner reviews -->

            <!-- product right -->

            <div class="product-right">
                <div class="product-right-details">
                    <div class="product-name">
                        <p>{{$item->title}}</p>
                    </div>

                    <!-- product booking -->

                    <div class="product-booking">

                        <!-- product owner -->

                        <div class="owner">
                            <div class="owner-left">
                                <span>{{$item->owner->name}}</span>
                                <!--<span>in</span>
                                <span>Lahore</span>-->
                            </div>
                            <div class="owner-right">
                            <span>@if($item->reviews->avg('review_score')){{$item->reviews->avg('review_score')}} @else N/A @endif</span>
                                <span><i class="fa-solid fa-star"></i></span>
                                <span>({{$item->reviews->count('review_score')}})</span>
                            </div>
                        </div>

                        <!-- end product owner -->

                        <!-- product packges -->

                        <div class="product-packages">
                            <div class="package">
                                <div class="days">
                                    <p>Daily</p>
                                </div>
                                <div class="price">
                                    <span>PKR {{$item->day_price}}</span>/Day
                                </div>
                            </div>
                            <div class="package">
                                <div class="days">
                                    <p>7 Days +</p>
                                </div>
                                <div class="price">
                                    <span>PKR {{$item->week_price}}</span>/Day
                                </div>
                            </div>
                            <div class="package">
                                <div class="days">
                                    <p>30 Days +</p>
                                </div>
                                <div class="price">
                                    <span>PKR {{$item->month_price}}</span>/Day
                                </div>
                            </div>
                        </div>

                        <!-- end product packges -->

                        <!-- product inputs -->

                        <form action="{{route('book.item', [$item->id])}}" method="POST">
                        <div class="date-inputs">
                             @csrf
                            <div class="from">
                                <label for="">From</label>
                                <input type="datetime-local" name="from" required>
                            </div>
                            <div class="to">
                                <label for="">To</label>
                                <input type="datetime-local" name="to" required>
                            </div>
                        </div>
                        @if($errors->any())
                        <br>
               @foreach($errors->all() as $error)
               <div class="alert alert-danger" role="alert"> 
                <ul>
              <li>{{$error}}</li>
               </ul> 
               </div>
                  @endforeach
            @endif
            @if(Session::has('error'))
            <br>
             <p style="color:red"><b>{{Session::get('error')}}</b></p>
            @endif
            @if(Session::has('success'))
            <br>
             <p style="color:green"><b>item Booked Successfully!</b></p>
            @endif
                        <div class="product-book-button">
                            <button type="submit" id="btnSubmit">Book the Item</button>
                        </div>
                        </form>
                        <!-- end product inputs -->
                        <!-- product book button -->
                        <!-- end product book button -->
                    </div>
                    <!-- end product booking -->
                </div>
            </div>
            <!-- end product right -->
        </div>
    </div>
    <!-- end main -->
  @else
  <div style="margin:8%">
        <h3><center>This item is offline!</center></h3> 
  </div>
  @endif
<script>
    $("#btnSubmit").attr("disabled", true);
</script>


@endsection
