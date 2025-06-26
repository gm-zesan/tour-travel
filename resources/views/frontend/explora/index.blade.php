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
    <title>Explora</title>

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
                       <h2>Explora</h2>
                    </a>
                </div>
                <div class="col-md-7 col-4">
                    <!--menu start-->
                    <div class="menu_wrapp">
                        <ul id="menu">
                            <li class="nav-item">
                                <a href="#" class="nav-link">Destination</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">Packages</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">About</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">Blog</a>
                            </li>
                        </ul>
                        <div class="btn_wrap d-lg-none">
                           <select>
                            <option>English-EN</option>
                            <option>English-EN</option>
                            <option>English-EN</option>
                        </select>
                         <a href="#" class="sigin">Sign In</a>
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
                        <select>
                            <option>English-EN</option>
                            <option>English-EN</option>
                            <option>English-EN</option>
                        </select>
                         <a href="#" class="sigin">Sign In</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <main class="overflow-hidden">
       <div class="home_area">
            <div class="owl-carousel slider3">
                <div class="item" style="background-image: url({{ asset($locationURL . '/img/bus_1.jpg') }});"> 
                </div> 
                <div class="item" style="background-image: url({{ asset($locationURL . '/img/bus_1.jpg') }});"> 
                </div>
            </div>
            <div class="container">
                <h1>Explore the world with our guides</h1>
                <p>Lorem ipsum, dolor sit amet, consectetur adipisicing elit. Ab, in enim illo, labore at maxime?</p>
                <div class="home_btn_wrap">
                    <a href="#" class="hotel_btn">Book now</a>
                    <a href="#">Watch our promo</a>
                </div>
            </div>
        </div>
        <!-- rembang_area -->
        <div class="rembang_area">
            <div class="container">
                <form action="#" class="rambang_box">
                    <div class="loc_box">
                        <div class="loc_itrm">
                            <div class="date_box">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="date_cont">
                                <h3>Date</h3>
                                <select>
                                    <option>January 06,2024</option>
                                    <option>January 06,2024</option>
                                </select>
                            </div>
                        </div>
                        <div class="loc_itrm">
                            <div class="loc_itrm">
                            <div class="date_box">
                               <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="date_cont">
                                <h3>Guest</h3>
                                <select>
                                    <option>3 People</option>
                                    <option>3 People</option>
                                </select>
                            </div>
                        </div>
                        </div>
                        <div class="loc_itrm">
                            <div class="date_box">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="date_cont">
                                <h3>Destination</h3>
                                <select>
                                    <option>Goa</option>
                                    <option>Goa</option>
                                </select>
                            </div>
                        </div>
                        <a href="#" class="hotel_btn"><i class="fas fa-search"></i>Discover</a>
                    </div>
                </form>
            </div>
        </div>
        <!-- experience_area -->
        <div class="experience_area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mt_50">
                        <div class="experience_img">
                            <div class="support_wrap">
                                <div class="supp_box">
                                    <i class="fas fa-headset"></i>
                                </div>
                                <h3><strong>24/7</strong>Guide Supports</h3>
                            </div>
                            <div class="support_review">
                                <p>Lorem, ipsum dolor sit, amet consectetur adipisicing elit. Quam, quaerat!</p>
                                <div class="review_rat">
                                    <h3>Hojaifa</h3>
                                    <ul>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                </ul>
                                </div>
                            </div>
                            <img src="{{ asset($locationURL . '/img/exper.jpg') }}" class="w-100 exper" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6 mt_50">
                        <div class="exprien_cont">
                            <h2><strong>Experiences</strong>in designing best tour packages</h2>
                            <p class="lorem">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Architecto dolor quisquam eligendi, in eaque asperiores saepe deserunt dolores provident, doloremque dignissimos, repellendus officiis itaque, vitae ut amet modi quaerat sed.</p>
                            <div class="expri_learn">
                                <a href="#" class="hotel_btn">Learn more</a>
                                <div class="hotline_wrap">
                                    <i class="fas fa-phone-volume"></i>
                                    <div>
                                        <h3>Hotline</h3>
                                        <a href="tel:01725148203">01725148203</a>
                                    </div>
                                </div>
                            </div>
                            <div class="adventure_wrapper">
                                    <div class="hotline_wrap">
                                        <i class="far fa-sun"></i>
                                        <div>
                                            <h3>Mountain Adventure</h3>
                                            <p>adventure means learning Bring</p>
                                        </div>
                                    </div>
                                    <div class="hotline_wrap">
                                       <i class="fas fa-sun"></i>
                                        <div>
                                            <h3>Sea Adventure</h3>
                                            <p>adventure means learning Bring</p>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- our_service_area -->
        <div class="our_service_area">
            <div class="container">
                <div class="services_top">
                    <h2>Featured Places</h2>
                    <a href="#">Show all</a>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6 mt_50">
                        <div class="laats_card">
                            <div class="love_box">
                                <i class="fas fa-heart"></i>
                            </div>
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/bla_3.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>Canada Tours</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.90</span>
                                   </div>
                                </div>
                                <p>Tour package 3 day 2 nights with a good and frinds tour guide</p>
                                <div class="laat_bott">
                                    <h4>$ 122,23</h4>
                                    <a href="#" class="hotel_btn">Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_50">
                        <div class="laats_card">
                             <div class="love_box">
                                <i class="fas fa-heart"></i>
                            </div>
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/bla_2.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <div class="laat_top">
                                   <h3>Peru Tours</h3> 
                                   <div class="d-flex align-items-center justify-content-between">
                                       <i class="fas fa-star"></i>
                                       <span>4.90</span>
                                   </div>
                                </div>
                                <p>Tour package 3 day 2 nights with a good and frinds tour guide</p>
                                <div class="laat_bott">
                                    <h4>$ 122,23</h4>
                                    <a href="#" class="hotel_btn">Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_50">
                        <div class="laats_card">
                             <div class="love_box">
                                <i class="fas fa-heart"></i>
                            </div>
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
                                    <a href="#" class="hotel_btn">Details</a>
                                </div>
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
                    <div class="row">
                        <div class="col-lg-6">
                            <h2>Testimonial</h2>
                        </div>
                        <div class="col-lg-6">
                            <p>Lorem, ipsum, dolor sit amet consectetur adipisicing elit. Molestias architecto itaque accusamus, voluptatibus reprehenderit quam provident commodi ratione autem impedit quasi expedita fuga? Animi nihil aperiam iure quo nesciunt saepe.</p>
                        </div>
                    </div>
                </div>
                <div class="owl-carousel slider1 mt_50">
                    <div class="travel_say_card">
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing, elit. Mollitia rem blanditiis, ipsum, quos ipsam nihil.</p>
                       <div class="test_imges">
                           <div class="testm_star">
                                <h3>David Martin</h3>
                                <ul>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                </ul>
                           </div>
                           <img src="{{ asset($locationURL . '/img/profile.jpg') }}" alt="">
                       </div>
                    </div>
                    <div class="travel_say_card">
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing, elit. Mollitia rem blanditiis, ipsum, quos ipsam nihil.</p>
                       <div class="test_imges">
                           <div class="testm_star">
                                <h3>David Martin</h3>
                                <ul>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                </ul>
                           </div>
                           <img src="{{ asset($locationURL . '/img/profile.jpg') }}" alt="">
                       </div>
                    </div>
                    <div class="travel_say_card">
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing, elit. Mollitia rem blanditiis, ipsum, quos ipsam nihil.</p>
                       <div class="test_imges">
                           <div class="testm_star">
                                <h3>David Martin</h3>
                                <ul>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                    <li><i class="fas fa-star"></i></li>
                                </ul>
                           </div>
                           <img src="{{ asset($locationURL . '/img/profile.jpg') }}" alt="">
                       </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- best_offers_area -->
        <div class="best_offers_area">
            <div class="container">
                <div class="best_offer_top">
                    <h2>Best Offers</h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum, molestias et ducimus libero dolore, ex recusandae culpa odit minus eveniet.</p>
                    <a href="#">Show all</a>
                </div>
                <div class="row mt_50">
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="best_offer_card">
                            <img src="{{ asset($locationURL . '/img/card_1.png') }}" alt="">
                            <div class="off_content">
                                <h3>Kathmandu</h3>
                                <span><i class="fas fa-star"></i>4.5</span>
                            </div>
                            <a href="#" class="details_btn">Details</a>
                        </div>
                    </div> 
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="best_offer_card">
                            <img src="{{ asset($locationURL . '/img/card_2.png') }}" alt="">
                            <div class="off_content">
                                <h3>Paro</h3>
                                <span><i class="fas fa-star"></i>4.1</span>
                            </div>
                            <a href="#" class="details_btn">Details</a>
                        </div>
                    </div> 
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="best_offer_card">
                            <img src="{{ asset($locationURL . '/img/card_3.png') }}" alt="">
                            <div class="off_content">
                                <h3>Phnom Penh</h3>
                                <span><i class="fas fa-star"></i>4.9</span>
                            </div>
                            <a href="#" class="details_btn">Details</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="best_offer_card">
                            <img src="{{ asset($locationURL . '/img/card_4.png') }}" alt="">
                            <div class="off_content">
                                <h3>Japan</h3>
                                <span><i class="fas fa-star"></i>4.4</span>
                            </div>
                            <a href="#" class="details_btn">Details</a>
                        </div>
                    </div> 
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="best_offer_card">
                            <img src="{{ asset($locationURL . '/img/card_5.png') }}" alt="">
                            <div class="off_content">
                                <h3>Colombo</h3>
                                <span><i class="fas fa-star"></i>4.8</span>
                            </div>
                            <a href="#" class="details_btn">Details</a>
                        </div>
                    </div> 
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="best_offer_card">
                            <img src="{{ asset($locationURL . '/img/dubai.jpg') }}" alt="">
                            <div class="off_content">
                                <h3>Dubai</h3>
                                <span><i class="fas fa-star"></i>4.3</span>
                            </div>
                            <a href="#" class="details_btn">Details</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="best_offer_card">
                            <img src="{{ asset($locationURL . '/img/card_1.png') }}" alt="">
                            <div class="off_content">
                                <h3>Kathmandu</h3>
                                <span><i class="fas fa-star"></i>4.5</span>
                            </div>
                            <a href="#" class="details_btn">Details</a>
                        </div>
                    </div> 
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="best_offer_card">
                            <img src="{{ asset($locationURL . '/img/card_2.png') }}" alt="">
                            <div class="off_content">
                                <h3>Paro</h3>
                                <span><i class="fas fa-star"></i>4.1</span>
                            </div>
                            <a href="#" class="details_btn">Details</a>
                        </div>
                    </div> 
                    <div class="col-lg-4 col-md-6 mt_30">
                        <div class="best_offer_card">
                            <img src="{{ asset($locationURL . '/img/card_3.png') }}" alt="">
                            <div class="off_content">
                                <h3>Phnom Penh</h3>
                                <span><i class="fas fa-star"></i>4.9</span>
                            </div>
                            <a href="#" class="details_btn">Details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- explora_blog_area -->
        <div class="explora_blog_area">
            <div class="container">
            <div class="services_top mb_50">
                    <h2>Our Latest Blog</h2>
                    <a href="#">Show all</a>
                </div>
                <div class="explora_bg_wrap">
                    <div class="row">
                        @foreach ($blogs as $blog)
                            <div class="col-lg-6 mt_50">
                                <div class="dubai_img_wrap">
                                    <div class="categorie">
                                    {{ $blog->category->name }}
                                    </div>
                                    <img src="{{ asset($blog->image) }}" alt="">
                                </div>
                            </div>
                            <div class="col-lg-6 mt_50">
                                <div class="corah_blog_top">
                                    <h3><i class="fas fa-user"></i>{{ $blog->created_by }}</h3>
                                    <a href="#"><i class="far fa-calendar-alt"></i>{{ $blog->created_at->format('l, F j, Y') }}</a>
                                </div>
                                <h2>{{ $blog->title }}</h2>
                                <p>{!! \Illuminate\Support\Str::words($blog->description, 50, '...') !!}</p>
                            </div>
                        @endforeach
                        
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- footer -->
    <footer>
        <div class="footer_top" style="background-image: url({{ asset($locationURL . '/img/footer-bg-techno.png') }});">
            <div class="container">
                <div class="footer_top_wrap">
                    <div class="row justify-content-between">
                        <div class="col-lg-4">
                            <a href="#"><h3>Explora</h3></a>
                            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Incidunt voluptas enim quis quia amet aspernatur.</p>
                        </div>
                        <div class="col-lg-3">
                            <h2>Contact</h2>
                            <ul>
                                <li><i class="fas fa-phone-volume"></i><a href="tel:01725148203">01725148203</a></li>
                                <li><i class="fas fa-map-marker-alt"></i>Sagrada Famila, Herba Street Front USA</li>
                                <li><i class="fas fa-envelope"></i><a href="mailto:tariqul2354@gmail.com">tariqul2354@gmail.com</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-3">
                            <h2>Quick Links</h2>
                            <ul>
                            <li><a href="#">About Company</a></li>
                            <li><a href="#">Our Testimonials</a></li>
                            <li><a href="#">Latest News</a></li>
                            <li><a href="#">Our Misson</a></li>
                            <li><a href="#">Get a free Quot</a></li>
                        </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer_bott">
            <div class="container">
                <div class="footer_bott_wrap">
                    <p>Copyright 2024 Brandoxide. All rights reserved.</p>
                    <div class="social_icon">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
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