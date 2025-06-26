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
    <title>Corah Holiday</title>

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
    {{-- <div id="preloader">
        <div class="loader3">
            <span></span>
            <span></span>
        </div>
    </div> --}}
    <!-- Preloader End -->

    <!-- start header -->
     <header>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-2 col-md-4 col-3">
                    <!--logo start-->
                    <a href="index.html" class="logo">
                        <!-- <h2>Corah Holiday</h2> -->
                        <img src="{{ asset($locationURL . '/img/logo.png') }}" alt="">
                    </a>
                </div>
                <div class="col-lg-3 col-md-4 col-7">
                   <div class="home_input">
                    <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search Your Destinations">
                   </div>
                </div>
                <div class="col-lg-7 col-md-4 col-2">
                    <!--menu start-->
                    <ul id="menu">
                            <li class="nav-item">
                                <a href="#" class="nav-link">Home</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">Company</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">Packages</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">Honeymoon</a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">Wedding</a>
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
    <main class="overflow-hidden">
       <div class="home_area">
            <div class="owl-carousel slider3">
                <div class="item" style="background-image: url({{ asset($locationURL . '/img/home.webp') }});"> 
                </div> 
                <div class="item" style="background-image: url({{ asset($locationURL . '/img/home.webp') }});"> 
                </div> 
                <div class="item" style="background-image: url({{ asset($locationURL . '/img/home.webp') }});"> 
                </div>
            </div>
            <div class="container">
                <div class="home_content">
                    <h3>Extraordinary</h3>
                    <h1>Travel World class</h1>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Temporibus ad ipsa debitis tenetur, quidem, aspernatur inventore id molestiae ut similique.</p>
                </div>
            </div>
        </div>
         <!-- happy_abroad -->
         <div class="happy_abroad">
             <div class="container">
                 <div class="row">
                    <div class="col-lg-6 mt_50">
                        <a href="#" class="abroad_card">
                             <img src="{{ asset($locationURL . '/img/himg7.jpg') }}" alt="" class="w-100">
                             <!-- <img src="{{ asset($locationURL . '/img/airport.png') }}" alt="" class="airport_img"> -->
                             <div class="abroad_cont">
                                 <div class="abroad_head">
                                    <h2>30,000 +</h2>
                                     <h3>Happy Abroad Trips</h3>
                                 </div>
                                 <p>For the last decade, Corah Holidays have organized more than 30,000 international itineraries.</p>
                             </div>
                        </a>
                    </div>
                    <div class="col-lg-6 mt_50">
                        <a href="#" class="each_card">
                            <img src="{{ asset($locationURL . '/img/himg8.jpg') }}" alt="" class="w-100">
                            <div class="each_cont">
                                <h3>Handcrafted Experiences</h3>
                                <p>Each and every itinerary is customized according to the taste of the customers.</p>
                            </div>
                        </a>
                        <a href="#" class="each_card gt_card">
                            <img src="{{ asset($locationURL . '/img/gt.webp') }}" alt="" class="w-100">
                            <h4>96% Happy Travelers</h4>
                            <div class="each_cont">
                                <p>GT Holidays holds record of 96% customer satisfaction and all customers are retained with us.</p>
                            </div>
                        </a>
                    </div>
                 </div>
             </div>
         </div>
         <!-- welcome_area -->
         <div class="welcome_area">
             <div class="container">
                 <div class="services_top">
                    <h2>Welcome To Corah Holidays</h2>
                </div>
                <p>Corah Holidays Pvt. Ltd Is A Subsidiary Of Sangam Group Of Hotels, One Of The Biggest Hotel Chains In South Tamil Nadu. The Sangam Group Of Hotels Founded in 1968 Has For Forty Years Provided Impeccable Service And Outstanding Hospitality. It Currently Has 19 Properties In Tamil Nadu. Corah Holidays Pvt. Ltd Built On This Strong Foundation Aims To Provide Great Customer Satisfaction And An Exemplary Holiday Experience.</p>
             </div>
         </div>
         <!-- subscribe_area -->
        <div class="subscribe_area adventure">
            <div class="container">
                <h2><i class="fas fa-quote-left"></i>Adventure is out there....</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Rem cum, laudantium voluptas quae, odio amet nam itaque exercitationem maiores officiis animi, soluta aliquid possimus harum</p>
                <a href="#" class="hotel_btn mt_30">Booking Now</a>
            </div>
        </div>
          <!-- gallery_img_area -->
        <div class="popular_area">
            <div class="container">
                <div class="services_top">
                    <h2>Popular Packages</h2>
                </div>
                <div class="row">
                    <div class="col-lg-7 col-md-6 mt_30">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/india.jpg') }}" alt="" class="w-100">
                            <div class="explore_poss">
                                <h3>Indian Tour Packages</h3>
                                <a href="#" class="hotel_btn">103 TOURS</a>
                            </div>
                        </a>
                    </div> 
                    <div class="col-lg-5 col-md-6 mt_30">
                        <a href="#" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/himg6.jpg') }}" alt="" class="w-100">
                            <div class="explore_poss">
                                <h3>International Tour</h3>
                                <a href="#" class="hotel_btn">400 TOURS</a>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-5 col-md-6 mt_30">
                    <div class="row custom_explore_img">
                        <div class="col-lg-12">
                            <a href="#" class="explore_img">
                                <img src="{{ asset($locationURL . '/img/bla_1.jpg') }}" alt="" class="w-100">
                                <div class="explore_poss">
                                    <h3>African Tour Packages</h3>
                                    <a href="#" class="hotel_btn">103 TOURS</a>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-12 mt_30">
                            <a href="#" class="explore_img">
                                <img src="{{ asset($locationURL . '/img/nice_2.jpg') }}" alt="" class="w-100">
                                <div class="explore_poss">
                                    <h3>Kerala Tour Packages</h3>
                                    <a href="#" class="hotel_btn">103 TOURS</a>
                                </div>
                            </a>
                        </div>
                    </div>
                </div> 
                <div class="col-lg-7 col-md-6 mt_30">
                    <a href="#" class="explore_img">
                        <img src="{{ asset($locationURL . '/img/bla_2.jpg') }}" alt="" class="w-100">
                        <div class="explore_poss">
                            <h3>Maldives Tour</h3>
                            <a href="#" class="hotel_btn">40 TOURS</a>
                        </div>
                    </a>
                </div>
                </div>
            </div>
        </div>
        <!-- our_service_area -->
        <div class="our_service_area">
            <div class="container">
                <div class="services_top">
                    <h2>Trending Holidays</h2>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6 mt_40">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/Dubai.avif') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <h3>Habibi Tour Package</h3> 
                                <ul>
                                    <li><i class="fas fa-map-marker-alt"></i>Jammu & Kashmir, India</li>
                                    <li><i class="fas fa-plane-departure"></i>3 Nights 4 Days</li>
                                </ul>
                                <div class="text-center mt_20">
                                    <a href="#" class="hotel_btn">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt_40">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/Dubai_1.avif') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <h3>Geithroon Tour Package</h3> 
                                <ul>
                                    <li><i class="fas fa-map-marker-alt"></i>Jammu & Kashmir, India</li>
                                    <li><i class="fas fa-plane-departure"></i>3 Nights 4 Days</li>
                                </ul>
                                <div class="text-center mt_20">
                                    <a href="#" class="hotel_btn">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div> 
                    <div class="col-lg-4 col-md-6 mt_40">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/home_bg_1.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont">
                                <h3>Kashmiri Tour Package</h3> 
                                <ul>
                                    <li><i class="fas fa-map-marker-alt"></i>Jammu & Kashmir, India</li>
                                    <li><i class="fas fa-plane-departure"></i>3 Nights 4 Days</li>
                                </ul>
                                <div class="text-center mt_20">
                                    <a href="#" class="hotel_btn">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- our_service_area -->
        <div class="our_service_area corah_service">
            <div class="container">
                <div class="services_top">
                    <h2>Corah special Events</h2>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-6 mt_40">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/himg5.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont cont_line">
                                <h3>Bali</h3> 
                                <p>Kumarakom Is Best Described As A Cluster Of Islands In The Backdrop Of Vembanad Lake Housing Varied Wildlife.</p>
                                <div class="text-center mt_20">
                                    <a href="#" class="hotel_btn">Book</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mt_40">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/himg6.jpg') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont cont_line">
                                <h3>Bangkok</h3> 
                                <p>Kumarakom Is Best Described As A Cluster Of Islands In The Backdrop Of Vembanad Lake Housing Varied Wildlife.</p>
                                <div class="text-center mt_20">
                                    <a href="#" class="hotel_btn">Book</a>
                                </div>
                            </div>
                        </div>
                    </div> 
                    <div class="col-lg-3 col-md-6 mt_40">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/kuala-lumpur.png') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont cont_line">
                                <h3>kuala lumpur</h3> 
                                <p>Kumarakom Is Best Described As A Cluster Of Islands In The Backdrop Of Vembanad Lake Housing Varied Wildlife.</p>
                                <div class="text-center mt_20">
                                    <a href="#" class="hotel_btn">Book</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mt_40">
                        <div class="laats_card">
                            <a href="#" class="laats_img">
                                <img src="{{ asset($locationURL . '/img/sriLanka.png') }}" alt="" class="w-100">
                            </a>
                            <div class="laats_cont cont_line">
                                <h3>Srilanka</h3> 
                                <p>Kumarakom Is Best Described As A Cluster Of Islands In The Backdrop Of Vembanad Lake Housing Varied Wildlife.</p>
                                <div class="text-center mt_20">
                                    <a href="#" class="hotel_btn">Book</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="corah_blog_area">
            <div class="container">
                <div class="services_top">
                    <h2>Our Latest Blog</h2>
                </div>
                @foreach ($blogs as $blog)
                    

                    @if($loop->index % 2 == 0)
                        <div class="row align-items-center">
                            <div class="col-lg-6 mt_50">
                                <img src="{{ asset($blog->image) }}" alt="" class="w-100">
                            </div>
                            <div class="col-lg-6 mt_50">
                                <div class="categorie">
                                    {{ $blog->category->name }}
                                </div>
                                <div class="corah_blog_top">
                                    <h3><i class="fas fa-user"></i>{{ $blog->created_by }}</h3>
                                    <a href="#"><i class="far fa-calendar-alt"></i>{{ $blog->created_at->format('l, F j, Y') }}</a>
                                </div> 
                                <h4>{{ $blog->title }}</h4>
                                <p>
                                {!! \Illuminate\Support\Str::words($blog->description, 50, '...') !!}
                                </p>
                                <a href="#" class="hotel_btn mt_20">Read More</a>
                            </div>
                        </div>
                    @else
                        <div class="row align-items-center">
                            
                            <div class="col-lg-6 mt_50">
                                <div class="categorie">
                                    {{ $blog->category->name }}
                                </div>
                                <div class="corah_blog_top">
                                    <h3><i class="fas fa-user"></i>{{ $blog->created_by }}</h3>
                                    <a href="#"><i class="far fa-calendar-alt"></i>{{ $blog->created_at->format('l, F j, Y') }}</a>
                                </div> 
                                <h4>{{ $blog->title }}</h4>
                                <p>
                                {!! \Illuminate\Support\Str::words($blog->description, 50, '...') !!}
                                </p>
                                <a href="#" class="hotel_btn mt_20">Read More</a>
                            </div>
                            <div class="col-lg-6 mt_50">
                                <img src="{{ asset($blog->image) }}" alt="" class="w-100">
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
        <!-- subscribe_area -->
        <div class="subscribe_area">
            <div class="container">
                <h2>Book Your Dream Vacation Today</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Rem cum, laudantium voluptas quae, odio amet nam itaque exercitationem maiores officiis animi, soluta aliquid possimus harum</p>
                <a href="#" class="hotel_btn mt_30">Book Now</a>
            </div>
        </div>
    </main>
    <!-- footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mt_50">
                    <h3 class="branches">Branches</h3>
                    <ul class="first_list">
                        <li><a href="#">Combatore</a></li>
                        <li><a href="#">Tcichy</a></li>
                        <li><a href="#">Kanyakumari</a></li>
                        <li><a href="#">Nagercoil</a></li>
                        <li><a href="#">Hyderabad</a></li>
                        <li><a href="#">Mumbai</a></li>
                        <li><a href="#">Trivadrum</a></li>
                        <li><a href="#">Kottayam</a></li>
                        <li><a href="#">Thiruvalla</a></li>
                        <li><a href="#">Chennai</a></li>
                        <li><a href="#">Bangalore</a></li>
                        <li><a href="#">Delhi</a></li>
                        <li><a href="#">Kashmir</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mt_50">
                    <h3>Head Office</h3>
                    <p>Corah Holidays Pvt LTD, No.1, Gemini Porsn,<br> Kodombokkom High Road, Nungombakkam,<br> Chennai - 600006<br> Tomilnodu, India </p>
                    <h3 class="mt_30">Contact Us</h3>
                    <ul class="cont_flex">
                        <li><a href="tel:916545555414">+ 916545555414</a></li>
                        <li><a href="mailto:coraholidays@hotmail.com">@coraholidays@hotmail.com</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mt_50">
                    <h3>Follow us On</h3>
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
    <!-- scrolling_area -->
    <div class="scrolling_area">
        <div class="container">
            <h3>Thank you for Scrolling</h3>
            <div class="scrol_bot">
                <div>
                    <a href="#"><i class="fab fa-behance-square"></i></a>
                   <a href="#"> <i class="fab fa-linkedin"></i></a>
                </div>
                <a href="mailto:adishashokan">@dishashokan</a>
                <div>
                    <h4>Athisha Ashokan</h4>
                    <p>Visual & UX UI Designer</p>
                </div>
            </div>
        </div>
    </div>
    <!-- back to top -->
    <a href="#" class="back-to-top"><i class="fal fa-angle-up"></i></a>
    
    <!-- all js here -->
    <script src="{{ asset($locationURL . '/js/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset($locationURL . '/js/plugins.js') }}"></script>
    <script src="{{ asset($locationURL . '/js/main.js') }}"></script>
</body>
</html>