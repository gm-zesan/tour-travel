@extends($location . '.layouts.app')

@section('title')
    Package
@endsection


@section('content')
    <main class="overflow-hidden">
        <!-- home_area -->
        <div class="inner_home" style="background-image: url({{ asset($locationURL . '/img/home_bg-2.jpg')}});">
            <div class="container">
                <h1>{{ $package->name }}</h1>
            </div>
        </div>
        <div class="package_details_wrap">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mt_50">
                        <div class="pack_details_img">
                            <img src="{{ $package->image ? asset($package->image) : asset($locationURL . '/img/def_package.jpg') }}" alt="" class="w-100">
                        </div>
                        <div class="duration_head mt_30">
                            <div class="row justify-content-center">
                                <div class="col-lg-3 col-md-3 col-6 mt_10">
                                    <div class="dura_box">
                                        <div class="dura_icon">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div>
                                            <h2>Duration</h2>
                                            <p>
                                                @if( $package->duration )
                                                    {{ $package->duration }} {{ $package->duration > 1 ? 'Days' : 'Day' }}
                                                @else
                                                    -- 
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-6 mt_10">
                                    <div class="dura_box">
                                        <div class="dura_icon">
                                            <i class="fas fa-sync-alt"></i>
                                        </div>
                                        <div>
                                            <h2>Passenger Type</h2>
                                            <p>{{ $package->passenger_type }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-6 mt_10">
                                    <div class="dura_box">
                                        <div class="dura_icon">
                                            <i class="fas fa-user-friends"></i>
                                        </div>
                                        <div>
                                            <h2>Group Size</h2>
                                            <p>
                                                @if($package->passenger_limitation)
                                                    {{ $package->passenger_limitation }} People
                                                @else
                                                    --
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pack_details_cont">
                            <h2>{{ $package->name }}</h2>
                            <h3>Package Includes >></h3>
                            <span>
                                @foreach ($services as $service)
                                    {{ $service }} 
                                    @if(!$loop->last)
                                        <span class="mx-1">|</span>
                                    @endif
                                @endforeach
                            </span>
                            <h4>{!! $package->description !!}</h4>

                            @if($package->visa_service)
                                <h3>Visa Service</h3>
                                <p>{!! $package->visa_description !!}</p>
                            @endif

                            @if($package->ticket_service)
                                <h3>Ticket Service</h3>
                                <p>{!! $package->ticket_description !!}</p>
                            @endif

                            @if($package->hotel_service)
                                <h3>Hotel Service</h3>
                                <p>{!! $package->hotel_description !!}</p>
                            @endif

                            @if($package->other_service)
                                <h3>Package Includes</h3>
                                <p>{!! $package->other_description !!}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-4 mt_50">
                        <form action="{{ route('customer.package.booking') }}" method="post" class="tour_form_box">
                            @csrf
                            <input type="hidden" name="package_id" value="{{ $package->id }}">
                            <div class="form_top">
                                <p>Price per person: <strong>{{ $currency }} {{ $package->price }}</strong></p>
                            </div>
                            <div class="form_middle">
                                <div class="form_selet_book">
                                    <div>
                                        <label>Adults</label>
                                        <p>Over 18+</p>
                                    </div>
                                    <div class="quantity">
                                        <a href="#" class="quantity__minus"><span>-</span></a>
                                        <input name="adult_count" type="text" class="quantity__input" value="0">
                                        <a href="#" class="quantity__plus"><span>+</span></a>
                                    </div>
                                </div>
                                <div class="form_selet_book">
                                    <div>
                                        <label>Children</label>
                                        <p>Under 18</p>
                                    </div>
                                    <div class="quantity">
                                        <a href="#" class="quantity__minus_1"><span>-</span></a>
                                        <input name="children_count" type="text" class="quantity__input_1" value="0">
                                        <a href="#" class="quantity__plus_1"><span>+</span></a>
                                    </div>
                                </div>
                                <div class="form_selet_book selet_book_border">
                                    <div>
                                        <label>Infant</label>
                                        <p>Under 3</p>
                                    </div>
                                    <div class="quantity">
                                        <a href="#" class="quantity__minus_2"><span>-</span></a>
                                        <input name="infant_count" type="text" class="quantity__input_2" value="0">
                                        <a href="#" class="quantity__plus_2"><span>+</span></a>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="hotel_btn">Book Now</button>
                        </form>
                        <div class="detail_infor">
                            <h2>Information Contact</h2>
                            <ul>
                                <li><strong>Email</strong></li>
                                <li><a href="mailto:{{ $company->email }}">{{ $company->email }}</a></li>
                                <li><strong>Website</strong></li>
                                <li><a href="{{ $company->website }}">{{ $company->website }}</a></li>
                                <li><strong>Phone</strong></li>
                                <li><a href="tel:{{ $company->contact_person }}">{{ $company->contact_person }}</a></li>
                                <li><strong>Address</strong></li>
                                <li>{{ $company->address }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
