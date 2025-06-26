@extends('admin.app')

@section('title')
    Dashboard
@endsection


@push('custom-style')
   @vite(['resources/scss/admin/settings.scss'])
@endpush

@section('content')
    <div class="container-fluid my-3">
        <div class="title">
            <h1>General Settings</h1>
        </div>
        <div class="row row-cols-xxl-6 row-cols-lg-5 row-cols-md-4 row-cols-sm-3 row-cols-1 g-4 settings-wrapper">
            @canany(['commontype-list', 'commontype-create', 'commontype-edit', 'commontype-delete'])
                <div class="col single-settings">
                    <a href="{{ route('commontypes') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/menu-fill.svg') }}" alt="">
                            </div>
                            <h5>Common Type</h5>
                        </div>
                    </a>
                </div>
            @endcan
        </div>


        <div class="title">
            <h1>Location Config</h1>
        </div>
        <div class="row row-cols-xxl-6 row-cols-lg-5 row-cols-md-4 row-cols-sm-3 row-cols-1 g-4 settings-wrapper">
            @canany(['country-list'])
                <div class="col single-settings">
                    <a href="{{ route('countries') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/map-2-line.svg') }}" alt="">
                            </div>
                            <h5>Country</h5>
                        </div>
                    </a>
                </div>
            @endcan
            @canany(['city-list', 'city-create', 'city-edit', 'city-delete'])
                <div class="col single-settings">
                    <a href="{{ route('city') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/building-4-line.svg') }}" alt="">
                            </div>
                            <h5>City</h5>
                        </div>
                    </a>
                </div>
            @endcan
            @canany(['place-list', 'place-create', 'place-edit', 'place-delete'])
                <div class="col single-settings">
                    <a href="{{ route('place') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/map-pin-line.svg') }}" alt="">
                            </div>
                            <h5>Place</h5>
                        </div>
                    </a>
                </div>
            @endcan

            @canany(['hotel-list', 'hotel-create', 'hotel-edit', 'hotel-delete'])
                <div class="col single-settings">
                    <a href="{{ route('hotel') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/hotel-line.svg') }}" alt="">
                            </div>
                            <h5>Hotel</h5>
                        </div>
                    </a>
                </div>
            @endcan

            @canany(['room_type-list', 'room_type-create', 'room_type-edit', 'room_type-delete'])
                <div class="col single-settings">
                    <a href="{{ route('room_type') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/community-line.svg') }}" alt="">
                            </div>
                            <h5>Room Type</h5>
                        </div>
                    </a>
                </div>
            @endcan


        </div>

        <div class="title">
            <h1>Employee Config</h1>
        </div>
        <div class="row row-cols-xxl-6 row-cols-lg-5 row-cols-md-4 row-cols-sm-3 row-cols-1 g-4 settings-wrapper">
            @canany(['department-list', 'department-create', 'department-edit', 'department-delete'])
                <div class="col single-settings">
                    <a href="{{ route('department') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/building-line.svg') }}" alt="">
                            </div>
                            <h5>Department</h5>
                        </div>
                    </a>
                </div>
            @endcan

            @canany(['designation-list', 'designation-create', 'designation-edit', 'designation-delete'])
                <div class="col single-settings">
                    <a href="{{ route('designation') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/user-2-line.svg') }}" alt="">
                            </div>
                            <h5>Designation</h5>
                        </div>
                    </a>
                </div>
            @endcan
            @canany(['employee-list', 'employee-create', 'employee-edit', 'employee-delete'])
                <div class="col single-settings">
                    <a href="{{ route('employee') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/presentation-fill.svg') }}" alt="">
                            </div>
                            <h5>Employee</h5>
                        </div>
                    </a>
                </div>
            @endcan
        </div>


        <div class="title">
            <h1>Account And Expense Config</h1>
        </div>
        <div class="row row-cols-xxl-6 row-cols-lg-5 row-cols-md-4 row-cols-sm-3 row-cols-1 g-4 settings-wrapper">

            @canany(['expense-category-list', 'expense-category-create', 'expense-category-edit', 'expense-category-delete'])
                <div class="col single-settings">
                    <a href="{{ route('expense-category') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/coins-line.svg') }}" alt="">
                            </div>
                            <h5>Expense Category</h5>
                        </div>
                    </a>
                </div>
            @endcan
            @canany(['expense-list', 'expense-create', 'expense-edit', 'expense-delete'])
                <div class="col single-settings">
                    <a href="{{ route('expense') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/money-dollar-circle-line.svg') }}" alt="">
                            </div>
                            <h5>Expense</h5>
                        </div>
                    </a>
                </div>
            @endcan
            @canany(['payment_method-list', 'payment_method-create', 'payment_method-edit', 'payment_method-delete'])
                <div class="col single-settings">
                    <a href="{{ route('payment_method') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/secure-payment-line.svg') }}" alt="">
                            </div>
                            <h5>Payment Method</h5>
                        </div>
                    </a>
                </div>
            @endcan
            @canany(['payment_account-list', 'payment_account-create', 'payment_account-edit', 'payment_account-delete'])
                <div class="col single-settings">
                    <a href="{{ route('payment_account') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/bank-line.svg') }}" alt="">
                            </div>
                            <h5>Payment Account</h5>
                        </div>
                    </a>
                </div>
            @endcan

        </div>


        <div class="title">
            <h1>Other Config</h1>
        </div>
        <div class="row row-cols-xxl-6 row-cols-lg-5 row-cols-md-4 row-cols-sm-3 row-cols-1 g-4 settings-wrapper">
            @canany(['airport-list', 'airport-create', 'airport-edit', 'airport-delete'])
                <div class="col single-settings">
                    <a href="{{ route('airport') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/plane-line.svg') }}" alt="">
                            </div>
                            <h5>Airport</h5>
                        </div>
                    </a>
                </div>
            @endcan
            @canany(['airlines-list', 'airlines-create', 'airlines-edit', 'airlines-delete'])
                <div class="col single-settings">
                    <a href="{{ route('airlines') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/flight-takeoff-line.svg') }}" alt="">
                            </div>
                            <h5>Airlines</h5>
                        </div>
                    </a>
                </div>
            @endcan
            @canany(['flight-list', 'flight-create', 'flight-edit', 'flight-delete'])
                <div class="col single-settings">
                    <a href="{{ route('flight') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/send-plane-fill.svg') }}" alt="">
                            </div>
                            <h5>Flight</h5>
                        </div>
                    </a>
                </div>
            @endcan

            @canany(['transport_type-list', 'transport_type-create', 'transport_type-edit', 'transport_type-delete'])
                <div class="col single-settings">
                    <a href="{{ route('transport_type') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/caravan-line.svg') }}" alt="">
                            </div>
                            <h5>Transport Type</h5>
                        </div>
                    </a>
                </div>
            @endcan
            @canany(['group-list', 'group-create', 'group-edit', 'group-delete'])
                <div class="col single-settings">
                    <a href="{{ route('group') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/group-line.svg') }}" alt="">
                            </div>
                            <h5>Group</h5>
                        </div>
                    </a>
                </div>
            @endcan
            @canany(['agency-list', 'agency-create', 'agency-edit', 'agency-delete'])
                <div class="col single-settings">
                    <a href="{{ route('agency') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/group-2-line.svg') }}" alt="">
                            </div>
                            <h5>Agency</h5>
                        </div>
                    </a>
                </div>
            @endcan
            @canany(['company-list', 'company-create', 'company-edit', 'company-delete'])
                <div class="col single-settings">
                    <a href="{{ route('company') }}">
                        <div class="overlay"></div>
                        <div class="text-content">
                            <div class="image-bg">
                                <img src="{{ asset('images/admin/icon/building-4-line.svg') }}" alt="">
                            </div>
                            <h5>Company</h5>
                        </div>
                    </a>
                </div>
            @endcan

        </div>

    </div>
@endsection

@push('custom-scripts')


@endpush
