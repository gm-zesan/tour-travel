<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="description" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="keywords" content="app, landing, corporate, Creative, Html Template, Template">
    <meta name="author" content="web-themes">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, initial-scale=1">

    <!-- title -->
    <title>Tour & Travel || @yield('title')</title>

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
    
    @if($themeColorSet)
        <style>
            :root {
                --theme-primary-color: {{ $themeColorSet->primary_color }};
                --theme-secondary-color: {{ $themeColorSet->secondary_color }};
                --theme-border-color: {{ $themeColorSet->border_color }};
                --theme-dark-color: {{ $themeColorSet->dark_color }};
                --theme-light-color: {{ $themeColorSet->light_color }};
            }
        </style>
    @else
        <style>
            :root {
                --theme-primary-color: #0092d7;
                --theme-secondary-color: #b5d9e7;
                --theme-border-color: #d3d3d3;
                --theme-dark-color: #000000;
                --theme-light-color: #ffffff;
            }
        </style>
    @endif
        
</head>

<body>
    <!-- start header -->
    <header>
        <div class="container">
            <div class="row d-flex align-items-center justify-content-between">
                <div class="col-md-2 col-8">
                    <!--logo start-->
                    <a href="{{ route('home') }}" class="logo">
                        <img src="{{ asset($locationURL . '/img/logo.png') }}" alt="">
                    </a>
                </div>
                <div class="col-md-8 col-4">
                    <!--menu start-->
                    <div class="menu_wrapp">
                        <ul id="menu">
                            <li class="nav-item">
                                <a href="{{ route('home') }}" class="nav-link">Home</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('about') }}" class="nav-link">About</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('package.filtering') }}" class="nav-link">Packages</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('blog.list') }}" class="nav-link">Blog</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('contact') }}" class="nav-link">Contact Us</a>
                            </li>
                        </ul>
                    </div>
                    <!--menu end-->
                    <!-- menu toggler -->
                    <div class="hamburger-menu">
                        <span class="line-top"></span>
                        <span class="line-center"></span>
                        <span class="line-bottom"></span>
                    </div>
                </div>
                <div class="col-md-2 d-lg-flex align-items-center justify-content-end d-none ">
                    <div class="btn_wrap">
                        <a href="{{ route('package.filtering') }}" class="hotel_btn">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    @yield('content')

    <!-- footer -->
    <footer>
        <div class="container">
            <div class="footer_top">
                <a href="{{ route('home') }}" class="f_logo"><img src="{{ asset($locationURL . '/img/logo.png') }}" alt=""></a>
                <div class="foo_border">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 mt_50">
                            <h2>Join us</h2>
                            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Temporibus soluta
                                asperiores blanditiis aliquid</p>
                            <div class="social_icon mt_20">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-whatsapp"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mt_50">
                            <h2>Resources</h2>
                            <ul>
                                <li><a href="#">About Us</a></li>
                                <li><a href="#">Contact Us</a></li>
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
                                <li><a href="#">Our Covid-19 Respoonse</a></li>
                                <li><a href="#">FAQs</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-6 mt_50">
                            <h2>Subscribe </h2>
                            <p>Subscribe to stay Tuned for new web design and latast updates Lets do it!</p>
                            <form action="#" class="footer_input">
                                <input type="email" placeholder="Enter your email">
                                <button type="submit" class="hotel_btn">Subscribe</button>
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
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

    @stack('scripts')
</body>

</html>