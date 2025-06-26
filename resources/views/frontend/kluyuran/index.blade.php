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
    <title>Kluyuran</title>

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
                       <h2>Kluyuran</h2>
                    </a>
                </div>
                <div class="col-md-7 col-4">
                    <!--menu start-->
                    <div class="menu_wrapp">
                        <ul id="menu">
                            <li class="nav-item">
                                <a href="#" class="nav-link">Home</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">Destinstion</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">Trip Plan </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">About Us</a>
                            </li>
                        </ul>
                        <div class="btn_wrap d-lg-none">
                            <div class="select_wrap">
                                <img src="{{ asset($locationURL . '/img/flag.png') }}" alt="">
                                <select >
                                    <option>language</option>
                                    <option>language</option>
                                </select>
                            </div>
                            <a href="#" class="hotel_btn">Get Started</a>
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
                        <div class="select_wrap">
                             <img src="{{ asset($locationURL . '/img/flag.png') }}" alt="">
                            <select >
                                <option>Bangla</option>
                                <option>Bangla</option>
                                <option>Bangla</option>
                            </select>
                        </div>
                        <a href="#" class="hotel_btn">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <main class="overflow-hidden">
        <!-- home_area -->
        <div class="home_area" style="background-image: url({{ asset($locationURL . '/img/home_bg.jpg') }});">
            <div class="container">
                <h1>Explore The World Around You</h1>
                <p>Take a Break the stress of everyday life.plan trips and explore your favorite destinations</p>
            </div>
        </div>
        <!-- rembang_area -->
        <div class="rembang_area">
            <div class="container">
                <div class="rambang_box">
                    <h3>You Location</h3>
                    <div class="indone_top">
                        <h2>Rembang, Indonesia</h2>
                        <a href="#">Search History<i class="fal fa-angle-right"></i></a>
                    </div>
                    <form action="#" class="loc_box">
                        <div class="loc_itrm">
                            <h4>Location</h4>
                            <div class="loc_child">
                                <a href="#"><i class="fas fa-map-marker-alt"></i>Singspure</a>
                            </div>
                        </div>
                        <div class="loc_itrm">
                            <h4>Mon.14 jan 2022</h4>
                            <div class="loc_child">
                                <input type="date">
                            </div>
                        </div>
                         <div class="loc_itrm">
                            <h4>Location</h4>
                            <div class="loc_child">
                                 <input type="date">
                            </div>
                        </div>
                        <div class="loc_itrm">
                            <h4>Location</h4>
                            <div class="loc_child">
                                <a href="#"><i class="fas fa-user"></i>4 Person</a>
                            </div>
                        </div>
                        <a href="#" class="hotel_btn">Search</a>
                    </form>
                </div>
            </div>
        </div>
        <!-- popular_area -->
        <div class="popular_area pt_50">
            <div class="container">
                <div class="title">
                    <h2>Popular Package</h2>
                    <p>The most popular tour packages presented to you</p>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-6 mt_50">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/images_1.jpeg') }}" alt="" class="w-100">
                            <div class="explore_poss">
                                <h3>Bali.Indonesia</h3>
                                <p>3 Days 2 Night</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mt_50">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/images_2.jpeg') }}" alt="" class="w-100">
                            <div class="explore_poss">
                                <h3>Bali.Indonesia</h3>
                                <p>3 Days 2 Night</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mt_50">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/images_1.jpeg') }}" alt="" class="w-100">
                            <div class="explore_poss">
                                <h3>Bali.Indonesia</h3>
                                <p>3 Days 2 Night</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mt_50">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/images_2.jpeg') }}" alt="" class="w-100">
                            <div class="explore_poss">
                                <h3>Bali.Indonesia</h3>
                                <p>3 Days 2 Night</p>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="text-center mt_50">
                    <a href="#" class="hotel_btn">Explore More</a>
                </div>
            </div>
        </div>
        <!-- top_value -->
        <div class="top_vaule_area pt_50">
            <img src="{{ asset($locationURL . '/img/shape.svg') }}" alt="" class="top_img_left">
            <img src="{{ asset($locationURL . '/img/shape.svg') }}" alt="" class="top_img_right">
            <div class="container">
                <div class="title">
                    <h2>Top Value From Us For You</h2>
                    <p>Try a Variety of benefits when using out services</p>
                </div>
                <div class="row">
                <div class="col-lg-4 col-sm-4 mt_40">
                        <div class="choose_box">
                            <div class="choose_img">
                                <img src="{{ asset($locationURL . '/img/hchoose1.svg') }}" alt="">
                            </div>
                            <h3>Lot Of Choices</h3>
                            <p>With nearly half a million attractions</p>
                            <a href="#" class="read_more">Read more</a>
                        </div>
                </div>
                <div class="col-lg-4 col-sm-4 mt_40">
                        <div class="choose_box">
                            <div class="choose_img">
                                <img src="{{ asset($locationURL . '/img/hchoose2.svg') }}" alt="">
                            </div>
                            <h3>Lot Of Choices</h3>
                            <p>With nearly half a million attractions</p>
                            <a href="#" class="read_more">Read more</a>
                        </div>
                </div>
                <div class="col-lg-4 col-sm-4 mt_40">
                    <div class="choose_box">
                        <div class="choose_img">
                            <img src="{{ asset($locationURL . '/img/hchoose3.svg') }}" alt="">
                        </div>
                        <h3>Lot Of Choices</h3>
                        <p>With nearly half a million attractions</p>
                        <a href="#" class="read_more">Read more</a>
                    </div>
                </div>
                </div>
            </div>
        </div>
        <!-- popup_area -->
        <div class="popup_area pt_50">
            <div class="container">
                <div class="popup_img" style="background-image: url({{ asset($locationURL . '/img/home_bg_1.jpg') }});">
                    <a href="https://www.youtube.com/watch?v=9xwazD5SyVg" class="pdf_btn" id="play-video"><i class="fas fa-play"></i></a>
                </div>
            </div>
        </div>
        <!-- travel_area -->
        <div class="travel_area">
            <div class="container">
                <div class="travel_top">
                    <div>
                        <h2>Travel Recommendations</h2>
                    <p>The best travel recommendations from arround the world for you.</p>
                    </div>
                    <div>
                        <a href="#" class="hotel_btn">Explore More</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/bla_1.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>Wates Beach</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.90</span>
                                   </div>
                                </div>
                                <p>Tour package 3 day 2 nights with a good and frinds tour guide</p>
                                <div class="laat_bott">
                                    <h4>$ 122,23</h4>
                                    <a href="#" class="hotel_btn">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/bla_2.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>Wates Beach</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.90</span>
                                   </div>
                                </div>
                                <p>Tour package 3 day 2 nights with a good and frinds tour guide</p>
                                <div class="laat_bott">
                                    <h4>$ 122,23</h4>
                                    <a href="#" class="hotel_btn">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/images_3.jpeg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>Wates Beach</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.90</span>
                                   </div>
                                </div>
                                <p>Tour package 3 day 2 nights with a good and frinds tour guide</p>
                                <div class="laat_bott">
                                    <h4>$ 122,23</h4>
                                    <a href="#" class="hotel_btn">Book Now</a>
                                </div>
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
                                   <h3>Wates Beach</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.90</span>
                                   </div>
                                </div>
                                <p>Tour package 3 day 2 nights with a good and frinds tour guide</p>
                                <div class="laat_bott">
                                    <h4>$ 122,23</h4>
                                    <a href="#" class="hotel_btn">Book Now</a>
                                </div>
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
                                   <h3>Wates Beach</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.90</span>
                                   </div>
                                </div>
                                <p>Tour package 3 day 2 nights with a good and frinds tour guide</p>
                                <div class="laat_bott">
                                    <h4>$ 122,23</h4>
                                    <a href="#" class="hotel_btn">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_50">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/bla_1.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>Wates Beach</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.90</span>
                                   </div>
                                </div>
                                <p>Tour package 3 day 2 nights with a good and frinds tour guide</p>
                                <div class="laat_bott">
                                    <h4>$ 122,23</h4>
                                    <a href="#" class="hotel_btn">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- popular_area -->
        <div class="popular_area pt_50">
            <div class="container">
                <div class="title">
                    <h2>Travel Recommendations</h2>
                    <p>The most popular tour packages presented to you</p>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-4 mt_50">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/images_6.jpeg') }}" alt="" class="w-100">
                            <div class="explore_poss">
                                <p>Bali.Indonesia</p>
                                <p>A comprerensive Guide</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 mt_50">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/images_1.jpeg') }}" alt="" class="w-100">
                            <div class="explore_poss">
                               <p>Bali.Indonesia</p>
                                <p>A comprerensive Guide</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 mt_50">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/images_2.jpeg') }}" alt="" class="w-100">
                            <div class="explore_poss">
                                <p>Bali.Indonesia</p>
                                <p>A comprerensive Guide</p>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="text-center mt_50">
                    <a href="#" class="hotel_btn">Explore More</a>
                </div>
            </div>
        </div>
        <!-- Blog_area -->
        <div class="travel_blog_area pt_50">
            <div class="container">
                <div class="travel_top">
                    <div>
                        <h2>Our Latest Blog</h2>
                        <p>The best travel recommendations from arround the world for you.</p>
                    </div>
                    <div>
                        <a href="#" class="hotel_btn">Explore More</a>
                    </div>
                </div>
                <div class="row">
                    @foreach ($blogs as $blog)
                        <div class="col-lg-4 col-md-6 mt_40">
                            <div class="laats_card">
                                <div class="categorie">
                                    {{ $blog->category->name }}
                                </div>
                                <a href="#" class="laats_img">
                                    <img src="{{ asset($blog->image) }}" alt="" class="w-100">
                                </a>
                                <div class="laats_cont text-center">
                                    <div class="laat_top">
                                        <h3>{{ $blog->created_by }}</h3> 
                                        <a href="#">{{ $blog->created_at->format('l, F j, Y') }}</a>
                                    </div>
                                    <h2>{{ $blog->title }}</h2>
                                    <p>{!! \Illuminate\Support\Str::words($blog->description, 25, '...') !!}</p>

                                    <div class="laat_bott">
                                        <a href="#" class="hotel_btn">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                </div>
            </div>
        </div>
        <!-- subscribe_area -->
        <div class="subscribe_area pt_100">
            <img src="{{ asset($locationURL . '/img/shape.svg') }}" alt="" class="subscribe_img_left">
            <img src="{{ asset($locationURL . '/img/shape.svg') }}" alt="" class="subscribe_img_right">
            <div class="container">
                <div class="title">
                    <h2>Subscribe To Get The Latest News About Us</h2>
                    <p>We recomended you to subscribe. drop your email below to get daily update about us</p>
                </div>
                <form action="#" class="input_form">
                    <input type="email" placeholder="Enter Your email address">
                    <button type="submit" class="hotel_btn">Subscribe Now</button>
                </form>
            </div>
        </div>
    </main>
    <!-- footer -->
    <footer>
        <div class="container">
            <div class="foot_top">
                <div class="row">
                    <div class="col-lg-3 col-md-4 col-12 mt_50">
                        <a href="index.html" class="logo">
                           <h2>Kluyuran</h2>
                        </a>
                        <div class="social_icon mt_20">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-whatsapp"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-12 mt_50">
                        <h3>About</h3>
                        <ul>
                            <li><a href="#">About us</a></li>
                            <li><a href="#">Destinstion</a></li>
                            <li><a href="#">News & article</a></li>
                            <li><a href="#">Testimonials</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-4 col-12 mt_50">
                        <h3>About</h3>
                        <ul>
                            <li><a href="#">Payments</a></li>
                            <li><a href="#">Vistual Account</a></li>
                            <li><a href="#">Referal Bonus</a></li>
                            <li><a href="#">Go-Pay</a></li>
                        </ul>
                    </div> 
                    <div class="col-lg-2 col-md-4 col-12 mt_50">
                        <h3>About</h3>
                        <ul>
                            <li><a href="#">Carees</a></li>
                            <li><a href="#">Privacy & Policy</a></li>
                            <li><a href="#">FAQ</a></li>
                            <li><a href="#">Partners</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-12 mt_50">
                        <h3>Contact Us</h3>
                        <ul>
                            <li><a href="mailto:kluyuran@gmail.com">kluyuran@gmail.com</a></li>
                        </ul>
                        <h4>Get the App</h4>
                        <a href="#" class="hotel_btn">Download app</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer_bott">
            <div class="container">
                <a href="#">Privacy & Policy</a>
                <ul>
                    <li><a href="#">Cookies</a></li>
                    <li><a href="#">Algemene voorwaarden</a></li>
                </ul>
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