@extends('admin.app')
@section('title')
    Passenger Info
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
        <form action="{{ route('umrah_booking.passenger.info.update', ['id'=> $booking->id]) }}" method="POST" autocomplete="off" enctype="multipart/form-data">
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
                                            <a href="{{ route('umrah_booking.list') }}">Booking {{ $booking->booking_no }} </a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Update Passenger Info</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="wrapper_passenger">
                                @if($bookingPassengers && count($bookingPassengers) > 0)
                                    @foreach ($bookingPassengers as $key => $passenger)
                                        <div class="row single_passenger" id="passenger{{ $key + 1 }}">
                                            <div class="col-12 d-flex justify-content-between align-items-center">
                                                @if(!$loop->first)
                                                    <div class="box_title">Passenger {{ $key + 1 }} <i onclick="removePassenger({{ $key + 1 }})" class="removePassenger ri-subtract-line"></i></div>
                                                @else
                                                    <div class="box_title">Passenger {{ $key + 1 }}</div>
                                                @endif

                                                <a onclick="newPassengerOpenModal(this, {{ $key + 1 }})" class="newPassengerBtn" role="button">New Passenger</a>
                                            </div>
                                            <div class="col-xxl-8 col-12">
                                                <label for="name" class="custom-label">Passenger Name</label>
                                                <select class="form-select custom-input single-select2" name="passenger_id[]" onchange="getPassengerInfo(this.value, {{ $key + 1 }})">
                                                    <option selected disabled>Select Passenger</option>
                                                    @foreach ($allPerson as $person)
                                                        <option value="{{ $person->id }}" {{ $person->id == $passenger->contact_book_id ? 'selected' : '' }}>
                                                            {{ $person->first_name . ' ' . $person->last_name }}
                                                            ({{ !empty($person->phone_no) ? $person->phone_no : '' }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('passenger_id'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('passenger_id') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-xxl-4 col-xl-6 col-12">
                                                <label for="" class="custom-label">Passenger Type</label>
                                                <p class="fake-input" id="passengerType{{ $key + 1 }}">{{ $passenger->type }}</p>
                                            </div>
                                            <div class="col-xxl-4 col-xl-6 col-12">
                                                <label for="name" class="custom-label">Passenger Email</label>
                                                <p class="fake-input" id="passengerEmail{{ $key + 1 }}">{{ $passenger->contactBook->email }}</p>
                                            </div>
                                            <div class="col-xxl-4 col-xl-6 col-12">
                                                <label for="name" class="custom-label">Passenger Phone</label>
                                                <p class="fake-input" id="passengerPhone{{ $key + 1 }}">{{ $passenger->contactBook->phone_no }}</p>
                                            </div>
                                            <div class="col-xxl-4 col-xl-6 col-12">
                                                <label for="name" class="custom-label">Passport Number</label>
                                                <p class="fake-input" id="passportNumber{{ $key + 1 }}">{{ $passenger->passport_no }}</p>
                                            </div>
                                            <div class="col-xxl-4 col-xl-6 col-12">
                                                <label for="name" class="custom-label">National Id</label>
                                                <p class="fake-input" id="nationalId{{ $key + 1 }}">{{ $passenger->contactBook->nid }}</p>
                                            </div>
                                            <div class="col-xxl-4 col-xl-6 col-12">
                                                <label for="date_of_birth" class="custom-label">Date of Birth</label>
                                                <p class="fake-input" id="dateOfBirth{{ $key + 1 }}">{{ $passenger->contactBook->date_of_birth }}</p>
                                            </div>
                                            <div class="col-xxl-4 col-xl-6 col-12">
                                                <label for="passenger_address" class="custom-label">Address</label>
                                                <p class="fake-input" id="passengerAddress{{ $key + 1 }}">{{ $passenger->contactBook->address }}</p>
                                            </div>
                                        </div>
                                        @if(!$loop->last)
                                            <hr>
                                        @endif
                                    @endforeach
                                @else
                                    <div class="row single_passenger" id="passenger1">
                                        <div class="col-12 d-flex justify-content-between align-items-center">
                                            <div class="box_title">Passenger 1</div>
                                            <a onclick="newPassengerOpenModal(this, 1)" class="newPassengerBtn"
                                                role="button">New Passenger</a>
                                        </div>

                                        <div class="col-xxl-8 col-12">
                                            <label for="name" class="custom-label">Passenger Name</label>
                                            <select class="form-select custom-input single-select2"
                                                name="passenger_id[]" onchange="getPassengerInfo(this.value, 1)">
                                                <option selected disabled>Select Passenger</option>
                                                @foreach ($allPerson as $person)
                                                    <option value="{{ $person->id }}">
                                                        {{ $person->first_name . ' ' . $person->last_name }}
                                                        ({{ !empty($person->phone_no) ? $person->phone_no : '' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('passenger_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('passenger_id') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="" class="custom-label">Passenger Type</label>
                                            <p class="fake-input" id="passengerType1"></p>
                                        </div>


                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="name" class="custom-label">Passenger Email</label>
                                            <p class="fake-input" id="passengerEmail1"></p>
                                        </div>

                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="name" class="custom-label">Passenger Phone</label>
                                            <p class="fake-input" id="passengerPhone1"></p>
                                        </div>

                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="name" class="custom-label">Passport Number</label>
                                            <p class="fake-input" id="passportNumber1"></p>
                                        </div>

                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="name" class="custom-label">National Id</label>
                                            <p class="fake-input" id="nationalId1"></p>
                                        </div>

                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="date_of_birth" class="custom-label">Date of Birth</label>
                                            <p class="fake-input" id="dateOfBirth1"></p>
                                        </div>

                                        <div class="col-xxl-4 col-xl-6 col-12">
                                            <label for="passenger_address" class="custom-label">Address</label>
                                            <p class="fake-input" id="passengerAddress1"></p>
                                        </div>
                                    </div>
                                @endif
                                <a id="addPassengerBtn">Add Passenger</a>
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
                                            <button type="submit" class="btn submit-button">Save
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
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- passenger modal --}}
    <div class="modal fade" id="add_passenger_modal" tabindex="-1" aria-labelledby="add_passenger_modalLabel"
        aria-hidden="true">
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
                            <div class="col-md-8 mx-auto">
                                <label for="" class="custom-label">Reference</label>
                                <select class="form-select custom-input single-select2 modal-select" name="reference">
                                    <option disabled selected>Select Reference</option>
                                    @foreach ($allPerson as $person)
                                        <option value="{{ $person->id }}">
                                            {{ $person->first_name . ' ' . $person->last_name }}
                                            ({{ $person->type ?? 'N / A' }}{{ !empty($person->phone_no) ? ' - ' . $person->phone_no : '' }})
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('reference'))
                                    <div class="error_msg">
                                        {{ $errors->first('reference') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="first_name" class="custom-label">First Name</label>
                                <input type="text" class="form-control custom-input" name="first_name"
                                    placeholder="First Name" id="first_name">
                                @if ($errors->has('first_name'))
                                    <div class="error_msg">
                                        {{ $errors->first('first_name') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="custom-label">Last Name</label>
                                <input type="text" class="form-control custom-input" name="last_name"
                                    placeholder="Last Name" id="last_name">
                                @if ($errors->has('last_name'))
                                    <div class="error_msg">
                                        {{ $errors->first('last_name') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="" class="custom-label">Passenger Type <span>*</span></label>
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
                                <label for="email" class="custom-label">Email</label>
                                <input type="email" class="form-control custom-input" name="email"
                                    placeholder="Email" id="email">
                                @if ($errors->has('email'))
                                    <div class="error_msg">
                                        {{ $errors->first('email') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="" class="custom-label">Phone No</label>
                                <input type="text" class="form-control custom-input" name="phone_no"
                                    placeholder="Phone No">
                                @if ($errors->has('phone_no'))
                                    <div class="error_msg">
                                        {{ $errors->first('phone_no') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="" class="custom-label">Passport No</label>
                                <input type="text" class="form-control custom-input" name="passport_no"
                                    placeholder="Passport No">
                                @if ($errors->has('passport_no'))
                                    <div class="error_msg">
                                        {{ $errors->first('passport_no') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="" class="custom-label">National Id</label>
                                <input type="text" class="form-control custom-input" name="nid"
                                    placeholder="National Id">
                                @if ($errors->has('nid'))
                                    <div class="error_msg">
                                        {{ $errors->first('nid') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="date_of_birth" class="custom-label">Date of Birth</label>
                                <input type="date" class="form-control custom-input" name="date_of_birth"
                                    placeholder="Date of Birth" id="date_of_birth">
                                @if ($errors->has('date_of_birth'))
                                    <div class="error_msg">
                                        {{ $errors->first('date_of_birth') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="" class="custom-label">Address</label>
                                <input type="text" class="form-control custom-input" name="address"
                                    placeholder="Address">
                                @if ($errors->has('address'))
                                    <div class="error_msg">
                                        {{ $errors->first('address') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="" class="custom-label">Gender <span>*</span></label>

                                <div class="settings-radio-input">
                                    <div class="inner-settings-radio-input">
                                        <input type="radio" name="gender" id="Male" value="Male">
                                        <label for="Male">Male</label>
                                    </div>
                                    <div class="inner-settings-radio-input">
                                        <input type="radio" name="gender" id="Female" value="Female">
                                        <label for="Female">Female</label>
                                    </div>
                                    <div class="inner-settings-radio-input">
                                        <input type="radio" name="gender" id="Other" value="Other">
                                        <label for="Other">Other</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="" class="form-label custom-label">Description</label>
                                <textarea class="form-control custom-input" name="description" id="description" rows="5"
                                    placeholder="Description" style="resize: none; height: auto"></textarea>
                                @if ($errors->has('description'))
                                    <div class="error_msg">
                                        {{ $errors->first('description') }}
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


    <script>
        $(document).ready(function() {
            // add passenger
            $('#addPassengerBtn').click(function() {
                let passengerCount = $('.single_passenger').length + 1;
                let passenger = `
                    <hr>
                    <div class="row single_passenger" id="passenger${passengerCount}">
                        <div class="col-12 d-flex justify-content-between align-items-center">
                            <div class="box_title">Passenger ${passengerCount} <i onclick="removePassenger(${passengerCount})" class="removePassenger ri-subtract-line"></i></div>
                            <a onclick="newPassengerOpenModal(this, ${passengerCount})" class="newPassengerBtn" role="button">New Passenger</a>
                        </div>
                        <div class="col-xxl-8 col-12">
                            <label for="name" class="custom-label">Passenger Name</label>
                            <select class="form-select custom-input single-select2"
                                name="passenger_id[]" onchange="getPassengerInfo(this.value, ${passengerCount})">
                                <option selected disabled>Select Passenger</option>
                                @foreach ($allPerson as $person)
                                    <option value="{{ $person->id }}">
                                        {{ $person->first_name . ' ' . $person->last_name }}
                                        ({{ !empty($person->phone_no) ? $person->phone_no : '' }})
                                    </option>
                                @endforeach
                            </select>
                            @if ($errors->has('passenger_id'))
                                <div class="error_msg">
                                    {{ $errors->first('passenger_id') }}
                                </div>
                            @endif
                        </div>

                        <div class="col-xxl-4 col-xl-6 col-12">
                            <label for="" class="custom-label">Passenger Type</label>
                            <p class="fake-input" id="passengerType${passengerCount}"></p>
                        </div>


                        <div class="col-xxl-4 col-xl-6 col-12">
                            <label for="name" class="custom-label">Passenger Email</label>
                            <p class="fake-input" id="passengerEmail${passengerCount}"></p>
                        </div>

                        <div class="col-xxl-4 col-xl-6 col-12">
                            <label for="name" class="custom-label">Passenger Phone</label>
                            <p class="fake-input" id="passengerPhone${passengerCount}"></p>
                        </div>

                        <div class="col-xxl-4 col-xl-6 col-12">
                            <label for="name" class="custom-label">Passport Number</label>
                            <p class="fake-input" id="passportNumber${passengerCount}"></p>
                        </div>

                        <div class="col-xxl-4 col-xl-6 col-12">
                            <label for="name" class="custom-label">National Id</label>
                            <p class="fake-input" id="nationalId${passengerCount}"></p>
                        </div>

                        <div class="col-xxl-4 col-xl-6 col-12">
                            <label for="date_of_birth" class="custom-label">Date of Birth</label>
                            <p class="fake-input" id="dateOfBirth${passengerCount}"></p>
                        </div>

                        <div class="col-xxl-4 col-xl-6 col-12">
                            <label for="passenger_address" class="custom-label">Address</label>
                            <p class="fake-input" id="passengerAddress${passengerCount}"></p>
                        </div>
                    </div>`;

                $('#addPassengerBtn').before(passenger);

                $('.single-select2').select2();

            });

        });

        function getPassengerInfo(value, id) {
            const fields = [
                { field: 'type', selector: `#passengerType${id}` },
                { field: 'email', selector: `#passengerEmail${id}` },
                { field: 'phone_no', selector: `#passengerPhone${id}` },
                { field: 'passport_no', selector: `#passportNumber${id}` },
                { field: 'nid', selector: `#nationalId${id}` },
                { field: 'date_of_birth', selector: `#dateOfBirth${id}`, formatDate: true },
                { field: 'address', selector: `#passengerAddress${id}` }
            ];
            $.ajax({
                url: "{{ route('get.passenger.info') }}",
                type: 'GET',
                data: {
                    id: value
                },
                beforeSend: function() {
                    fields.forEach(field => $(field.selector).text('Loading...'));
                },
                success: function(data) {
                    fields.forEach(field => {
                        let value = data;
                        field.field.split('.').forEach(key => value = value[key]);
                        if (field.formatDate) {
                            let date = new Date(value);
                            value = date.getFullYear() + '-' + (date.getMonth() + 1) + '-' + date
                                .getDate();
                        }
                        $(field.selector).text(value || '--');
                    });
                },
                error: function(xhr, status, error) {
                    swal('Error', 'Something went wrong', 'error');
                    fields.forEach(field => $(field.selector).text(''));
                }
            });
        }


        function removePassenger(id) {
            $('#passenger' + id).prev('hr').remove();
            $('#passenger' + id).remove();
        }

        function newPassengerOpenModal(element, id) {
            $('#add_passenger_modalLabel').text('Add New Passenger');
            $('#thPassenger').val(id);
            $('#add_passenger_modal').modal('show');
        }

        function createPassenger() {
            let formData = {
                id: $('#modal-form #thPassenger').val(),
                first_name: $('#modal-form input[name="first_name"]').val(),
                last_name: $('#modal-form input[name="last_name"]').val(),
                reference: $('#modal-form select[name="reference"]').val(),
                type: $('#modal-form select[name="type"]').val(),
                email: $('#modal-form input[name="email"]').val(),
                phone_no: $('#modal-form input[name="phone_no"]').val(),
                passport_no: $('#modal-form input[name="passport_no"]').val(),
                nid: $('#modal-form input[name="nid"]').val(),
                date_of_birth: $('#modal-form input[name="date_of_birth"]').val(),
                address: $('#modal-form input[name="address"]').val(),
                gender: $('#modal-form input[name="gender"]:checked').val(),
                description: $('#modal-form textarea[name="description"]').val(),
                _token: '{{ csrf_token() }}'
            };
            if (!formData.type || !formData.gender) {
                swal('Error', 'Required fields are not filled', 'error');
                return;
            }
            $.ajax({
                url: "{{ route('create.passenger') }}",
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    $('#add_passenger_modal .modal-footer .btn-primary').text('Adding...').attr('disabled',
                        true);
                },
                success: function(data) {
                    if (data && data.id) {
                        $('#add_passenger_modal').modal('hide');

                        $('select[name="passenger_id[]"]').append(
                            `<option value="${data.id}">${data.first_name} ${data.last_name}</option>`).val(
                            data.id).trigger('change');

                        $('#modal-form').find('input, select, textarea').val('').prop('checked', false).trigger(
                            'change');

                        getPassengerInfo(data.id, formData.id);
                    } else {
                        swal('Error', 'Failed to add passenger. Please try again.', 'error');
                    }
                    $('#add_passenger_modal .modal-footer .btn-primary').text('Add').attr('disabled', false);
                },
                error: function(xhr, status, error) {
                    swal('Error', xhr.responseJSON?.message || 'Something went wrong', 'error');
                    $('#add_passenger_modal .modal-footer .btn-primary').text('Add').attr('disabled', false);
                }
            });

        }

    </script>
@endpush
