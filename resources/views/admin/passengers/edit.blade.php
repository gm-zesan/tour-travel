@extends('admin.app')
@section('title')
    Passenger
@endsection
@section('content')
    <div class="container-fluid my-4">
        <form action="{{ route('passenger.update', ['id' => $passenger->id]) }}" method="POST"
            enctype="multipart/form-data" autocomplete="off">
            @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Passenger</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('passenger')}}">Passenger</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Passenger</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('passenger')}}" class="add-new">Passenger List<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            <div class="row">
                                {{-- reference --}}
                                <div class="col-md-8 mx-auto">
                                    <label for="" class="form-label custom-label">Reference</label>
                                    <select class="form-select custom-input single-select2" name="reference">
                                        @foreach ($allPerson as $person)
                                            <option value="{{ $person->id }}" {{ $person->id == $passenger->reference ? 'selected' : '' }}>{{ $person->first_name }} {{ $person->last_name }} ( {{ $person->type }} )</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('reference'))
                                        <div class="error_msg">
                                            {{ $errors->first('reference') }}
                                        </div>
                                    @endif
                                </div>


                                <div class="col-md-6">
                                    <label for="first_name" class="form-label custom-label">First Name</label>
                                    <input type="text" class="form-control custom-input" name="first_name" value="{{ $passenger->contactBook->first_name }}" id="first_name">
                                    @if($errors->has('first_name'))
                                        <div class="error_msg">
                                            {{ $errors->first('first_name') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="last_name" class="form-label custom-label">Last Name</label>
                                    <input type="text" class="form-control custom-input" name="last_name" value="{{ $passenger->contactBook->last_name }}" id="last_name">
                                    @if($errors->has('last_name'))
                                        <div class="error_msg">
                                            {{ $errors->first('last_name') }}
                                        </div>
                                    @endif
                                </div>


                                {{-- type select --}}
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Passenger Type</label>
                                    <select class="form-select custom-input single-select2" name="type">
                                        <option value="adult" {{ $passenger->type == 'adult' ? 'selected' : '' }}>Adult</option>
                                        <option value="child" {{ $passenger->type == 'child' ? 'selected' : '' }}>Child</option>
                                        <option value="infant" {{ $passenger->type == 'infant' ? 'selected' : '' }}>Infant</option>
                                    </select>
                                    @if($errors->has('type'))
                                        <div class="error_msg">
                                            {{ $errors->first('type') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label custom-label">Email</label>
                                    <input type="email" class="form-control custom-input" name="email" value="{{$passenger->contactBook->email}}" id="email">
                                    @if($errors->has('email'))
                                        <div class="error_msg">
                                            {{ $errors->first('email') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Phone No</label>
                                    <input type="text" class="form-control custom-input" name="phone_no" value="{{$passenger->contactBook->phone_no}}">
                                    @if($errors->has('phone_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('phone_no') }}
                                        </div>
                                    @endif
                                </div>


                                {{-- date_of_birth --}}
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Date of Birth</label>
                                    <input type="date" class="form-control custom-input" name="date_of_birth" value="{{$passenger->contactBook->date_of_birth}}">
                                    @if($errors->has('date_of_birth'))
                                        <div class="error_msg">
                                            {{ $errors->first('date_of_birth') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">National Id</label>
                                    <input type="text" class="form-control custom-input" name="nid" value="{{$passenger->contactBook->nid}}">
                                    @if($errors->has('nid'))
                                        <div class="error_msg">
                                            {{ $errors->first('nid') }}
                                        </div>
                                    @endif
                                </div>


                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Passport No</label>
                                    <input type="text" class="form-control custom-input" name="passport_no" value="{{ $passenger->passport_no }}">
                                    @if($errors->has('passport_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('passport_no') }}
                                        </div>
                                    @endif
                                </div>

                                

                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Address</label>
                                    <input type="text" class="form-control custom-input" name="address" value="{{$passenger->contactBook->address}}">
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
                                            <input type="radio" name="gender" id="Male" value="Male" {{ $passenger->contactBook->gender == 'Male' ? 'checked' : '' }}>
                                            <label for="Male">Male</label>
                                        </div>
                                        <div class="inner-settings-radio-input">
                                            <input type="radio" name="gender" id="Female" value="Female" {{ $passenger->contactBook->gender == 'Female' ? 'checked' : '' }}>
                                            <label for="Female">Female</label>
                                        </div>
                                        <div class="inner-settings-radio-input">
                                            <input type="radio" name="gender" id="Other" value="Other" {{ $passenger->contactBook->gender == 'Other' ? 'checked' : '' }}>
                                            <label for="Other">Other</label>
                                        </div>
                                    </div>
                                </div>
                                

                                <div class="col-12">
                                    <label for="" class="form-label custom-label">Description</label>
                                    <textarea class="form-control custom-input" name="description" id="description" rows="5" style="resize: none; height: auto">{{ $passenger->contactBook->description }}</textarea>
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


                <div class="col-md-4">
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
                                            <a href="{{route('passenger')}}" class="btn leave-button">Leave</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Profile Image</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="image-select-file">
                                        <label class="form-label custom-label" for="image">
                                            <input type="hidden" id="image_data" class="form-control custom-input" name="image_data">
                                            <input type="file" id="image" class="form-file-input form-control custom-input d-none" onchange="imageUpload(this)" name="image">
                                            <div class="user-image">
                                                @if($passenger->image)
                                                    <img id="imagePreview" src="{{asset($passenger->image)}}" alt="" class="image-preview">
                                                @else
                                                    <i id="imagePreviewNo" class="ri-user-3-line no-image-preview"></i>
                                                @endif
                                                <img id="imagePreview" src="{{asset('admin/assets/images/default.jpg')}}" alt="" class="image-preview d-none">
                                                <span class="formate-error imageerror"></span>
                                            </div>
                                            <span class="upload-btn">Upload Iamge</span>
                                        </label>
                                    </div>

                                    <div class="delete-btn mt-2 d-none remove-image" id="imageDelete" onclick="removeImage('image')">Remove image</div>

                                    @if($errors->has('image'))
                                        <div class="error_msg">
                                            {{ $errors->first('image') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                        </div>

                        <div class="col-md-6">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">NId Front Image</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="image-select-file id-card-image">
                                        <label class="form-label custom-label" for="nid_front_image">
                                            <input type="hidden" id="nid_front_image_data" class="form-control custom-input" name="nid_front_image_data">
                                            <input type="file" id="nid_front_image" class="form-file-input form-control custom-input d-none" onchange="imageUpload(this)" name="nid_front_image">
                                            <div class="user-image">
                                                @if($passenger->nid_front_image)
                                                    <img id="nid_front_imagePreview" src="{{asset($passenger->nid_front_image)}}" alt="" class="image-preview">
                                                @else
                                                    <i id="nid_front_imagePreviewNo" class="ri-pass-valid-line no-image-preview"></i>
                                                @endif
                                                <img id="nid_front_imagePreview" src="{{asset('admin/assets/images/default.jpg')}}" alt="" class="image-preview d-none">
                                                <span class="formate-error nid_front_imageerror"></span>
                                            </div>
                                            <span class="upload-btn">Upload Iamge</span>
                                        </label>
                                    </div>

                                    <div class="delete-btn mt-2 d-none remove-image" id="nid_front_imageDelete" onclick="removeImage('nid_front_image')">Remove image</div>

                                    @if($errors->has('nid_front_image'))
                                        <div class="error_msg">
                                            {{ $errors->first('nid_front_image') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">NId Back Image</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="image-select-file id-card-image">
                                        <label class="form-label custom-label" for="nid_back_image">
                                            <input type="hidden" id="nid_back_image_data" class="form-control custom-input" name="nid_back_image_data">
                                            <input type="file" id="nid_back_image" class="form-file-input form-control custom-input d-none" onchange="imageUpload(this)" name="nid_back_image">
                                            <div class="user-image">
                                                @if($passenger->nid_back_image)
                                                    <img id="nid_back_imagePreview" src="{{asset($passenger->nid_back_image)}}" alt="" class="image-preview">
                                                @else
                                                    <i id="nid_back_imagePreviewNo" class="ri-pass-valid-line no-image-preview"></i>
                                                @endif
                                                <img id="nid_back_imagePreview" src="{{asset('admin/assets/images/default.jpg')}}" alt="" class="image-preview d-none">
                                                <span class="formate-error nid_back_imageerror"></span>
                                            </div>
                                            <span class="upload-btn">Upload Iamge</span>
                                        </label>
                                    </div>

                                    <div class="delete-btn mt-2 d-none remove-image" id="nid_back_imageDelete" onclick="removeImage('nid_back_image')">Remove image</div>

                                    @if($errors->has('nid_back_image'))
                                        <div class="error_msg">
                                            {{ $errors->first('nid_back_image') }}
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
                    // setProfileImage(e, imageName);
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
            // setProfileImage();
        }
    </script>


@endpush
