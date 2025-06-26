<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="description" content="">
        <meta name="keywords" content="app, landing, corporate, Creative, Html Template, Template">
        <meta name="author" content="web-themes">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, initial-scale=1">

        <!-- title -->
        <title>Wp tours and travel</title>

        <!-- favicon -->
        <link href="{{ asset($locationURL . '/img/favicon.png') }}" type="image/png" rel="icon">
        <link href="{{ asset($locationURL . '/owl.carousel.min.css') }}" rel="stylesheet" type="text/css" />
        



        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Kalam:wght@400;700&family=Noto+Sans:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

        <style>
            .select2-selection{
                height: 32px !important;
                border-radius: 4px !important;
                border: 1px solid #ced4da !important;
                margin-bottom: 10px;
            }
            .select2-container--default .select2-selection--multiple .select2-selection__choice{
                margin-top: 2px;
            }
            .select2-container--default .select2-selection--multiple .select2-selection__choice__display{
                font-size: 12px;
                color: #1d1b31;
                font-weight: 500;
            }
            .select2-search--dropdown{
                padding: 0;
            }
            .select2-container--open .select2-dropdown--below{
                border: 1px solid #ced4da !important;
                border-top: none !important;
                border-radius: 4px !important;
                margin-top: -10px;
            }
            .select2-container--default .select2-selection--single .select2-selection__rendered{
                font-size: 13px;
            }
            .select2-container--default .select2-search--dropdown .select2-search__field{
                display: none;
            }
            .select2-results__options .select2-results__option.select2-results__option--disabled{
                font-size: 13px;
            }
            .select2-results__options::-webkit-scrollbar {
                width: 3px;
                background-color: #F5F5F5!important;
                background-clip: padding-box;
            }
            .select2-results__options::-webkit-scrollbar-track {
                background-color: #F5F5F5!important;
                background-clip: padding-box;
            }
            .select2-results__options::-webkit-scrollbar-thumb {
                background-clip: padding-box;
                background-color: rgb(216 220 241);
            }
            .select2-results__option--selectable{
                font-size: 12px;
                color: #1d1b31;
                font-weight: 500;
            }

            .select2-container {
                width: 100%!important;
            }
            .select2-results__option--selectable {
                font-size: 12px;
                color: #1d1b31;
                font-weight: 500;
                text-align: left;
            }
            .select2-results__options .select2-results__option.select2-results__option--disabled {
                text-align: left;
            }
            .select2-selection {
                height: 28px !important;
                margin-top: 0;
                margin-bottom: 0;
            }
            .select2-container--default .select2-search--dropdown .select2-search__field {
                display: block;
                height: 28px;
                border: none;
                border-bottom: 1px solid #ddd;
                border-radius: 4px;
            }
            .select2-container--default .select2-search--dropdown .select2-search__field:focus {
                border: none;
                border-bottom: 1px solid #ddd;
                border-radius: 4px;
                outline: none;
                box-shadow: none;
            }
            
            .select2-container--default .select2-selection--single .select2-selection__rendered {
                line-height: 2;
            }
            .select2-container--open .select2-dropdown--below {
                margin-top: 0;
            }
            .select2-container--default .select2-selection--single .select2-selection__arrow {
                top: 50%;
                right: 1px;
                width: 20px;
                transform: translate(-50%, -50%);
            }
        </style>

        <link rel="stylesheet" href="{{ asset($locationURL . '/style.css') }}">
  </head>
  <body>
    <div class="main">

        <div class="top-nav-wrapper">
            <div class="container">
                <div class="top-nav">
                    <div class="contact-info">
                        <p href="#"><i class="fa-regular fa-envelope"></i><a href="#">contact@wptours&travel.com</a></p>
                        <p><i class="fa-solid fa-phone"></i>Any Questions? Call Us: <a href="tel:01725148203">01725148203</a></p>
                    </div>
                    <div class="lan-btn">
                       <div class="dropdown">
                            <a class="btn btn-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                English
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Bangla</a></li>
                                <li><a class="dropdown-item" href="#">Hindi</a></li>
                            </ul>
                        </div>
                        <a href="#" class="top-nav-button">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="main-nav-wrapper">
            <div class="container">
                <div class="main-nav">
                    <div class="logo">
                        <a href="#">
                            <img src="{{ asset($locationURL . '/image/logo.png') }}" alt="">
                        </a>
                    </div>
                    <div class="menu">
                        <ul>
                            <li><a href="#">Home</a></li>
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Packages</a></li>
                            <li><a href="#">Blog</a></li>
                            <li><a href="#">Contact</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        
            <div class="mobile-navbar">
                <nav>
                    <a href="#" class="logo">
                        <img src="{{ asset($locationURL . '/image/logo.png') }}" alt="">
                    </a>
                    <div class="hamburger">
                        <div class="line1"></div>
                        <div class="line2"></div>
                        <div class="line3"></div>
                    </div>
                    <ul class="nav-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Packages</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </nav>
            </div>
        </div>
        

        

        <div class="banner-wrapper" style="background-image: url('{{ asset($locationURL . '/image/common-settings/42672320240118121937.jpg') }}')">
            <div class="banner-content">
                <h1>A COMPLETE TRAVEL THEME</h1>
                <h4>An epitome of a travel website</h4>
                <button class="button details-button">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#ee641b" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
                    </div>
                    <div class="button-text">
                        <a href="#" style="text-decoration: none;">
                        <h5>View Package</h5>
                        </a>
                    </div>
                </button>
            </div>

            <div class="about-your-tour-wrapper">
                <div class="container">
                    <div class="about-your-tour">
                        <div class="holiday-text">
                            <p class="find">Find Your</p>
                            <h3>Holiday</h3>
                            <p class="destination">Destination</p>
                        </div>
                        <div class="nav-tab-hotel-tour">
                            <div class="hotel-tour-link nav nav-tabs" id="nav-tab" role="tablist">
                                <button class="tours nav-link active" id="nav-tour-tab"  data-bs-toggle="tab" data-bs-target="#nav-tour" type="button" role="tab" aria-controls="nav-tour" aria-selected="true">
                                    <i class="fa-solid fa-plane-departure"></i>
                                    <span>Tours</span>
                                </button>
                                <button class="hotels nav-link" id="nav-hotel-tab"  data-bs-toggle="tab" data-bs-target="#nav-hotel" type="button" role="tab" aria-controls="nav-hotel" aria-selected="true">
                                    <i class="fa-solid fa-hotel"></i>
                                <span>Hotels</span> 
                                </button>
                                <button class="flights nav-link" id="nav-flight-tab"  data-bs-toggle="tab" data-bs-target="#nav-flight" type="button" role="tab" aria-controls="nav-flight" aria-selected="true">
                                    <i class="fa-solid fa-plane-departure"></i>s
                                <span>Flight</span> 
                                </button>
                                
                            </div>

                            <div class="search-your-tours tab-content" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="nav-tour" role="tabpanel" aria-labelledby="nav-tour-tab" tabindex="0">
                                    <div class="row gy-3 position-relative">
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <h4>Location</h4>
                                            <p>Package</p>
                                            <select name="package" id="locationSelect" class="tour-search-input location-search destination-input single-select2">
                                                <option value="" selected disabled> Select Your Tour </option>
                                               
                                                    <option>Select Your Tour</option>
                                                    <option>Select Your Tour</option>
                                                    <option>Select Your Tour</option>
                                                    <option>Select Your Tour</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 col-12 position-static">
                                            <h4>Who</h4>
                                            <div class="row">
                                                <div class="col-6">
                                                    <p>Adults</p>
                                                    <select name="" id="adult-person" class="tour-search-input select" style="width: 90%">
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <p>Kids</p>
                                                    <select name="" id="kids-person" class="tour-search-input select" style="width: 90%">
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="search-icon">
                                                <button onclick="searchClicked('tour')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><path fill="#ffffff" d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="tab-pane fade" id="nav-hotel" role="tabpanel" aria-labelledby="nav-hotel-tab" tabindex="0">
                                    <div class="row gy-3 position-relative">
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <h4>Hotel</h4>
                                            <p>Location</p>
                                            <select name="hotel" id="hotelSelect" class="tour-search-input location-search destination-input single-select2">
                                                <option> Select Your Hotel </option>
                                                    <option><option>Select Your Tour</option>
                                                    <option>Select Your Tour</option>
                                                    <option>Select Your Tour</option>
                                                    <option>Select Your Tour</option></option>
                                            
                                            </select>
                                        </div>
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <h4>When</h4>
                                            <div class="row">
                                                <div class="col-12">
                                                    <p>Check In</p>
                                                    <input type="date" id="journey-date" class="tour-search-input">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-12 position-static">
                                            <h4>Who</h4>
                                            <div class="row">
                                                <div class="col-6">
                                                    <p>Adults</p>
                                                    <select name="" id="adult-person" class="tour-search-input select">
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <p>Kids</p>
                                                    <select name="" id="kids-person" class="tour-search-input select">
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="search-icon">
                                                <button onclick="searchClicked('hotel')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><path fill="#ffffff" d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="nav-flight" role="tabpanel" aria-labelledby="nav-flight-tab" tabindex="0">
                                    <div class="row gy-3 position-relative">
                                        <div class="col-md-6 col-sm-6 col-12">
                                            <h4>Where Flight</h4>
                                            <div class="row">
                                                <div class="col-6">
                                                    <p>From</p>
                                                    <input type="text" id="from-location" class="tour-search-input destination-input" placeholder="Enter destination">
                                                </div>
                                                <div class="col-6">
                                                    <p>To</p>
                                                    <input type="text" id="to-location" class="tour-search-input destination-input" placeholder="Enter destination">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-6 col-12">
                                            <h4>When</h4>
                                            <div class="row">
                                                <div class="col-12">
                                                    <p>Journey Date</p>
                                                    <input type="date" id="journey-date" class="tour-search-input">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-12 position-static">
                                            <h4>Who</h4>
                                            <div class="row">
                                                <div class="col-6">
                                                    <p>Adults</p>
                                                    <select name="" id="adult-person" class="tour-search-input select">
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <p>Kids</p>
                                                    <select name="" id="kids-person" class="tour-search-input select">
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="search-icon">
                                                <button onclick="searchClicked('flight')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><path fill="#ffffff" d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/></svg>
                                                </button>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>

        <!-- air_card -->
        <div class="air_card">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="air_item">
                            <i class="fa-solid fa-plane-departure"></i>
                            <h3>500+ Destinations</h3>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Modi, iusto.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="air_item">
                            <i class="fa-solid fa-hand-holding-heart"></i>
                            <h3>500+ Destinations</h3>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Modi, iusto.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="air_item">
                            <i class="fa-solid fa-plane-departure"></i>
                            <h3>500+ Destinations</h3>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Modi, iusto.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="air_item">
                            <i class="fa-solid fa-calendar-days"></i>
                            <h3>500+ Destinations</h3>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Modi, iusto.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="gift-package-section-wrapper">
            <div class="container">
                <div class="row">
                    <div class="gift-package-section">
                        <div class="content-heading">
                            <h1>Best Gift Packages</h1>
                            <div class="subtitel">
                                <div class="subtitel-left-right"></div>
                                <h3 class="subtitel-text">Best Travel Packages</h3>
                                <div class="subtitel-left-right"></div>
                            </div>    
                        </div>       
                        <div class="gift-package">
                            <div class="single-gift-package">
                                <h3>SUMMER - SINGLE COUPLE @ $250.00 FOR 2 NIGHTS</h3>
                                <img src="{{ asset($locationURL . '/image/card_1.jpg') }}" alt="" class="card_img">
                                <div class="single-gift-package-content">
                                    <div class="gift-package-content">
                                        <h4>Lorem ipsum dolor, sit amet consectetur adipisicing elit</h4>
                                        <p>Donec sodales sagittis magna. Sed conse- quat, leo eget bibendum sodales, augue velit and seltd tasm cursus nunc.</p>
                                    </div>
                                    <img src="{{ asset($locationURL . '/image/best-package-logo.png') }}" alt="" class="best-package-logo">
                                    <div class="button">
                                        <div class="icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#ee641b" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
                                        </div>
                                        <div class="button-text">
                                            <a href="#" style="text-decoration: none;">
                                                <h5>View Details</h5>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="single-gift-package single-gift-package_2 ">
                                <h3>SUMMER - SINGLE COUPLE @ $250.00 FOR 2 NIGHTS</h3>
                                <img src="{{ asset($locationURL . '/image/card_2.jpg') }}" alt=""  class="card_img">
                                <div class="single-gift-package-content">
                                    <div class="gift-package-content">
                                        <h4>Lorem ipsum dolor, sit amet consectetur adipisicing elit</h4>
                                        <p>Donec sodales sagittis magna. Sed conse- quat, leo eget bibendum sodales, augue velit and seltd tasm cursus nunc.</p>
                                    </div>
                                    <img src="{{ asset($locationURL . '/image/best-package-logo.png') }}" alt="" class="best-package-logo">
                                    <div class="button">
                                        <div class="icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#ee641b" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
                                        </div>
                                        <div class="button-text">
                                            <a href="#" style="text-decoration: none;">
                                                <h5>View Details</h5>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="single-gift-package single-gift-package_3">
                                <h3>SUMMER - SINGLE COUPLE @ $250.00 FOR 2 NIGHTS</h3>
                                <img src="{{ asset($locationURL . '/image/card_3.jpg') }}" alt=""  class="card_img">
                                <div class="single-gift-package-content">
                                    <div class="gift-package-content">
                                        <h4>Lorem ipsum dolor, sit amet consectetur adipisicing elit</h4>
                                        <p>Donec sodales sagittis magna. Sed conse- quat, leo eget bibendum sodales, augue velit and seltd tasm cursus nunc.</p>
                                    </div>
                                        <img src="{{ asset($locationURL . '/image/best-package-logo.png') }}" alt="" class="best-package-logo">
                                    <div class="button">
                                        <div class="icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#ee641b" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
                                        </div>
                                        <div class="button-text">
                                            <a href="#" style="text-decoration: none;">
                                                <h5>View Details</h5>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="button" style="margin-top: 10px; display: inline-flex">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#ee641b" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
                    </div>
                    <div class="button-text">
                        <a href="#" style="text-decoration: none;"><h5 style="color: #fff">View All Packages </h5>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="package-section-wrapper" id="packages">
            <img src="{{ asset($locationURL . '/image/sea.jpg') }}" alt="">
            <div class="container">
                <div class="row">
                    <div class="package-content">
                        <div class="package-heading">
                            <h4>Summer Promotion</h4>
                            <div class="underline"></div>
                        </div>
                        <div class="titel">
                            <h1>SANTORINI - GREEK ISLAND TOUR</h1>
                            <h4>1500 $ for person - 7 nights</h4>
                        </div>
                        <div class="button">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#ee641b" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
                            </div>
                            <div class="button-text">
                                <a href="#" style="text-decoration: none;">
                                    <h5>View Package</h5>
                                </a>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </div>


        <div class="destination-section-wrapper">
            <div class="container">
                <div class="row">
                    <div class="destination-section">
                        <div class="content-heading">
                            <h1>Our Destination</h1>
                            <div class="subtitel">
                                <div class="subtitel-left-right"></div>
                                <h3 class="subtitel-text">Choose Your Next Destination</h3>
                                <div class="subtitel-left-right"></div>
                            </div>                  
                        </div>
                        <div class="destination-content owl-carousel slider2">
                                <div class="single-destination">
                                    <div class="single-destination-image">
                                        <img src="{{ asset($locationURL . '/image/img_1.jpg') }}" alt="">
                                    </div>
                                    <div class="single-destination-content">
                                        <div class="rating">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                      
                                        </div>
                                        <div class="country-name">
                                           Greece
                                        </div>
                                        <div class="country-contents">
                                                <ul>
                                                    <li>6 Tours</li>
                                                    <li>14 Cities</li>
                                                    <li>5 Hotels</li>
                                                </ul>
                                            
                                        </div>
                                        <div class="country-content">
                                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Esse, voluptatem.</p>
                                        </div>
                                        <div class="button" style="margin-top: 100px">
                                            <div class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#ee641b" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
                                            </div>
                                            <div class="button-text">
                                                <a href="#" style="text-decoration: none;"><h5>View More</h5></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                 <div class="single-destination">
                                    <div class="single-destination-image">
                                        <img src="{{ asset($locationURL . '/image/img_2.jpg') }}" alt="">
                                    </div>
                                    <div class="single-destination-content">
                                        <div class="rating">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                      
                                        </div>
                                        <div class="country-name">
                                           Greece
                                        </div>
                                        <div class="country-contents">
                                                <ul>
                                                    <li>6 Tours</li>
                                                    <li>14 Cities</li>
                                                    <li>5 Hotels</li>
                                                </ul>
                                            
                                        </div>
                                        <div class="country-content">
                                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Esse, voluptatem.</p>
                                        </div>
                                        <div class="button" style="margin-top: 100px">
                                            <div class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#ee641b" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
                                            </div>
                                            <div class="button-text">
                                                <a href="#" style="text-decoration: none;"><h5>View More</h5></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                 <div class="single-destination">
                                    <div class="single-destination-image">
                                        <img src="{{ asset($locationURL . '/image/img_1.jpg') }}" alt="">
                                    </div>
                                    <div class="single-destination-content">
                                        <div class="rating">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                      
                                        </div>
                                        <div class="country-name">
                                           Greece
                                        </div>
                                        <div class="country-contents">
                                                <ul>
                                                    <li>6 Tours</li>
                                                    <li>14 Cities</li>
                                                    <li>5 Hotels</li>
                                                </ul>
                                            
                                        </div>
                                        <div class="country-content">
                                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Esse, voluptatem.</p>
                                        </div>
                                        <div class="button" style="margin-top: 100px">
                                            <div class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#ee641b" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
                                            </div>
                                            <div class="button-text">
                                                <a href="#" style="text-decoration: none;"><h5>View More</h5></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="single-destination">
                                    <div class="single-destination-image">
                                        <img src="{{ asset($locationURL . '/image/img_1.jpg') }}" alt="">
                                    </div>
                                    <div class="single-destination-content">
                                        <div class="rating">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                      
                                        </div>
                                        <div class="country-name">
                                           Greece
                                        </div>
                                        <div class="country-contents">
                                                <ul>
                                                    <li>6 Tours</li>
                                                    <li>14 Cities</li>
                                                    <li>5 Hotels</li>
                                                </ul>
                                            
                                        </div>
                                        <div class="country-content">
                                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Esse, voluptatem.</p>
                                        </div>
                                        <div class="button" style="margin-top: 100px">
                                            <div class="icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#ee641b" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
                                            </div>
                                            <div class="button-text">
                                                <a href="#" style="text-decoration: none;"><h5>View More</h5></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- customer-review-wrapper -->
        <section class="customer-review-wrapper">
          <div class="container">
            <div class="row">
              <div class="customer-review-section">
                <!--  -->
                <div class="owl-carousel slider1">
                    <div class="customer-review-left">
                      <div class="review-header">
                        <h1>Customer Review</h1>
                        <p>
                          Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet,
                          id.
                        </p>
                      </div>
                      <div class="profile-signature">
                        <div class="profile-about">
                          <div>
                            <img src="{{ asset($locationURL . '/image/profile.jpg') }}" alt="">
                          </div>
                          <div>
                              <p>
                            Lorem, ipsum dolor sit amet consectetur adipisicing elit.
                            Quam facere, veritatis voluptates possimus laborum
                            repudiandae nesciunt nostrum ducimus explicabo aut voluptate
                            nulla dignissimos quia incidunt autem. Possimus molestias
                            delectus omnis.
                          </p>
                           <h4>hojaifa</h4>
                            <a href="#">Travel.com</a>
                          </div>
                        </div>
                      </div>
                    </div> 
                    <div class="customer-review-left">
                      <div class="review-header">
                        <h1>Customer Review</h1>
                        <p>
                          Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet,
                          id.
                        </p>
                      </div>
                      <div class="profile-signature">
                        <div class="profile-about">
                          <div>
                            <img src="{{ asset($locationURL . '/image/profile.jpg') }}" alt="">
                          </div>
                          <div>
                              <p>
                            Lorem, ipsum dolor sit amet consectetur adipisicing elit.
                            Quam facere, veritatis voluptates possimus laborum
                            repudiandae nesciunt nostrum ducimus explicabo aut voluptate
                            nulla dignissimos quia incidunt autem. Possimus molestias
                            delectus omnis.
                          </p>
                           <h4>hojaifa</h4>
                            <a href="#">Travel.com</a>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="customer-review-right">
                  <div class="travel-article-header">
                    <h1>Customer Review</h1>
                    <p>
                      Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet,
                      id.
                    </p>
                  </div>

                  <div class="travel-article-profile">
                    <div class="profile-about">
                      <div>
                        <img src="{{ asset($locationURL . '/image/profile.jpg') }}" alt="">
                      </div>
                      <div>
                        <h4>Lorem ipsum dolor sit amet.</h4>
                        <p class="d-flex align-items-center gap-2">
                          <span>By John</span>-<span>April 4, 2017</span>-<span>2Comments</span>
                        </p>
                      </div>
                    </div>
                    <div class="profile-about">
                      <div>
                        <img src="{{ asset($locationURL . '/image/profile.jpg') }}" alt="">
                      </div>
                      <div>
                        <h4>Lorem ipsum dolor sit amet.</h4>
                        <p class="d-flex align-items-center gap-2">
                          <span>By John</span>-<span>April 4, 2017</span>-<span>2Comments</span>
                        </p>
                      </div>
                    </div>
                  </div>
                  <!--  -->
                </div>
              </div>
            </div>
          </div>
        </section>
        <div class="blog-wrapper" id="blog">
            <div class="container">
                <div class="content-heading">
                    <h1>Our Latest Blog</h1>  
                    <div class="subtitel">
                        <div class="subtitel-left-right"></div>
                        <h3 class="subtitel-text">Choose Your Next Destination</h3>
                        <div class="subtitel-left-right"></div>
                    </div>            
                </div>
                <div class="row">
                    <div class="col-lg-8 col-md-12">
                        @foreach ($blogs as $blog)
                        <div class="blog">
                            <div class="blog-date">
                                <h2>{{ $blog->created_at->format('j') }}</h2>
                                <p>{{ $blog->created_at->format('M') }}</p>
                            </div>
                            <div class="blog-image-content">
                                <a href="#" style="text-decoration: none; color: inherit">
                                    <img src="{{ asset($blog->image) }}" alt="">
                                    <div class="blog-content">
                                        <h4 class="blog-title">{{ $blog->title }}</h4>
                                        <p class="information">
                                            <span><i class="fa-regular fa-user"></i> {{$blog->created_by}}</span> &nbsp;&nbsp;&nbsp;&nbsp;
                                            <span><i class="fa-regular fa-calendar"></i> {{ $blog->created_at->format('l, F j, Y') }}</span>
                                        </p>
                                        <p>
                                            {!! \Illuminate\Support\Str::words($blog->description, 25, '...') !!}
                                            <a style="color: chocolate;" href="#">read more</a> 
                                        </p>
                                    </div>
                                </a>
                            </div>
                        </div>
                        @endforeach

                    </div>
                    <div class="col-lg-4 d-none d-lg-block">
                        <div class="right-blog-images">
                            <img class="first-right-blog-image" src="{{ asset($locationURL . '/image/sm_2.jpg') }}" alt="">
                            <img class="second-right-blog-image" src="{{ asset($locationURL . '/image/sm_3.jpg') }}" alt="">
                        </div>
                    </div>
                    <div class="button" style="margin-top: 30px; margin-left: 50px">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512"><path fill="#ee641b" d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
                        </div>
                        <div class="button-text">
                            <a href="#" style="text-decoration: none;"><h5 style="color: #fff">View All Blogs</h5></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                
        <div class="contact-wrapper" id="contact">
            <div class="contact-col large-contact-col">
                <div class="first-contact-col">
                    <h4>Book By Phone</h4>
                    <div class="contact">
                        <div class="call-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="contact-content">
                            <p class="contact-with">01725148203</p>
                            <p class="contact-info">Booking Time: 10.00AM - 8.00PM</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contact-col small-contact-col">
                <h4>Give Your Feedback</h4>
                <div class="contact">
                    <div class="call-icon">
                        <i class="fa-regular fa-envelope-open"></i>
                    </div>
                    <div class="contact-content">
                        <p class="contact-with">hojaifaislam@gmail.com</p>
                        <p class="contact-info">Help Us Improve!</p>
                    </div>
                </div>
            </div>
            <div class="contact-col small-contact-col">
                <h4>Service And Support</h4>
                <div class="contact">
                    <div class="call-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div class="contact-content">
                        <p class="contact-with">Support Center</p>
                        <p class="contact-info">Get Your Doubts Cleared</p>
                    </div>
                </div>
            </div>
            <div class="contact-col large-contact-col">
                <h4>Office Address</h4>
                <div class="contact">
                    <div class="call-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div class="contact-content">
                        <p class="contact-with">Loacation Map</p>
                        <p class="contact-info">Happy To Help You</p>
                    </div>
                </div>
            </div>
        </div>
        <footer class="footer-wrapper" style="background-image: url('{{ asset($locationURL . '/image/footer.jpg') }}')">
            <div class="container">
                <div class="top-footer">
                    <div class="row g-4">
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="footer-col">
                                <h4>Quick Links</h4>
                                <ul>
                                    <li><a href="#">Home</a></li>
                                    <li><a href="#">About Us</a></li>
                                    <li><a href="#">Packages</a></li>
                                    <li><a href="#">Blog</a></li>
                                    <li><a href="#">Contact</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="footer-col">
                                <h4>Sevices</h4>
                                <ul>
                                    <li><a href="#">Booking</a></li>
                                    <li><a href="#">Terms</a></li>
                                    <li><a href="#">FAQ</a></li>
                                    <li><a href="#">Privace Policy</a></li>
                                    <li><a href="#">Contact Us</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="footer-col">
                                <h4>Travel Latest News</h4>
                                <div class="footer-news-wrapper">
                                    <div class="news-content">
                                        <img src="{{ asset($locationURL . '/image/img_1.jpg') }}" alt="">
                                        <div class="news-info">
                                            <h5>Amazing Treavel Places</h5>
                                            <p class="date">FEB07, 16</p>
                                            <a href="#" class="read-more">Read More.</a>
                                        </div>
                                    </div>
                                    <div class="news-content">
                                        <img src="{{ asset($locationURL . '/image/sm_2.jpg') }}" alt="">
                                        <div class="news-info">
                                            <h5>Amazing Treavel Places</h5>
                                            <p class="date">FEB07, 16</p>
                                            <a href="#" class="read-more">Read More.</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="footer-col">
                                <h4>Stay In Touch</h4>
                                <div class="subscription">
                                    <p>Sign up for our mailing list to get latest updates and offers</p>
                                    <form>
                                        <input type="text" placeholder="Enter Your Email">
                                        <button type="submit">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </button>
                                    </form>
                                    <div class="share-social-icon">
                                        <div class="social-icon">
                                            <a target="_blank" href="#" class="facebook"><i class="fa-brands fa-facebook-f"></i></a>
                                            <a target="_blank" href="#" class="twitter"><i class="fa-brands fa-twitter"></i></a>
                                            <a target="_blank" href="#" class="google"><i class="fa-brands fa-google"></i></a>
                                            <a target="_blank" href="#" class="linkedin"><i class="fa-brands fa-linkedin-in"></i></a>
                                            <a target="_blank" href="#" class="instagram"><i class="fa-brands fa-instagram"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bottom-footer">
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <p class="support-links">
                                <a href="#">Booking Information</a> | 
                                <a href="#">Terms & Condition</a> | 
                                <a href="#">FAQ</a> | 
                                <a href="#">Privace Policy</a> | 
                                <a href="#">Contact Us</a>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="copy-text text-right">&copy; 2023 M4 Travels. All right reserved.</p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>


    <!-- back to top -->
    <a href="#" class="back-to-top"><i class="fa-solid fa-angle-up"></i></a>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.single-select2').select2();
        });
    </script>


    <script>
        const hamburger = document.querySelector(".hamburger");
        const navLinks = document.querySelector(".nav-links");
        const links = document.querySelectorAll(".nav-links li");

        hamburger.addEventListener('click', ()=>{
        //Animate Links
            navLinks.classList.toggle("open");
            links.forEach(link => {
                link.classList.toggle("fade");
            });

            //Hamburger Animation
            hamburger.classList.toggle("toggle");
        });
    </script>
    <script src="{{ asset($locationURL . '/js/plugins.js') }}"></script>
    <script src="{{ asset($locationURL . '/js/main.js') }}"></script>
    </body>
</html>


