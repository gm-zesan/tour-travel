@extends('admin.app')
@section('title')
Passport
@endsection
@push('custom-style')
    <style>
        .content-body .table-card .custom-form .id-card-image .custom-label .user-image .no-image-preview {
            font-size: 75px;
            line-height: 1;
            height: auto;
            width: auto;
            padding: 0 10px;
            border: 3px solid rgba(132, 90, 223, 0.5);
            border-radius: 0;
            text-align: center;
            color: rgba(132, 90, 223, 0.5);
            margin-bottom: 16px;
        }

        .content-body .table-card .custom-form .id-card-image .custom-label .user-image .image-preview {
            height: 65px;
            width: 125px;
            -o-object-fit: cover;
            object-fit: cover;
            border: 3px solid rgba(132, 90, 223, 0.5);
            border-radius: 0;
            padding: 0;
            text-align: center;
            color: rgba(132, 90, 223, 0.5);
            margin-bottom: 0;
        }
        .content-body .table-card .custom-form .id-card-image .custom-label .upload-btn {
            margin-top: 8px;
        }
    </style>
    
@endpush
@section('content')
    <div class="container-fluid my-4">
        <form action="{{ route('passport.update', ['id' => $passport->id]) }}" method="POST"
            enctype="multipart/form-data" autocomplete="off">
            @csrf
            <div class="row">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Passport</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('passport')}}">Passport</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Passport</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('passport')}}" class="add-new">Passport List<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            
                            <div class="row">

                                {{-- passenger_id --}}
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Passenger</label>
                                    <select class="form-select custom-input single-select2" name="passenger_id" id="passenger_id">
                                        @foreach ($passengers as $passenger)
                                            <option value="{{ $passenger->id }}" {{ $passport->passenger_id == $passenger->id ? 'selected':''}}>
                                                {{ $passenger->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('passenger_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('passenger_id') }}
                                        </div>
                                    @endif
                                </div>


                                {{-- passport_no --}}
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Passport No</label>
                                    <input type="text" class="form-control custom-input" name="passport_no" value="{{ $passport->passport_no }}">
                                    @if($errors->has('passport_no'))
                                        <div class="error_msg">
                                            {{ $errors->first('passport_no') }}
                                        </div>
                                    @endif
                                </div>


                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Name</label>
                                    <input type="text" class="form-control custom-input" name="name" value="{{ $passport->name }}" id="name">
                                    @if($errors->has('name'))
                                        <div class="error_msg">
                                            {{ $errors->first('name') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label custom-label">Email</label>
                                    <input type="email" class="form-control custom-input" name="email" value="{{ $passport->email }}" id="email">
                                    @if($errors->has('email'))
                                        <div class="error_msg">
                                            {{ $errors->first('email') }}
                                        </div>
                                    @endif
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Phone No</label>
                                    <input type="text" class="form-control custom-input" name="phone" value="{{ $passport->phone }}">
                                    @if($errors->has('phone'))
                                        <div class="error_msg">
                                            {{ $errors->first('phone') }}
                                        </div>
                                    @endif
                                </div>


                                

                                {{-- n_id --}}
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">NID</label>
                                    <input type="text" class="form-control custom-input" name="n_id" value="{{ $passport->n_id }}">
                                    @if($errors->has('n_id'))
                                        <div class="error_msg">
                                            {{ $errors->first('n_id') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- date_of_birth --}}
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Date of Birth</label>
                                    <input type="date" class="form-control custom-input" name="date_of_birth" value="{{ $passport->date_of_birth }}">
                                    @if($errors->has('date_of_birth'))
                                        <div class="error_msg">
                                            {{ $errors->first('date_of_birth') }}
                                        </div>
                                    @endif
                                </div>

                                {{-- date_of_issue --}}
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Date of Issue</label>
                                    <input type="date" class="form-control custom-input" name="date_of_issue" value="{{ $passport->date_of_issue }}">
                                    @if($errors->has('date_of_issue'))
                                        <div class="error_msg">
                                            {{ $errors->first('date_of_issue') }}
                                        </div>
                                    @endif
                                </div>
                                    
                                    {{-- date_of_expiry --}}
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Date of Expiry</label>
                                    <input type="date" class="form-control custom-input" name="date_of_expiry" value="{{ $passport->date_of_expiry }}">
                                    @if($errors->has('date_of_expiry'))
                                        <div class="error_msg">
                                            {{ $errors->first('date_of_expiry') }}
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
                                            <a href="{{route('passport')}}" class="btn leave-button">Leave</a>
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
                                                @if($passport->image)
                                                    <img id="imagePreview" src="{{asset($passport->image)}}" alt="" class="image-preview">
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
                                    <div class="table-title">Passport Image</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="image-select-file id-card-image">
                                        <label class="form-label custom-label" for="passport_image">
                                            <input type="hidden" id="passport_image_data" class="form-control custom-input" name="passport_image_data">
                                            <input type="file" id="passport_image" class="form-file-input form-control custom-input d-none" onchange="imageUpload(this)" name="passport_image">
                                            <div class="user-image">
                                                @if($passport->passport_image)
                                                    <img id="passport_imagePreview" src="{{asset($passport->passport_image)}}" alt="" class="image-preview">
                                                @else
                                                    <i id="passport_imagePreviewNo" class="ri-pass-valid-line no-image-preview"></i>
                                                @endif
                                                <img id="passport_imagePreview" src="{{asset('admin/assets/images/default.jpg')}}" alt="" class="image-preview d-none">
                                                <span class="formate-error passport_imageerror"></span>
                                            </div>
                                            <span class="upload-btn">Upload Iamge</span>
                                        </label>
                                    </div>

                                    <div class="delete-btn mt-2 d-none remove-image" id="passport_imageDelete" onclick="removeImage('passport_image')">Remove image</div>

                                    @if($errors->has('passport_image'))
                                        <div class="error_msg">
                                            {{ $errors->first('passport_image') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Document</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="image-select-file id-card-image">
                                        <label class="form-label custom-label" for="other_documents">
                                            <input type="hidden" id="other_documents_data" class="form-control custom-input" name="other_documents_data">
                                            <input type="file" id="other_documents" class="form-file-input form-control custom-input d-none" onchange="imageUpload(this)" name="other_documents">
                                            <div class="user-image">
                                                @if($passport->other_documents)
                                                    <img id="other_documentsPreview" src="{{asset($passport->other_documents)}}" alt="" class="image-preview">
                                                @else
                                                    <i id="other_documentsPreviewNo" class="ri-pass-valid-line no-image-preview"></i>
                                                @endif
                                                <img id="other_documentsPreview" src="{{asset('admin/assets/images/default.jpg')}}" alt="" class="image-preview d-none">
                                                <span class="formate-error other_documentserror"></span>
                                            </div>
                                            <span class="upload-btn">Upload Iamge</span>
                                        </label>
                                    </div>

                                    <div class="delete-btn mt-2 d-none remove-image" id="other_documentsDelete" onclick="removeImage('other_documents')">Remove image</div>

                                    @if($errors->has('other_documents'))
                                        <div class="error_msg">
                                            {{ $errors->first('other_documents') }}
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
            if ( ext == "gif" || ext == "png" || ext == "jpg" || ext == "jpeg" || ext == "pdf" || ext == "doc" || ext == "docx") {
                readURL( e, e.id );
                $( '.' + e.id + 'error' ).hide()
                $( '#' + e.id + 'Delete' ).removeClass( 'd-none' );
            } else {
                $( '.' + e.id + 'error' ).html( 'Select a jpg, jpeg, png, pdf, doc, decx type image file.' ).show();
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


@endpush
