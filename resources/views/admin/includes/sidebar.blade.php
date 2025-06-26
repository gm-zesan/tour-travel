<div class="sidebar sidebar-navigation active">
    <div class="logo_content">
        <a href="{{ route('dashboard') }}" class="logo">
            <img class="logo-icon" src="{{ asset('images/logo.png') }}">
            <div class="logo_name">
                <img style="max-height: 45px; width: 130px; object-fit: contain;"
                    src="{{ asset('images/logo.png') }}" alt="">
            </div>
        </a>
    </div>
    <ul class="nav_list ps-0 scrollbar">
        <li class="category-li">
            <span class="link_names">Dashboard</span>
        </li>
        <li>
            <a href="{{ route('dashboard') }}" class="{{ Route::is('dashboard') ? ' active-focus' : '' }}">
                <i class="ri-home-4-line"></i>
                <span class="link_names">Dashboard</span>
            </a>
        </li>


        <li class="category-li">
            <span class="link_names">Main</span>
        </li>

        @canany(['booking-list', 'booking-cancel-list', 'booking-payment', 'booking-create', 'booking-edit', 'booking-cancel'])
            <li>
                <a href="#" class="drop-list">
                    <div class="drop">
                        <i class="ri-menu-unfold-fill"></i>
                        <span class="link_names">Booking</span>
                    </div>
                    <i class="fa-solid fa-angle-down link_names"></i>
                </a>
                <ul>
                    @canany(['booking-list'])
                        <li class="drop-item">
                            <a href="{{ route('umrah_booking.list') }}"
                                class="{{ in_array(Route::currentRoutename(), ['umrah_booking.list', 'umrah_booking.edit']) ? 'active-focus' : '' }}">
                                <i class="ri-bookmark-3-line"></i>
                                <span class="link_names">Booking List
                                </span>
                            </a>
                        </li>
                    @endcan
                    @canany(['booking-cancel-list'])
                        <li class="drop-item">
                            <a href="{{ route('umrah_booking_cancel.list') }}"
                                class="{{ in_array(Route::currentRoutename(), ['umrah_booking_cancel.list']) ? 'active-focus' : '' }}">
                                <i class="ri-bookmark-3-line"></i>
                                <span class="link_names">Cancelation List
                                </span>
                            </a>
                        </li>
                    @endcan
                    @canany(['booking-create'])
                        <li class="drop-item">
                            <a href="{{ route('umrah_booking.create') }}"
                                class="{{ in_array(Route::currentRoutename(), ['umrah_booking.create']) ? 'active-focus' : '' }}">
                                <i class="ri-bookmark-3-line"></i>
                                <span class="link_names">Package Booking
                                </span>
                            </a>
                        </li>
                    
                        <li class="drop-item">
                            <a href="{{ route('custom_booking.create') }}"
                                class="{{ in_array(Route::currentRoutename(), ['custom_booking.create']) ? 'active-focus' : '' }}">
                                <i class="ri-bookmark-3-line"></i>
                                <span class="link_names">Custom Booking
                                </span>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan

        @canany(['package', 'package-create', 'package-edit', 'package-delete'])
            <li>
                <a href="#" class="drop-list">
                    <div class="drop">
                        <i class="ri-menu-unfold-fill"></i>
                        <span class="link_names">Umrah Package</span>
                    </div>
                    <i class="fa-solid fa-angle-down link_names"></i>
                </a>
                <ul>
                    <li class="drop-item">
                        <a href="{{ route('package') }}"
                            class="{{ in_array(Route::currentRoutename(), ['package', 'package.edit']) ? 'active-focus' : '' }}">
                            <i class="ri-box-3-line"></i>
                            <span class="link_names">Package List
                            </span>
                        </a>
                    </li>
                    <li class="drop-item">
                        <a href="{{ route('package.create') }}"
                            class="{{ in_array(Route::currentRoutename(), ['package.create']) ? 'active-focus' : '' }}">
                            <i class="ri-box-3-line"></i>
                            <span class="link_names">Add New Package
                            </span>
                        </a>
                    </li>
                </ul>
            </li>
        @endcan

        @canany(['passenger-list', 'passenger-create', 'passenger-edit', 'passenger-delete'])
            <li>
                <a href="#" class="drop-list">
                    <div class="drop">
                        <i class="ri-menu-unfold-fill"></i>
                        <span class="link_names">Passengers</span>
                    </div>
                    <i class="fa-solid fa-angle-down link_names"></i>
                </a>
                <ul>
                    <li class="drop-item">
                        <a href="{{ route('passenger') }}"
                            class="{{ in_array(Route::currentRoutename(), ['passenger', 'passenger.edit']) ? 'active-focus' : '' }}">
                            <i class="ri-luggage-deposit-line"></i>
                            <span class="link_names">Passenger List
                            </span>
                        </a>
                    </li>
                    <li class="drop-item">
                        <a href="{{ route('passenger.create') }}"
                            class="{{ in_array(Route::currentRoutename(), ['passenger.create']) ? 'active-focus' : '' }}">
                            <i class="ri-user-add-line"></i>
                            <span class="link_names">Add New Passenger
                            </span>
                        </a>
                    </li>
                </ul>
            </li>
        @endcan

        @canany(['contact-book-list', 'contact-book-create', 'contact-book-edit', 'contact-book-delete'])
            <li>
                <a href="{{ route('contact-book') }}"
                    class="{{ in_array(Route::currentRouteName(), ['contact-book']) ? ' active-focus' : '' }}">
                    <i class="ri-contacts-book-line"></i>
                    <span class="link_names">Contact Book</span>
                </a>
            </li>
        @endcan

        @canany(['client_type-list', 'client_type-create', 'client_type-edit', 'client_type-delete', 'client-list', 'client-create', 'client-edit', 'client-delete'])
            <li>
                <a href="#" class="drop-list">
                    <div class="drop">
                        <i class="ri-menu-unfold-fill"></i>
                        <span class="link_names">Client</span>
                    </div>
                    <i class="fa-solid fa-angle-down link_names"></i>
                </a>
                <ul>
                    @canany(['client_type-list', 'client_type-create', 'client_type-edit', 'client_type-delete'])
                        <li class="drop-item">
                            <a href="{{ route('client_type') }}"
                                class="{{ in_array(Route::currentRoutename(), ['client_type', 'client_type.edit']) ? 'active-focus' : '' }}">
                                <i class="ri-user-settings-line"></i>
                                <span class="link_names">Client Type
                                </span>
                            </a>
                        </li>
                    @endcan
                    @canany(['client-list', 'client-create', 'client-edit', 'client-delete'])
                        <li class="drop-item">
                            <a href="{{ route('client') }}"
                                class="{{ in_array(Route::currentRoutename(), ['client', 'client.create', 'client.edit']) ? 'active-focus' : '' }}">
                                <i class="ri-user-follow-line"></i>
                                <span class="link_names">Client List
                                </span>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan


        @canany(['agent-list', 'agent-create', 'agent-edit', 'agent-delete'])
            <li>
                <a href="#" class="drop-list">
                    <div class="drop">
                        <i class="ri-menu-unfold-fill"></i>
                        <span class="link_names">Agent</span>
                    </div>
                    <i class="fa-solid fa-angle-down link_names"></i>
                </a>
                <ul>
                    <li class="drop-item">
                        <a href="{{ route('agent') }}"
                            class="{{ in_array(Route::currentRoutename(), ['agent', 'agent.edit']) ? 'active-focus' : '' }}">
                            <i class="ri-service-line"></i>
                            <span class="link_names">Agent List
                            </span>
                        </a>
                    </li>
                    <li class="drop-item">
                        <a href="{{ route('agent.create') }}"
                            class="{{ in_array(Route::currentRoutename(), ['agent.create']) ? 'active-focus' : '' }}">
                            <i class="ri-heart-add-line"></i>
                            <span class="link_names">Add New Agent
                            </span>
                        </a>
                    </li>
                    <li class="drop-item">
                        <a href="{{ route('agent_payment') }}"
                            class="{{ in_array(Route::currentRoutename(), ['agent_payment.create']) ? 'active-focus' : '' }}">
                            <i class="ri-bank-card-line"></i>
                            <span class="link_names">Agent Payment
                            </span>
                        </a>
                    </li>
                </ul>
            </li>
        @endcan

        {{-- <li>
            <a href="#" class="drop-list">
                <div class="drop">
                    <i class="ri-service-line"></i>
                    <span class="link_names">Payments</span>
                </div>
                <i class="fa-solid fa-angle-down link_names"></i>
            </a>
            <ul>
                @canany(['client-list', 'client-create', 'client-edit', 'client-delete'])
                    <li class="drop-item">
                        <a href="{{ route('client') }}"
                            class="{{ in_array(Route::currentRoutename(), ['client', 'client.create', 'client.edit']) ? 'active-focus' : '' }}">
                            <i class="ri-service-line"></i>
                            <span class="link_names">Payment List
                            </span>
                        </a>
                    </li>
                @endcan
                @canany(['passenger-list', 'passenger-create', 'passenger-edit', 'passenger-delete'])
                    <li class="drop-item">
                        <a href="{{ route('passenger') }}"
                            class="{{ in_array(Route::currentRoutename(), ['passenger', 'passenger.create', 'passenger.edit']) ? 'active-focus' : '' }}">
                            <i class="ri-ship-line"></i>
                            <span class="link_names">Payment Approval
                            </span>
                        </a>
                    </li>
                @endcan
                @canany(['client-list', 'client-create', 'client-edit', 'client-delete'])
                    <li class="drop-item">
                        <a href="{{ route('client') }}"
                            class="{{ in_array(Route::currentRoutename(), ['client', 'client.create', 'client.edit']) ? 'active-focus' : '' }}">
                            <i class="ri-service-line"></i>
                            <span class="link_names">Make Payment
                            </span>
                        </a>
                    </li>
                @endcan
                @canany(['passenger-list', 'passenger-create', 'passenger-edit', 'passenger-delete'])
                    <li class="drop-item">
                        <a href="{{ route('passenger') }}"
                            class="{{ in_array(Route::currentRoutename(), ['passenger', 'passenger.create', 'passenger.edit']) ? 'active-focus' : '' }}">
                            <i class="ri-ship-line"></i>
                            <span class="link_names">Due List
                            </span>
                        </a>
                    </li>
                @endcan
            </ul>
        </li> --}}

        <li class="category-li">
            <span class="link_names">Settings</span>
        </li>

        @canany(['theme-list', 'theme-create', 'theme-edit', 'theme-delete'])
            <li>
                <a href="{{ route('theme') }}"
                    class="{{ in_array(Route::currentRouteName(), ['theme', 'theme.create', 'theme.edit']) ? ' active-focus' : '' }}">
                    <i class="ri-paint-fill"></i>
                    <span class="link_names">Theme</span>
                </a>
            </li>
        @endcan
        

        @canany(['place-list', 'place-create', 'place-edit', 'place-delete'])
            <li>
                <a href="{{ route('place') }}"
                    class="{{ in_array(Route::currentRouteName(), ['place', 'place.create', 'place.edit']) ? ' active-focus' : '' }}">
                    <i class="ri-map-pin-line"></i>
                    <span class="link_names">Location</span>
                </a>
            </li>
        @endcan

        @canany(['transport_type-list', 'transport_type-create', 'transport_type-edit', 'transport_type-delete'])
            <li>
                <a href="{{ route('transport_type') }}"
                    class="{{ in_array(Route::currentRouteName(), ['transport_type', 'transport_type.create', 'transport_type.edit']) ? ' active-focus' : '' }}">
                    <i class="ri-caravan-line"></i>
                    <span class="link_names">Manage Transport</span>
                </a>
            </li>
        @endcan

        @canany(['currency'])
            <li>
                <a href="{{ route('currency') }}"
                    class="{{ in_array(Route::currentRouteName(), ['currency']) ? ' active-focus' : '' }}">
                    <i class="ri-money-dollar-circle-line"></i>
                    <span class="link_names">Currency</span>
                </a>
            </li>
        @endcan

        @canany(['service-list', 'service-create', 'service-edit', 'service-delete', 'service-category-list', 'service-category-create', 'service-category-edit', 'service-category-delete'])
            <li>
                <a href="#" class="drop-list">
                    <div class="drop">
                        <i class="ri-menu-unfold-fill"></i>
                        <span class="link_names">Services</span>
                    </div>
                    <i class="fa-solid fa-angle-down link_names"></i>
                </a>
                <ul>
                    @canany(['service-category-list', 'service-category-create', 'service-category-edit', 'service-category-delete'])
                        <li class="drop-item">
                            <a href="{{ route('service-category') }}"
                                class="{{ in_array(Route::currentRouteName(), ['service-category', 'service-category.edit']) ? 'active-focus' : '' }}">
                                <i class="ri-function-line"></i>
                                <span class="link_names">Service Category</span>
                            </a>
                        </li>
                    @endcan


                    @canany(['service-list', 'service-create', 'service-edit', 'service-delete'])
                        <li class="drop-item">
                            <a href="{{ route('services') }}"
                                class="{{ in_array(Route::currentRouteName(), ['services', 'service.edit']) ? 'active-focus' : '' }}">
                                <i class="ri-tools-line"></i>
                                <span class="link_names">Service List</span>
                            </a>
                        </li>
                    
                        <li class="drop-item">
                            <a href="{{ route('service.create') }}"
                                class="{{ in_array(Route::currentRouteName(), ['service.create']) ? 'active-focus' : '' }}">
                                <i class="ri-add-circle-line"></i>
                                <span class="link_names">Add New Service</span>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan

        @canany(['room_type-list', 'room_type-create', 'room_type-edit', 'room_type-delete', 'hotel-list', 'hotel-create', 'hotel-edit', 'hotel-delete'])
            <li>
                <a href="#" class="drop-list">
                    <div class="drop">
                        <i class="ri-menu-unfold-fill"></i>
                        <span class="link_names">Accommodation</span>
                    </div>
                    <i class="fa-solid fa-angle-down link_names"></i>
                </a>
                <ul>
                    @canany(['room_type-list', 'room_type-create', 'room_type-edit', 'room_type-delete'])
                        <li class="drop-item">
                            <a href="{{ route('room_type') }}"
                                class="{{ in_array(Route::currentRouteName(), ['room_type', 'room_type.create', 'room_type.edit']) ? 'active-focus' : '' }}">
                                <i class="ri-hotel-bed-line"></i>
                                <span class="link_names">Room Type</span>
                            </a>
                        </li>
                    @endcan
                    @canany(['hotel-list', 'hotel-create', 'hotel-edit', 'hotel-delete'])
                        <li class="drop-item">
                            <a href="{{ route('hotel') }}"
                                class="{{ in_array(Route::currentRoutename(), ['hotel', 'hotel.edit']) ? 'active-focus' : '' }}">
                                <i class="ri-hotel-line"></i>
                                <span class="link_names">Hotel List</span>
                            </a>
                        </li>
                    
                        <li class="drop-item">
                            <a href="{{ route('hotel.create') }}"
                                class="{{ in_array(Route::currentRouteName(), ['hotel.create']) ? 'active-focus' : '' }}">
                                <i class="ri-add-circle-line"></i>
                                <span class="link_names">Add New Hotel</span>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        

        @canany(['flight-list', 'flight-create', 'flight-edit', 'flight-delete', 'airport-list', 'airport-create', 'airport-edit', 'airport-delete', 'airlines-list', 'airlines-create', 'airlines-edit', 'airlines-delete'])
            <li>
                <a href="#" class="drop-list">
                    <div class="drop">
                        <i class="ri-menu-unfold-fill"></i>
                        <span class="link_names">Manage Flights</span>
                    </div>
                    <i class="fa-solid fa-angle-down link_names"></i>
                </a>
                <ul>
                    @canany(['flight-list', 'flight-create', 'flight-edit', 'flight-delete'])
                        <li class="drop-item">
                            <a href="{{ route('flight') }}"
                                class="{{ in_array(Route::currentRoutename(), ['flight', 'flight.create', 'flight.edit']) ? 'active-focus' : '' }}">
                                <i class="ri-flight-takeoff-line"></i>
                                <span class="link_names">Flight List
                                </span>
                            </a>
                        </li>
                    @endcan
                    @canany(['airport-list', 'airport-create', 'airport-edit', 'airport-delete'])
                        <li class="drop-item">
                            <a href="{{ route('airport') }}"
                                class="{{ in_array(Route::currentRoutename(), ['airport', 'airport.create', 'airport.edit']) ? 'active-focus' : '' }}">
                                <i class="ri-plane-line"></i>
                                <span class="link_names">AirPort
                                </span>
                            </a>
                        </li>
                    @endcan

                    @canany(['airlines-list', 'airlines-create', 'airlines-edit', 'airlines-delete'])
                        <li class="drop-item">
                            <a href="{{ route('airlines') }}"
                                class="{{ in_array(Route::currentRoutename(), ['airlines', 'airlines.create', 'airlines.edit']) ? 'active-focus' : '' }}">
                                <i class="ri-flight-takeoff-line"></i>
                                <span class="link_names">Airlines
                                </span>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan


        <li class="category-li">
            <span class="link_names">General</span>
        </li>

        @canany(['blog-list', 'blog-create', 'blog-edit', 'blog-delete', 'blog-category-list', 'blog-category-create', 'blog-category-edit', 'blog-category-delete'])
            <li>
                <a href="#" class="drop-list">
                    <div class="drop">
                        <i class="ri-menu-unfold-fill"></i>
                        <span class="link_names">Blog</span>
                    </div>
                    <i class="fa-solid fa-angle-down link_names"></i>
                </a>
                <ul>
                    @canany(['blog-category-list', 'blog-category-create', 'blog-category-edit', 'blog-category-delete'])
                        <li class="drop-item">
                            <a href="{{ route('blog-category') }}"
                                class="{{ in_array(Route::currentRoutename(), ['blog-category', 'blog-category.create', 'blog-category.edit']) ? 'active-focus' : '' }}">
                                <i class="ri-list-ordered-2"></i>
                                <span class="link_names">Blog Category
                                </span>
                            </a>
                        </li>
                    @endcan
                    @canany(['blog-list', 'blog-create', 'blog-edit', 'blog-delete'])
                        <li class="drop-item">
                            <a href="{{ route('blogs') }}"
                                class="{{ in_array(Route::currentRoutename(), ['blogs', 'blog.create', 'blog.edit']) ? 'active-focus' : '' }}">
                                <i class="ri-file-list-line"></i>
                                <span class="link_names">Blog List
                                </span>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan


        @canany(['commontype-list', 'commontype-create', 'commontype-edit', 'commontype-delete'])
            <li>
                <a href="{{ route('commontypes') }}"
                    class="{{ in_array(Route::currentRouteName(), ['commontypes', 'commontype.create', 'commontype.edit']) ? ' active-focus' : '' }}">
                    <i class="ri-function-line"></i>
                    <span class="link_names">Common Type</span>
                </a>
            </li>
        @endcan

        @canany(['website-content-list', 'website-content-create', 'website-content-edit', 'website-content-delete'])
            <li>
                <a href="{{ route('website-contents') }}"
                    class="{{ in_array(Route::currentRouteName(), ['website-contents', 'website-content.create', 'website-content.edit']) ? ' active-focus' : '' }}">
                    <i class="ri-pages-line"></i>
                    <span class="link_names">Website Content</span>
                </a>
            </li>
        @endcan

        @canany(['contact-list', 'contact-delete'])
            <li>
                <a href="{{ route('message') }}"
                    class="{{ in_array(Route::currentRouteName(), ['message']) ? 'active-focus' : '' }}">
                    <i class="ri-mail-open-line"></i>
                    <span class="link_names">Contact Message</span>
                </a>
            </li>
        @endcan



        @canany(['user-list', 'user-create', 'user-edit', 'user-delete', 'role-list', 'role-create', 'role-edit',
            'role-delete'])
            <li class="category-li">
                <span class="link_names">Users</span>
            </li>
        @endcan
        @canany(['user-list', 'user-create', 'user-edit', 'user-delete'])
            <li class="drop-item">
                <a href="{{ route('users') }}"
                    class="{{ in_array(Route::currentRouteName(), ['users', 'user.create', 'user.edit']) ? 'active-focus' : '' }}">
                    <i class="ri-user-3-line"></i>
                    <span class="link_names">User List</span>
                </a>
            </li>
        @endcan
        @canany(['role-list', 'role-create', 'role-edit', 'role-delete'])
            <li class="drop-item">
                <a href="{{ route('role.index') }}"
                    class="{{ in_array(Route::currentRouteName(), ['role.index', 'role.create', 'role.edit']) ? 'active-focus' : '' }}">
                    <i class="ri-shield-user-line"></i>
                    <span class="link_names">Role</span>
                </a>
            </li>


            <li class="drop-item">
                <a href="{{ route('assignrole.index') }}"
                    class="{{ in_array(Route::currentRouteName(), ['assignrole.index', 'assignrole.edit']) ? 'active-focus' : '' }}">
                    <i class="ri-user-settings-line"></i>
                    <span class="link_names">Assign Role</span>
                </a>
                <span class="tooltip">Assign Role</span>
            </li>
        @endcan
    </ul>

    <div class="profile_content">
        <div class="profile">
            <div class="profile_details">

                @if (Auth::user()->image)
                    <img id="sidebarImageDB" src="{{ asset(Auth::user()->image) }}" alt="img" width="30"
                        height="30" class="rounded-circle">
                @else
                    <i class="ri-user-3-line profile-icon"></i>
                @endif

                <div class="name_job">
                    <div class="name">{{ Auth::user()->name }}</div>
                    <div class="job">{{ Auth::user()->designation }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="{{ route('logout') }}" class="d-flex"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="ri-logout-box-r-line" id="log_out"></i>
                </a>
            </form>
        </div>
    </div>
</div>
