@extends('admin.app')
@section('title')
    Details
@endsection

@push('custom-style')
    {{-- Datatable css  --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.semanticui.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    @vite(['resources/scss/admin/booking.scss'])
@endpush

@section('content')
    <div class="container-fluid my-4">
        <div class="row">
            <div class="col-12">
                <div class="card table-card">
                    <div class="card-header table-header">
                        <div class="title-with-breadcrumb">
                            <div class="table-title">Booking Detail View</div>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard') }}">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Booking detail view</li>
                                </ol>
                            </nav>
                        </div>

                        <a href="{{ route('umrah_booking.list') }}" class="add-new">Booking List<i class="ms-1 ri-list-ordered-2"></i></a>
                    </div>

                    <div class="card-body p-0">
                        <div class="wrapper-details">
                            <div class="row single-details-wrap">
                                <p class="box-title">General Information</p>
                                <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                    <strong>Source : </strong>
                                    <p>{{$booking->source}}</p>
                                </div>
                                <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                    <strong>Agent : </strong>
                                    <p>{{$booking->agent->name}}</p>
                                </div>
                                <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                    <strong>Package : </strong>
                                    <p>{{$booking->package->name}}</p>
                                </div>
                            </div>
                            <div class="row single-details-wrap">
                                <p class="box-title">Biller Information</p>
                                <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                    <strong>Type : </strong>
                                    @if($booking->client->client_type_id == 1)
                                        <p>Indevidual</p>
                                    @elseif($booking->client->client_type_id ==2)
                                        <p>Corporate</p>
                                    @endif
                                </div>
                                <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                    <strong>Name : </strong>
                                    <p>{{$booking->client->name}}</p>
                                </div>
                                <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                    <strong>Email : </strong>
                                    <p>{{$booking->client->email}}</p>
                                </div>

                                <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                    <strong>Phone : </strong>
                                    <p>{{$booking->client->phone}}</p>
                                </div>
                                <div class="col-12 single-details">
                                    <strong>Address : </strong>
                                    <p>{{$booking->client->address}}</p>
                                </div>
                            </div>

                            @if(isset($booking->country_id) && isset($booking->visa_cost))
                                <div class="row single-details-wrap">
                                    <p class="box-title">Visa Information</p>
                                    <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                        <strong>Country : </strong>
                                        <p>{{$booking->country->name}}</p>
                                    </div>
                                    <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                        <strong>Visa Type : </strong>
                                        <p>{{ $booking->visa_type }}</p>
                                    </div>
                                    <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                        <strong>Visa Cost : </strong>
                                        <p>{{ $booking->visa_cost }}</p>
                                    </div>
                                    <div class="col-12 single-details">
                                        <strong>Description : </strong>
                                        <p>{!! $booking->visa_description !!}</p>
                                    </div>
                                </div>
                            @endif

                            @if(isset($booking->ticket_cost))
                                <div class="row single-details-wrap">
                                    <p class="box-title">Air Ticket Information</p>
                                    <div class="col-12">
                                        <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                            <strong>Ticket Cost : </strong>
                                            <p>{{ $booking->ticket_cost }}</p>
                                        </div>
                                        <div class="col-12 single-details">
                                            <strong>Description : </strong>
                                            <p>{!! $booking->ticket_description !!}</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row single-details-wrap">
                                            <p class="box-title">Departure</p>
                                            <div class="col-12 single-details">
                                                <strong>Ticket Type : </strong>
                                                <p>{{ $booking->dep_ticket_type }}</p>
                                            </div>
                                            <div class="col-12 single-details">
                                                <strong>Flight Type : </strong>
                                                <p>{{ $booking->dep_flight_type }}</p>
                                            </div>
                                            <div class="col-12 single-details">
                                                <strong>From : </strong>
                                                <p>{{ $booking->departureFrom->name }}</p>
                                            </div>
                                            <div class="col-12 single-details">
                                                <strong>To : </strong>
                                                <p>{{ $booking->departureTo->name }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="row single-details-wrap">
                                            <p class="box-title">Arrival</p>
                                            <div class="col-12 single-details">
                                                <strong>Ticket Type : </strong>
                                                <p>{{ $booking->arri_ticket_type }}</p>
                                            </div>
                                            <div class="col-12 single-details">
                                                <strong>Flight Type : </strong>
                                                <p>{{ $booking->arri_flight_type }}</p>
                                            </div>
                                            <div class="col-12 single-details">
                                                <strong>From : </strong>
                                                <p>{{ $booking->arrivalFrom->name }}</p>
                                            </div>
                                            <div class="col-12 single-details">
                                                <strong>To : </strong>
                                                <p>{{ $booking->arrivalTo->name }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(isset($booking->hotel_cost))
                                <div class="row single-details-wrap">
                                    <p class="box-title">Hotel Information</p>
                                    <div class="col-12">
                                        <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                            <strong>Hotel Cost : </strong>
                                            <p>{{ $booking->hotel_cost }}</p>
                                        </div>
                                        <div class="col-12 single-details">
                                            <strong>Description : </strong>
                                            <p>{!! $booking->hotel_description !!}</p>
                                        </div>
                                    </div>

                                    @foreach ($booking->hotels as $hotel)
                                        <div class="col-6">
                                            <div class="row single-details-wrap">
                                                <p class="box-title">{{ $hotel->location }}</p>
                                                <div class="col-12 single-details align-items-center">
                                                    <strong>Hotel Type : </strong>
                                                    <p>
                                                        @for ($i = 0; $i < $hotel->pivot->hotel_type; $i++)
                                                            <i class="ri-star-s-fill"></i>
                                                        @endfor
                                                        @for ($i = 0; $i < 10 - $hotel->pivot->hotel_type; $i++)
                                                            <i class="ri-star-s-line"></i>
                                                        @endfor
                                                    </p>
                                                </div>
                                                <div class="col-12 single-details">
                                                    <strong>Hotel : </strong>
                                                    <p>{{ $hotel->name }}</p>
                                                </div>
                                                <div class="col-12 single-details">
                                                    <strong>Room Type : </strong>
                                                    <p>{{ $hotel->roomTypes->where('id', $hotel->pivot->room_type_id)->first()->name ?? 'N/A' }}</p>
                                                </div>
                                                <div class="col-12 single-details">
                                                    <strong>Room Number : </strong>
                                                    <p>{{ $hotel->pivot->room_no }}</p>
                                                </div>
                                                <div class="col-12 single-details">
                                                    <strong>Room per person : </strong>
                                                    <p>{{ $hotel->pivot->person_count }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            
                            @if(isset($booking->transportTypes))
                                @foreach($booking->transportTypes as $transport)
                                    <div class="row single-details-wrap">
                                        <p class="box-title">Transport ({{ $transport->name }})</p>
                                        <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                            <strong>{{ $transport->name }} Number : </strong>
                                            <p>{{ $transport->number }}</p>
                                        </div>
                                        <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                            <strong>Seat Number : </strong>
                                            <p>{{ $transport->pivot->seat_number }}</p>
                                        </div>
                                        <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                            <strong>{{ $transport->name }} Cost : </strong>
                                            <p>{{ $transport->pivot->transport_cost }}</p>
                                        </div>
                                        <div class="col-12 single-details">
                                            <strong>Description : </strong>
                                            <p>{{$transport->pivot->transport_description}}</p>
                                        </div>
                                    </div>
                                @endforeach
                            @endif


                            @foreach ($booking->passengers as $passenger)
                            
                                <div class="row single-details-wrap">
                                    <p class="box-title">{{ $loop->index + 1 }} ) Passenger </p>
                                    
                                    <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                        <strong>Name : </strong>
                                        <p>{{$passenger->name}}</p>
                                    </div>
                                    <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                        <strong>Type : </strong>
                                        <p>{{$passenger->type}}</p>
                                    </div>
                                    <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                        <strong>Email : </strong>
                                        <p>{{$passenger->email}}</p>
                                    </div>

                                    <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                        <strong>Phone : </strong>
                                        <p>{{$passenger->phone}}</p>
                                    </div>
                                    <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                        <strong>Passport No : </strong>
                                        <p>{{$passenger->passport_no}}</p>
                                    </div>
                                    <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                        <strong>Date of Birth : </strong>
                                        <p>{{$passenger->date_of_birth->format('d F, Y')}}</p>
                                    </div>

                                    <div class="col-xxl-4 col-lg-6 col-12 single-details">
                                        <strong>National Id : </strong>
                                        <p>{{$passenger->n_id}}</p>
                                    </div>
                                    <div class="col-12 single-details">
                                        <strong>Address : </strong>
                                        <p>{{$passenger->address}}</p>
                                    </div>
                                </div>
                                
                            @endforeach





                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('custom-scripts')
@endpush
