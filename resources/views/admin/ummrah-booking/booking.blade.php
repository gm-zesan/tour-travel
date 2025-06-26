@extends('admin.app')
@section('title')
    Booking
@endsection


@push('custom-style')
    @vite(['resources/scss/admin/booking.scss'])
    <style>
        .error_msg {
            font-size: 12px;
            font-weight: 500;
            color: #dc3545;
            margin-top: -7px;
        }
    </style>
@endpush



@section('content')
    <div class="container-fluid my-4">
        <form action="{{ route('umrah_booking.store') }}" method="POST" autocomplete="off">
            @csrf
            <div class="row g-4">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Booking</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('dashboard') }}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('umrah_booking.list') }}">Service</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> New Booking</li>
                                    </ol>
                                </nav>
                            </div>
                            <a role="button" class="add-new" onclick="loadSummaryData('package')">Load Data<i class="ms-1 ri-restart-line"></i></a>
                        </div>

                        <div class="card-body p-0">
                            <ul class="nav nav-tabs">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#general"><span class="icon"><i
                                                class="ri-information-line"></i></span>General</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#biller"><span class="icon"><i
                                                class="ri-information-line"></i></span>Biller</a>
                                </li>
                                <li class="nav-item d-none" id="visaTab">
                                    <a class="nav-link" data-bs-toggle="tab" href="#visa"><span class="icon"><i
                                                class="ri-visa-fill"></i></span>Visa</a>
                                </li>
                                <li class="nav-item d-none" id="ticketTab">
                                    <a class="nav-link" data-bs-toggle="tab" href="#ticket"><span class="icon"><i
                                                class="ri-ticket-2-line"></i></span>Air Ticket</a>
                                </li>
                                <li class="nav-item d-none" id="hotelTab">
                                    <a class="nav-link" data-bs-toggle="tab" href="#hotel"><span class="icon"><i
                                                class="ri-hotel-line"></i></span>Hotel</a>
                                </li>
                                <li class="nav-item d-none" id="transportTab">
                                    <a class="nav-link" data-bs-toggle="tab" href="#transport"><span class="icon"><i
                                                class="ri-caravan-line"></i></span>Transport</a>
                                </li>
                                
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" role="tabpanel" id="general">
                                    <div class="general-wrapper">
                                        <div class="row">
                                            <div class="col-xl-6 col-12">
                                                <label for="" class="custom-label">Source</label>
                                                <input type="text" class="form-control custom-input" name="source"
                                                    placeholder="Enter Source" value="{{ old('source') }}">
                                                @if ($errors->has('source'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('source') }}
                                                    </div>
                                                @endif
                                            </div>


                                            <div class="col-xl-6 col-12">
                                                <label for="service_id" class="custom-label">Agent Name</label>
                                                <select class="form-select custom-input single-select2" name="agent_id">
                                                    <option disabled selected>Select Agent</option>
                                                    @foreach ($agents as $agent)
                                                        <option value="{{ $agent->id }}"
                                                            {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                                                            {{ $agent->contactBook->first_name }}
                                                            {{ $agent->contactBook->last_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>


                                            <div class="col-xl-6 col-12">
                                                <label for="package_id" class="custom-label">Package <span>*</span></label>
                                                <select class="form-select custom-input single-select2" name="package_id"
                                                    id="package_id">
                                                    <option disabled selected>Select Package</option>
                                                    @foreach ($packages as $package)
                                                        <option value="{{ $package->id }}"
                                                            data-price="{{ $package->price }}" data-visa="{{ $package->visa_service }}" data-ticket="{{ $package->ticket_service }}" data-hotel="{{ $package->hotel_service }}" data-transport="{{ $package->transport_service }}"
                                                            {{ old('package_id') == $package->id ? 'selected' : '' }}>
                                                            {{ $package->name }} -
                                                            {{ \Carbon\Carbon::parse($package->start_date)->format('d F, Y') }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('package_id'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('package_id') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-xl-6 col-12">
                                                <label for="booking_person_count" class="custom-label">Total Person Count</label>
                                                <input type="number" class="form-control custom-input" name="booking_person_count"
                                                    placeholder="Enter Total Person Count" value="{{ old('booking_person_count') }}">
                                                @if ($errors->has('booking_person_count'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('booking_person_count') }}
                                                    </div>
                                                @endif
                                            </div>


                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" role="tabpanel" id="biller">
                                    <div class="row">
                                        <div class="col-xxl-6 col-xl-8 col-12 mx-auto">
                                            <label for="client_id" class="custom-label">Select Biller from contact
                                                book</label>
                                            <select class="form-select custom-input single-select2" name="client_id"
                                                onchange="getBillerInfo(this.value)">
                                                <option selected disabled>Select Biller</option>
                                                <option value="reset">Reset</option>
                                                @foreach ($allPerson as $person)
                                                    <option value="{{ $person->id }}">
                                                        {{ $person->first_name . ' ' . $person->last_name }}
                                                        ({{ $person->type ?? 'N / A' }}{{ !empty($person->phone_no) ? ' - ' . $person->phone_no : '' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('client_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('client_id') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="" class="custom-label">Biller First Name</label>
                                            <input type="text" class="form-control custom-input" name="first_name"
                                                placeholder="Enter Biller First Name" value="{{ old('first_name') }}">
                                            @if ($errors->has('first_name'))
                                                <div class="error_msg">
                                                    {{ $errors->first('first_name') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="" class="custom-label">Biller Last Name</label>
                                            <input type="text" class="form-control custom-input" name="last_name"
                                                placeholder="Enter Biller Last Name" value="{{ old('last_name') }}">
                                            @if ($errors->has('last_name'))
                                                <div class="error_msg">
                                                    {{ $errors->first('last_name') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="client_type_id" class="custom-label">Biller Type
                                                <span>*</span></label>
                                            <select class="form-select custom-input single-select2" name="client_type_id">
                                                @foreach ($clientTypes as $clientType)
                                                    <option value="{{ $clientType->id }}"
                                                        {{ old('client_type_id') == $clientType->id ? 'selected' : '' }}>
                                                        {{ $clientType->name }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('client_type_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('client_type_id') }}
                                                </div>
                                            @endif
                                        </div>



                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="service_id" class="custom-label">Biller Email</label>
                                            <input type="email" class="form-control custom-input" name="email"
                                                placeholder="Enter Biller Email" value="{{ old('email') }}">
                                            @if ($errors->has('email'))
                                                <div class="error_msg">
                                                    {{ $errors->first('email') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="package_id" class="custom-label">Biller Phone
                                                <span>*</span></label>
                                            <input type="tel" class="form-control custom-input"
                                                pattern="\+?[0-9]{1,15}" name="phone_no" placeholder="Enter Biller Phone"
                                                value="{{ old('phone_no') }}">
                                            @if ($errors->has('phone_no'))
                                                <div class="error_msg">
                                                    {{ $errors->first('phone_no') }}
                                                </div>
                                            @endif
                                        </div>



                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="service_id" class="custom-label">Gender</label>
                                            <select class="form-select custom-input single-select2" name="gender">
                                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>
                                                    Male</option>
                                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>
                                                    Female</option>
                                                <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>
                                                    Other</option>
                                            </select>
                                            @if ($errors->has('gender'))
                                                <div class="error_msg">
                                                    {{ $errors->first('gender') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-xxl-4 col-xl-6 col-12 nid">
                                            <label for="service_id" class="custom-label">Biller National Id</label>
                                            <input type="text" class="form-control custom-input" name="nid"
                                                placeholder="Enter Biller National Id" value="{{ old('nid') }}">
                                            @if ($errors->has('nid'))
                                                <div class="error_msg">
                                                    {{ $errors->first('nid') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-xxl-4 col-xl-6 col-12 license">
                                            <label for="package_id" class="custom-label">Biller Trade License</label>
                                            <input type="text" class="form-control custom-input" name="trade_license"
                                                placeholder="Enter Biller Trade License"
                                                value="{{ old('trade_license') }}">
                                            @if ($errors->has('trade_license'))
                                                <div class="error_msg">
                                                    {{ $errors->first('trade_license') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-12">
                                            <label for="address" class="custom-label">Address</label>
                                            <textarea class="form-control custom-input" rows="5" name="address" placeholder="Address"></textarea>
                                            @if ($errors->has('address'))
                                                <div class="error_msg">
                                                    {{ $errors->first('address') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>


                                <div class="tab-pane fade" role="tabpanel" id="visa">
                                    <div class="row">
                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="country_id" class="custom-label">Country</label>
                                            <p class="fake-input" id="country_id"></p>
                                        </div>
                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="visa_type" class="custom-label">Visa Type</label>
                                            <p class="fake-input" id="visa_type"></p>
                                        </div>

                                        <div class="col-12">
                                            <label for="visa_description" class="custom-label">Description</label>
                                            <p class="fake-textarea" id="visa_description"></p>
                                        </div>

                                    </div>
                                </div>


                                <div class="tab-pane fade" role="tabpanel" id="ticket">
                                    <div class="row singleTicket">
                                        <div class="col-12">
                                            <div class="box_title">Departure</div>
                                        </div>
                                        <div class="col-xl-6 col-12">
                                            <label for="dep_flight_type" class="custom-label">Flight Type</label>
                                            <p class="fake-input" id="dep_flight_type"></p>
                                        </div>
                                        <div class="col-xl-6 col-12">
                                            <label for="dep_ticket_type" class="custom-label">Ticket Type</label>
                                            <p class="fake-input" id="dep_ticket_type"></p>
                                        </div>

                                        <div class="col-xl-6 col-12">
                                            <label for="dep_from" class="custom-label">From</label>
                                            <p class="fake-input" id="dep_from"></p>
                                        </div>

                                        <div class="col-xl-6 col-12">
                                            <label for="dep_to" class="custom-label">To</label>
                                            <p class="fake-input" id="dep_to"></p>
                                        </div>

                                        <div class="col-12">
                                            <label for="dep_airline" class="custom-label">Airline</label>
                                            <p class="fake-input" id="dep_airline"></p>
                                        </div>
                                    </div>
                                    <div class="row singleTicket">
                                        <div class="col-12">
                                            <div class="d-flex align-items-center">
                                                <div class="box_title">Arrival</div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-12">
                                            <label for="arri_flight_type" class="custom-label">Flight Type</label>
                                            <p class="fake-input" id="arri_flight_type"></p>
                                        </div>
                                        <div class="col-xl-6 col-12">
                                            <label for="arri_ticket_type" class="custom-label">Ticket Type</label>
                                            <p class="fake-input" id="arri_ticket_type"></p>
                                        </div>

                                        <div class="col-xl-6 col-12">
                                            <label for="arri_from" class="custom-label">From</label>
                                            <p class="fake-input" id="arri_from"></p>
                                        </div>

                                        <div class="col-xl-6 col-12">
                                            <label for="arri_to" class="custom-label">To</label>
                                            <p class="fake-input" id="arri_to"></p>
                                        </div>

                                        <div class="col-12">
                                            <label for="arri_airline" class="custom-label">Airline</label>
                                            <p class="fake-input" id="arri_airline"></p>
                                        </div>
                                    </div>
                                    <div class="row">

                                        {{-- description --}}
                                        <div class="col-12">
                                            <label for="ticket_description" class="custom-label">Description</label>
                                            <p class="fake-textarea" id="ticket_description"></p>
                                        </div>
                                    </div>
                                </div>


                                <div class="tab-pane fade" role="tabpanel" id="hotel">
                                    <div class="row single_hotel">
                                        <div class="col-12">
                                            <div class="box_title">Hotel Makkah</div>
                                        </div>

                                        <div class="col-xl-6 col-12">
                                            <label for="hotel_id" class="custom-label">Hotel</label>
                                            <p class="fake-input" id="makkah_hotel_id"></p>
                                        </div>

                                        <div class="col-xl-6 col-12">
                                            <label for="name" class="custom-label">Room Type</label>
                                            <p class="fake-input" id="makkah_room_type_id"></p>
                                        </div>


                                        <div class="col-xl-6 col-12">
                                            <label for="room_no" class="custom-label">Room No</label>
                                            <input type="text" class="form-control custom-input" name="makkah_room_no"
                                                placeholder="Enter Room No" value="{{ old('makkah_room_no') }}">
                                        </div>

                                        <div class="col-xl-6 col-12">
                                            <label for="person_per_room" class="custom-label">Person Per Room</label>
                                            <p class="fake-input" id="makkah_person_count"></p>
                                        </div>
                                    </div>
                                    <div class="row single_hotel">
                                        <div class="col-12">
                                            <div class="box_title">Hotel Madinah</div>
                                        </div>
                                        <div class="col-xl-6 col-12">
                                            <label for="hotel_id" class="custom-label">Hotel</label>
                                            <p class="fake-input" id="madinah_hotel_id"></p>
                                        </div>

                                        <div class="col-xl-6 col-12">
                                            <label for="name" class="custom-label">Room Type</label>
                                            <p class="fake-input" id="madinah_room_type_id"></p>
                                        </div>

                                        <div class="col-xl-6 col-12">
                                            <label for="room_no" class="custom-label">Room No</label>
                                            <input type="text" class="form-control custom-input"
                                                name="madinah_room_no" placeholder="Enter Room No"
                                                value="{{ old('madinah_room_no') }}">
                                        </div>



                                        <div class="col-xl-6 col-12">
                                            <label for="person_per_room" class="custom-label">Person Per Room</label>
                                            <p class="fake-input" id="madinah_person_count"></p>
                                        </div>

                                    </div>
                                    <div class="row">
                                        {{-- description --}}
                                        <div class="col-12">
                                            <label for="hotel_description" class="custom-label">Description</label>
                                            <p class="fake-textarea" id="hotel_description"></p>
                                        </div>
                                    </div>
                                </div>


                                <div class="tab-pane fade" role="tabpanel" id="transport">
                                    <div class="wrapper_transport">
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-4">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Action</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <button type="submit" class="btn submit-button">Book
                                                <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                                </span>
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{ route('umrah_booking.list') }}"
                                                class="btn leave-button">Leave</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Summary</div>
                                </div>
                                <div class="custom-form card-body summary-section scrollbar">
                                    <div class="row general-title">
                                        <div class="col-12">
                                            <p class="d-none" id="sourceDetails">Source : <span id="setSource">--</span></p>
                                            <p class="d-none" id="agentDetails">Agent : <span id="setAgent">--</span></p>
                                            <p>Package : <span id="setPackage">--</span></p>
                                            <p class="d-none" id="visaDetails">Visa : <span id="setVisa">--</span></p>
                                            <input type="hidden" id="getCurrrencyCode" value="{{ $currency }}">
                                            <p class="pay_amount">Total Payable : <span id="setPayable">--</span></p>
                                        </div>
                                    </div>
                                    <div class="row details">
                                        <p class="box-title">Biller Information</p>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Biller Name : </strong>
                                            <p id="bName">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Biller Email : </strong>
                                            <p id="bEmail">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Biller Phone : </strong>
                                            <p id="bPhone">--</p>
                                        </div>
                                    </div>

                                    <div class="row details d-none" id="ticketDetails">
                                        <p class="box-title">Ticket Information</p>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Departure Flight Type : </strong>
                                            <p id="depFlightType">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Departure Ticket Type : </strong>
                                            <p id="depTicketType">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong style="min-width: 106px;">Departure From : </strong>
                                            <p id="depFrom">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong style="min-width: 90px;">Departure To : </strong>
                                            <p id="depTo">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong style="min-width: 115px;">Departure Airline : </strong>
                                            <p id="depAirline">--</p>
                                        </div>
                                        <hr>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Arrival Flight Type : </strong>
                                            <p id="arriFlightType">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Arrival Ticket Type : </strong>
                                            <p id="arriTicketType">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong style="min-width: 85px;">Arrival From : </strong>
                                            <p id="arriFrom">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong style="min-width: 68px;">Arrival To : </strong>
                                            <p id="arriTo">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong style="min-width: 95px;">Arrival Airline : </strong>
                                            <p id="arriAirline">--</p>
                                        </div>
                                    </div>

                                    <div class="row details d-none" id="hotelDetails">
                                        <p class="box-title">Hotel Information</p>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Hotel Makkah : </strong>
                                            <p id="makkahHotelName">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Room Type : </strong>
                                            <p id="makkahRoomType">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Room Number : </strong>
                                            <p id="makkahRoomNumber">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Person Per Room : </strong>
                                            <p id="makkahPersonPerRoom">--</p>
                                        </div>
                                        <hr>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Hotel Madinah : </strong>
                                            <p id="madinahHotelName">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Room Type : </strong>
                                            <p id="madinahRoomType">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Room Number : </strong>
                                            <p id="madinahRoomNumber">--</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Person Per Room : </strong>
                                            <p id="madinahPersonPerRoom">--</p>
                                        </div>
                                    </div>

                                    <div class="row details d-none" id="transportDetails">
                                        <p class="box-title">Transport Information</p>
                                        <div class="col-12 single-details-wrap"></div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Transport seat modal --}}
    <div class="modal fade" id="seat_number_modal" tabindex="-1" aria-labelledby="seat_number_modalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="seat_number_modalLabel"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="seat-form">
                        <input type="hidden" id="seat_number_modalCounter">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="seat-layout">
                                    <!-- Seat layout will be dynamically generated here -->
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="seat-legend mt-5">
                                    <div class="seat-legend-item">
                                        <div class="seat-legend-text">Total Seat</div>
                                        <div class="seat-legend-count" id="total"></div>
                                    </div>
                                    <div class="seat-legend-item">
                                        <div class="seat-legend-text">Available</div>
                                        <div class="seat-legend-count" id="available"></div>
                                    </div>
                                    <div class="seat-legend-item">
                                        <div class="seat-legend-text">Booked</div>
                                        <div class="seat-legend-count" id="booked"></div>
                                    </div>
                                    <div class="seat-legend-item">
                                        <div class="seat-legend-text">Selected</div>
                                        <div class="seat-legend-count" id="selected"></div>
                                    </div>

                                    <div class="seat-legend-item">
                                        <div class="seat-legend-text">Hold</div>
                                        <div class="seat-legend-count" id="hold"></div>
                                    </div>
                                </div>
                                <hr>
                                <div class="seat-legend">
                                    <div class="seat-legend-item">
                                        <div class="seat-legend-text">Available</div>
                                        <div class="seat-legend-color" style="background-color: #f0f0f0;"></div>
                                    </div>
                                    <div class="seat-legend-item">
                                        <div class="seat-legend-text">Booked</div>
                                        <div class="seat-legend-color" style="background-color: #FF0000;"></div>
                                    </div>
                                    <div class="seat-legend-item">
                                        <div class="seat-legend-text">Selected</div>
                                        <div class="seat-legend-color" style="background-color: #5adf73;"></div>
                                    </div>

                                    <div class="seat-legend-item">
                                        <div class="seat-legend-text">Hold</div>
                                        <div class="seat-legend-color" style="background-color: #ffc107;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Close</button>
                    <a role="button" class="btn btn-save" onclick="getSeatInfo(this)">Done</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('custom-scripts')
    <script>
        $('.submit-button').click(function() {
            $(this).css('opacity', '1');
            $(this).find('.spinner-border').removeClass('d-none');
            $(this).attr('disabled', true);
            $(this).closest('form').submit();
        });

        $(document).ready(function() {
            $('.single-select2').select2();
        });
    </script>

    {{-- all urls --}}
    <script>
        var getAllServiceByPackageUrl = "{{ route('get-all-service-by-package') }}";
        var getBillerInfoUrl = "{{ route('get.biller.info') }}";
        var getTransportSeatInfoUrl = "{{ route('get-transport-seat-info') }}";
    </script>

    
    <script src="{{ asset('admin/js/booking.js') }}"></script>
@endpush
