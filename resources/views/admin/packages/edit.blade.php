@extends('admin.app')
@section('title')
    Package
@endsection


@push('custom-style')
    @vite(['resources/scss/admin/package.scss'])
@endpush


@section('content')
    <div class="container-fluid my-3">
        <form action="{{ route('package.update', ['id' => $package->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-md-8 col-12">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Package</div>
                                <nav aria-label="breadcrumb"> 
                                    <ol class="breadcrumb mb-0"> 
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('package')}}">Package</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Package</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('package')}}" class="add-new">Package<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form p-0">
                            <ul class="nav nav-tabs">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#general"><span class="icon"><i class="ri-information-line"></i></span>Package Details</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" aria-current="page"
                                        href="#services">
                                        <span class="icon"><i class="ri-bill-line"></i></span>Service
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" aria-current="page"
                                        href="#seo">
                                        <span class="icon"><i class="ri-bill-line"></i></span>SEO
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" aria-current="page"
                                        href="#history">
                                        <span class="icon"><i class="ri-bill-line"></i></span>History
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" role="tabpanel" id="general">
                                    <div class="row align-items-end">
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label">Package Name</label>
                                            <input type="text" class="form-control custom-input" name="name" id="packageName_date" value="{{ $package->name }}" placeholder="Package Name">
                                            @if($errors->has('name'))
                                                <div class="error_msg">
                                                    {{ $errors->first('name') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label">Trip Duration</label>
                                            <input type="number" class="form-control custom-input" name="duration" value="{{ $package->duration }}" placeholder="Trip Duration">
                                            @if($errors->has('duration'))
                                                <div class="error_msg">
                                                    {{ $errors->first('duration') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label" id="startDateLabel">Start Date</label>
                                            <input type="text" class="form-control custom-input datepicker" name="start_date" id="dateSelection1" onchange="calcluteEndDate(1)" placeholder="Start Date" value="{{ $package->start_date }}">
                                            @if($errors->has('start_date'))
                                                <div class="error_msg">
                                                    {{ $errors->first('start_date') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label" id="endDateLabel">End Date</label>
                                            <p class="fake-datepicker" id="setEndDate1">{{ $package->end_date }}</p>
                                        </div>
                                    
                                        


                                        <div class="col-md-8 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label">Passenger Type</label>
                                            <select name="passenger_type[]" class="form-select custom-input multi-select2" multiple>
                                                <option value="Single" {{ in_array('Single', explode(',', $package->passenger_type)) ? 'selected' : '' }}>Single</option>
                                                <option value="Family" {{ in_array('Family', explode(',', $package->passenger_type)) ? 'selected' : '' }}>Family</option>
                                                <option value="Group" {{ in_array('Group', explode(',', $package->passenger_type)) ? 'selected' : '' }}>Group</option>
                                            </select>
                                            @if($errors->has('passenger_type'))
                                                <div class="error_msg">
                                                    {{ $errors->first('passenger_type') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label">Passenger Limitation</label>
                                            <input type="number" class="form-control custom-input" name="passenger_limitation" value="{{ $package->passenger_limitation }}" placeholder="Enter Number Of Passenger">
                                            @if($errors->has('passenger_limitation'))
                                                <div class="error_msg">
                                                    {{ $errors->first('passenger_limitation') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label">Price</label>
                                            <input type="number" class="form-control custom-input" name="price" value="{{ $package->price }}" placeholder="Price">
                                            @if($errors->has('price'))
                                                <div class="error_msg">
                                                    {{ $errors->first('price') }}
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <label for="" class="form-label custom-label">Status</label>
                                            <select name="status" class="form-select custom-input single-select2">
                                                <option value="1" {{ $package->status == '1' ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ $package->status == '0' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @if($errors->has('status'))
                                                <div class="error_msg">
                                                    {{ $errors->first('status') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-12">
                                            <label for="description" class="form-label custom-label">Description</label>
                                            <textarea class="form-control custom-input" name="description" id="description" rows="5"  placeholder="Description">{!! $package->description !!}</textarea>
                                            @if($errors->has('description'))
                                                <div class="error_msg">
                                                    {{ $errors->first('description') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" role="tabpanel" id="services">
                                    <div class="card-body custom-form">
                                        <div class="row">
                                            <div class="col-12">
                                                <label for="" class="form-label custom-label">Select Services</label>
                                                <select name="service_id[]" class="form-select custom-input multiple-select2" multiple>
                                                    @foreach ($services as $service)
                                                        <option value="{{ $service->id }}"
                                                            @if(in_array($service->id, old('service_id', $package->services->pluck('id')->toArray()))) selected @endif>
                                                            {{ $service->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @if($errors->has('service_id'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('service_id') }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="col-12">
                                                {{-- service_description --}}
                                                <label for="service_description" class="form-label custom-label">Service Description</label>
                                                <textarea class="form-control custom-input" name="service_description" id="service_description" rows="5"  placeholder="Service Description">{{ $package->service_description }}</textarea>
                                                @if($errors->has('service_description'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('service_description') }}
                                                    </div>
                                                @endif

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" role="tabpanel" id="seo">
                                    <h1>SEO tab content</h1>
                                </div>

                                <div class="tab-pane fade" role="tabpanel" id="history">
                                    <h1>History tab content</h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>





                <div class="col-md-4 col-12">
                    <div class="row g-4">
                        <div class="col-12 order-last order-md-first">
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
                                            <a href="{{route('package')}}" class="btn leave-button">Leave</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Package Image</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="image-select-file">
                                        <label class="form-label custom-label" for="cover_image">
                                            <input type="hidden" id="cover_image_data" class="form-control custom-input" name="cover_image_data">
                                            <input type="file" id="cover_image" class="form-file-input form-control custom-input d-none" onchange="imageUpload(this)" name="image">
                                            <div class="user-image">
                                                <img id="cover_imagePreview" src="{{ $package->image ? asset($package->image) : asset('images/admin/default.jpg') }}" alt="" class="image-preview">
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

    {{-- CK Editor --}}
    <script src="{{asset('vendor/ckeditor/ckeditor.js')}}"></script>
    <script type="text/javascript">
        setTimeout(function(){
            CKEDITOR.replace('description', {
                filebrowserUploadUrl: "{{route('ckeditor.upload', ['_token' => csrf_token() ])}}",
                filebrowserUploadMethod: 'form'
            });
            CKEDITOR.replace('service_description', {
            filebrowserUploadUrl: "{{route('ckeditor.upload', ['_token' => csrf_token() ])}}",
            filebrowserUploadMethod: 'form'
            });
            },100);
    </script>

    {{-- Multiple Select --}}
    <script>
        $(document).ready(function() {
            $('.multi-select2').select2({
                placeholder: "Select Passenger Type",
            });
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

    <script>
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });


        $('.datepicker').closest('.gj-datepicker').on('click', function(){
            var duration = $('input[name="duration"]').val();
            if( duration == '' || duration == null || duration == undefined){
                swal("Warning", "Please select duration first", "warning", {
                    buttons: {
                        confirm: {
                            text: "OK",
                            value: true,
                            visible: true,
                            className: "",
                            closeModal: true
                        }
                    }
                });
                return;
            }
            
        });



        function calcluteEndDate(id) {
            var startDate = $('#dateSelection' + id).val();
            var duration = $('input[name="duration"]').val();
            var endDate = new Date(startDate);
            endDate.setDate(endDate.getDate() + parseInt(duration));
            $('#setEndDate' + id).text(endDate.toISOString().slice(0, 10));
        }


        //===========================================================//
        //============== check and uncheck all services==============//
        //===========================================================//
        $(document).ready(function(){
        
            // Master checkbox to check/uncheck all
            $('#check-all-services').on('change', function() {
                var isChecked = $(this).is(':checked');
                $('.service-checkbox').prop('checked', isChecked);

                // Update the count of checked checkboxes
                var checkedCount = $('.service-checkbox:checked').length;
                $('.checked-count-number').text(checkedCount);
            });

            // Individual checkboxes
            $('.service-checkbox').on('change', function() {
                var allChecked = $('.service-checkbox:checked').length === $('.service-checkbox').length;
                $('#check-all-services').prop('checked', allChecked);

                var checkedCount = $('.service-checkbox:checked').length;
                $('.checked-count-number').text(checkedCount);
            });

        });

        
    </script>


@endpush
