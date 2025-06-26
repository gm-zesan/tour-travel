@extends($location . '.layouts.app')

@section('title')
    Home
@endsection

@section('content')
    <main class="overflow-hidden">
        <!-- home_area -->
        <div class="home_area">
            <div class="owl-carousel slider3">
                @foreach( getSettingsList('home-hero-slider', '11') as $item) 
                    <div class="item" style="background-image: url({{ asset($item->image) }});"></div>
                @endforeach
            </div>
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-lg-6 mt_50">
                        <h1>{!! getSettingsData('128', 'description') !!}</h1>
                    </div>
                    <div class="col-lg-6 mt_50">
                        <div class="hajj_tab">
                            <ul class="nav nav-tabs">
                                <li class="nav-item">
                                    <button class="nav-link active" id="hajj-tab" data-bs-toggle="tab"
                                        data-bs-target="#hajj-tab-pane" type="button" aria-controls="hajj-tab-pane"
                                        aria-selected="true"><i class="fas fa-kaaba"></i>Hajj</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" id="umrah-tab" data-bs-toggle="tab"
                                        data-bs-target="#umrah-tab-pane" type="button" aria-controls="umrah-tab-pane"
                                        aria-selected="true"><i class="fas fa-mosque"></i>Umrah</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" id="tour-tab" data-bs-toggle="tab"
                                        data-bs-target="#tour-tab-pane" type="button" aria-controls="tour-tab-pane"
                                        aria-selected="true"><i class="fas fa-briefcase"></i>
                                        Tour</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" id="visa-tab" data-bs-toggle="tab"
                                        data-bs-target="#visa-tab-pane" type="button" aria-controls="visa-tab-pane"
                                        aria-selected="false"><i class="fas fa-clipboard-list"></i> Visa</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" id="hotel-tab" data-bs-toggle="tab"
                                        data-bs-target="#hotel-tab-pane" type="button" aria-controls="hotel-tab-pane"
                                        aria-selected="false"><i class="fas fa-bed"></i>Hotel</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" id="flight-tab" data-bs-toggle="tab"
                                        data-bs-target="#flight-tab-pane" type="button" aria-controls="flight-tab-pane"
                                        aria-selected="false"><i class="fas fa-plane-departure"></i>Flight</button>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="hajj-tab-pane" aria-labelledby="hajj-tab"
                                    tabindex="0">
                                    <div>
                                        <label>Select Years</label>
                                        <select class="select2">
                                            <option>2024</option>
                                            <option>2025</option>
                                            <option>2026</option>
                                            <option>2027</option>
                                            <option>2028</option>
                                            <option>2029</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Package</label>
                                        <select class="select2">
                                            <option>Select Package</option>
                                            <option>35 Days Shifting Hajj Package</option>
                                            <option>28 Days Shifting Hajj Package 2024</option>
                                            <option>27 Days Non Shifting Hajj Package</option>
                                            <option>27 Days Shifting Hajj Package</option>
                                            <option>22 Days Shifting Hajj Package</option>
                                            <option>17 Days Shifting Hajj Package</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Package Type</label>
                                        <select class="select2">
                                            <option>Package Type</option>
                                            <option>family</option>
                                            <option>Individual</option>
                                            <option>Group</option>
                                        </select>
                                    </div>
                                    <button class="hotel_btn mt_10" type="submit"><i
                                            class="fas fa-search"></i>Search</button>
                                </div>
                                <div class="tab-pane fade" id="umrah-tab-pane" aria-labelledby="umrah-tab" tabindex="0">
                                    <form id="umrah_search_form" action="{{ route('packages.advanced.filter') }}" method="GET">
                                        <input type="hidden" value="{{ $umrah_id }}" name="category">
                                        <div>
                                            <label>Select Month/Year</label>
                                            <select class="select2" name="month">
                                                <option disabled selected>Select Package</option>
                                                @foreach ($months as $month => $count)
                                                    @php
                                                        $monthValue = $monthNames[$month];
                                                    @endphp
                                                    <option value="{{ $monthValue }}">{{ $month }} ({{ $count }} Packages)</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button class="hotel_btn mt_20" type="submit">
                                            <i class="fas fa-search"></i>Search
                                        </button>
                                    </form>
                                </div>
                                <div class="tab-pane fade" id="tour-tab-pane" aria-labelledby="tour-tab" tabindex="0">
                                    <div>
                                        <label>Package Type</label>
                                        <select class="select2">
                                            <option>Select a Package</option>
                                            <option>Hajj</option>
                                            <option>Umrah</option>
                                            <option>Visa</option>
                                        </select>
                                    </div>
                                    <div class="custom_select">
                                        <label>Select Date</label>
                                        <div class="input_wrapper">
                                            <div class="icon_inp">
                                                <i class="fas fa-calendar-alt"></i>
                                            </div>
                                            <input type="date">
                                        </div>
                                    </div>
                                    <div>
                                        <label>Package Name</label>
                                        <select class="select2">
                                            <option>Select Package Name</option>
                                            <option>Standard Hajj Package</option>
                                            <option>Superior Hajj Package</option>
                                            <option>Premium Hajj Package</option>
                                        </select>
                                    </div>
                                    <button class="hotel_btn mt_20" type="submit"><i
                                            class="fas fa-search"></i>Search</button>
                                </div>
                                <div class="tab-pane fade" id="visa-tab-pane" aria-labelledby="visa-tab" tabindex="0">
                                    <label>Where do you want to go ?</label>
                                    <select class="select2">
                                        <option>Select a contry</option>
                                        <option>Bangladesh</option>
                                        <option>Pakistan</option>
                                    </select>
                                    <label>your nationality</label>
                                    <select class="select2">
                                        <option>Bangladesh</option>
                                        <option>Pakistan</option>
                                    </select>
                                    <button class="hotel_btn mt_20" type="submit"><i
                                            class="fas fa-search"></i>Search</button>
                                </div>
                                <div class="tab-pane fade" id="hotel-tab-pane" aria-labelledby="hotel-tab" tabindex="0">
                                    <div class="row custom_select">
                                        <div class="col-lg-12">
                                            <label>Where do you want to go</label>
                                            <div class="input_wrapper">
                                                <div class="icon_inp">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                </div>
                                                <input type="text" placeholder="City/State/Country/CountryCode">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Check in</label>
                                            <div class="input_wrapper">
                                                <div class="icon_inp">
                                                    <i class="fas fa-calendar-alt"></i>
                                                </div>
                                                <input type="date">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Check out</label>
                                            <div class="input_wrapper">
                                                <div class="icon_inp">
                                                    <i class="fas fa-calendar-alt"></i>
                                                </div>
                                                <input type="date">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label>Rooms</label>
                                                    <select class="select2">
                                                        <option>Select</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label>Adults</label>
                                                    <select class="select2">
                                                        <option>Select</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <label>Child</label>
                                                    <select class="select2">
                                                        <option>Select</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label>Infant</label>
                                                    <select class="select2">
                                                        <option>Select</option>
                                                        <option>1</option>
                                                        <option>2</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Residence</label>
                                            <select class="select2">
                                                <option>Bangladesh</option>
                                                <option>Pakistan</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>your nationality</label>
                                            <select class="select2">
                                                <option>Select a contry</option>
                                                <option>Bangladesh</option>
                                                <option>Pakistan</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Contact Number</label>
                                            <div class="input_wrapper">
                                                <div class="icon_inp">
                                                    <i class="fas fa-phone-volume"></i>
                                                </div>
                                                <input type="tel">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Email Address</label>
                                            <div class="input_wrapper">
                                                <div class="icon_inp">
                                                    <i class="fas fa-envelope"></i>
                                                </div>
                                                <input type="email">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <button class="hotel_btn mt_10" type="submit"><i
                                                    class="fas fa-search"></i>Search</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="flight-tab-pane" aria-labelledby="flight-tab"
                                    tabindex="0">
                                    <div class="radio_wrap">
                                        <div class="d-flex align-items-center">
                                            <input type="radio" id="Multiple" name="fav_language" value="Multiple">
                                            <label for="Multiple">Multiple Cities</label>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <input type="radio" id="Round" name="fav_language" value="Round">
                                            <label for="Round">Round Trip</label>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <input type="radio" id="One" name="fav_language" value="JavaScript">
                                            <label for="One">One Way</label>
                                        </div>
                                    </div>
                                    <div class="row custom_radio">
                                        <div class="col-lg-4">
                                            <label>Flying from</label>
                                            <input type="text" placeholder="Flying From">
                                        </div>
                                        <div class="col-lg-4">
                                            <label>Flying to</label>
                                            <input type="text" placeholder="Flying To">
                                        </div>
                                        <div class="col-lg-4">
                                            <label>Departing</label>
                                            <div class="input_wrapper">
                                                <div class="icon_inp">
                                                    <i class="fas fa-calendar-alt"></i>
                                                </div>
                                                <input type="date">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <label>Adults</label>
                                            <select class="select2">
                                                <option>Select</option>
                                                <option>1</option>
                                                <option>2</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-4">
                                            <label>Child</label>
                                            <select class="select2">
                                                <option>Select</option>
                                                <option>1</option>
                                                <option>2</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-4">
                                            <label>Infant</label>
                                            <select class="select2">
                                                <option>Select</option>
                                                <option>1</option>
                                                <option>2</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Class</label>
                                            <select class="select2">
                                                <option>Select a Class</option>
                                                <option>Business</option>
                                                <option>Economy</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Nationality</label>
                                            <select class="select2">
                                                <option>Select a Country</option>
                                                <option>Bangladesh</option>
                                                <option>Pakistan</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Contact Number</label>
                                            <div class="input_wrapper">
                                                <div class="icon_inp">
                                                    <i class="fas fa-phone-volume"></i>
                                                </div>
                                                <input type="tel">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Email Address</label>
                                            <div class="input_wrapper">
                                                <div class="icon_inp">
                                                    <i class="fas fa-envelope"></i>
                                                </div>
                                                <input type="email">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <button class="hotel_btn mt_10" type="submit"><i
                                                    class="fas fa-search"></i>Search</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
                        <h2>{{ getSettingsData('129', 'title') }}</h2>
                        <p>{{ getSettingsData('129', 'subtitle') }}</p>
                    </div>
                </div>
                <div class="row mt_50">
                    <div class="col-lg-6">
                        <a href="{{ route('package.filtering') }}" class="explore_img">
                            <img src="{{ asset($locationURL . '/img/umrah.jpg') }}" alt="" class="w-100">
                            <div class="save_cont">
                                <h4>The Best Packages for Umrah</h4>
                                <p>Our budget friendly package.</p>
                                <button class="hotel_btn">Umrah Package</button>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <div class="row custom_explore">
                            <div class="col-lg-12">
                                <a href="{{ route('package.filtering') }}" class="explore_img">
                                    <img src="{{ asset($locationURL . '/img/visa.jpg') }}" alt="" class="w-100">
                                    <div class="save_cont">
                                        <p>Visa Processing</p>
                                        <button class="hotel_btn">Visa</button>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-12 mt_30">
                                <a href="{{ route('package.filtering') }}" class="explore_img">
                                    <img src="{{ asset($locationURL . '/img/ticket.jpg') }}" alt="" class="w-100">
                                    <div class="save_cont">
                                        <p>Air Ticket for your Flights</p>
                                        <button class="hotel_btn">Air Ticket</button>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- travel_area -->
        <div class="umrah_package_area pt_30 pb_30">
            <div class="container">
                <div class="travel_top">
                    <div>
                        <h2>{{ getSettingsData('130', 'title') }}</h2>
                        <p>{{ getSettingsData('130', 'subtitle') }}</p>
                    </div>
                    <div>
                        <a href="{{ route('package.filtering') }}" class="hotel_btn">View All</a>
                    </div>
                </div>
                <div class="row mt_30">

                    @foreach ($packages as $package)
                        <div class="col-lg-4 col-md-6 mt_30">
                            <div class="umrah_card">
                                <a href="{{ route('package.details',['id'=>$package->id]) }}" class="umrah_img">
                                    <img src="{{ $package->image ? asset($package->image) : asset($locationURL . '/img/def_package.jpg') }}" alt="" class="w-100">
                                </a>
                                <div class="umrah_cont">
                                    <h3>{{ $package->name }}</h3>
                                    <h4> Starts From {{ $currency }}. {{ $package->price }} / Per Person </h4>
                                    <div class="umrah_flex">
                                        @foreach ($package->services as $service)
                                            <span>{{ $service }}</span>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('package.details',['id'=>$package->id]) }}" class="hotel_btn mt_15">View Details</a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
        <!-- visa travel_area -->
        <div class="travel_area trip_travel">
            <div class="container">
                <div class="travel_top">
                    <div>
                        <h2>{{ getSettingsData('131', 'title') }}</h2>
                        <p>{{ getSettingsData('131', 'subtitle') }}</p>
                    </div>
                </div>
                <div class="owl-carousel slider1 mt_50">
                    @foreach ($visa_packages as $package)
                        <div class="items">
                            <div class="laats_card">
                                <div class="cart_type">
                                    {{ $package->visa_type }}
                                </div>
                                <a href="{{ route('package.details',['id'=>$package->id]) }}" class="laats_img">
                                    <img src="{{ $package->image ? asset($package->image) : asset($locationURL . '/img/visa_pac.jpg') }}" alt="" class="w-100">
                                </a>
                                <div class="laats_cont">
                                    <div class="laat_top">
                                        <h3>{{ $package->name }}</h3>
                                    </div>
                                    <h4>Single Entry ${{ $package->price }}</h4>
                                    <p>{!! Str::limit($package->description, 120, '...') !!}</p>
                                    <a href="{{ route('package.details',['id'=>$package->id]) }}" class="hotel_btn">Book Now</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- hotel travel_area -->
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
                <div class="owl-carousel slider2 mt_50">
                    <div class="item">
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
                    <div class="item">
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
                    <div class="item">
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
                    <div class="item">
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
                    <div class="item">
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
                </div>
            </div>
        </div>

        <!-- make_area -->
        <div class="make_area">
            <div class="container">
                <div class="make_wrap">
                    <img src="{{ asset($locationURL . '/img/pass.png') }}" alt="" class="make_img">
                    <h2>We are here to help you and make your dream true</h2>
                    <a href="{{ route('contact') }}" class="hotel_btn mt_30">Contact Us</a>
                </div>
            </div>
        </div>
        <!-- blog -->
        <div class="budget_tour_blog">
            <div class="container">
                <div class="travel_top">
                    <div>
                        <h2>{{ getSettingsData('132', 'title') }}</h2>
                        <p>{{ getSettingsData('132', 'subtitle') }}</p>
                    </div>
                    <div>
                        <a href="{{ route('blog.list') }}" class="hotel_btn">View All</a>
                    </div>
                </div>
                <div class="row">
                    @foreach ($blogs as $blog)
                        <div class="col-lg-4 col-md-6 mt_50">
                            <div class="budget_card">
                                <h2>{{ $blog->title }}</h2>
                                <div class="cate_img">
                                    <div class="categorie">
                                        {{ $blog->category->name }}
                                    </div>
                                    <img src="{{ $blog->image ? asset($blog->image) : asset($locationURL . '/img/blog.jpg') }}" alt="" class="w-100">
                                </div>
                                <div class="corah_blog_top mt_30">
                                    <h3><i class="fas fa-user"></i>{{ $blog->createdBy->contactBook->first_name }}
                                        {{ $blog->createdBy->contactBook->last_name }}</h3>
                                    <i class="far fa-calendar-alt"></i>{{ date('F d, Y', strtotime($blog->created_at)) }}
                                </div>
                                {!! Str::limit($blog->description, 200, '...') !!}
                                <a href="{{ route('blog.details', ['id'=>$blog->id]) }}">Read More</a>
                            </div>
                        </div>
                    @endforeach
                    

                </div>
            </div>
        </div>
    </main>
@endsection
