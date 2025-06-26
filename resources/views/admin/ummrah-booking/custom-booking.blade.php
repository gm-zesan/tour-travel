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
        
        .multi-select2 + .select2-container .select2-search__field::placeholder {
            font-size: 13px;
        }
        .multiple-select2 + .select2-container .select2-search__field::placeholder {
            font-size: 13px;
        }
        .multi-select2 + .select2-container .select2-selection--multiple {
            min-height: 28px;
            height: auto !important;
        }
        .multiple-select2 + .select2-container .select2-selection--multiple {
            min-height: 28px;
            height: auto !important;
        }
        .multi-select2
            + .select2-container--default
            .select2-selection--multiple
            .select2-selection__choice {
            margin-top: 0px;
            max-height: 100%;
            min-height: 22px;
            line-height: 1;
        }
        .multi-select2
            + .select2-container
            .select2-search--inline
            .select2-search__field {
            height: 19px;
        }
    </style>
@endpush



@section('content')
    <div class="container-fluid my-4">
        <form action="{{ route('custom_booking.store') }}" method="POST" autocomplete="off">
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
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('umrah_booking.list')}}">Service</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> New Booking</li>
                                    </ol>
                                </nav>
                            </div>
                            <a role="button" class="add-new" onclick="loadSummaryData('custom')">Load Data<i class="ms-1 ri-restart-line"></i></a>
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
                                    <a class="nav-link" data-bs-toggle="tab" href="#visa"><span class="icon"><i class="ri-visa-fill"></i></span>Visa</a>
                                </li>
                                <li class="nav-item d-none" id="ticketTab">
                                    <a class="nav-link" data-bs-toggle="tab" href="#ticket"><span
                                            class="icon"><i class="ri-ticket-2-line"></i></span>Air Ticket</a>
                                </li>
                                <li class="nav-item d-none" id="hotelTab">
                                    <a class="nav-link" data-bs-toggle="tab" href="#hotel"><span
                                            class="icon"><i class="ri-hotel-line"></i></span>Hotel</a>
                                </li>
                                <li class="nav-item d-none" id="transportTab">
                                    <a class="nav-link" data-bs-toggle="tab" href="#transport"><span
                                            class="icon"><i class="ri-caravan-line"></i></span>Transport</a>
                                </li>

                                <li class="nav-item d-none" id="otherServicesTab">
                                    <a class="nav-link" data-bs-toggle="tab" aria-current="page"
                                        href="#other_services">
                                        <span class="icon"><i class="ri-bill-line"></i></span>Other Service
                                    </a>
                                </li>
                            </ul>
                            
                            <div class="tab-content">
                                <div class="tab-pane fade show active" role="tabpanel" id="general">
                                    <div class="general-wrapper">
                                        <div class="row">
                                            <div class="col-xxl-3 col-xl-6 col-12">
                                                <label for="" class="custom-label">Source</label>
                                                <input type="text" class="form-control custom-input" name="source" placeholder="Enter Source" value="{{ old('source') }}">
                                                @if($errors->has('source'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('source') }}
                                                    </div>
                                                @endif
                                            </div>


                                            <div class="col-xxl-3 col-xl-6 col-12">
                                                <label for="service_id" class="custom-label">Agent Name</label>
                                                <select class="form-select custom-input single-select2" name="agent_id">
                                                    <option disabled selected>Select Agent</option>
                                                    @foreach ($agents as $agent)
                                                        <option value="{{ $agent->id }}"
                                                            {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                                                            {{ $agent->contactBook->first_name }}
                                                            {{ $agent->contactBook->last_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12 checkbox-group">
                                                <div class="checkbox">
                                                    <label class="checkbox-wrapper">
                                                        <input type="checkbox" name="visa_service" class="checkbox-input" data-id="visa"/>
                                                        <span class="checkbox-tile">
                                                            <span class="checkbox-icon">
                                                                <img src="{{ asset('images/admin/visa.jpg') }}" alt="">
                                                            </span>
                                                            <span class="checkbox-label">Visa</span>
                                                        </span>
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label class="checkbox-wrapper">
                                                        <input type="checkbox" name="ticket_service" class="checkbox-input" data-id="ticket"/>
                                                        <span class="checkbox-tile">
                                                            <span class="checkbox-icon">
                                                                <img src="{{ asset('images/admin/ticket.jpg') }}" alt="">
                                                            </span>
                                                            <span class="checkbox-label">Air Ticket</span>
                                                        </span>
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label class="checkbox-wrapper">
                                                        <input type="checkbox" name="hotel_service" class="checkbox-input" data-id="hotel"/>
                                                        <span class="checkbox-tile">
                                                            <span class="checkbox-icon">
                                                                <img src="{{ asset('images/admin/hotel.jpg') }}" alt="">
                                                            </span>
                                                            <span class="checkbox-label">Hotel</span>
                                                        </span>
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label class="checkbox-wrapper">
                                                        <input type="checkbox" name="transport_service" class="checkbox-input" data-id="transport"/>
                                                        <span class="checkbox-tile">
                                                            <span class="checkbox-icon">
                                                                <img src="{{ asset('images/admin/transport.jpg') }}" alt="">
                                                            </span>
                                                            <span class="checkbox-label">Transport</span>
                                                        </span>
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label class="checkbox-wrapper">
                                                        <input type="checkbox" name="other_service" class="checkbox-input" data-id="otherServices"/>
                                                        <span class="checkbox-tile">
                                                            <span class="checkbox-icon">
                                                                <img src="{{ asset('images/admin/other-service.jpg') }}" alt="">
                                                            </span>
                                                            <span class="checkbox-label">Other</span>
                                                        </span>
                                                    </label>
                                                </div>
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
                                                <option value="Oother" {{ old('gender') == 'Oother' ? 'selected' : '' }}>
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
                                        <div class="col-xxl-3 col-xl-6 col-12">
                                            <label for="country_id" class="custom-label">Country</label>
                                            <select class="form-select custom-input single-select2" name="country_id">
                                                <option selected disabled>Select Country</option>
                                                @foreach ($countries as $country)
                                                    <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                                @endforeach

                                            </select>
                                            @if($errors->has('country_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('country_id') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-xxl-3 col-xl-6 col-12">
                                            <label for="visa_type" class="custom-label">Visa Type</label>
                                            <select class="form-select custom-input single-select2" name="visa_type">
                                                <option selected disabled>Select Visa Type</option>
                                                <option value="Employment Visa" {{ old('visa_type') == 'Employment Visa' ? 'selected' : '' }}>Employment Visa</option>
                                                <option value="Work Visa" {{ old('visa_type') == 'Work Visa' ? 'selected' : '' }}>Work Visa</option>
                                                <option value="Student Visa" {{ old('visa_type') == 'Student Visa' ? 'selected' : '' }}>Student Visa</option>
                                                <option value="Immigrant Visa" {{ old('visa_type') == 'Immigrant Visa' ? 'selected' : '' }}>Immigrant Visa</option>
                                                <option value="Medical Visa" {{ old('visa_type') == 'Medical Visa' ? 'selected' : '' }}>Medical Visa</option>
                                                <option value="Residence Visa" {{ old('visa_type') == 'Residence Visa' ? 'selected' : '' }}>Residence Visa</option>
                                                <option value="Visitor Visa" {{ old('visa_type') == 'Visitor Visa' ? 'selected' : '' }}>Visitor Visa</option>
                                                <option value="Umrah Visa" {{ old('visa_type') == 'Umrah Visa' ? 'selected' : '' }}>Umrah Visa</option>
                                                <option value="Hajj Visa" {{ old('visa_type') == 'Hajj Visa' ? 'selected' : '' }}>Hajj Visa</option>
                                            </select>
                                            @if($errors->has('visa_type'))
                                                <div class="error_msg">
                                                    {{ $errors->first('visa_type') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-xxl-3 col-xl-6 col-12">
                                            <label for="visa_cost" class="custom-label">Visa Cost / Person</label>
                                            <input type="number" class="form-control custom-input" name="visa_cost" placeholder="Enter Visa Cost" value="{{ old('visa_cost') }}">
                                            @if($errors->has('visa_cost'))
                                                <div class="error_msg">
                                                    {{ $errors->first('visa_cost') }}
                                                </div>
                                            @endif
                                        </div>

                                        {{-- visa_person_count --}}
                                        <div class="col-xxl-3 col-xl-6 col-12">
                                            <label for="visa_person_count" class="custom-label">Visa Person Count</label>
                                            <input type="number" class="form-control custom-input" name="visa_person_count" placeholder="Enter Person Count" value="{{ old('visa_person_count') }}">
                                            @if($errors->has('visa_person_count'))
                                                <div class="error_msg">
                                                    {{ $errors->first('visa_person_count') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-12">
                                            <label for="visa_description" class="custom-label">Description</label>
                                            <textarea class="form-control custom-input" rows="5" name="visa_description" placeholder="Description" id="visa_description">{{ old('visa_description') }}</textarea>
                                            @if($errors->has('visa_description'))
                                                <div class="error_msg">
                                                    {{ $errors->first('visa_description') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>
                                </div>

                                <div class="tab-pane fade" role="tabpanel" id="ticket">
                                    <div class="row singleTicket">
                                        <div class="col-12">
                                            <div class="box_title">Departure</div>
                                        </div>
                                        <div class="col-xxl-6 col-xl-6 col-12">
                                            <label for="dep_flight_type" class="custom-label">Flight Type</label>
                                            <select class="form-select custom-input single-select2" name="dep_flight_type">
                                                <option selected disabled>Select Flight Type</option>
                                                <option value="Direct" {{ old('dep_flight_type') == 'Direct' ? 'selected' : '' }}>Direct</option>
                                                <option value="One Stop" {{ old('dep_flight_type') == 'One Stop' ? 'selected' : '' }}>One Stop</option>
                                                <option value="Two Stop" {{ old('dep_flight_type') == 'Two Stop' ? 'selected' : '' }}>Two Stop</option>
                                            </select>
                                            @if($errors->has('dep_flight_type'))
                                                <div class="error_msg">
                                                    {{ $errors->first('dep_flight_type') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-xxl-6 col-xl-6 col-12">
                                            <label for="dep_ticket_type" class="custom-label">Ticket Type</label>
                                            <select class="form-select custom-input single-select2" name="dep_ticket_type">
                                                <option selected disabled>Select Ticket Type</option>
                                                <option value="Economy" {{ old('dep_ticket_type') == 'Economy' ? 'selected' : '' }}>Economy</option>
                                                <option value="Business" {{ old('dep_ticket_type') == 'Business' ? 'selected' : '' }}>Business</option>
                                            </select>
                                            @if($errors->has('dep_ticket_type'))
                                                <div class="error_msg">
                                                    {{ $errors->first('dep_ticket_type') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-xxl-6 col-xl-12 col-12">
                                            <label for="dep_from" class="custom-label">From</label>
                                            <select class="form-select custom-input single-select2" name="dep_from" onchange="dynamicFiltering(this, 'depAirlines')">
                                                <option selected disabled>Select From</option>
                                                @foreach ($airports as $airport)
                                                    <option value="{{ $airport->id }}" {{ old('dep_from') == $airport->id ? 'selected' : '' }}>{{ $airport->name }}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('dep_from'))
                                                <div class="error_msg">
                                                    {{ $errors->first('dep_from') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-xxl-6 col-xl-12 col-12">
                                            <label for="dep_to" class="custom-label">To</label>
                                            <select class="form-select custom-input single-select2" name="dep_to">
                                                <option selected disabled>Select To</option>
                                                @foreach ($airports as $airport)
                                                    <option value="{{ $airport->id }}" {{ old('dep_to') == $airport->id ? 'selected' : '' }}>{{ $airport->name }}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('dep_to'))
                                                <div class="error_msg">
                                                    {{ $errors->first('dep_to') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-12">
                                            <label for="dep_airline" class="custom-label">Airline</label>
                                            <select class="form-select custom-input multiple-select2" name="dep_airline[]" multiple id="depAirlines">
                                                @foreach ($airlines as $airline)
                                                    <option value="{{ $airline->id }}" {{ in_array($airline->id, old('dep_airline', [])) ? 'selected' : '' }}>
                                                        {{ $airline->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            
                                            
                                            @if($errors->has('dep_airline'))
                                                <div class="error_msg">
                                                    {{ $errors->first('dep_airline') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row singleTicket">
                                        <div class="col-12">
                                            <div class="d-flex align-items-center">
                                                <div class="box_title">Arrival</div>
                                                <label class="lns-checkbox">
                                                    <input type="checkbox">
                                                    <span>Same as Departure</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-xl-6 col-12">
                                            <label for="arri_flight_type" class="custom-label">Flight Type</label>
                                            <select class="form-select custom-input single-select2" name="arri_flight_type">
                                                <option selected disabled>Select Flight Type</option>
                                                <option value="Direct" {{ old('arri_flight_type') == 'Direct' ? 'selected' : '' }}>Direct</option>
                                                <option value="One Stop" {{ old('arri_flight_type') == 'One Stop' ? 'selected' : '' }}>One Stop</option>
                                                <option value="Two Stop" {{ old('arri_flight_type') == 'Two Stop' ? 'selected' : '' }}>Two Stop</option>
                                            </select>
                                            @if($errors->has('arri_flight_type'))
                                                <div class="error_msg">
                                                    {{ $errors->first('arri_flight_type') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-xxl-6 col-xl-6 col-12">
                                            <label for="arri_ticket_type" class="custom-label">Ticket Type</label>
                                            <select class="form-select custom-input single-select2" name="arri_ticket_type">
                                                <option selected disabled>Select Ticket Type</option>
                                                <option value="Economy" {{ old('arri_ticket_type') == 'Economy' ? 'selected' : '' }}>Economy</option>
                                                <option value="Business" {{ old('arri_ticket_type') == 'Business' ? 'selected' : '' }}>Business</option>
                                            </select>
                                            @if($errors->has('arri_ticket_type'))
                                                <div class="error_msg">
                                                    {{ $errors->first('arri_ticket_type') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-xxl-6 col-xl-12 col-12">
                                            <label for="arri_from" class="custom-label">From</label>
                                            <select class="form-select custom-input single-select2" name="arri_from"  onchange="dynamicFiltering(this, 'arriAirlines')">
                                                <option selected disabled>Select From</option>
                                                @foreach ($airports as $airport)
                                                    <option value="{{ $airport->id }}" {{ old('arri_from') == $airport->id ? 'selected' : '' }}>{{ $airport->name }}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('arri_from'))
                                                <div class="error_msg">
                                                    {{ $errors->first('arri_from') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-xxl-6 col-xl-12 col-12">
                                            <label for="arri_to" class="custom-label">To</label>
                                            <select class="form-select custom-input single-select2" name="arri_to">
                                                <option selected disabled>Select To</option>
                                                @foreach ($airports as $airport)
                                                    <option value="{{ $airport->id }}" {{ old('arri_to') == $airport->id ? 'selected' : '' }}>{{ $airport->name }}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('arri_to'))
                                                <div class="error_msg">
                                                    {{ $errors->first('arri_to') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-12">
                                            <label for="arri_airline" class="custom-label">Airline</label>
                                            <select class="form-select custom-input multiple-select2" name="arri_airline[]" multiple id="arriAirlines">
                                                @foreach ($airlines as $airline)
                                                    <option value="{{ $airline->id }}" {{ in_array($airline->id, old('arri_airline', [])) ? 'selected' : '' }}>
                                                        {{ $airline->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            
                                            @if($errors->has('arri_airline'))
                                                <div class="error_msg">
                                                    {{ $errors->first('arri_airline') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 col-12">
                                            <label for="ticket_cost" class="custom-label">Ticket Cost / Person</label>
                                            <input type="number" class="form-control custom-input" name="ticket_cost" placeholder="Ticket Cost" id="ticket_cost" value="{{ old('ticket_cost') }}">
                                            @if($errors->has('ticket_cost'))
                                                <div class="error_msg">
                                                    {{ $errors->first('ticket_cost') }}
                                                </div>
                                            @endif
                                        </div>

                                        {{-- ticket_person_count --}}
                                        <div class="col-md-6 col-12">
                                            <label for="ticket_person_count" class="custom-label">Ticket Person Count</label>
                                            <input type="number" class="form-control custom-input" name="ticket_person_count" placeholder="Ticket Person Count" value="{{ old('ticket_person_count') }}">
                                            @if($errors->has('ticket_person_count'))
                                                <div class="error_msg">
                                                    {{ $errors->first('ticket_person_count') }}
                                                </div>
                                            @endif
                                        </div>

                                        {{-- description --}}
                                        <div class="col-12">
                                            <label for="ticket_description" class="custom-label">Description</label>
                                            <textarea class="form-control custom-input" rows="5" name="ticket_description" placeholder="Description" id="ticket_description">{{ old('ticket_description') }}</textarea>
                                            @if($errors->has('ticket_description'))
                                                <div class="error_msg">
                                                    {{ $errors->first('ticket_description') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" role="tabpanel" id="hotel">
                                    <div class="wrapper_hotel">
                                        <div class="row single_hotel" id="hotel1">
                                            <div class="col-12">
                                                <div class="box_title">Hotel 1</div>
                                            </div>

                                            <div class="col-xxl-3 col-xl-6 col-12">
                                                <label for="location_id" class="custom-label">Location</label>
                                                <select name="location_id[]" class="form-select custom-select single-select2" onchange="dynamicFiltering(this, 'hotels1')">
                                                    <option selected disabled>-- Select Location --</option>
                                                    @foreach ($locations as $location)
                                                        <option value="{{ $location->id }}">{{ $location->name }}</option>
                                                    @endforeach
                                                </select>
                                                @if($errors->has('location_id'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('location_id') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-xxl-3 col-xl-6 col-12">
                                                <label for="hotel_id" class="custom-label">Hotel</label>
                                                <select class="form-select custom-input single-select2" name="hotel_id[]" id="hotels1" onchange="dynamicFiltering(this, 'hotelRoomTypes1')">
                                                    <option disabled selected> -- Select Hotel --</option>
                                                    @foreach ($hotels as $hotel)
                                                        <option value="{{ $hotel->id }}">
                                                            {{ $hotel->name . ' ( ' . $hotel->type . ' Star )' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @if($errors->has('hotel_id'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('hotel_id') }}
                                                    </div>
                                                @endif
                                            </div>
            
                                            <div class="col-xxl-3 col-xl-6 col-12">
                                                <label for="name" class="custom-label">Room Type</label>
                                                <select class="form-select custom-input single-select2" name="room_type_id[]" id="hotelRoomTypes1">
                                                    <option disabled selected>-- Select Room Type --</option>
                                                    @foreach ($room_types as $room_type)
                                                        <option value="{{ $room_type->id }}">
                                                            {{ $room_type->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @if($errors->has('room_type_id'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('room_type_id') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-xxl-3 col-xl-6 col-12">
                                                <label for="room_no" class="custom-label">Room No</label>
                                                <input type="text" class="form-control custom-input" name="room_no[]" placeholder="Room No">
                                                @if($errors->has('room_no'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('room_no') }}
                                                    </div>
                                                @endif
                                            </div>
            
                                            
            
                                            <div class="col-xxl-3 col-xl-6 col-12">
                                                <label for="person_per_room" class="custom-label">Person Per Room</label>
                                                <input type="number" class="form-control custom-input" name="person_per_room[]" placeholder="Person Per Room">
                                                @if($errors->has('person_per_room'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('person_per_room') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-md-6 col-12">
                                                <label for="hotel_cost" class="custom-label">Hotel Cost / Person</label>
                                                <input type="number" class="form-control custom-input" name="hotel_cost[]" placeholder="Hotel Cost / Person">
                                                @if($errors->has('hotel_cost'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('hotel_cost') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-md-6 col-12">
                                                <label for="hotel_person_count" class="custom-label">Hotel Person Count</label>
                                                <input type="number" class="form-control custom-input" name="hotel_person_count[]" placeholder="Hotel Person Count" >
                                                @if($errors->has('hotel_person_count'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('hotel_person_count') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-12">
                                                <label for="hotel_description" class="custom-label">Description</label>
                                                <textarea class="form-control custom-input" name="hotel_description[]" placeholder="Description" rows="5"></textarea>
                                                @if($errors->has('hotel_description'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('hotel_description') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <a id="addHotelBtn">Add Hotel</a>
                                    </div>
                                </div>

                                <div class="tab-pane fade" role="tabpanel" id="transport">
                                    <div class="wrapper_transport">
                                        <div class="row single_transport" id="transport1">
                                            <div class="col-12">
                                                <div class="box_title">Transport 1</div>
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <label for="transport_title" class="custom-label">Transport Title</label>
                                                <input type="text" class="form-control custom-input" name="transport_title[]" placeholder="Transport Title">
                                                @if($errors->has('transport_title'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('transport_title') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-md-6 col-12">
                                                <label class="custom-label">Select Transport</label>
                                                <select class="form-select custom-input single-select2" name="transport_type_id[]" id="transport_name_1">
                                                    <option selected disabled>Select Transport</option>
                                                    @foreach ($transports as $transport)
                                                        <option value="{{ $transport->id }}" data-name="{{ $transport->name }}" data-number="{{ $transport->number }}">{{ $transport->name . ' (' . $transport->number . ')' }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-6 col-12">
                                                <label class="custom-label">From</label>
                                                <select class="form-select custom-input single-select2" name="transport_from[]">
                                                    <option selected disabled>Select From</option>
                                                    @foreach ($places as $place)
                                                        <option value="{{ $place->id }}">{{ $place->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-6 col-12">
                                                <label class="custom-label">To</label>
                                                <select class="form-select custom-input single-select2" name="transport_to[]">
                                                    <option selected disabled>Select To</option>
                                                    @foreach ($places as $place)
                                                        <option value="{{ $place->id }}">{{ $place->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-xxl-3 col-xl-6 col-12">
                                                <label for="" class="custom-label">Seat Number</label>
                                                <input type="text" class="form-control custom-input" name="seat_number[]" placeholder="Seat Number" id="seat_number_1">
                                                @if($errors->has('seat_number'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('seat_number') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-xxl-3 col-xl-6 col-12">
                                                <label for="transport_cost" class="custom-label">Transport Cost / Person</label>
                                                <input type="number" class="form-control custom-input" name="transport_cost[]" placeholder="Transport Cost / Person">
                                                @if($errors->has('transport_cost'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('transport_cost') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-xxl-3 col-xl-6 col-12">
                                                <label for="transport_person_count" class="custom-label">Transport Person Count</label>
                                                <input type="number" class="form-control custom-input" name="transport_person_count[]" placeholder="Transport Person Count">
                                                @if($errors->has('transport_person_count'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('transport_person_count') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-12">
                                                <label for="transport_description" class="custom-label">Description</label>
                                                <textarea class="form-control custom-input" rows="5" name="transport_description[]" placeholder="Description"></textarea>
                                                @if($errors->has('transport_description'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('transport_description') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <a id="addTransportBtn">Add Transport</a>
                                    </div>
                                </div>

                                <div class="tab-pane fade" role="tabpanel" id="other_services">
                                    <div class="row">
                                        <div class="col-lg-6 col-12">
                                            <label for="" class="form-label custom-label">Select Services</label>
                                            <select name="service_id[]" class="form-select custom-input multiple-select2" multiple>
                                                @foreach ($services as $service)
                                                    <option value="{{ $service->id }}" {{ in_array($service->id, old('service_id', [])) ? 'selected' : '' }}> {{ $service->name }} </option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('service_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('service_id') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-lg-6 col-12">
                                            <label for="other_service_cost" class="form-label custom-label">Service Cost</label>
                                            <input type="number" class="form-control custom-input" name="other_service_cost" placeholder="Service Cost" value="{{ old('other_service_cost') }}">
                                            @if($errors->has('other_service_cost'))
                                                <div class="error_msg">
                                                    {{ $errors->first('other_service_cost') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-12">
                                            <label for="other_service_description" class="form-label custom-label">Service Description</label>
                                            <textarea class="form-control custom-input" name="other_service_description" id="other_service_description" rows="5"  placeholder="Service Description">{{ old('other_service_description') }}</textarea>
                                            @if($errors->has('other_service_description'))
                                                <div class="error_msg">
                                                    {{ $errors->first('other_service_description') }}
                                                </div>
                                            @endif
                                        </div>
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
                                            <a href="{{route('umrah_booking.list')}}" class="btn leave-button">Leave</a>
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
                                            <p class="d-none" id="visaDetails">Visa : <span id="setVisa">--</span></p>
                                            <input type="hidden" id="getCurrrencyCode" id="" value="{{ $currency }}">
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
                                        <div class="col-12 single-details-wrap"></div>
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

    {{-- passenger modal --}}
    <div class="modal fade" id="add_passenger_modal" tabindex="-1" aria-labelledby="add_passenger_modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="add_passenger_modalLabel"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="modal-form">
                        <input type="hidden" value="" id="thPassenger">
                        <div class="row">

                            {{-- name --}}
                            <div class="col-md-6">
                                <label for="name" class="form-label custom-label">Name <span>*</span></label>
                                <input type="text" class="form-control custom-input" name="name"
                                    placeholder="Name" id="name">
                                @if ($errors->has('name'))
                                    <div class="error_msg">
                                        {{ $errors->first('name') }}
                                    </div>
                                @endif
                            </div>

                            
                            {{-- reference --}}
                            <div class="col-md-6">
                                <label for="" class="form-label custom-label">Reference</label>
                                <select class="form-select custom-input single-select2 modal-select" name="reference">
                                    <option disabled selected>Select Reference</option>
                                    @foreach ($allPerson as $person)
                                        <option value="{{ $person['id'].', '.$person['type'] }}">{{ $person['text'] . ' (' . $person['type'] . ')' }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('reference'))
                                    <div class="error_msg">
                                        {{ $errors->first('reference') }}
                                    </div>
                                @endif
                            </div>


                            {{-- type select --}}
                            <div class="col-md-6">
                                <label for="" class="form-label custom-label">Passenger Type <span>*</span></label>
                                <select class="form-select custom-input single-select2 modal-select" name="type">
                                    <option selected disabled>Select Type</option>
                                    <option value="adult">Adult</option>
                                    <option value="child">Child</option>
                                    <option value="infant">Infant</option>
                                </select>
                                @if ($errors->has('type'))
                                    <div class="error_msg">
                                        {{ $errors->first('type') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label custom-label">Email <span>*</span></label>
                                <input type="email" class="form-control custom-input" name="email"
                                    placeholder="Email" id="email">
                                @if ($errors->has('email'))
                                    <div class="error_msg">
                                        {{ $errors->first('email') }}
                                    </div>
                                @endif
                            </div>



                            <div class="col-md-6">
                                <label for="" class="form-label custom-label">Phone No <span>*</span></label>
                                <input type="text" class="form-control custom-input" name="phone"
                                    placeholder="Phone No">
                                @if ($errors->has('phone'))
                                    <div class="error_msg">
                                        {{ $errors->first('phone') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="" class="form-label custom-label">Passport No</label>
                                <input type="text" class="form-control custom-input" name="passport_no"
                                    placeholder="Passport No">
                                @if ($errors->has('passport_no'))
                                    <div class="error_msg">
                                        {{ $errors->first('passport_no') }}
                                    </div>
                                @endif
                            </div>




                            {{-- n_id input field --}}
                            <div class="col-md-6">
                                <label for="" class="form-label custom-label">National Id</label>
                                <input type="text" class="form-control custom-input" name="n_id"
                                    placeholder="National Id">
                                @if ($errors->has('n_id'))
                                    <div class="error_msg">
                                        {{ $errors->first('n_id') }}
                                    </div>
                                @endif
                            </div>

                            {{-- date_of_birth --}}
                            <div class="col-md-6">
                                <label for="date_of_birth" class="form-label custom-label">Date of Birth <span>*</span></label>
                                <input type="date" class="form-control custom-input" name="date_of_birth"
                                    placeholder="Date of Birth" id="date_of_birth">
                                @if ($errors->has('date_of_birth'))
                                    <div class="error_msg">
                                        {{ $errors->first('date_of_birth') }}
                                    </div>
                                @endif
                            </div>

                            

                            <div class="col-12">
                                <label for="address" class="form-label custom-label">Address</label>
                                <textarea class="form-control custom-input" name="address" id="" rows="5" style="height: auto; resize: none" placeholder="Address"></textarea>
                                @if($errors->has('address'))
                                    <div class="error_msg">
                                        {{ $errors->first('address') }}
                                    </div>
                                @endif
                            </div>

                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Close</button>
                    <a role="button" class="btn btn-save" onclick="createPassenger()">Add</a>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('custom-scripts')

    <script>
        $('.submit-button').click(function(){
            $(this).css('opacity', '1');
            $(this).find('.spinner-border').removeClass('d-none');
            $(this).attr('disabled', true);
            $(this).closest('form').submit();
        });
    </script>

    {{-- all urls --}}
    <script>
        var getBillerInfoUrl = "{{ route('get.biller.info') }}";
        var dynamicFilteringUrl = "{{ route('dynamic.filtering') }}";
    </script>

    <script>
        let transports = @json($transports);
        let places = @json($places);

        let locations = @json($locations);
        let hotels = @json($hotels);
        let room_types = @json($room_types);
        
    </script>


    
    <script>
        function removeTransport(id) {
            $('#transport'+id).prev('hr').remove();
            $('#transport'+id).remove();
        }

        function removeHotel(id) {
            $('#hotel'+id).prev('hr').remove();
            $('#hotel'+id).remove();
        }

    </script>


    <script src="{{ asset('admin/js/booking.js') }}"></script>

@endpush
