<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{asset('css/header.css')}}">
    <link rel="stylesheet" href="{{asset('css/footer.css?v=1.2')}}">

    <!-- font awesome -->
    <script src="https://use.fontawesome.com/releases/v6.1.2/js/all.js" data-auto-replace-svg="nest"></script>

    <!-- swiper slider -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />

    <title>@yield('title')</title>
    @yield('css')
</head>

<body>

    <!-- header -->

    <header>
        <div class="inner-header">
            <div class="logo">
            <a href="{{url('/')}}"><img src="{{asset('images/RENT_ME_ALL.png')}}" alt="" style="height:25px !important"></a>
            </div>
            <div class="navlinks">
                <nav>
                    <ul>
                        <li><a href="{{url('/how-it-works')}}">How It Works</a></li>
                        <li><a href="{{url('/items')}}">Item Listings</a></li>
                        @guest
                        <li><a href="{{url('login')}}" class="add-item">List an Item +</a></li>
                        @else
                        <li><a href="{{url('user/item/create')}}" class="add-item">List an Item +</a></li>
                        @endguest
                    </ul>
                </nav>
                <div class="account-dropdown">
                    <div class="dropdown-image">
                        <img src="{{asset('images/avatar.webp')}}" alt="">
                    </div>
                    <div class="dropdown-links ">
                        <ul>
                    @guest
                            @if (Route::has('login'))
                            <li><a href="{{url('/login')}}">Login</a></li>
                            <li><a href="{{url('/register')}}">Register</a></li>
                            @endif
                    @else
                            <li><a href="{{url('/user/')}}/{{auth()->user()->id}}">My Profile</a></li>
                            <li><a href="{{url('/user/item/')}}">My Items</a></li>
                            @if(auth()->user()->isAdmin())
                            <li><a href="{{url('/admin/category/')}}">Categories</a></li>
                            <li><a href="{{url('/admin/users/')}}">Users</a></li>
                            @endif
                            <li><a href="{{url('/user/borrow-items')}}">My History</a></li>
                            <!--<li><a href="{{url('/user/rent-items')}}">My Rentals</a></li>-->
                            <div class="phone-nav">
                                <ul>
                                    <li><a href="{{url('items')}}">Item Listings</a></li>
                                    <li><a href="{{url('user/item/create')}}">List an Item</a></li>
                                </ul>
                            </div>
                          <!--  <a class="signout-form signout-btn cls-btns" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>-->
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                        <li><button class="signout-btn">Signout</button></li>
                                    </form>
                          @endguest
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- end header -->
    @yield('content')

      <!-- footer -->

      <footer>
        <div class="footer-top-line"></div>
        <div class="inner-footer">

            <div class="footer-about">
                <div class="footer-logo">
            <a href="{{url('/')}}"><img src="{{asset('images/RENT_ME_ALL.png')}}" alt="" style="height:25px !important"></a>
                </div>
                <div class="footer-about-text">
                    <p>Lorem ipsum dolor sit amet consectetur
                        adipisicing elit. Hic
                        fuga tempora
                        ipsa
                        possimus
                        reiciendis provident, natus, magni temporibus, necessitatibus asperiores officia quis recusandae
                        consequatur.</p>
                </div>
            </div>
            <div class="footer-links-col">
                <div class="footer-top">
                    <p>OTHER LINKS</p>
                </div>
                <div class="footer-links">
                    <a href="">Terms of services</a>
                    <a href="">Privacy policy</a>
                    <a href="">Item listings</a>
                    <a href="">List an item</a>
                </div>
            </div>
            <div class="footer-links-col">
                <div class="footer-top">
                    <p>CATEGORIES</p>
                </div>
                <div class="footer-links">
                    <a href="">Spaces</a>
                    <a href="">Vehicles</a>
                    <a href="">Furniture</a>
                    <a href="">Business</a>
                    <a href="">Equipments</a>
                    <a href="">Tools</a>
                </div>
            </div>
            <div class="footer-links-col footer-logos-col">
                <div class="footer-logos">
                    <div class="image">
                        <img src="{{asset('images/Mastercard_2019_logo.svg.png')}}" alt="">
                    </div>
                    <div class="image">
                        <img src="{{asset('images/Paypal_2014_logo.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div>

    </footer>
    <div class="footer-bottom">
        <p>Copyright ©2022 All rights reserved</p>
    </div>

    <!-- end footer -->

    <!-- Swiper JS -->
    @yield('js')
    <!-- JS file -->
    <script src="{{asset('js/index.js')}}"></script>
</body>

</html>

