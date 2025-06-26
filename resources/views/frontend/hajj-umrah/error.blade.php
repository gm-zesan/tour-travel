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
    <title>Hajj</title>

    <!-- favicon -->
    <link href="img/favicon.png" type="image/png" rel="icon">

    <!-- all css here -->
    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="css/fontawesome.min.css" rel="stylesheet" type="text/css" />
    <link href="css/nice-select.css" rel="stylesheet" type="text/css" />  
    <link href="css/nice-number.css" rel="stylesheet" type="text/css" /> 
    <link href="css/owl.carousel.min.css" rel="stylesheet" type="text/css" /> 
    <link href="css/daterangepicker.css" rel="stylesheet" type="text/css" />
    <link href="css/helper.css" rel="stylesheet" type="text/css" />
    <link href="css/style.css" rel="stylesheet" type="text/css" />
    <link href="css/responsive.css" rel="stylesheet" type="text/css" />
</head>
<body>
    <!-- start header -->
    <header>
        <div class="container">
            <div class="row d-flex align-items-center justify-content-between">
                <div class="col-md-2 col-8">
                    <!--logo start-->
                    <a href="index.html" class="logo">
                      <img src="img/logo.png" alt="">
                    </a>
                </div>
                <div class="col-md-8 col-4">
                    <!--menu start-->
                    <div class="menu_wrapp">
                        <ul id="menu">
                            <li class="nav-item">
                                <a href="index.html" class="nav-link">Home</a>
                            </li>
                            <li class="nav-item">
                                <a href="about.html" class="nav-link">About</a>
                            </li> 
                            <li class="nav-item">
                                <a href="search.html" class="nav-link">Umrah Packages</a>
                            </li>
                            <li class="nav-item">
                                <a href="search.html" class="nav-link">Hajj Package</a>
                            </li>
                            <li class="nav-item">
                                <a href="search.html" class="nav-link">Tour Package</a>
                            </li>
                            <li class="nav-item">
                                <a href="search.html" class="nav-link">Visa Package</a>
                            </li> 
                            <li class="nav-item">
                                <a href="blog.html" class="nav-link">Blog</a>
                            </li>
                            <li class="nav-item">
                                <a href="contact.html" class="nav-link">Contact Us</a>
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
                         <a href="#" class="hotel_btn">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="overflow-hidden">
        <!-- home area -->
        <div class="inner_home" style="background-image: url('img/search.jpg');">
            <div class="container">
                <h1>Search</h1>
            </div>
        </div>
        <!-- details_cover_form -->
        <div class="details_cover_form">
            <div class="container">
                <div class="home_content v2 mx-auto text-center">
                    <form action="#" class="select_form">
                        <div class="d-flex align-items-center w-100">
                            <div class="location_icon">
                                <img src="img/pin.svg" alt="">
                            </div>
                            <div class="input_group w-100">
                                <label for="select">Location</label>
                                <select id="select" class="select2">
                                    <option>Select Location</option>
                                    <option>Netherlands</option>
                                    <option>Switzerland</option>
                                    <option>Germany</option>
                                    <option>United States</option>
                                    <option>Italy</option>
                                </select>
                            </div>
                        </div>                        
                        <div class="d-flex align-items-center w-100">
                            <div class="location_icon">
                                <img src="img/calendar-days.svg" alt="">
                            </div>
                            <div class="input_group w-100">
                                <label for="select2">Check-in/out dates</label>
                                <input name='range' id='cal' placeholder="Select your dates" />
                            </div>
                        </div>                        
                        <div class="d-flex align-items-center w-100">
                            <div class="location_icon">
                                <img src="img/girl.svg" alt="">
                            </div>
                            <div class="input_group w-100">
                                <label for="select3">Person and Guests</label>
                                <div class="booking-form_input guests-input">
                                    <button name="guests-btn" id="guests-input-btn">3 child, 1 Adult</button>
                                    <div class="guests-input_options" id="guests-input-options">
                                        <div>
                                            <span class="guests-input_ctrl minus" id="room-subs-btn">-</span>
                                            <span class="guests-input_value"><span id="guests-count-room">1</span>adults</span>
                                            <span class="guests-input_ctrl plus" id="room-add-btn">+</span>
                                        </div>
                                        <div>
                                            <span class="guests-input_ctrl minus" id="adults-subs-btn">-</span>
                                            <span class="guests-input_value"><span id="guests-count-adults">3</span>child</span>
                                            <span class="guests-input_ctrl plus" id="adults-add-btn">+</span>
                                        </div>                                        
                                        <div>
                                            <span class="guests-input_ctrl minus" id="child-subs-btn">-</span>
                                            <span class="guests-input_value"><span id="guests-count-child">1</span>infants</span>
                                            <span class="guests-input_ctrl plus" id="child-add-btn">+</span>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button class="hotel_btn" type="submit">Search</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- room_searchs_area -->
        <div class="room_searchs_area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 mt_50 d-none d-lg-block">
                        <form action="#" class="search_filter">
                            <div class="filter_box">
                                <h3>Category Types</h3>
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="chkk1">
                                        <label for="chkk1"><span class="rectangle"></span> Tours</label>
                                    </div>
                                    <div class="filter_num">25</div>
                                </div> 
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="chkk2">
                                        <label for="chkk2"><span class="rectangle"></span>
                                            Attractions</label>
                                    </div>
                                    <div class="filter_num">09</div>
                                </div>                                
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="chkk3">
                                        <label for="chkk3"><span class="rectangle"></span> 
                                            Day Trips</label>
                                    </div>
                                    <div class="filter_num">12</div>
                                </div> 
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="chkk4">
                                        <label for="chkk4"><span class="rectangle"></span> 
                                            Outdoor Activities</label>
                                    </div>
                                    <div class="filter_num">41</div>
                                </div>                                
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="chkk5">
                                        <label for="chkk5"><span class="rectangle"></span> Free Cancellation</label>
                                    </div>
                                    <div class="filter_num">16</div>
                                </div> 
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="chkk6">
                                        <label for="chkk6"><span class="rectangle"></span> Sea view</label>
                                    </div>
                                    <div class="filter_num">24</div>
                                </div>
                            </div>
                            <div class="filter_box mt_20">
                                <h3>Duration</h3>
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="check1">
                                        <label for="check1"><span class="rectangle"></span>
                                            Up to 1 hour</label>
                                    </div>
                                    <div class="filter_num">25</div>
                                </div> 
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="check2">
                                        <label for="check2"><span class="rectangle"></span> 
                                            1 to 4 hours</label>
                                    </div>
                                    <div class="filter_num">09</div>
                                </div>                                
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="check3">
                                        <label for="check3"><span class="rectangle"></span> 
                                            4 hours to 1 day</label>
                                    </div>
                                    <div class="filter_num">12</div>
                                </div> 
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="check4">
                                        <label for="check4"><span class="rectangle"></span>  Up to 2 hour</label>
                                    </div>
                                    <div class="filter_num">41</div>
                                </div>                                
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="check5">
                                        <label for="check5"><span class="rectangle"></span> Up to 3 hour</label>
                                    </div>
                                    <div class="filter_num">16</div>
                                </div> 
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="check6">
                                        <label for="check6"><span class="rectangle"></span>  Up to 5 hour</label>
                                    </div>
                                    <div class="filter_num">24</div>
                                </div>
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="check7">
                                        <label for="check7"><span class="rectangle"></span>  Up to 6 hour</label>
                                    </div>
                                    <div class="filter_num">24</div>
                                </div>
                            </div>
                            <div class="filter_box mt_20">
                                <h3>Languages</h3>
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="pr1">
                                        <label for="pr1"><span class="rectangle"></span>
                                            English</label>
                                    </div>
                                    <div class="filter_num">25</div>
                                </div> 
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="pr2">
                                        <label for="pr2"><span class="rectangle"></span> 
                                            Spanish</label>
                                    </div>
                                    <div class="filter_num">09</div>
                                </div>                                
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="pr3">
                                        <label for="pr3"><span class="rectangle"></span>
                                            French</label>
                                    </div>
                                    <div class="filter_num">12</div>
                                </div> 
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="pr4">
                                        <label for="pr4"><span class="rectangle"></span> 
                                            Turkish</label>
                                    </div>
                                    <div class="filter_num">41</div>
                                </div>                                
                            </div>
                            <div class="filter_box mt_20">
                                <h3>Room facilities</h3>
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="facilities1">
                                        <label for="facilities1"><span class="rectangle"></span> Kitchen/Kitchenette</label>
                                    </div>
                                    <div class="filter_num">25</div>
                                </div> 
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="facilities2">
                                        <label for="facilities2"><span class="rectangle"></span>Garden view</label>
                                    </div>
                                    <div class="filter_num">09</div>
                                </div>                                
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="facilities3">
                                        <label for="facilities3"><span class="rectangle"></span>Air conditioning</label>
                                    </div>
                                    <div class="filter_num">12</div>
                                </div> 
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="facilities4">
                                        <label for="facilities4"><span class="rectangle"></span>Sea view</label>
                                    </div>
                                    <div class="filter_num">41</div>
                                </div>                                
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="facilities5">
                                        <label for="facilities5"><span class="rectangle"></span> Refrigerator</label>
                                    </div>
                                    <div class="filter_num">16</div>
                                </div> 
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="facilities6">
                                        <label for="facilities6"><span class="rectangle"></span>Hot tub</label>
                                    </div>
                                    <div class="filter_num">24</div>
                                </div>
                            </div>
                             <div class="filter_box strar_rat mt_20">
                                <h3>Star Rating</h3>
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="rateing1">
                                        <label for="rateing1"><span class="rectangle"></span>
                                        <ul>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                        </ul>
                                        <h4>5 Only</h4> 
                                        </label>
                                    </div>
                                </div> 
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="rateing2">
                                        <label for="rateing2"><span class="rectangle"></span>
                                        <ul>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="far fa-star"></i></li>
                                        </ul>
                                        <h4>4 & Up</h4> 
                                        </label>
                                    </div>
                                </div>
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="rateing3">
                                        <label for="rateing3"><span class="rectangle"></span>
                                        <ul>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="far fa-star"></i></li>
                                            <li><i class="far fa-star"></i></li>
                                        </ul>
                                        <h4>3 & Up</h4> 
                                        </label>
                                    </div>
                                </div>
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="rateing4">
                                        <label for="rateing4"><span class="rectangle"></span>
                                        <ul>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="far fa-star"></i></li>
                                            <li><i class="far fa-star"></i></li>
                                            <li><i class="far fa-star"></i></li>
                                        </ul>
                                        <h4>2 & Up</h4> 
                                        </label>
                                    </div>
                                </div>
                                <div class="check_box">
                                    <div class="chk_item">
                                        <input type="checkbox" id="rateing5">
                                        <label for="rateing5"><span class="rectangle"></span>
                                        <ul>
                                            <li><i class="fas fa-star"></i></li>
                                            <li><i class="far fa-star"></i></li>
                                            <li><i class="far fa-star"></i></li>
                                            <li><i class="far fa-star"></i></li>
                                            <li><i class="far fa-star"></i></li>
                                        </ul>
                                        <h4>1 & Up</h4> 
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-9 mt_50">
                        <div class="internet_area">
                           <img src="img/404 Error-cuate.svg" alt="" class="w-100">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- footer -->
    <footer>
        <div class="container">
            <div class="footer_top">
                <a href="#" class="f_logo"><img src="img/logo.png" alt=""></a>
                <div class="foo_border">
                <div class="row">
                    <div class="col-lg-4 col-md-6 mt_50">
                        <h2>Get the App</h2>
                        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Temporibus soluta asperiores blanditiis aliquid</p>
                        <div class="play_wrap">
                            <a href="#"><img src="img/play_1.jpg" alt="" class="w-100"></a>
                            <a href="#"><img src="img/play_2.jpg" alt="" class="w-100"></a>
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

    <!--====== BACK TO TOP START ======-->
    <a href="#" class="back-to-top"><i class="fal fa-angle-up"></i></a>
    <!--====== BACK TO TOP ENDS ======-->
    
    <!-- all js here -->
    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/plugins.js"></script>
    <script src="js/main.js"></script>
    <script src="js/guest.js"></script>
    <script src="js/date-picker.js"></script>
</body>
</html>