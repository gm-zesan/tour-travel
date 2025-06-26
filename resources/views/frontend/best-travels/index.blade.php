<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="description" content="" />
        <meta
            name="keywords"
            content="app, landing, corporate, Creative, Html Template, Template"
        />
        <meta name="author" content="web-themes" />
        <meta http-equiv="x-ua-compatible" content="ie=edge" />
        <meta
            name="viewport"
            content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, initial-scale=1"
        />

        <!-- title -->
        <title>Best Travels</title>

        <!-- favicon -->
        <link
            href="{{ asset($locationURL . '/img/favicon.png') }}"
            type="image/png"
            rel="icon"
        />

        <!-- all css here -->
        <link
            href="{{ asset($locationURL . '/css/bootstrap.min.css') }}"
            rel="stylesheet"
            type="text/css"
        />
        <link
            href="{{ asset($locationURL . '/css/fontawesome.min.css') }}"
            rel="stylesheet"
            type="text/css"
        />
        <link
            href="{{ asset($locationURL . '/css/owl.carousel.min.css') }}"
            rel="stylesheet"
            type="text/css"
        />
        <link
            href="{{ asset($locationURL . '/css/nice-select.css') }}"
            rel="stylesheet"
            type="text/css"
        />
        <link
            href="{{ asset($locationURL . '/css/magnific-popup.css') }}"
            rel="stylesheet"
            type="text/css"
        />
        <link
            href="{{ asset($locationURL . '/css/helper.css') }}"
            rel="stylesheet"
            type="text/css"
        />
        <link
            href="{{ asset($locationURL . '/css/style.css') }}"
            rel="stylesheet"
            type="text/css"
        />
        <link
            href="{{ asset($locationURL . '/css/responsive.css') }}"
            rel="stylesheet"
            type="text/css"
        />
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
                <div
                    class="row d-flex align-items-center justify-content-between"
                >
                    <div class="col-md-2 col-8">
                        <!--logo start-->
                        <a href="index.html" class="logo">
                          <!-- <img src="img/logo.png" alt=""> -->
                          <h2>Logo</h2>
                        </a>
                    </div>
                    <div class="col-md-7 col-4">
                        <!--menu start-->
                        <div class="menu_wrapp">
                            <ul id="menu">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">Trip</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">About Us</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">Hotel</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">Blog</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">News</a>
                                </li>
                            </ul>
                            <div class="btn_wrap d-lg-none">
                                <a href="#" class="sigin">Sign In</a>
                                <a href="#" class="hotel_btn">Register</a>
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
                    <div
                        class="col-md-3 d-lg-flex align-items-center justify-content-end d-none"
                    >
                        <div class="btn_wrap">
                            <a href="#" class="sigin">Sign In</a>
                            <a href="#" class="hotel_btn">Register</a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <main class="overflow-hidden">
            <div class="home_area">
                <div class="owl-carousel slider3">
                    <div
                        class="item"
                        style="background-image: url({{ asset($locationURL . '/img/nice_1.jpg') }});"
                    ></div>
                    <div
                        class="item"
                        style="background-image: url({{ asset($locationURL . '/img/nice_2.jpg') }});"
                    ></div>
                </div>
                <div class="container">
                    <h1>
                        The Most Beautiful <br />
                        Places In The<br />
                        World
                    </h1>
                    <a
                        href="https://www.youtube.com/watch?v=9xwazD5SyVg"
                        id="play-video"
                        ><span><i class="fas fa-play"></i></span>Watch Video</a
                    >
                </div>
            </div>
            <!-- rembang_area -->
            <div class="rembang_area">
                <div class="container">
                    <form action="#" class="rambang_box">
                        <div class="loc_box">
                            <div class="loc_itrm">
                                <div class="loc_child">
                                    <select class="custom_select">
                                        <option>Where are you doing?</option>
                                        <option>Where are you doing?</option>
                                        <option>Where are you doing?</option>
                                    </select>
                                </div>
                            </div>
                            <div class="loc_itrm">
                                <div class="loc_child">
                                    <a href="#"
                                        ><i class="fas fa-user"></i>2 Adults 2
                                        Children 1 room</a
                                    >
                                </div>
                            </div>
                            <div class="loc_itrm">
                                <div class="loc_child">
                                    <!-- <a href="#" ><i class="far fa-calendar-alt"></i>Wed, 16 jan 2022</a> -->
                                    <input type="date" />
                                </div>
                            </div>
                            <a href="#" class="hotel_btn"
                                ><i class="fas fa-search"></i
                            ></a>
                        </div>
                    </form>
                </div>
            </div>
            <!-- best_time_area -->
            <div class="best_time_area">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <div class="row align-items-center">
                                <div class="col-lg-6">
                                    <img
                                        src="{{ asset($locationURL . '/img/river.jpg') }}"
                                        alt=""
                                        class="w-100 best_img"
                                    />
                                </div>
                                <div class="col-lg-6">
                                    <h3>EXCLUSIVE OFFER</h3>
                                    <h2>
                                        It is best time to take a <br />
                                        toure
                                    </h2>
                                    <p>
                                        lorom ipsum dolor sit omot. consoctotur
                                        odipiscing olit. sod do oiusmod tompor
                                        incididunt ut lobaro of doloro magna
                                        aliquo. Ut onim ad minim voniam. quis
                                        nostrud oxorcitation ullamco laboris
                                        nisi ut oliquip.
                                    </p>
                                    <h4>3 days / 4 Night</h4>
                                    <ul>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                    </ul>
                                    <div class="book_wrap">
                                        <a href="#" class="hotel_btn"
                                            >Book Now<i
                                                class="fas fa-arrow-right"
                                            ></i
                                        ></a>
                                        <a href="#" class="dolar">$2564</a>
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
                        <h3>OCR SERVICE</h3>
                        <h2>We provide world top destination for you.</h2>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 col-md-6 mt_40">
                            <div class="laats_card">
                                <a href="#" class="laats_img">
                                    <img
                                        src="{{ asset($locationURL . '/img/home_bg_1.jpg') }}"
                                        alt=""
                                        class="w-100"
                                    />
                                </a>
                                <div class="laats_cont">
                                    <h3>
                                        Enjoy the beauty of sea beach in vietnam
                                    </h3>
                                    <h4>Viotnam son boach</h4>
                                    <div class="laats_bottom">
                                        <ul>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                        </ul>
                                        <h4>$250</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mt_40">
                            <div class="laats_card">
                                <a href="#" class="laats_img">
                                    <img
                                        src="{{ asset($locationURL . '/img/images_5.jpeg') }}"
                                        alt=""
                                        class="w-100"
                                    />
                                </a>
                                <div class="laats_cont">
                                    <h3>
                                        Enjoy the beauty of sea beach in vietnam
                                    </h3>
                                    <h4>Viotnam son boach</h4>
                                    <div class="laats_bottom">
                                        <ul>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                        </ul>
                                        <h4>$250</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mt_40">
                            <div class="laats_card">
                                <a href="#" class="laats_img">
                                    <img
                                        src="{{ asset($locationURL . '/img/images_6.jpeg') }}"
                                        alt=""
                                        class="w-100"
                                    />
                                </a>
                                <div class="laats_cont">
                                    <h3>
                                        Enjoy the beauty of sea beach in vietnam
                                    </h3>
                                    <h4>Viotnam son boach</h4>
                                    <div class="laats_bottom">
                                        <ul>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                        </ul>
                                        <h4>$250</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- testmonial_area -->
            <div class="owl-carousel stylis_caro">
                <div class="best_time_area testmonial_area">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-10">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                        <h3>TESTIMONIAL</h3>
                                        <h2>What our clinet says</h2>
                                        <p>
                                            lorom ipsum dolor sit omot.
                                            consoctotur odipiscing olit. sod do
                                            oiusmod tompor incididunt ut lobaro
                                            of doloro magna aliquo. Ut onim ad
                                            minim voniam. quis nostrud
                                            oxorcitation ullamco laboris nisi ut
                                            oliquip.
                                        </p>
                                        <div class="profile_wrap">
                                            <img
                                                src="{{ asset($locationURL . '/img/profile.jpg') }}"
                                                alt=""
                                            />
                                            <div class="profile_cont">
                                                <h5>David Nlarlin</h5>
                                                <h6>Ui/Ux designer</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <img
                                            src="{{ asset($locationURL . '/img/images_3.jpeg') }}"
                                            alt=""
                                            class="w-100 best_img"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="best_time_area testmonial_area">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-10">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                        <h3>TESTIMONIAL</h3>
                                        <h2>What our clinet says</h2>
                                        <p>
                                            lorom ipsum dolor sit omot.
                                            consoctotur odipiscing olit. sod do
                                            oiusmod tompor incididunt ut lobaro
                                            of doloro magna aliquo. Ut onim ad
                                            minim voniam. quis nostrud
                                            oxorcitation ullamco laboris nisi ut
                                            oliquip.
                                        </p>
                                        <div class="profile_wrap">
                                            <img
                                                src="{{ asset($locationURL . '/img/profile.jpg') }}"
                                                alt=""
                                            />
                                            <div class="profile_cont">
                                                <h5>David Nlarlin</h5>
                                                <h6>Ui/Ux designer</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <img
                                            src="{{ asset($locationURL . '/img/images_3.jpeg') }}"
                                            alt=""
                                            class="w-100 best_img"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- gallery_img_area -->
            <div class="popular_area pt_50">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mt_50">
                            <a href="#" class="explore_img">
                                <img
                                    src="{{ asset($locationURL . '/img/himg5.jpg') }}"
                                    alt=""
                                    class="w-100"
                                />
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mt_50">
                            <a href="#" class="explore_img">
                                <img
                                    src="{{ asset($locationURL . '/img/himg6.jpg') }}"
                                    alt=""
                                    class="w-100"
                                />
                                <div class="explore_poss">
                                    <h3>Providencia</h3>
                                    <h4>Columbia</h4>
                                    <ul>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                    </ul>
                                    <p>
                                        The Best Way To Get Here? Arrive At
                                        Machu Picchu In Style On The 360° Train
                                        That Will Bring You Tarou h The Peruvian
                                        CountrysicLe The Lost City.
                                    </p>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mt_50">
                            <a href="#" class="explore_img">
                                <img
                                    src="{{ asset($locationURL . '/img/himg7.jpg') }}"
                                    alt=""
                                    class="w-100"
                                />
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mt_50">
                            <a href="#" class="explore_img">
                                <img
                                    src="{{ asset($locationURL . '/img/himg9.jpg') }}"
                                    alt=""
                                    class="w-100"
                                />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Blog_area -->
            <div class="travel_blog_area pt_50">
                <div class="container">
                    <div class="services_top">
                        <h2>Our Latest Blog</h2>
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
            <div class="subscribe_area">
                <div class="container">
                    <div class="subscribe_wrapper">
                        <div class="title">
                            <h2>Sign Up Our Newsletter</h2>
                            <p>
                                We recomended you to subscribe. drop your email
                                below to get daily update about us
                            </p>
                        </div>
                        <form action="#" class="input_form">
                            <input
                                type="email"
                                placeholder="Enter Your email address"
                            />
                            <button type="submit" class="hotel_btn">
                                SUBMIT
                            </button>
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
                            <p>
                                Lorem ipsum dolor sit amet, consectetur,
                                adipisicing elit. Deleniti, porro!
                            </p>
                            <div class="social_icon mt_20">
                                <a href="#"
                                    ><i class="fab fa-facebook-f"></i
                                ></a>
                                <a href="#"><i class="fab fa-whatsapp"></i></a>
                                <a href="#"
                                    ><i class="fab fa-linkedin-in"></i
                                ></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"
                                    ><i class="fab fa-pinterest-p"></i
                                ></a>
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
                                <li>
                                    <a href="mailto:tariqul2354@gmail.com"
                                        >tariqul2354@gmail.com</a
                                    >
                                </li>
                                <li>
                                    <a href="tel:022-5645654554"
                                        >022-5645654554</a
                                    >
                                </li>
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
