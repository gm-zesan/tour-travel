@extends('admin.app')
@section('title')
Accommodation
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('accommodation.store') }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Accommodation</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('accommodation')}}">Accommodation</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Accommodation</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('accommodation')}}" class="add-new">Accommodation<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Country</label>
                                    <select class="form-select custom-input single-select2" name="country_id">
                                        <option disabled selected> -- Select Country --</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('country_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('country_id') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">State</label>
                                    <select class="form-select custom-input single-select2" name="state">
                                        <option disabled selected> -- Select State --</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->state_name }}">{{ $state->state_name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('state'))
                                        <div class="error_msg">
                                            {{ $errors->first('state') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">City</label>
                                    <select class="form-select custom-input single-select2" name="city_id">
                                        <option disabled selected> -- Select City --</option>
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->id }}">{{ $city->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('city_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('city_id') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="hotel_id" class="form-label custom-label">Hotel</label>
                                    <select class="form-select custom-input single-select2" name="hotel_id">
                                        <option disabled selected> -- Select Hotel --</option>
                                        @foreach ($hotels as $hotel)
                                            <option value="{{ $hotel->id }}">{{ $hotel->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('hotel_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('hotel_id') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Room Type</label>
                                    <select class="form-select custom-input single-select2" name="room_type_id">
                                        <option disabled selected> -- Select Room Type --</option>
                                        @foreach ($room_types as $room_type)
                                            <option value="{{ $room_type->id }}">{{ $room_type->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('room_type_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('room_type_id') }}
                                        </div>
                                    @endif
                                </div>

                                

                                <div class="col-md-6">
                                    <label for="cost" class="form-label custom-label">Cost</label>
                                    <input type="text" class="form-control custom-input" name="cost" placeholder="Cost" id="cost">
                                    @if($errors->has('cost'))
                                        <div class="error_msg">
                                            {{ $errors->first('cost') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Vendor</label>
                                    <select class="form-select custom-input single-select2" name="vendor_id">
                                        <option disabled selected> -- Select Vendor --</option>
                                        @foreach ($vendors as $vendor)
                                            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('vendor_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('vendor_id') }}
                                        </div>
                                    @endif
                                </div> --}}


                                <div class="col-md-6">
                                    <label for="person_per_room" class="form-label custom-label">Person Per Room</label>
                                    <input type="text" class="form-control custom-input" name="person_per_room" placeholder="Person Per Room" id="person_per_room">
                                    @if($errors->has('person_per_room'))
                                        <div class="error_msg">
                                            {{ $errors->first('person_per_room') }}
                                        </div>
                                    @endif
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
                                            <button type="submit" class="btn submit-button">Save
                                                <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                                </span>
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <a href="{{route('accommodation')}}" class="btn leave-button">Leave</a>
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
@endpush
