@extends('admin.app')
@section('title')
    Package
@endsection


@push('custom-style')
    @vite(['resources/scss/admin/package.scss'])
@endpush


@section('content')
    <div class="container-fluid my-3">
        <form action="{{ route('package.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-md-8 col-12">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Package</div>
                                <nav aria-label="breadcrumb"> 
                                    <ol class="breadcrumb mb-0"> 
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('package')}}">Package</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Package</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('package')}}" class="add-new">Package<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form p-0">
                            <ul class="nav nav-tabs">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#general"><span class="icon"><i class="ri-information-line"></i></span>Package Details</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" aria-current="page"
                                        href="#services">
                                        <span class="icon"><i class="ri-bill-line"></i></span>Service
                                    </a>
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
                                    <div class="row align-items-end">
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label">Package Name</label>
                                            <input type="text" class="form-control custom-input" name="name" id="packageName_date" value="{{ old('name') }}" placeholder="Package Name">
                                            @if($errors->has('name'))
                                                <div class="error_msg">
                                                    {{ $errors->first('name') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label">Package Category</label>
                                            <select class="form-select custom-input single-select2" name="category_id">
                                                <option disabled selected>Select Category</option>
                                                @foreach($categories as $category)
                                                    <option value="{{$category->id}}">{{$category->name}}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('category_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('category_id') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label">Trip Duration</label>
                                            <input type="number" class="form-control custom-input" name="duration" value="{{ old('duration') }}" placeholder="Trip Duration">
                                            @if($errors->has('duration'))
                                                <div class="error_msg">
                                                    {{ $errors->first('duration') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label" id="startDateLabel">Start Date</label>
                                            <input type="text" class="form-control custom-input datepicker" name="start_date" id="dateSelection1" onchange="calcluteEndDate(1)" placeholder="Start Date" value="{{ old('start_date') }}">
                                            @if($errors->has('start_date'))
                                                <div class="error_msg">
                                                    {{ $errors->first('start_date') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label" id="endDateLabel">End Date</label>
                                            <p class="fake-datepicker" id="setEndDate1">End Date</p>
                                        </div>
                                    
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label">Passenger Limitation</label>
                                            <input type="number" class="form-control custom-input" name="passenger_limitation" value="{{ old('passenger_limitation') }}" placeholder="Enter Number Of Passenger">
                                            @if($errors->has('passenger_limitation'))
                                                <div class="error_msg">
                                                    {{ $errors->first('passenger_limitation') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label">Passenger Type</label>
                                            <select name="passenger_type[]" class="form-select custom-input multi-select2" multiple="multiple">
                                                <option value="Single" {{ in_array('Single', old('passenger_type', [])) ? 'selected' : '' }}>Single</option>
                                                <option value="Family" {{ in_array('Family', old('passenger_type', [])) ? 'selected' : '' }}>Family</option>
                                                <option value="Group" {{ in_array('Group', old('passenger_type', [])) ? 'selected' : '' }}>Group</option>
                                            </select>
                                            @if($errors->has('passenger_type'))
                                                <div class="error_msg">
                                                    {{ $errors->first('passenger_type') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label">Price</label>
                                            <input type="number" class="form-control custom-input" name="price" value="{{ old('price') }}" placeholder="Price">
                                            @if($errors->has('price'))
                                                <div class="error_msg">
                                                    {{ $errors->first('price') }}
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label">Status</label>
                                            <select name="status" class="form-select custom-input single-select2">
                                                <option selected disabled>Select A Status</option>
                                                <option value="1" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @if($errors->has('status'))
                                                <div class="error_msg">
                                                    {{ $errors->first('status') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-12">
                                            <label for="description" class="form-label custom-label">Description</label>
                                            <textarea class="form-control" name="description" id="description" rows="5"  placeholder="Description">{{ old('description') }}</textarea>
                                            @if($errors->has('description'))
                                                <div class="error_msg">
                                                    {{ $errors->first('description') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" role="tabpanel" id="services">
                                    <div class="card-body custom-form">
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


                                        <div class="col-12">
                                            <label for="visa_description" class="custom-label">Description</label>
                                            <textarea class="form-control custom-textarea" rows="5" name="visa_description" placeholder="Description" id="visa_description">{{ old('visa_description') }}</textarea>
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
                                        {{-- description --}}
                                        <div class="col-12">
                                            <label for="ticket_description" class="custom-label">Description</label>
                                            <textarea class="form-control custom-textarea" rows="5" name="ticket_description" placeholder="Description" id="ticket_description">{{ old('ticket_description') }}</textarea>
                                            @if($errors->has('ticket_description'))
                                                <div class="error_msg">
                                                    {{ $errors->first('ticket_description') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" role="tabpanel" id="hotel">
                                    <div class="row singleHotel">
                                        <div class="col-12">
                                            <div class="box_title">Hotel Makkah</div>
                                        </div>
                                        <div class="col-xxl-3 col-xl-6 col-12">
                                            <label class="custom-label">Hotel Type</label>
                                            <select class="form-select custom-input single-select2" name="hotel_type[]" onchange="dynamicFiltering(this, 'makkahHotels')">
                                                <option disabled selected> -- Select Hotel Type --</option>
                                                <option value="1" {{ old('hotel_type.0') == '1' ? 'selected' : '' }}>One Star</option>
                                                <option value="2" {{ old('hotel_type.0') == '2' ? 'selected' : '' }}>Two Star</option>
                                                <option value="3" {{ old('hotel_type.0') == '3' ? 'selected' : '' }}>Three Star</option>
                                                <option value="4" {{ old('hotel_type.0') == '4' ? 'selected' : '' }}>Four Star</option>
                                                <option value="5" {{ old('hotel_type.0') == '5' ? 'selected' : '' }}>Five Star</option>
                                                <option value="6" {{ old('hotel_type.0') == '6' ? 'selected' : '' }}>Six Star</option>
                                                <option value="7" {{ old('hotel_type.0') == '7' ? 'selected' : '' }}>Seven Star</option>
                                            </select>
                                            @if($errors->has('hotel_type'))
                                                <div class="error_msg">
                                                    {{ $errors->first('hotel_type') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-xxl-3 col-xl-6 col-12">
                                            <label for="makkah_hotel_id" class="custom-label">Hotel</label>
                                            <select class="form-select custom-input single-select2" name="makkah_hotel_id" id="makkahHotels" onchange="dynamicFiltering(this, 'makkahHotelRoomtype')">
                                                <option disabled selected> -- Select Hotel --</option>
                                                @foreach ($makkahHotels as $hotel)
                                                    <option value="{{ $hotel->id }}" {{ old('makkah_hotel_id') == $hotel->id ? 'selected' : '' }}>{{ $hotel->name }}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('makkah_hotel_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('makkah_hotel_id') }}
                                                </div>
                                            @endif
                                        </div>
        
                                        <div class="col-xxl-3 col-xl-6 col-12">
                                            <label for="makkah_room_type_id" class="custom-label">Room Type</label>
                                            <select class="form-select custom-input single-select2" name="makkah_room_type_id" id="makkahHotelRoomtype">
                                                <option disabled selected> -- Select Room Type --</option>
                                                @foreach ($room_types as $room_type)
                                                    <option value="{{ $room_type->id }}" {{ old('makkah_room_type_id') == $room_type->id ? 'selected' : '' }}>{{ $room_type->name }}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('makkah_room_type_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('makkah_room_type_id') }}
                                                </div>
                                            @endif
                                        </div>
        
                                        <div class="col-xxl-3 col-xl-6 col-12">
                                            <label for="makkah_person_count" class="custom-label">Person Per Room</label>
                                            <input type="number" class="form-control custom-input" name="makkah_person_count" placeholder="Person Per Room" value="{{ old('makkah_person_count') }}">
                                            @if($errors->has('makkah_person_count'))
                                                <div class="error_msg">
                                                    {{ $errors->first('makkah_person_count') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row singleHotel">
                                        <div class="col-12">
                                            <div class="box_title">Hotel Madinah</div>
                                        </div>
                                        <div class="col-xxl-3 col-xl-6 col-12">
                                            <label class="custom-label">Hotel Type</label>
                                            <select class="form-select custom-input single-select2" name="hotel_type[]" onchange="dynamicFiltering(this, 'madinahHotels')">
                                                <option disabled selected>-- Select Hotel --</option>
                                                <option value="1" {{ old('hotel_type.1') == '1' ? 'selected' : '' }}>One Star</option>
                                                <option value="2" {{ old('hotel_type.1') == '2' ? 'selected' : '' }}>Two Star</option>
                                                <option value="3" {{ old('hotel_type.1') == '3' ? 'selected' : '' }}>Three Star</option>
                                                <option value="4" {{ old('hotel_type.1') == '4' ? 'selected' : '' }}>Four Star</option>
                                                <option value="5" {{ old('hotel_type.1') == '5' ? 'selected' : '' }}>Five Star</option>
                                                <option value="6" {{ old('hotel_type.1') == '6' ? 'selected' : '' }}>Six Star</option>
                                                <option value="7" {{ old('hotel_type.1') == '7' ? 'selected' : '' }}>Seven Star</option>
                                            </select>
                                            @if($errors->has('hotel_type'))
                                                <div class="error_msg">
                                                    {{ $errors->first('hotel_type') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-xxl-3 col-xl-6 col-12">
                                            <label for="madinah_hotel_id" class="custom-label">Hotel</label>
                                            <select class="form-select custom-input single-select2" name="madinah_hotel_id" id="madinahHotels" onchange="dynamicFiltering(this, 'madinahHotelRoomtype')">
                                                <option disabled selected> -- Select Hotel --</option>
                                                @foreach ($madinahHotels as $hotel)
                                                    <option value="{{ $hotel->id }}" {{ old('madinah_hotel_id') == $hotel->id ? 'selected' : '' }}>{{ $hotel->name }}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('madinah_hotel_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('madinah_hotel_id') }}
                                                </div>
                                            @endif
                                        </div>
        
                                        <div class="col-xxl-3 col-xl-6 col-12">
                                            <label for="name" class="custom-label">Room Type</label>
                                            <select class="form-select custom-input single-select2" name="madinah_room_type_id" id="madinahHotelRoomtype">
                                                <option disabled selected>-- Select Room Type --</option>
                                                @foreach ($room_types as $room_type)
                                                    <option value="{{ $room_type->id }}" {{ old('madinah_room_type_id') == $room_type->id ? 'selected' : '' }}>
                                                        {{ $room_type->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('madinah_room_type_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('madinah_room_type_id') }}
                                                </div>
                                            @endif
                                        </div>

                                        
                                        <div class="col-xxl-3 col-xl-6 col-12">
                                            <label for="madinah_person_count" class="custom-label">Person Per Room</label>
                                            <input type="number" class="form-control custom-input" name="madinah_person_count" placeholder="Person Per Room" value="{{ old('madinah_person_count') }}">
                                            @if($errors->has('madinah_person_count'))
                                                <div class="error_msg">
                                                    {{ $errors->first('madinah_person_count') }}
                                                </div>
                                            @endif
                                        </div>
                                        
                                    </div>
                                    <div class="row">

                                        {{-- description --}}
                                        <div class="col-12">
                                            <label for="hotel_description" class="custom-label">Description</label>
                                            <textarea class="form-control custom-textarea" name="hotel_description" placeholder="Description" rows="5" id="hotel_description">{{ old('hotel_description') }}</textarea>
                                            @if($errors->has('hotel_description'))
                                                <div class="error_msg">
                                                    {{ $errors->first('hotel_description') }}
                                                </div>
                                            @endif
                                        </div>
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
                                                <select class="form-select custom-input single-select2" name="transport_type_id[]">
                                                    <option selected disabled>Select Transport</option>
                                                    @foreach ($transports as $transport)
                                                        <option value="{{ $transport->id }}">{{ $transport->name . ' (' . $transport->number . ')' }}</option>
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

                                            <div class="col-12">
                                                <label class="custom-label">Description</label>
                                                <textarea class="form-control custom-textarea" rows="5" name="transport_description[]" placeholder="Description"></textarea>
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
                                        <div class="col-12">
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



                <div class="col-md-4 col-12">
                    <div class="row g-4">
                        <div class="col-12 order-last order-md-first">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Action</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <button type="submit" class="btn submit-button">Save
                                                <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                                </span>
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{route('package')}}" class="btn leave-button">Leave</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Package Image</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="image-select-file">
                                        <label class="form-label custom-label" for="cover_image">
                                            <input type="hidden" id="cover_image_data" class="form-control custom-input" name="cover_image_data">
                                            <input type="file" id="cover_image" class="form-file-input form-control custom-input d-none" onchange="imageUpload(this)" name="image">
                                            <div class="user-image">
                                                <img id="cover_imagePreview" src="{{asset('images/admin/default.jpg')}}" alt="" class="image-preview">
                                                <img id="cover_imagePreviewNo" src="{{asset('images/admin/default.jpg')}}" alt="" class="image-preview d-none">
                                                <span class="formate-error cover_imageerror"></span>
                                            </div>
                                            <span class="upload-btn">Upload Image</span>
                                        </label>
                                    </div>

                                    <div class="delete-btn mt-2 d-none remove-image" id="cover_imageDelete" onclick="removeImage('cover_image')">Remove image</div>

                                    @if($errors->has('cover_image'))
                                        <div class="error_msg">
                                            {{ $errors->first('cover_image') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </form>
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

    {{-- CK Editor --}}
    <script src="{{asset('vendor/ckeditor/ckeditor.js')}}"></script>
    <script type="text/javascript">
        setTimeout(function(){
            CKEDITOR.replace('description', {
                filebrowserUploadUrl: "{{route('ckeditor.upload', ['_token' => csrf_token() ])}}",
                filebrowserUploadMethod: 'form'
            });
            CKEDITOR.replace('other_service_description', {
                filebrowserUploadUrl: "{{route('ckeditor.upload', ['_token' => csrf_token() ])}}",
                filebrowserUploadMethod: 'form'
            });
        },100);
    </script>


    {{-- datepicker start-date and end date calculate --}}
    <script>
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });


        $('.datepicker').closest('.gj-datepicker').on('click', function(){
            var duration = $('input[name="duration"]').val();
            if( duration == '' || duration == null || duration == undefined){
                swal("Warning", "Please select duration first", "warning", {
                    buttons: {
                        confirm: {
                            text: "OK",
                            value: true,
                            visible: true,
                            className: "",
                            closeModal: true
                        }
                    }
                });
                return;
            }
        });



        function calcluteEndDate(id) {
            var startDate = $('#dateSelection' + id).val();
            var duration = $('input[name="duration"]').val();
            var endDate = new Date(startDate);
            endDate.setDate(endDate.getDate() + parseInt(duration));
            $('#setEndDate' + id).text(endDate.toISOString().slice(0, 10));
        }
    </script>

    <script>
        // Helper function to update arrival fields based on departure values
        function syncDepartureToArrival() {
            if ($('.lns-checkbox input').is(':checked')) {
                let depValues = {
                    flight_type: $('select[name="dep_flight_type"]').val(),
                    ticket_type: $('select[name="dep_ticket_type"]').val(),
                    from: $('select[name="dep_from"]').val(),
                    to: $('select[name="dep_to"]').val(),
                    airline: $('select[name="dep_airline"]').val()
                };

                $('select[name="arri_flight_type"]').val(depValues.flight_type).trigger('change');
                $('select[name="arri_ticket_type"]').val(depValues.ticket_type).trigger('change');
                $('select[name="arri_from"]').val(depValues.to).trigger('change');
                $('select[name="arri_to"]').val(depValues.from).trigger('change');
                $('select[name="arri_airline"]').val(depValues.airline).trigger('change');
            }else{
                resetArrivalAndUncheck();
            }
        }

        // Update arrival fields when departure fields change
        function resetArrivalAndUncheck() {
            $('select[name="arri_flight_type"]').val('').trigger('change');
            $('select[name="arri_ticket_type"]').val('').trigger('change');
            $('select[name="arri_from"]').val('').trigger('change');
            $('select[name="arri_to"]').val('').trigger('change');
            $('select[name="arri_airline"]').val('').trigger('change');
            $('.lns-checkbox input').prop('checked', false);
        }


        $(document).ready(function() {
            // Multiple Select
            $('.multi-select2').select2({
                placeholder: "Select Passenger Type",
            });

            // {{-- Tab Dynamic Content --}}
            $('.checkbox-input').change(function() {
                let dataId = $(this).data('id');
                let id = $(this).data('id') + 'Tab';
                if($(this).is(':checked')) {
                    $('#' + id).removeClass('d-none');
                }else{
                    $('#' + id).addClass('d-none');
                }
            });

            // Attach event handlers
            $('.lns-checkbox input').on('change', syncDepartureToArrival);
            $('select[name^="dep_"]').on('change', function() {
                $('.lns-checkbox input').prop('checked', false).trigger('change');
            });

            // add transport dynamically
            $('#addTransportBtn').click(function() {
                let transportCount = $('.single_transport').length+1;

                let transport = `
                    <hr>
                    <div class="row single_transport" id="transport${transportCount}">
                        <div class="col-12">
                            <div class="box_title">Transport ${transportCount} <i onclick="removeTransport(${transportCount})" class="removeTransport ri-subtract-line"></i></div>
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
                            <select class="form-select custom-input single-select2" name="transport_type_id[]">
                                <option selected disabled>Select Transport</option>
                                @foreach ($transports as $transport)
                                    <option value="{{ $transport->id }}">{{ $transport->name . ' (' . $transport->number . ')' }}</option>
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
                        
                        <div class="col-12">
                            <label for="transport_description" class="custom-label">Description</label>
                            <textarea class="form-control custom-textarea" rows="5" name="transport_description[]" placeholder="Description"></textarea>
                        </div>
                    </div>`;

                $('#addTransportBtn').before(transport);
                $('.single-select2').select2();

            });
        });
        function removeTransport(id) {
            $('#transport'+id).prev('hr').remove();
            $('#transport'+id).remove();
        }
    </script>

    <script>
        function dynamicFiltering(e, slug) {
            let id = e.value;
            let url = "{{ route('dynamic.filtering') }}";
            if(id == null || id == undefined || id == ''){
                return;
            }
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    id: id,
                    slug: slug
                },
                beforeSend: function() {
                    if (!$('#' + slug).attr('multiple')){
                        $('#' + slug).html('<option selected disabled>Loading...</option>');
                    }
                },
                success: function(response) {
                    let options = '';
                    if($('#' + slug).attr('multiple')) {
                        response[slug].forEach(element => {
                            options += `<option value="${element.id}">${element.name}</option>`;
                        })
                    }else{
                        if(response[slug].length > 0){
                            options += `<option selected disabled>-- Select an option --</option>`;
                            response[slug].forEach(element => {
                                options += `<option value="${element.id}">${element.name}</option>`;
                            });
                        }else{
                            options += `<option selected disabled>No data found</option>`;
                        }
                    }
                    $('#' + slug).html(options);
                },
                error: function(xhr, status, error){
                    swal('Error', 'Something went wrong', 'error');
                }
            });
        }
    </script>

        
    {{-- image upload and preview js --}}
    <script>
        function imageUpload( e ) {
            console.log(e);
            var imgPath = e.value;
            var ext = imgPath.substring( imgPath.lastIndexOf( '.' ) + 1 ).toLowerCase();
            if ( ext == "gif" || ext == "png" || ext == "jpg" || ext == "jpeg") {
                readURL( e, e.id );
                $( '.' + e.id + 'error' ).hide()
                $( '#' + e.id + 'Delete' ).removeClass( 'd-none' );
            } else {
                $( '.' + e.id + 'error' ).html( 'Select a jpg, jpeg, png type image file.' ).show();
                $("#" + e.id + "_data").attr("value", "");
                $( '#' + e.id + 'Preview' ).attr( 'src', "" );
                $( '#' + e.id ).val( null );
                $( '#' + e.id + 'Delete' ).addClass( 'd-none' );
            }
        }

        var imageName;
        function readURL( input, id ) {
            if ( input.files && input.files[ 0 ] ) {
                imageName = input.files[0].name;
                var reader = new FileReader();
                reader.readAsDataURL( input.files[ 0 ] );
                reader.onload = function ( e ) {
                    $( '#' + id + 'Preview' ).removeClass( 'd-none' );
                    $( '#' + id + 'PreviewNo' ).addClass( 'd-none' );
                    $( '#' + id + 'Preview' ).attr( 'src', e.target.result ).show();
                    $( '#' + id + 'Delete' ).css( 'display', 'flex' );
                    $( '#' + id + 'Delete' ).removeClass( 'd-none' );
                    $( '#' + id + 'Name' ).html( input.files[ 0 ].name );
                    $("#" + id + "_data").attr("value", imageName);
                };
            }
        }
        function removeImage(id) {
            $( "#" + id ).val( null );
            // $( '#' + id + 'Preview' ).attr( 'class', noImage  );
            $( '#' + id + 'Preview' ).addClass( 'd-none' );
            $( '#' + id + 'PreviewNo' ).removeClass( 'd-none' );
            $( "#" + id + "_data").attr("value", "");
            $( '#' + id + 'Name' ).html( 'Not selected' );
            $( '#' + id + 'Delete' ).css( 'display', 'none' );
            $( '#' + id + 'Delete' ).addClass( 'd-none' );
        }
    </script>
@endpush
