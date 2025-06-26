@extends('admin.app')
@section('title')
    Booking
@endsection


@push('custom-style')
    @vite(['resources/scss/admin/booking.scss'])
@endpush



@section('content')
    <div class="container-fluid my-4">
        <form action="{{ route('umrah_booking.store') }}" method="POST" autocomplete="off" enctype="multipart/form-data">
            @csrf
            <div class="row">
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
                            <a href="{{route('umrah_booking.list')}}" class="add-new">Booking List<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            <div class="row align-items-end mb-4">
                                <input type="hidden" name="editId">
                                <div class="col-md-2 col-sm-4 col-6">
                                    <label for="" class="custom-label">Passenger Type</label>
                                    <select class="form-select custom-input single-select2" name="passenger_type">
                                        <option disabled selected>Select Type</option>
                                        <option value="Single">Single</option>
                                        <option value="Family">Family</option>
                                        <option value="Group">Group</option>
                                    </select>
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="custom-label">Select Passenger</label>
                                    <div class="addPassengerWrapper" type="button" data-bs-toggle="modal" id="addPassengerModal">
                                        <a class="text-truncate" id="countGuest">Add Passenger</a>
                                        <i class="ri-more-2-fill dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"></i>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><button class="dropdown-item" type="button"><i class="me-2 ri-eye-line"></i>Details</button></li>
                                            <li><button class="dropdown-item" type="button"><i class="me-2 ri-edit-line"></i>Edit</button></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-4 col-6">
                                    <label for="service_id" class="custom-label">Service</label>
                                    <select class="form-select custom-input single-select2" name="service_id">
                                        <option disabled selected>Select Service</option>
                                        <option value="Umrah">Umrah</option>
                                        <option value="Hajj">Hajj</option>
                                        <option value="Travel">Travel</option>
                                    </select>
                                </div>

                                <div class="col-md-3 col-sm-4 col-6">
                                    <label for="package_id" class="custom-label">Package</label>
                                    <select class="form-select custom-input single-select2" name="package_id">
                                        <option disabled selected>Select Package</option>
                                        @foreach ($packages as $package)
                                            <option value="{{ $package }}">{{ $package }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-1 col-12">
                                    <a type="button" class="savePassengerToList" id="addPassengerToList" onclick="add_fields();">Add</a>
                                    <a type="button" class="d-none savePassengerToList" id="updatePassengerToList" onclick="update_fields();">Save</a>
                                </div>
                                
                            </div>


                            <table class="table table-responsive w-100" id="servicePackageTable">
                                <thead>
                                    <tr>
                                        <th style="width: 15%">Passenger Type</th>
                                        <th style="width: 35%">Passenger</th>
                                        <th style="width: 15%">Service</th>
                                        <th style="width: 20%">Package</th>
                                        <th style="width: 15%">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="bookingTbody">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-4">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="card table-card" style="height: calc(100vh - 100px)">
                                <div class="card-header table-header">
                                    <div class="title-with-breadcrumb">
                                        <div class="table-title">Details</div>
                                        <nav aria-label="breadcrumb">
                                            <ol class="breadcrumb mb-0">
                                                <li class="breadcrumb-item">
                                                    <a href="#">Included with package - 1</a>
                                                </li>
                                            </ol>
                                        </nav>
                                    </div>
                                    <a href="{{route('umrah_booking.list')}}" class="add-new d-none" id="customService" data-bs-toggle="modal" data-bs-target="#CustomService">Custom Service<i class="ms-1 ri-add-line"></i></a>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="scrollbar clientpayment">
                                        <div class="row mb-4">
                                            <div class="col-12">
                                                <label for="service_id" class="custom-label">Select Client</label>
                                                <select class="form-select custom-input single-select2 client-selection" name="service_id">
                                                    <option disabled selected> -- Select Client --</option>
                                                    @foreach ($clients as $client)
                                                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <table class="table w-100 dataTable" id="paymentService">
                                            <thead>
                                                <tr>
                                                    <th scope="col" class="th_sl">SL</th>
                                                    <th scope="col">Title</th>
                                                    <th scope="col">Details</th>
                                                    <th scope="col">Price</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="th_sl">1</td>
                                                    <td>Service - 1</td>
                                                    <td>details - 1</td>
                                                    <td>No Extra Charge</td>
                                                </tr>
                                                <tr>
                                                    <td class="th_sl">2</td>
                                                    <td>Service - 2</td>
                                                    <td>details - 2</td>
                                                    <td>Tk. 2000</td>
                                                </tr>
                                                <tr>
                                                    <td class="th_sl">1</td>
                                                    <td>Service - 1</td>
                                                    <td>details - 1</td>
                                                    <td>No Extra Charge</td>
                                                </tr>
                                                <tr>
                                                    <td class="th_sl">2</td>
                                                    <td>Service - 2</td>
                                                    <td>details - 2</td>
                                                    <td>Tk. 2000</td>
                                                </tr>
                                                <tr>
                                                    <td class="th_sl">1</td>
                                                    <td>Service - 1</td>
                                                    <td>details - 1</td>
                                                    <td>No Extra Charge</td>
                                                </tr>
                                                <tr>
                                                    <td class="th_sl">2</td>
                                                    <td>Service - 2</td>
                                                    <td>details - 2</td>
                                                    <td>Tk. 2000</td>
                                                </tr>
                                                <tr>
                                                    <td class="th_sl">1</td>
                                                    <td>Service - 1</td>
                                                    <td>details - 1</td>
                                                    <td>No Extra Charge</td>
                                                </tr>
                                                <tr>
                                                    <td class="th_sl">2</td>
                                                    <td>Service - 2</td>
                                                    <td>details - 2</td>
                                                    <td>Tk. 2000</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="flex-table">
                                            <div class="flex-column">
                                                <table class="table-subtotal">
                                                    <tbody>
                                                        <tr>
                                                            <td>Total Amount</td>
                                                            <td>Tk. 5000</td>
                                                        </tr>
                                                        <tr>
                                                            <td> Discount</td>
                                                            <td> 15 % </td>
                                                        </tr>
                                                        <tr>
                                                            <td> Vat / Tax</td>
                                                            <td> 10 % </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="payment-button mt-3">
                                        <button type="button" class="submit-button">Make Payment</button>
                                    </div>
                                    <div class="payment-total-amount">
                                        <p>Paid : Tk. 4569875</p>
                                        <p>Due : Tk. 4569875</p>
                                    </div>

                                    <div class="d-flex button-wrapper">
                                        <a href="#" type="button"><i class="me-2 ri-send-plane-line"></i>Book</a>
                                        <a href="#" type="button"><i class="me-2 ri-printer-line"></i>Print</a>
                                        <a href="#" type="button"><i class="me-2 ri-download-2-line"></i>Download</a>
                                        <a href="#" type="button"><i class="me-2 ri-save-3-line"></i>Save</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addPassenger" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addPassengerLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="addPassengerLabel">Add Passenger</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Button trigger modal -->
                    <div class="passenger-button-wrapper">
                        <button id="createNewTab" type="button">Add Passenger</button>
                        <button id="removeRecentTab" type="button">Remove Passenger</button>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="passenger-1-tab" data-bs-toggle="tab" data-bs-target="#passenger-1" type="button" role="tab" aria-controls="passenger-1" aria-selected="true"><span class="icon"><i class="ri-riding-line"></i></span>Passenger - 1</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="passenger-1" role="tabpanel" aria-labelledby="passenger-1-tab" tabindex="0">
                                    <div class="row my-4">
                                        <div class="col-md-6">
                                            <label for="passenger" class="custom-label mb-1">Select Passenger form Existing</label>
                                            <select class="form-select form-control modal-single-select2" name="passenger[]">
                                                <option value="" selected disabled>Select Passenger</option>
                                                <option value="Hojaifa Islam">Hojaifa Islam</option>
                                                <option value="Zesan">Zesan</option>
                                                <option value="Belal Ahamed">Belal Ahamed</option>
                                                <option value="Ismail Hossain">Ismail Hossain</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="passenger" class="custom-label mb-1">Select Client As passenger</label>
                                            <select class="form-select form-control modal-single-select2">
                                                <option value="" selected disabled>Select CLient</option>
                                                <option value="Bitscol">Bitscol</option>
                                                <option value="Belal Ahamed">Belal Ahamed</option>
                                                <option value="Alamgir kabir">Alamgir kabir</option>
                                                <option value="Nahid Mostofa">Nahid Mostofa</option>
                                            </select>
                                        </div>
                                    </div>

                                    <hr>

                                    <p class="box-title">General Information</p>
                                    <div class="row details">
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Passenger Name : </strong>
                                            <p>...</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Email : </strong>
                                            <p>...</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Phone : </strong>
                                            <p>...</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>National Id : </strong>
                                            <p>...</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Gender : </strong>
                                            <p>...</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Address : </strong>
                                            <p>...</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="modalBtn">Done<i class="ms-2 ri-check-line"></i></button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="CustomService" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="CustomServiceLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="CustomServiceLabel">All Service List</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-12">
                        <div class="card table-card">
                            {{-- <div class="table-header">
                                <div class="table-title">Service</div>
                            </div> --}}
                            <div class="card-body custom-form">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row align-items-center mb-1">
                                            <div class="col-md-6 col-12">
                                                <input type="checkbox" class="btn-check check-all-input" id="check-all-services" autocomplete="off">
                                                <label class="btn btn-outline-primary check-all-btn" for="check-all-services">Check All</label><br>
                                            </div>
                                            <div class="col-md-6 col-12 checked-count">
                                                <span>Selected </span>
                                                <span class="checked-count-number">0</span>
                                                <span>Out of</span>
                                                <span class="total-checkbox">00</span>
                                            </div>
                                        </div>
    
                                        <div class="row">
                                            @foreach ($services as $service)
                                                <div class="col-md-6 col-12">
                                                    <div class="form-check">
                                                        <input 
                                                            type="checkbox" 
                                                            class="form-check-input service-checkbox custom-checkbox" 
                                                            name="service_id[]" 
                                                            id="service_{{ $service->id }}" 
                                                            value="{{ $service->id }}"
                                                        >
                                                        <label class="form-check-label custom-label" for="service_{{ $service->id }}">
                                                            {{ $service->name }}
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('custom-scripts')
    <script>
        $('.modal-single-select2').select2({
            placeholder: "Select a Passenger",
            dropdownParent: $('#addPassenger')
        });

        $('.submit-button').click(function(){
            $(this).css('opacity', '1');
            $(this).find('.spinner-border').removeClass('d-none');
            $(this).attr('disabled', true);
            $(this).closest('form').submit();
        });
    </script>

    <script src="{{ asset('admin/js/booking_old.js') }}"></script>

@endpush
