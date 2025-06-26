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
    <title>Budget Tour</title>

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
    <div class="header_top">
        <div class="container">
            <div class="header_top_wrap">
                <div class="header_top_left">
                    <select>
                        <option>USD</option>
                        <option>USD</option>
                        <option>USD</option>
                    </select>
                    <select>
                        <option>ENG</option>
                        <option>ENG</option>
                        <option>ENG</option>
                    </select>
                    <span>Phone: <a href="tel:01725148203">01725148203</a></span>
                </div>
                <div class="header_top_right">
                    <a href="#"><i class="fas fa-user"></i>Login</a>
                    <a href="#"><i class="fas fa-edit"></i>Register</a>
                </div>
            </div>
        </div>
    </div>
    <header>
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-md-3 col-8">
                    <!--logo start-->
                    <a href="index.html" class="logo">
                       <h2>Logo</h2>
                    </a>
                </div>
                <div class="col-md-9 col-4">
                    <!--menu start-->
                    <ul id="menu">
                        <li class="nav-item">
                            <a href="#" class="nav-link">Home</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">About</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Packages</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Blog</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Faq</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Book Now</a>
                        </li>
                    </ul>
                    <!--menu end-->

                    <!-- menu toggler -->
                    <div class="hamburger-menu">
                        <span class="line-top"></span>
                        <span class="line-center"></span>
                        <span class="line-bottom"></span>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- main -->
    <main class="overflow-hidden">
       <div class="home_area">
            <div class="owl-carousel slider3">
                <div class="item" style="background-image: url({{ asset($locationURL . '/img/home_bg.jpg') }});"> 
                </div> 
                <div class="item" style="background-image: url({{ asset($locationURL . '/img/home_bg.jpg') }});"> 
                </div>
            </div>
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-lg-5">
                        <h1>Get Ready For Your Journey</h1>
                        <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Qui porro vel, cupiditate exercitationem provident aut.</p>
                        <a href="#" class="hotel_btn">GET STARTED</a>
                    </div>
                    <div class="col-lg-5">
                        <form action="#" class="find_hotel_wrap">
                            <h2>find cheap hotel</h2>
                            <div class="radio_wrap">
                                 <input type="radio" id="Multiple" name="fav_language" value="Multiple">
                                 <label for="Multiple">Multiple Cities</label>
                                 <input type="radio" id="Round" name="fav_language" value="Round">
                                 <label for="Round">Round Trip</label>
                                 <input type="radio" id="One" name="fav_language" value="JavaScript">
                                 <label for="One">One Way</label>
                            </div>
                            <div class="hotel_form">
                                <div class="row">
                                    <div class="col-lg-6 mt_20">
                                        <div class="loc_possition">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <label>Form</label>
                                            <input type="text" placeholder="Da nang city">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mt_20">
                                        <div class="loc_possition">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <label>Form</label>
                                            <input type="text" placeholder="Da nang city">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mt_20">
                                        <label>Check In</label>
                                        <input type="date">
                                    </div>
                                    <div class="col-lg-6 mt_20">
                                        <label>Check Out</label>
                                        <input type="date">
                                    </div>
                                    <div class="col-lg-6 mt_20">
                                        <label>Adult</label>
                                        <select>
                                            <option>1</option>
                                            <option>2</option>
                                            <option>3</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6 mt_20">
                                        <label>Children</label>
                                        <select>
                                            <option>1</option>
                                            <option>2</option>
                                            <option>3</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="text-center form_secrch">
                                            <a href="#" class="hotel_btn">SEARCH NOW</a>
                                        </div>
                                    </div>
                                </div>
                            </div>    
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- about_travel_area -->
        <div class="about_travel_area">
            <div class="container">
                <div class="services_top">
                    <h2>About Travels</h2>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6 mt_50">
                        <div class="about_travels_card">
                            <div class="about_travel_img">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h3>Coustomer Support</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing, elit. Nostrum sit est sapiente deserunt, neque, distinctio?</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_50">
                        <div class="about_travels_card">
                            <div class="about_travel_img">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <h3>Buy With Confidence</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing, elit. Nostrum sit est sapiente deserunt, neque, distinctio?</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_50">
                        <div class="about_travels_card">
                            <div class="about_travel_img">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <h3>Best Price Guarantee</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing, elit. Nostrum sit est sapiente deserunt, neque, distinctio?</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- our_service_area -->
        <div class="our_service_area">
            <div class="container">
                <div class="services_top">
                    <h2>Featured Offers</h2>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6 mt_40">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/himg6.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <h2>Save upto 30%</h2>
                                <h3>Crete Gree</h3> 
                                <h4>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Voluptatibus dolor velit molestias, sequi nemo nostrum?</h4>
                                <a href="#" class="hotel_btn outline">View Details</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_40">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/himg5.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <h2>Save upto 30%</h2>
                                <h3>Yunnan China</h3> 
                                <h4>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Voluptatibus dolor velit molestias, sequi nemo nostrum?</h4>
                                <a href="#" class="hotel_btn">View Details</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_40">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/images_6.jpeg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <h2>Save upto 30%</h2>
                                <h3>Chapada Brazil</h3> 
                                <h4>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Voluptatibus dolor velit molestias, sequi nemo nostrum?</h4>
                                <a href="#" class="hotel_btn outline">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Tour Packages -->
        <div class="our_service_area">
            <div class="container">
                <div class="services_top">
                    <h2>Tour Packages</h2>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/himg5.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <h2>Save upto 30%</h2>
                                <h3>Nazos Europe</h3> 
                                <a href="#" class="learn_more">learn more <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/images_5.jpeg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <h2>Save upto 30%</h2>
                                <h3>Shangha China</h3> 
                                 <a href="#" class="learn_more">learn more <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/himg5.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <h2>Save upto 30%</h2>
                                <h3>Yunnan China</h3> 
                                 <a href="#" class="learn_more">learn more <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/home_bg_1.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <h2>Save upto 30%</h2>
                                <h3>Fortaleze Brazil</h3> 
                                <a href="#" class="learn_more">learn more <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/himg5.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <h2>Save upto 30%</h2>
                                <h3>Phulket Thailand</h3> 
                                 <a href="#" class="learn_more">learn more <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/images_6.jpeg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <h2>Save upto 30%</h2>
                                <h3>Crete Gree</h3> 
                                 <a href="#" class="learn_more">learn more <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- travel_say -->
        <div class="travel_say">
            <div class="container">
                <div class="services_top">
                    <h2>Travel Say</h2>
                </div>
                <div class="owl-carousel slider1 mt_50">
                    <div class="travel_say_card">
                        <div class="tra_say_img">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <div>
                            <h3>David Martin</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing, elit. Mollitia rem blanditiis, ipsum, quos ipsam nihil.</p>
                        </div>
                    </div>
                    <div class="travel_say_card">
                        <div class="tra_say_img">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <div>
                            <h3>David Martin</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing, elit. Mollitia rem blanditiis, ipsum, quos ipsam nihil.</p>
                        </div>
                    </div>
                    <div class="travel_say_card">
                        <div class="tra_say_img">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <div>
                            <h3>David Martin</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing, elit. Mollitia rem blanditiis, ipsum, quos ipsam nihil.</p>
                        </div>
                    </div>
                    <div class="travel_say_card">
                        <div class="tra_say_img">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <div>
                            <h3>David Martin</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing, elit. Mollitia rem blanditiis, ipsum, quos ipsam nihil.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- budget_tour_blog -->
        <div class="budget_tour_blog">
            <div class="container">
                <div class="services_top mb_20">
                    <h2>Our Latest Blog</h2>
                </div>
                <div class="row">
                    @foreach ($blogs as $blog)
                        <div class="col-lg-4 mt_50">
                            <div class="budget_card">
                                <h2>{{ $blog->title }}</h2>
                                <div class="cate_img">
                                    <div class="categorie">
                                        {{ $blog->category->name }}
                                    </div>
                                    <img src="{{ asset($blog->image) }}" alt="" class="w-100">
                                </div>
                                <div class="corah_blog_top mt_20">
                                    <h3><i class="fas fa-user"></i>{{ $blog->created_by }}</h3>
                                    <a href="#"><i class="far fa-calendar-alt"></i>{{ $blog->created_at->format('l, F j, Y') }}</a>
                                </div> 
                                {!! \Illuminate\Support\Str::words($blog->description, 25, '...') !!}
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
                    <div class="title">
                        <h2>Sign Up Our Newsletter</h2>
                        <p>We recomended you to subscribe. drop your email below to get daily update about us</p>
                    </div>
                    <form action="#" class="input_form">
                        <input type="email" placeholder="Enter Your email address">
                        <button type="submit" class="hotel_btn">SUBMIT</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <!-- footer -->
    <footer>
        <div class="container">
            <div class="foot_top">
                <div class="row">
                    <div class="col-lg-3 mt_50">
                        <a href="index.html" class="logo">
                           <h2>Logo</h2>
                        </a>
                        <p>Lorem ipsum dolor sit amet, consectetur, adipisicing elit. Deleniti, porro!</p>
                        <div class="social_icon mt_20">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-whatsapp"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 mt_50">
                        <h3>Quick Links</h3>
                        <ul>
                            <li><a href="#">About Our Company</a></li>
                            <li><a href="#">Services WE provide</a></li>
                            <li><a href="#">career & opportunity</a></li>
                            <li><a href="#">Privacy & policy</a></li>
                             <li><a href="#">Contact Us</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 mt_50">
                        <h3>Company</h3>
                        <ul>
                            <li><a href="#">About Company</a></li>
                            <li><a href="#">Our Testimonials</a></li>
                            <li><a href="#">Latest News</a></li>
                            <li><a href="#">Our Misson</a></li>
                            <li><a href="#">Get a free Quot</a></li>
                        </ul>
                    </div> 
                    <div class="col-lg-3 mt_50">
                        <h3>Contact</h3>
                        <ul>
                            <li>Sagrada Famila, Herba</li>
                            <li>Street Front USA</li>
                            <li><a href="mailto:tariqul2354@gmail.com">tariqul2354@gmail.com</a></li>
                            <li><a href="tel:022-5645654554">022-5645654554</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer_bott">
            <div class="container">
                <p>Copyright 2024 Brandoxide. All rights reserved.</p>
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