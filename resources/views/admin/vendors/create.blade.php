@extends('admin.app')
@section('title')
Vendor
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('vendor.store') }}" method="POST" autocomplete="off">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Vendor</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('vendor')}}">Vendor</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Vendor</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('vendor')}}" class="add-new">Vendor<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">
                                
                                

                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Vendor Name</label>
                                    <input type="text" class="form-control custom-input" name="name" placeholder="Clients name" id="name">
                                    @if($errors->has('name'))
                                        <div class="error_msg">
                                            {{ $errors->first('name') }}
                                        </div>
                                    @endif
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label custom-label">Email</label>
                                    <input type="email" class="form-control custom-input" name="email" placeholder="Email" id="email">
                                    @if($errors->has('email'))
                                        <div class="error_msg">
                                            {{ $errors->first('email') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Phone No</label>
                                    <input type="text" class="form-control custom-input" name="phone" placeholder="Phone No">
                                    @if($errors->has('phone'))
                                        <div class="error_msg">
                                            {{ $errors->first('phone') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- <div class="col-md-6">
                                    <label for="service_id" class="form-label custom-label">Service</label>
                                    <select class="form-select custom-input single-select2" name="service_id[]" id="multiple-service" multiple="multiple">
                                        @foreach ($services as $service)
                                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('service_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('service_id') }}
                                        </div>
                                    @endif
                                </div> --}}

                                
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Status</label>

                                    <div class="settings-radio-input">
                                        <div class="inner-settings-radio-input">
                                            <input type="radio" name="status" id="s-yes" value="1">
                                            <label for="s-yes">Active</label>
                                        </div>
                                        <div class="inner-settings-radio-input">
                                            <input type="radio" name="status" id="s-no" value="0">
                                            <label for="s-no">Inactive</label>
                                        </div>
                                    </div>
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


                                <div class="col-12">
                                    <label class="form-label custom-label">Service</label>
                                    <div class="row align-items-center mb-1">
                                        <div class="col-md-6">
                                            <input type="checkbox" class="btn-check check-all-input" id="check-all-services" autocomplete="off">
                                            <label class="btn btn-outline-primary check-all-btn" for="check-all-services">Check All</label><br>
                                        </div>
                                        <div class="col-md-6 checked-count">
                                            <span>Selected </span>
                                            <span class="checked-count-number">0</span>
                                            <span>Out of</span>
                                            <span class="total-checkbox">{{ count($services) }}</span>
                                        </div>
                                    </div>

                                    <div class="row">
                                        @foreach ($services as $service)
                                            <div class="col-md-6">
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
                                            <a href="{{route('vendor')}}" class="btn leave-button">Leave</a>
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
        $(document).ready(function() {
            $('#multiple-service').select2();
        });
    </script>


    <script>
        $('.submit-button').click(function(){
            $(this).css('opacity', '1');
            $(this).find('.spinner-border').removeClass('d-none');
            $(this).attr('disabled', true);
            $(this).closest('form').submit();
        });
    </script>

    {{-- check and uncheck all services --}}
    <script>
        $(document).ready(function() {
            // Master checkbox to check/uncheck all
            $('#check-all-services').on('change', function() {
                var isChecked = $(this).is(':checked');
                $('.service-checkbox').prop('checked', isChecked);

                // Update the count of checked checkboxes
                var checkedCount = $('.service-checkbox:checked').length;
                $('.checked-count-number').text(checkedCount);
            });

            // Ensure "Check All" reflects the state of individual checkboxes
            $('.service-checkbox').on('change', function() {
                var allChecked = $('.service-checkbox:checked').length === $('.service-checkbox').length;
                $('#check-all-services').prop('checked', allChecked);

                // Update the count of checked checkboxes
                var checkedCount = $('.service-checkbox:checked').length;
                $('.checked-count-number').text(checkedCount);

            });
        });

    </script>
    
@endpush
