@extends('layouts.app')
@section('title', 'Rent Me All')
@section('css')
<link rel="stylesheet" href="{{asset('css/index.css?v=2.5')}}">
<link rel="stylesheet" href="{{asset('css/accordine.css')}}">
@endsection
@section('js')
 <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <!-- Swiper JS file -->
    <script src="{{asset('js/swiper.js?v=1.3')}}"></script>
    <!-- Typed JS -->
    <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
    <!-- Typed JS file -->
    <script src="{{asset('js/typed.js')}}"></script>
        <script src="{{asset('js/dropdown.js')}}"></script>
    <script src="{{asset('js/accordion.js?v=1.1')}}"></script>
@endsection
@section('content')
    <!-- main -->

    <div class="main">

        <!-- top banner -->

 <!-- top banner -->

        <div class="top-banner">
            <div class="banner-text">
                <div class="top-text">
                    <p class="head">Rent <span class="text-animation"></span> <br> from people in
                        your area</p>
                    <p class="para">Borrow almost anything from people nearby for jobs at home, fun experiences or work.
                    </p>
                </div>
                <form action="{{url('items')}}" name="loc" class="main-search-form">
                    <div class="location">
                        <div class="custom-select">
                            <select>
                                <option value="0">Location:</option>
                                <option value="1">Lahore</option>
                            </select>
                        </div>
                    </div>
                    <div class="input">
                        <input type="text" name="title" placeholder="drones, bikes, cameras..." required>
                    </div>
                    <div class="button">
                        <button>Search</button>
                    </div>
                </form>
                  @guest
             <p class="search-bottom"> <span>or</span> <a href="{{url('login')}}" class="add-item">List an Item +</a></p>
                        @else
              <p class="search-bottom"> <span>or</span> <a href="{{url('user/item/create')}}" class="add-item">List an Item +</a></p>
                        @endguest
            </div>
            <div class="banner-image">
                <img src="{{asset('images/rent-me-all-slider-pic.png')}}" alt="">
            </div>
        </div>

        <!-- end top banner -->
        <!-- end top banner -->
   
        <!-- explore categories -->

        <div class="category">
            <!-- <div class="top-head category-top">
                <p>Explore our Categories</p>
                <div></div>
            </div> -->

            <div class="category-blocks">
                @foreach($categories as $category) 
                <div class="category-block">
                    <a href="{{url('items')}}?category={{$category->id}}">
                        <div>
                            <div class="category-image">
                                <img src="{{url('uploads/categories')}}/{{$category->pics}}" alt="">
                            </div>
                            <div class="category-text">
                                <p>{{$category->name}}</p>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>

        <!-- end explore categories -->

        <!-- list Item -->

        <div class="list-browse-item">
            <div class="item">
                <div class="item-text">
                    <div class="item-text-top">
                        <p>Share your stuff, earn cash</p>
                    </div>
                    <div class="item-text-bottom">
                        <p>Pay back your purchases by lending them to people in your area when you're not using them.
                        </p>
                        <p>Do it all worry free with verified borrowers and lender protection up to £25,000 per item.
                        </p>
                    </div>
                    <div class="item-text-btn">
                        <a href="">Start Earning</a>
                    </div>
                </div>
                <div class="item-image">
                    <img src="images/WhatsApp Image 2022-11-20 at 7.02.56 PM.jpeg" alt="" style="transform: rotate(0deg);">
                </div>
            </div>
        </div>

        <!-- end list Item -->

        <!-- browse Items -->

        <div class="browse list-browse-item">
            <div class="item">
                <div class="item-image">
                    <img src="images/WhatsApp Image 2022-11-20 at 7.02.56 PM (1).jpeg" alt="" style="transform: rotate(0deg);">
                </div>
                <div class="item-text">
                    <div class="item-text-top">
                        <p>Get access to (almost) anything</p>
                    </div>
                    <div class="item-text-bottom">
                        <p>Why buy the things you’ll only use a few times a month? When you can rent them for a fraction
                            of the price?</p>
                        <p>More money for you. Less waste for the planet.
                        </p>
                    </div>
                    <div class="item-text-btn">
                        <a href="">Start Browsing</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- end browse Items -->

        <!-- reviews -->

        <div class="reviews">

            <div class="top-head reviews-top">
                <p>Recent Reviews</p>
                <div></div>
            </div>

            <!-- Swiper -->
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="review">
                            <div class="user">
                                <div class="user-image">
                                    <img src="images/avatar.webp" alt="">
                                </div>
                                <div class="user-name">
                                    <p>James Alexander</p>
                                    <div class="ratings">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="comment">
                                <p>"Excellent communication, absolutely lovely people, amazing gimbal and an incredibly
                                    smooth process!"</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="review">
                            <div class="user">
                                <div class="user-image">
                                    <img src="images/avatar.webp" alt="">
                                </div>
                                <div class="user-name">
                                    <p>James Alexander</p>
                                    <div class="ratings">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="comment">
                                <p>"Excellent communication, absolutely lovely people, amazing gimbal and an incredibly
                                    smooth process!"</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="review">
                            <div class="user">
                                <div class="user-image">
                                    <img src="images/avatar.webp" alt="">
                                </div>
                                <div class="user-name">
                                    <p>James Alexander</p>
                                    <div class="ratings">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="comment">
                                <p>"Excellent communication, absolutely lovely people, amazing gimbal and an incredibly
                                    smooth process!"</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="review">
                            <div class="user">
                                <div class="user-image">
                                    <img src="images/avatar.webp" alt="">
                                </div>
                                <div class="user-name">
                                    <p>James Alexander</p>
                                    <div class="ratings">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="comment">
                                <p>"Excellent communication, absolutely lovely people, amazing gimbal and an incredibly
                                    smooth process!"</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="review">
                            <div class="user">
                                <div class="user-image">
                                    <img src="images/avatar.webp" alt="">
                                </div>
                                <div class="user-name">
                                    <p>James Alexander</p>
                                    <div class="ratings">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="comment">
                                <p>"Excellent communication, absolutely lovely people, amazing gimbal and an incredibly
                                    smooth process!"</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="review">
                            <div class="user">
                                <div class="user-image">
                                    <img src="images/avatar.webp" alt="">
                                </div>
                                <div class="user-name">
                                    <p>James Alexander</p>
                                    <div class="ratings">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="comment">
                                <p>"Excellent communication, absolutely lovely people, amazing gimbal and an incredibly
                                    smooth process!"</p>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="swiper-pagination"></div>
            </div>

        </div>

        <!-- end reviews -->

        <!-- video -->

        <div class="video">
            <div class="video-text">
                <div class="video-text-top top-head">
                    <p>A guide for how to use to RentMeAll</p>
                    <div></div>
                </div>
                <div class="video-text-para">
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Id tempora nihil alias asperiores nisi
                        voluptatum.</p>
                </div>
            </div>
            <div class="video-steps">
                <div class="video-step">
                    <div class="image">
                        <img src="images/g_box_o.97d9a04b.png" alt="">
                    </div>
                    <div class="video-step-text">
                        <p>Post what you need done</p>
                        <p>Answer a few simple questions about your job to receive competitive quotes</p>
                    </div>
                </div>
                <div class="video-step">
                    <div class="image">
                        <img src="images/g_box_two.67ed4ce7.png" alt="">
                    </div>
                    <div class="video-step-text">
                        <p>Compare your offers</p>
                        <p>Get offers from the trusted tasker and view profile along with best reviews</p>
                    </div>
                </div>
                <div class="video-step">
                    <div class="image">
                        <img src="images/g_box_three.40b96f18.png" alt="">
                    </div>
                    <div class="video-step-text">
                        <p>Get it done</p>
                        <p>Choose the right person for your task and get it done
                        </p>
                    </div>
                </div>
            </div>
            <div class="video-player">
                <iframe width="710" height="400" src="https://www.youtube.com/embed/y9xjInCeR5I"
                    title="YouTube video player" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>
            <div class="video-bottom-banner">
                <div class="banner-text">
                    <p>Ready to get that to-do list done? Start by posting a task today!</p>
                </div>
                <div class="banner-button">
                    <a href="">Get Started Now</a>
                </div>
            </div>
        </div>

        <!-- end video -->

           <!-- faq -->

        <div class="faq">
            <div class="faq-top top-head">
                <p>Frequently Asked Questions</p>
                <div></div>
            </div>
        </div>

        <div class="accordion">
            <div class="accordion-block">
                <div class="head">
                    <p>Where does RentMeAll operate?</p>
                    <i class="fas fa-chevron-right"></i>
                </div>
                <div class="body">
                    <p>Right now, it operates in the <Obj>Pakistan</Obj>. In the future, we plan to expand to the rest of the GCC countries.
                    </p>
                </div>
            </div>
            <div class="accordion-block">
                <div class="head">
                    <p>How can I contact RentmeAll?</p>
                    <i class="fas fa-chevron-right"></i>
                </div>
                <div class="body">
                    <p>You can always get in touch with us through our Contact Us page. Our team will get back to you within 24 business hours.
                    </p>
                </div>
            </div>
            <div class="accordion-block">
                <div class="head">
                    <p>Can I list my product for sale too?</p>
                    <i class="fas fa-chevron-right"></i>
                </div>
                <div class="body">
                    <p>RentMeAll gives you a choice to either rent, sell, or both.
                    </p>
                </div>
            </div>
            <div class="accordion-block">
                <div class="head">
                    <p>How do I price my item?</p>
                    <i class="fas fa-chevron-right"></i>
                </div>
                <div class="body">
                    <p>Your pricing has to make sense, so it should be a reasonable ~25% of the original product price, and it will depend on the rental period.
You can set different rental prices for lending your item per day, week, or month. You can also add a security deposit to be paid and returned to the renter once the rental period is over.
                    </p>
                </div>
            </div>
            <div class="accordion-block">
                <div class="head">
                    <p>How much can I earn?</p>
                    <i class="fas fa-chevron-right"></i>
                </div>
                <div class="body">
                    <p>The sky is the limit. You have complete control over what you make with RentMeAll. You choose your rates and how often your items are available for rent, which means you're in the driver's seat when it comes to earnings.
                    </p>
                </div>
            </div>
        </div>

        <!-- end faq -->

    </div>

    <!-- end main -->

    <!-- footer banner -->

    <div class="footer-banner">
        <div class="footer-banner-text">
            <p>Tasks on the go!</p>
            <p>Download HarKaam free Android and get the tasks you need completed with just a tap of the button. You can
                also browse
                available tasks and earn money wherever you go!</p>
        </div>
        <div class="footer-banner-buttons">
            <a href="">Post Item</a>
            <a href="">Browse Items</a>
        </div>
    </div>

    <!-- end footer banner -->

    <!-- end main -->
@endsection

