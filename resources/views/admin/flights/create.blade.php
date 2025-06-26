@extends('admin.app')
@section('title')
    Flight
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('flight.store') }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Flight</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('flight')}}">Flight</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Flight</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('flight')}}" class="add-new">Flight<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                

                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Airlines Name</label>
                                    <select class="form-control custom-input" name="airline_id">
                                        <option value="" disabled selected> -- Select Airline --</option>
                                        @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}">{{ $airline->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('airline_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('airline_id') }}
                                        </div>
                                    @endif
                                </div>


                                {{-- from --}}
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">From</label>
                                    <select class="form-control custom-input" name="from">
                                        <option value="" disabled selected> -- Select From --</option>
                                        @foreach ($airports as $airport)
                                            <option value="{{ $airport->id }}">{{ $airport->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('from'))
                                        <div class="error_msg">
                                            {{ $errors->first('from') }}
                                        </div>
                                    @endif
                                </div>
                                    
                                    {{-- to --}}    
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">To</label>
                                    <select class="form-control custom-input" name="to">
                                        <option value="" disabled selected> -- Select To --</option>
                                        @foreach ($airports as $airport)
                                            <option value="{{ $airport->id }}">{{ $airport->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('to'))
                                        <div class="error_msg">
                                            {{ $errors->first('to') }}
                                        </div>
                                    @endif
                                </div>
                                    
                                    {{-- flight no --}}
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Flight No</label>
                                    <input type="text" class="form-control custom-input" name="flight_no" placeholder="Flight No">
                                    @if($errors->has('flight_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('flight_no') }}
                                        </div>
                                    @endif
                                </div>
                                    
                                    {{-- fly date --}}
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Fly Date</label>
                                    <input type="date" class="form-control custom-input" name="fly_date" placeholder="Fly Date">
                                    @if($errors->has('fly_date'))
                                        <div class="error_msg">
                                            {{ $errors->first('fly_date') }}
                                        </div>
                                    @endif
                                </div>
                                    
                                    {{-- departure time --}}
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Departure Time</label>
                                    <input type="time" class="form-control custom-input" name="departure_time" placeholder="Departure Time">
                                    @if($errors->has('departure_time'))
                                        <div class="error_msg">
                                            {{ $errors->first('departure_time') }}
                                        </div>
                                    @endif
                                </div>
                                    
                                    {{-- arrival time --}}

                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Arrival Time</label>
                                    <input type="time" class="form-control custom-input" name="arrival_time" placeholder="Arrival Time">
                                    @if($errors->has('arrival_time'))
                                        <div class="error_msg">
                                            {{ $errors->first('arrival_time') }}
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
                                            <a href="{{route('flight')}}" class="btn leave-button">Leave</a>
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
