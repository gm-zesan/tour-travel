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
    <title>Travelle</title>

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
            <div class="row align-items-center">
                <div class="col-md-3 col-8">
                    <!--logo start-->
                    <a href="index.html" class="logo">
                        <h2>Travelle</h2>
                    </a>
                </div>
                <div class="col-md-9 col-4">
                    <!--menu start-->
                    <ul id="menu">
                        <li class="nav-item">
                            <a href="#" class="nav-link"><i class="fas fa-search"></i></a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Explore</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Gallery</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">Contact</a>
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
                <div class="item" style="background-image: url({{ asset($locationURL . '/img/home_bg.jpg') }});"> 
                </div> 
                <div class="item" style="background-image: url({{ asset($locationURL . '/img/home_bg.jpg') }});"> 
                </div>
            </div>
            <div class="container">
                <div class="home_area_top">
                    <div class="header_border"></div>

                   <h1> Global Travel And Vacations<br> Luxury On A Tight Budget</h1> 
                    <p>As conscious traveling Paupers we must always be concerned about our dear Mother Earth. If you think about it, you travel across her face, and She is the host to your journey; without Her we could not find the unfolding adventures that attract and feed our souls.</p> 
                    <a href="#">READ THE STORY </a>
                </div>
                <div class="home_area_bottom">
                    <div class="home_bot_item">
                        <h3>Night life in hong kong<i class="far fa-plus-square"></i></h3>
                        <h4>Travelling Around Asia</h4>
                    </div>
                    <div class="home_bot_item">
                        <h3>Experience the oulture<i class="far fa-plus-square"></i></h3>
                        <h4>The Wonders of Japan </h4>
                    </div>
                </div>
            </div>
        </div>
        <!-- guide_area -->
        <div class="guide_area">
            <div class="guide_left">
                <h2>The Ultimate Guide to Island Hopping in Thailand  </h2>
                <p>Thailand is an amazing destination that has a lot to offer a traveler, whether you're staying for just a week, or are taking a long-term exploration of the country. </p>
                <p>The islands in Thailand are famous for their wonderful beaches, laid back vibe and excellent activities, such as scuba diving.</p>
                <p>The area is inexpensive when you compare it to other tropical island chains- I managed a budget as low as $20 a day. If you travel at the right time of year, you will find that island hopping is a great way to take in this stunning part of the country.</p> 
                <a href="#">READ MORE </a>
            </div>
            <div class="guide_img">
                    <img src="{{ asset($locationURL . '/img/guide.jpg') }}" alt="" class="w-100">
            </div>
        </div>
        <!-- guide_gallery_area -->
        <div class="guide_gallery_area">
            <div class="container">
                <div class="owl-carousel  slider2">
                    <div class="gallery_card">
                        <img src="{{ asset($locationURL . '/img/img_1.jpg') }}" alt="" class="w-100">
                        <p>Curabitur lobortis id lorem id bibendum. lit id consectetur magna. Quisque volutpat augue enim, pulvinar lobortis nibh lacinia at. Vestibulum nec erat ut mi sollicitudin porttitor id sit amet risus. </p>
                    </div>
                    <div class="gallery_card">
                        <img src="{{ asset($locationURL . '/img/img_2.jpg') }}" alt="" class="w-100">
                        <p>Curabitur lobortis id lorem id bibendum. lit id consectetur magna. Quisque volutpat augue enim, pulvinar lobortis nibh lacinia at. Vestibulum nec erat ut mi sollicitudin porttitor id sit amet risus. </p>
                    </div>
                    <div class="gallery_card">
                        <img src="{{ asset($locationURL . '/img/img_3.jpg') }}" alt="" class="w-100">
                        <p>Curabitur lobortis id lorem id bibendum. lit id consectetur magna. Quisque volutpat augue enim, pulvinar lobortis nibh lacinia at. Vestibulum nec erat ut mi sollicitudin porttitor id sit amet risus. </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- collection_area -->
        <div class="collection_area">
           <a href="#"> <img src="{{ asset($locationURL . '/img/river_2.png') }}" alt="" class="collec_img"></a>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <ul>
                            <li><div class="colle_line"></div>Collection no. 01<i class="far fa-plus-square"></i></li>
                            <li><div class="colle_line"></div>Collection no. 01<i class="far fa-plus-square"></i></li>
                            <li><div class="colle_line"></div>Collection no. 01<i class="far fa-plus-square"></i></li>
                        </ul>
                    </div>
                    <div class="col-lg-6 mt_50">
                        <h2>Travel Stories Collection</h2>
                        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Vel corrupti fugiat iure qui veritatis mollitia ut molestiae, voluptate ab maiores et nostrum nisi delectus. Quis autem aliquam repudiandae quos, quisquam hic libero veniam veritatis rem quibusdam maxime vel exercitationem consectetur dolores</p>
                    </div>
                    <div class="col-lg-6 mt_50">
                        <img src="{{ asset($locationURL . '/img/cloud.jpg') }}" alt="" class="w-100">
                    </div>
                </div>
            </div>
        </div>
        <!-- Travelle_blog_area -->
        <div class="budget_tour_blog">
            <div class="container">
                <div class="travelle_blog_top mb_20">
                    <h2>Our Latest Blog</h2>
                </div>
                <div class="row">
                    @foreach($blogs as $blog)
                        <div class="col-lg-4 col-md-6 mt_50">
                            <div class="budget_card">
                                <h2>{{ $blog->title }}</h2>
                                <div class="cate_img">
                                    <div class="categorie">
                                    {{ $blog->category->name }}
                                    </div>
                                <img src="{{ asset($blog->image) }}" alt="" class="w-100">
                                </div>
                                <div class="corah_blog_top mt_30">
                                    <h3><i class="fas fa-user"></i>{{ $blog->created_by }}</h3>
                                    <a href="#"><i class="far fa-calendar-alt"></i>{{ $blog->created_at->format('l, F j, Y') }}</a>
                                </div> 
                                {!! \Illuminate\Support\Str::words($blog->description, 50, '...') !!}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- subscribe_area -->
        <div class="subscribe_area" style="background-image: url({{ asset($locationURL . '/img/river.jpg') }});">
            <div class="container">
                <div class="subscribe_wrapper">
                    <div class="title">
                        <h2>Where To Go Nest ?</h2>
                        <p>Subcribe to our newsletter and be the first to know the latest adventure stories every month</p>
                    </div>
                    <form action="#" class="input_form">
                        <input type="email" placeholder="Enter Your email address">
                        <button type="submit" class="hotel_btn">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <!-- footer -->
    <footer>
        <div class="container">
            <div class="foot_top">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-3 mt_50">
                        <a href="index.html" class="logo">
                           <h2>Travelle</h2>
                        </a>
                    </div>
                    <div class="col-lg-4 mt_50">
                        <ul>
                            <li><a href="#">About</a></li>
                            <li><a href="#">Advertise</a></li>
                            <li><a href="#">Privacy</a></li>
                            <li><a href="#">Events</a></li>
                            <li><a href="#">Contact</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 mt_50">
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
        </div>
        <div class="footer_bott">
            <div class="container">
                <p>All Rights Reserved Travelle</p>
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