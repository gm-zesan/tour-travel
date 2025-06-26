@extends('admin.app')
@section('title')
    Theme
@endsection

@push('custom-style')
    @vite(['resources/scss/admin/theme.scss'])
@endpush

@section('content')
    <div class="container-fluid my-3">
        <form action="{{ route('theme.update', ['id' => $theme->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-md-8 col-12">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Theme</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('dashboard') }}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('theme') }}">Theme</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Edit Theme</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                        <div class="card-body custom-form">

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Theme Name</label>
                                    <input type="text" class="form-control custom-input" name="name"
                                        value="{{ $theme->name }}">
                                    @if ($errors->has('name'))
                                        <div class="error_msg">
                                            {{ $errors->first('name') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label for="" class="form-label custom-label">Subtitle</label>
                                    <input type="text" class="form-control custom-input" name="subtitle"
                                        value="{{ $theme->subtitle }}">
                                    @if ($errors->has('subtitle'))
                                        <div class="error_msg">
                                            {{ $errors->first('subtitle') }}
                                        </div>
                                    @endif
                                </div>



                                <div class="col-md-12">
                                    <label for="description" class="form-label custom-label">Description</label>
                                    <textarea class="form-control custom-input" name="description" id="description" rows="5" placeholder="Description"
                                        style="resize: none; height: auto">{{ $theme->description }}</textarea>
                                    @if ($errors->has('description'))
                                        <div class="error_msg">
                                            {{ $errors->first('description') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="card table-card mt-4">
                        <div class="table-header">
                            <div class="table-title">Theme Color Sets</div>
                        </div>
                        <div class="custom-form card-body row row-cols-xxl-6 row-cols-md-4 row-cols-sm-3 row-cols-1 g-4">
                            @foreach ($themeColorSets as $themeColorSet)
                                <div class="col input-field mt-0">
                                    <label for="radio{{ $themeColorSet->id }}" class="radio-card">
                                        <input type="radio" name="theme_color_set_id" id="radio{{ $themeColorSet->id }}" value="{{ $themeColorSet->id }}" @if(isset($theme->theme_color_set_id) && $themeColorSet->id == $theme->theme_color_set_id) checked @endif/>
                                        <div class="card-content-wrapper">
                                            <span class="check-icon"></span>
                                            <div class="card-content">
                                                <div class="color-preview">
                                                    <div class="color-box" style="background-color: {{ $themeColorSet->dark_color }};"></div>
                                                    <div class="color-box" style="background-color: {{ $themeColorSet->primary_color }};"></div>
                                                    <div class="color-box" style="background-color: {{ $themeColorSet->secondary_color }};"></div>
                                                    <div class="color-box" style="background-color: {{ $themeColorSet->border_color }};"></div>
                                                    <div class="color-box" style="background-color: {{ $themeColorSet->light_color }};"></div>
                                                </div>
                                                <h4>{{ $themeColorSet->name }}</h4>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                            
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
                                            <a href="{{ route('theme') }}" class="btn leave-button">Leave</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="col-md-12">
                            <div class="card table-card">
                                <div class="table-header">
                                    <div class="table-title">Theme Image</div>
                                </div>
                                <div class="custom-form card-body">
                                    <div class="image-select-file">
                                        <label class="form-label custom-label" for="cover_image">
                                            <input type="hidden" id="cover_image_data" class="form-control custom-input"
                                                name="cover_image_data">
                                            <input type="file" id="cover_image"
                                                class="form-file-input form-control custom-input d-none"
                                                onchange="imageUpload(this)" name="image">
                                            <div class="user-image">
                                                <img id="cover_imagePreview"
                                                    src="{{ $theme->image ? asset($theme->image) : asset('admin/assets/images/default.jpg') }}"
                                                    alt="image" class="image-preview d-none">
                                                <img id="cover_imagePreviewNo"
                                                    src="{{ $theme->image ? asset($theme->image) : asset('admin/assets/images/default.jpg') }}"
                                                    class="image-preview">
                                                <span class="formate-error cover_imageerror"></span>
                                            </div>
                                            <span class="upload-btn">Upload Image</span>
                                        </label>
                                    </div>

                                    <div class="delete-btn mt-2 d-none remove-image" id="cover_imageDelete"
                                        onclick="removeImage('cover_image')">Remove image</div>

                                    @if ($errors->has('cover_image'))
                                        <div class="error_msg">
                                            {{ $errors->first('cover_image') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="col-12" id="imagesBlock">
                    <div class="card table-card">
                        <div class="table-header">
                            <div class="table-title">Update Preview Images Here</div>
                        </div>
                        <div class="custom-form card-body row row-cols-xxl-6 row-cols-lg-5 row-cols-md-4 row-cols-sm-3 row-cols-1 g-4"
                            id="imageBlocksContainer">
                            <div class="col input-field">
                                <label class="field" for="documents">
                                    <img class="d-none" id="documentsPreview"
                                        src="{{ asset('images/admin/default.jpg') }}">
                                    <img id="documentsPreviewNo" src="{{ asset('images/admin/default.jpg') }}">
                                    <input type="file" class="d-none" name="documents[]" id="documents"
                                        onchange="imageUpload(this)">
                                    <div class="delete-btn d-none" id="documentsDelete"
                                        onclick="removeImage('documents')">Remove Image</div>
                                </label>
                            </div>
                            <div class="col add-field">
                                <span class="add-button-block" onclick="addField(this)">
                                    <i class="ri-add-circle-fill"></i>
                                </span>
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
        $('.submit-button').click(function() {
            $(this).css('opacity', '1');
            $(this).find('.spinner-border').removeClass('d-none');
            $(this).attr('disabled', true);
            $(this).closest('form').submit();
        });
    </script>

    {{-- CK Editor --}}
    <script src="{{ asset('vendor/ckeditor/ckeditor.js') }}"></script>
    <script type="text/javascript">
        setTimeout(function() {
            CKEDITOR.replace('description', {
                filebrowserUploadUrl: "{{ route('ckeditor.upload', ['_token' => csrf_token()]) }}",
                filebrowserUploadMethod: 'form'
            });
        }, 100);
    </script>


    {{-- image upload and preview js --}}
    <script>
        function imageUpload(e) {
            var imgPath = e.value;
            var ext = imgPath.substring(imgPath.lastIndexOf('.') + 1).toLowerCase();
            if (ext == "gif" || ext == "png" || ext == "jpg" || ext == "jpeg") {
                readURL(e, e.id);
                $('.' + e.id + 'error').hide()
                $('#' + e.id + 'Delete').removeClass('d-none');
            } else {
                $('.' + e.id + 'error').html('Select a jpg, jpeg, png or pdf type file.').show();
                $('#' + id + 'Preview').removeClass('d-none');
                $('#' + id + 'PreviewNo').addClass('d-none');
                $("#" + e.id + "_data").attr("value", "");
                $('#' + e.id + 'Preview').attr('src', "");
                $('#' + e.id).val(null);
                $('#' + e.id + 'Delete').addClass('d-none');
            }
        }

        var imageName;

        function readURL(input, id) {
            if (input.files && input.files[0]) {
                imageName = input.files[0].name;
                var ext = imageName.split('.').pop().toLowerCase();
                var reader = new FileReader();
                reader.readAsDataURL(input.files[0]);
                reader.onload = function(e) {

                    $('#' + id + 'Preview').removeClass('d-none');
                    $('#' + id + 'PreviewNo').addClass('d-none');
                    $('#' + id + 'Preview').attr('src', e.target.result).show();


                    $('#' + id + 'Delete').removeClass('d-none');
                    $('#' + id + 'Name').html(input.files[0].name);
                    $("#" + id + "_data").attr("value", imageName);
                };
            }
        }

        function removeImage(id) {
            $("#" + id).val(null);
            $('#' + id + 'Preview').addClass('d-none');
            $('#' + id + 'PreviewNo').removeClass('d-none');
            $("#" + id + "_data").attr("value", "");
            $('#' + id + 'Name').html('Not selected');
            $('#' + id + 'Delete').addClass('d-none');
        }
    </script>


    {{-- Multiple image field Add --}}
    <script>
        function addField(addElement) {
            const previousInput = addElement.parentElement.previousElementSibling.querySelector("input[type='file']");
            if (!previousInput || previousInput.files.length === 0) {
                alert("Please select a file first.");
                return false;
            }

            // Get the container for the dynamic fields
            const container = document.getElementById("imageBlocksContainer");

            // Generate a unique ID for the new input field
            const uniqueId = "documents" + (document.getElementById('imageBlocksContainer').childElementCount - 1);

            // Create a new div with the appropriate classes
            const newInputField = document.createElement("div");
            newInputField.className = "col input-field";

            // Create a new label and set the 'for' attribute
            const newLabel = document.createElement("label");
            newLabel.className = "field";
            newLabel.setAttribute("for", uniqueId);

            // Create a new file input with the unique ID
            const newFileInput = document.createElement("input");
            newFileInput.type = "file";
            newFileInput.name = "documents[]";
            newFileInput.id = uniqueId;
            newFileInput.className = "d-none";
            newFileInput.onchange = function() {
                imageUpload(this);
            };

            // Create the preview images
            const previewImage = document.createElement("img");
            previewImage.className = "d-none";
            previewImage.id = uniqueId + "Preview";
            previewImage.src = "{{ asset('images/admin/default.jpg') }}";

            const noPreviewImage = document.createElement("img");
            noPreviewImage.id = uniqueId + "PreviewNo";
            noPreviewImage.src = "{{ asset('images/admin/default.jpg') }}";

            // Create the delete button for removing images
            const deleteButton = document.createElement("div");
            deleteButton.className = "delete-btn d-none";
            deleteButton.id = uniqueId + "Delete";
            deleteButton.innerText = "Remove Field";
            deleteButton.onclick = function() {
                removeField(uniqueId);
            }; // Pass the unique ID to remove the correct field

            // Append the new elements to the label
            newLabel.appendChild(previewImage);
            newLabel.appendChild(noPreviewImage);
            newLabel.appendChild(newFileInput);
            newLabel.appendChild(deleteButton);

            // Append the label to the new input field
            newInputField.appendChild(newLabel);

            // Insert the new input field before the "add-field"
            const addFieldDiv = container.querySelector(".add-field");
            container.insertBefore(newInputField, addFieldDiv);
        }

        function removeField(uniqueId) {
            removeImage(uniqueId);
            // Get the parent 'input-field' div using the unique ID
            const inputField = document.getElementById(uniqueId).parentElement.parentElement;

            // If it's the last field, don't remove it
            const container = document.getElementById("imageBlocksContainer");
            const fields = container.querySelectorAll(".input-field");
            if (fields.length > 1) {
                inputField.remove();

                // Ensure the last "Add" button is visible
                const lastAddButton = container.querySelector(".add-button-block");
                if (lastAddButton) {
                    lastAddButton.style.display = "flex";
                }
            } else {
                alert("You cannot remove the last field.");
            }
        }
    </script>
@endpush
