@extends('admin.app')
@section('title')
Accommodation
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('accommodation.update', ['id' => $accommodation->id]) }}" method="POST" autocomplete="off">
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
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Accommodation</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('accommodation')}}" class="add-new">Accommodation<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Country</label>
                                    <select class="form-control custom-input" name="country_id">
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" {{ $accommodation->country_id == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('country_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('country_id') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="city_id" class="form-label custom-label">City</label>
                                    <select class="form-select custom-input single-select2" name="city_id">
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->id }}" {{ $accommodation->city_id == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('city_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('city_id') }}
                                        </div>
                                    @endif
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Hotel</label>
                                    <select class="form-select custom-input single-select2" name="hotel_id">
                                        @foreach ($hotels as $hotel)
                                            <option value="{{ $hotel->id }}" {{ $accommodation->hotel_id == $hotel->id ? 'selected' : '' }}>{{ $hotel->name }}</option>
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
                                        @foreach ($room_types as $room_type)
                                            <option value="{{ $room_type->id }}"  {{ $accommodation->room_type_id == $room_type->id ? 'selected' : '' }}>{{ $room_type->name }}</option>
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
                                    <input type="text" class="form-control custom-input" name="cost" value="{{$accommodation->cost}}" id="cost">
                                    @if($errors->has('cost'))
                                        <div class="error_msg">
                                            {{ $errors->first('cost') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Vendor</label>
                                    <select class="form-select custom-input single-select2" name="vendor_id">
                                        @foreach ($vendors as $vendor)
                                            <option value="{{ $vendor->id }}" {{ $accommodation->vendor_id == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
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
                                    <input type="text" class="form-control custom-input" name="person_per_room" value="{{$accommodation->person_per_room}}" id="person_per_room">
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
                                            <button type="submit" class="btn submit-button">Update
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
