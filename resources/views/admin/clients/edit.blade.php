@extends('admin.app')
@section('title')
Client
@endsection

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('client.update', ['id' => $client->id]) }}" method="POST" autocomplete="off" enctype="multipart/form-data">
        @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Client</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('client')}}">Client</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Client</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('client')}}" class="add-new">Client<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">

                                {{-- agent_id --}}
                                <div class="col-md-8 mx-auto">
                                    <label for="agent_id" class="form-label custom-label">Agent</label>
                                    <select class="form-select custom-input single-select2" name="agent_id">
                                        <option disabled selected> -- Select Agent --</option>
                                        @foreach ($agents as $agent)
                                            <option value="{{ $agent->id }}" {{ $agent->id == $client->agent_id ? 'selected' : '' }}>{{ $agent->contactBook->first_name }} {{ $agent->contactBook->last_name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('agent_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('agent_id') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- source --}}
                                <div class="col-md-6">
                                    <label for="source" class="form-label custom-label">Source</label>
                                    <input type="text" class="form-control custom-input" name="source" id="source" value="{{ $client->source }}">
                                    @if($errors->has('source'))
                                        <div class="error_msg">
                                            {{ $errors->first('source') }}
                                        </div>
                                    @endif
                                </div>

                                
                                
                                <div class="col-md-6">
                                    <label for="client_type_id" class="form-label custom-label">Client Type</label>
                                    <select class="form-select custom-input single-select2" name="client_type_id">
                                        <option disabled selected> -- Select Client Type --</option>
                                        @foreach ($client_types as $client_type)
                                            <option value="{{ $client_type->id }}" {{ $client_type->id == $client->client_type_id ? 'selected' : '' }}>{{ $client_type->name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('client_type_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('client_type_id') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="first_name" class="form-label custom-label">First Name</label>
                                    <input type="text" class="form-control custom-input" name="first_name" value="{{ $client->contactBook->first_name }}" id="first_name">
                                    @if($errors->has('first_name'))
                                        <div class="error_msg">
                                            {{ $errors->first('first_name') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="last_name" class="form-label custom-label">Last Name</label>
                                    <input type="text" class="form-control custom-input" name="last_name" value="{{ $client->contactBook->last_name }}" id="last_name">
                                    @if($errors->has('last_name'))
                                        <div class="error_msg">
                                            {{ $errors->first('last_name') }}
                                        </div>
                                    @endif
                                </div>
                                

                                <div class="col-md-6">
                                    <label for="email" class="form-label custom-label">Email</label>
                                    <input type="email" class="form-control custom-input" name="email" value="{{$client->contactBook->email}}" id="email">
                                    @if($errors->has('email'))
                                        <div class="error_msg">
                                            {{ $errors->first('email') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Phone No</label>
                                    <input type="text" class="form-control custom-input" name="phone_no" value="{{$client->contactBook->phone_no}}">
                                    @if($errors->has('phone_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('phone_no') }}
                                        </div>
                                    @endif
                                </div>


                                {{-- date_of_birth --}}
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Date of Birth</label>
                                    <input type="date" class="form-control custom-input" name="date_of_birth" value="{{$client->contactBook->date_of_birth}}">
                                    @if($errors->has('date_of_birth'))
                                        <div class="error_msg">
                                            {{ $errors->first('date_of_birth') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">National Id</label>
                                    <input type="text" class="form-control custom-input" name="nid" value="{{$client->contactBook->nid}}">
                                    @if($errors->has('nid'))
                                        <div class="error_msg">
                                            {{ $errors->first('nid') }}
                                        </div>
                                    @endif
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="trade_license" class="form-label custom-label">Trade License</label>
                                    <input type="text" class="form-control custom-input" name="trade_license" value="{{ $client->trade_license }}" id="trade_license">
                                    @if($errors->has('trade_license'))
                                        <div class="error_msg">
                                            {{ $errors->first('trade_license') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Address</label>
                                    <input type="text" class="form-control custom-input" name="address" value="{{$client->contactBook->address}}">
                                    @if($errors->has('address'))
                                        <div class="error_msg">
                                            {{ $errors->first('address') }}
                                        </div>
                                    @endif
                                </div>

                                

                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Gender</label>

                                    <div class="settings-radio-input">
                                        <div class="inner-settings-radio-input">
                                            <input type="radio" name="gender" id="Male" value="Male" {{ $client->contactBook->gender == 'Male' ? 'checked' : '' }}>
                                            <label for="Male">Male</label>
                                        </div>
                                        <div class="inner-settings-radio-input">
                                            <input type="radio" name="gender" id="Female" value="Female" {{ $client->contactBook->gender == 'Female' ? 'checked' : '' }}>
                                            <label for="Female">Female</label>
                                        </div>
                                        <div class="inner-settings-radio-input">
                                            <input type="radio" name="gender" id="Other" value="Other" {{ $client->contactBook->gender == 'Other' ? 'checked' : '' }}>
                                            <label for="Other">Other</label>
                                        </div>
                                    </div>
                                </div>



                                

                                <div class="col-12">
                                    <label for="" class="form-label custom-label">Description</label>
                                    <textarea class="form-control custom-input" name="description" id="description" rows="5" style="resize: none; height: auto">{{ $client->contactBook->description }}</textarea>
                                    @if($errors->has('description'))
                                        <div class="error_msg">
                                            {{ $errors->first('description') }}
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
                                            <a href="{{route('client')}}" class="btn leave-button">Leave</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        {{-- <div class="col-12">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Service</div>
                                </div>
                                <div class="card-body custom-form">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row align-items-center mb-1">
                                                <div class="col-xxl-6 col-xl-5 col-12">
                                                    <input type="checkbox" class="btn-check check-all-input" id="check-all-services" autocomplete="off">
                                                    <label class="btn btn-outline-primary check-all-btn" for="check-all-services">Check All</label><br>
                                                </div>
                                                <div class="col-xxl-6 col-xl-7 col-12 checked-count">
                                                    <span>Selected </span>
                                                    <span class="checked-count-number">{{ count($clientServices) }}</span>
                                                    <span>Out of</span>
                                                    <span class="total-checkbox">{{ count($services) }}</span>
                                                </div>
                                            </div>
        
                                            <div class="row">
                                                @foreach ($services as $service)
                                                    <div class="col-xxl-6 col-12">
                                                        <div class="form-check">
                                                            <input 
                                                                type="checkbox" 
                                                                class="form-check-input service-checkbox custom-checkbox" 
                                                                name="service_id[]" 
                                                                id="service_{{ $service->id }}" 
                                                                value="{{ $service->id }}"
                                                                {{ in_array($service->id, $client->services->pluck('id')->toArray()) ? 'checked' : '' }}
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
                        </div> --}}

                        <div class="col-md-12">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Profile Image</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="image-select-file">
                                        <label class="form-label custom-label" for="cover_image">
                                            <input type="hidden" id="cover_image_data" class="form-control custom-input" name="cover_image_data">
                                            <input type="file" id="cover_image" class="form-file-input form-control custom-input d-none" onchange="imageUpload(this)" name="image">
                                            <div class="user-image">
                                                <img id="cover_imagePreview" src="{{ $client->contactBook->image ? asset($client->contactBook->image) : asset('images/admin/default.jpg') }}" alt="" class="image-preview">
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


    <script>
        $(function() {
            $(document).on('change', '#service_category_id', function() {
                var service_category_id = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: "{{ route('get-service-by-category') }}",
                    data: {
                        id: service_category_id
                    },
                    dataType: 'JSON',
                    success: function(response) {
                        var option = '';
                        option += '<option value="" disabled selected> Select Account No </option>';
                        $.each(response, function(key, value) {
                            option += '<option value="' + value.id + '">' + value.name +
                                '</option>';
                        });
                        var service_id = $('#service_id');
                        service_id.empty();
                        service_id.append(option);
                    }

                });
            })
        })
    </script>
    
@endpush
