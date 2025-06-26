@extends('admin.app')
@section('title')
    Airport
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('airport.store') }}" method="POST" autocomplete="off">
            @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Airport</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('airport')}}">Airport</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Airport</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('airport')}}" class="add-new">Airport<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Airport Name</label>
                                    <input type="text" class="form-control custom-input" name="name" placeholder="Airport name" id="name">
                                    @if($errors->has('name'))
                                        <div class="error_msg">
                                            {{ $errors->first('name') }}
                                        </div>
                                    @endif
                                </div>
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
                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Country</label>
                                    <select class="form-select custom-input single-select2" name="country_id">
                                        <option value="" disabled selected> -- Select Country --</option>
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
                                            <a href="{{route('airport')}}" class="btn leave-button">Leave</a>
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
