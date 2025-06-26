<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="description" content="">
    <meta name="keywords" content="app, landing, corporate, Creative, Html Template, Template">
    <meta name="author" content="web-themes">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, initial-scale=1">

    <!-- title -->
    <title>Book me</title>

    <!-- favicon -->
    <link href="{{ asset($locationURL . '/img/favicon.png') }}" type="image/png" rel="icon">

    <!-- all css here -->
    <link href="{{ asset($locationURL . '/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset($locationURL . '/css/fontawesome.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset($locationURL . '/css/owl.carousel.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset($locationURL . '/css/nice-select.css') }}" rel="stylesheet" type="text/css" /> 
    <link href="{{ asset($locationURL . '/css/magnific-popup.css') }}" rel="stylesheet" type="text/css" />  
    <link href="{{ asset($locationURL . '/css/helper.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset($locationURL . '/css/style.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset($locationURL . '/css/responsive.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
    <!-- Preloader Start -->
    <div id="preloader">
        <div class="loader3">
            <span></span>
            <span></span>
        </div>
    </div>
    <!-- Preloader End -->

    <!-- start header -->
    <header>
        <div class="container">
            <div class="row d-flex align-items-center justify-content-between">
                <div class="col-md-2 col-8">
                    <!--logo start-->
                    <a href="index.html" class="logo">
                        <img src="{{ asset($locationURL . '/img/logo.png') }}" alt="">
                    </a>
                </div>
                <div class="col-md-7 col-4">
                    <!--menu start-->
                    <div class="menu_wrapp">
                        <ul id="menu">
                            <li class="nav-item">
                                <a href="#" class="nav-link">Flights</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">Stays</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">Car Tentals</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">Taxis</a>
                            </li>
                        </ul>
                        <div class="btn_wrap d-lg-none">
                            <a href="#" class="sigin">Register</a>
                            <a href="#" class="hotel_btn">Login</a>
                        </div>
                    </div>
                    <!--menu end-->
                    <!-- menu toggler -->
                    <div class="hamburger-menu">
                        <span class="line-top"></span>
                        <span class="line-center"></span>
                        <span class="line-bottom"></span>
                    </div>
                </div>
                <div class="col-md-3 d-lg-flex align-items-center justify-content-end d-none ">
                    <div class="btn_wrap">
                         <a href="#" class="sigin">Sign In</a>
                         <a href="#" class="hotel_btn">Register</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <main class="overflow-hidden">
        <!-- home_area -->
       <div class="home_area" style="background-image: url({{ asset($locationURL . '/img/home_bg.jpg') }});">
            <div class="container">
                <div class="home_wrapper">
                    <h1>Discover the Magic of Global Travel.</h1>
                    <p>We're your go-to source for extraordinary journeys, uncovering hidden gems, and crafting unforgettable experiences.</p>
                    <div class="home_check">
                        <div class="check_item">
                            <h3>Where</h3>
                            <a href="#">Add Destination</a>
                        </div>
                        <div class="check_item">
                            <h3>Check in</h3>
                            <a href="#">Select Date</a>
                        </div>
                        <div class="check_item">
                            <h3>Check Out</h3>
                            <a href="#">Select Date</a>
                        </div>
                        <div class="check_item">
                            <h3>Who</h3>
                            <a href="#">Add Guest</a>
                        </div>
                        <div class="check_item">
                            <a href="#" class="hotel_btn">Search Flight</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Trending_area -->
        <div class="trending_area">
            <div class="container">
                <div class="travel_top">
                    <div>
                        <h2>Trending Offers <br> And Hot Deals.</h2>
                        <p>Know whal to do and ger inspired for nest trip</p>
                    </div>
                    <div>
                        <ul>
                            <li><a href="#" class="active">All offers</a></li>
                            <li><a href="#">Flights</a></li>
                            <li><a href="#">Stays</a></li>
                            <li><a href="#">Faxis</a></li>
                        </ul>
                    </div>
                </div>
                <div class="row mt_50">
                    <div class="col-lg-6">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/sea_1.webp') }}" alt="" class="w-100">
                            <div class="save_cont">
                                <h4>The Best Gateway On Your Way !</h4>
                                <p>save at least 15% on stays worldwide form relaxing to off-grid adventures</p>
                                <button class="hotel_btn">Confirm Deals</button>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <div class="row custom_explore">
                            <div class="col-lg-12">
                                <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/sea_2.webp') }}" alt="" class="w-100">
                            <div class="save_cont">
                                <p>20% Discount On Flights</p>
                                <button class="hotel_btn">FLIGHT020F</button>
                            </div>
                        </a>
                            </div>
                            <div class="col-lg-12 mt_30">
                                <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/Cabs.jpg') }}" alt="" class="w-100">
                            <div class="save_cont">
                                <p>Easiest Way to Get Taxis</p>
                                <button class="hotel_btn">Learn More</button>
                            </div>
                        </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- travel_area -->
        <div class="travel_area trip_travel">
            <div class="container">
                <div class="travel_top">
                    <div>
                        <h2>Most Unique And Reasonable<br>Hotels Nearest To You</h2>
                        <p>Know whal to do and ger inspired for nest trip</p>
                    </div>
                    <div>
                        <a href="#" class="hotel_btn">Discover More</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/visit_1.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>Aparthotel Stare Miasto</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.9</span>
                                   </div>
                                </div>
                                <p>Old Town. poland</p>
                                <p>5 night, jan 9-14</p>
                                <a href="#">Strating form $140/night</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/visit_2.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>Aparthotel Stare Miasto</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.9</span>
                                   </div>
                                </div>
                                <p>Old Town. poland</p>
                                <p>5 night, jan 9-14</p>
                                <a href="#">Strating form $140/night</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/visit_3.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>Aparthotel Stare Miasto</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.9</span>
                                   </div>
                                </div>
                                <p>Old Town. poland</p>
                                <p>5 night, jan 9-14</p>
                                <a href="#">Strating form $140/night</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/bla_4.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>Aparthotel Stare Miasto</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.9</span>
                                   </div>
                                </div>
                                <p>Old Town. poland</p>
                                <p>5 night, jan 9-14</p>
                                <a href="#">Strating form $140/night</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- explore_sarawak -->
        <div class="explore_sarawak travel_unique">
            <div class="container">
                <div class="travel_top text-center">
                    <h2>Explore According To Places</h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                </div>
                <div class="row mt_20">
                    <div class="col-lg-3 col-sm-4 col-6 mt_30">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/himg1.jpg') }}" alt="" class="w-100">
                            <h3>Kuching</h3>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-4 col-6 mt_30">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/himg2.jpg') }}" alt="" class="w-100">
                            <h3>Samarahan</h3>
                        </a>
                    </div>
                    <div class="col-lg-6 col-sm-4 col-6 mt_30">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/himg3.jpg') }}" alt="" class="w-100">
                            <h3>Serian </h3>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-4 col-6 mt_30">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/himg4.jpg') }}" alt="" class="w-100">
                            <h3>Sri Aman</h3>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-4 col-6 mt_30">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/himg5.jpg') }}" alt="" class="w-100">
                            <h3>Betong</h3>
                        </a>
                    </div>
                    <div class="col-lg-6 col-sm-4 col-6 mt_30">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/himg6.jpg') }}" alt="" class="w-100">
                            <h3>Sarikei</h3>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- make_area -->
        <div class="make_area">
            <div class="container">
                <div class="make_wrap">
                    <img src="{{ asset($locationURL . '/img/make.png') }}" alt="" class="make_img">
                    <h2>We Make Your Trip Easy And Affordable Book Your Trip On Our Mobile Application. </h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Hic, eos.</p>
                    <a href="#" class="hotel_btn">Download Now</a>
                </div>
            </div>
        </div>
        <!-- travel_area -->
        <div class="travel_area trip_travel">
            <div class="container">
                <div class="travel_top">
                    <div>
                        <h2>Know What To Do And Ger<br> Inspired For Nest Trip</h2>
                        <p>Know whal to do and ger inspired for nest trip</p>
                    </div>
                    <div>
                        <a href="#" class="hotel_btn">Discover More</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/images_3.jpeg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3> place to Enjoy Autums Leaves In South Korea</h3> 
                                </div>
                                <p>Tour package 3 day 2 nights with a good and frinds tour guide</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/images_5.jpeg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3> place to Enjoy Autums Leaves In South Korea</h3> 
                                </div>
                                <p>Tour package 3 day 2 nights with a good and frinds tour guide</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/images_4.jpeg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3> place to Enjoy Autums Leaves In South Korea</h3> 
                                </div>
                                <p>Tour package 3 day 2 nights with a good and frinds tour guide</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       <!-- travel_area -->
        <div class="travel_area travel_unique">
            <div class="container">
                <div class="travel_top text-center">
                    <h2>Stays At Top Unique Properties</h2>
                    <p>The best travel recommendations from arround the world for you.</p>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/bla_1.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>La Roulotte De Ciney</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.9</span>
                                   </div>
                                </div>
                                <p>Bolgium cinoy</p>
                                <a href="#">88 Reviews</a>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-3 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/bla_2.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>La Roulotte De Ciney</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.9</span>
                                   </div>
                                </div>
                                <p>Bolgium cinoy</p>
                                <a href="#">88 Reviews</a>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-3 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/bla_3.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>La Roulotte De Ciney</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.9</span>
                                   </div>
                                </div>
                                <p>Bolgium cinoy</p>
                                <a href="#">88 Reviews</a>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-3 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/bla_4.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>La Roulotte De Ciney</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.9</span>
                                   </div>
                                </div>
                                <p>Bolgium cinoy</p>
                                <a href="#">88 Reviews</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Blog_section -->
        <div class="bookme_blog">
            <div class="container">
            <div class="travel_top text-center mb_50">
                    <h2>Our Recent Blog</h2>
                    <p>The best travel recommendations from arround the world for you.</p>
                </div>
                <div class="owl-carousel slider1">
                    @foreach ($blogs as $blog)
                        <div class="item">
                            <div class="brand_area" style="background-image: url({{ asset($blog->image) }});"></div>
                            <div class="brand_content text-center">
                                <div class="categorie_box">
                                {{ $blog->category->name }}
                                </div>
                                <div class="book_top_date">
                                    <h3><i class="fas fa-user"></i>{{ $blog->created_by }}</h3>
                                    <a href="#"><i class="far fa-calendar-alt"></i>{{ $blog->created_at->format('l, F j, Y') }}</a>
                                </div>
                                <h2>{{ $blog->title }}</h2>
                                <p>{!! \Illuminate\Support\Str::words($blog->description, 50, '...') !!}</p>
                                <a href="#" class="hotel_btn">Read More</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- subscribe_area -->
        <div class="subscribe_area">
            <div class="container">
                <div class="subscribe_wrapper">
                    <img src="{{ asset($locationURL . '/img/multi.jpg') }}" alt="" class="multi_img">
                    <div class="sub_item">
                        <div class="profile_cont">
                            <h2>Let`s go!</h2>
                            <img src="{{ asset($locationURL . '/img/profile.jpg') }}" alt="">
                        </div>
                        <div class="title">
                            <h2>Save Time & Save Money</h2>
                            <p>Sign up and we will send the best deals to you</p>
                        </div>
                        <form action="#" class="input_form">
                            <input type="email" placeholder="Enter Your email address">
                            <button type="submit" class="hotel_btn">SUBMIT</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- footer -->
    <footer>
        <div class="container">
            <div class="footer_top">
                <a href="#" class="f_logo"><img src="{{ asset($locationURL . '/img/logo.png') }}" alt=""></a>
                <div class="foo_border">
                <div class="row">
                    <div class="col-lg-4 col-md-6 mt_50">
                        <h2>Get the App</h2>
                        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Temporibus soluta asperiores blanditiis aliquid</p>
                        <div class="play_wrap">
                            <a href="#"><img src="{{ asset($locationURL . '/img/play_1.jpg') }}" alt="" class="w-100"></a>
                            <a href="#"><img src="{{ asset($locationURL . '/img/play_2.jpg') }}" alt="" class="w-100"></a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 mt_50">
                        <h2>Resources</h2>
                        <ul>
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Contect Us</a></li>
                            <li><a href="#">Book Your Stay</a></li>
                            <li><a href="#">Bookme a Host</a></li>
                            <li><a href="#">Carees </a></li>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-6 mt_50">
                        <h2>Support</h2>
                        <ul>
                            <li><a href="#">Help Center</a></li>
                            <li><a href="#">Sefety information</a></li>
                            <li><a href="#">Cancelletion Options</a></li>
                            <li><a href="#">OUr Covid-19 Respoonse</a></li>
                            <li><a href="#">FAQs</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_50">
                        <h2>Subscribe </h2>
                        <p>Subscribe to stay Tuned for new web design and latast updates Lets do it!</p>
                        <form action="#" class="footer_input">
                            <input type="email" placeholder="Enter your email">
                            <button type="submit"
                             class="hotel_btn">Subscribe</button>
                        </form>
                    </div>
                </div>
                </div>
            </div>
            <div class="footer_bott">
                <ul>
                    <li><a href="#">privacy Plicy</a></li>
                    <li><a href="#">Terms of use</a></li>
                    <li><a href="#">Soles and Refunds</a></li>
                    <li><a href="#">Legal</a></li>
                    <li><a href="#">Site Map</a></li>
                </ul>
                <p>@2024 All Rights Reserved</p>
            </div>
        </div>
    </footer>

    <!-- back to top -->
    <a href="#" class="back-to-top"><i class="fal fa-angle-up"></i></a>
    
    <!-- all js here -->
    <script src="{{ asset($locationURL . '/js/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset($locationURL . '/js/plugins.js') }}"></script>
    <script src="{{ asset($locationURL . '/js/main.js') }}"></script>
</body>
</html>