@extends('admin.app')
@section('title')
    Visa Document
@endsection

@push('custom-style')
    <style>

        .field{
            box-shadow: rgba(0, 0, 0, 0.16) 0px 3px 6px, rgba(0, 0, 0, 0.23) 0px 3px 6px;
            cursor: pointer;
            position: relative;
            max-height: 194px;
            height: 100%;
            width: 100%;
        }
        .field img {
            height: calc(100% - 30px);
            width: 100%;
            object-fit: contain;
            padding-top: 10px;
        }
        .field .delete-btn {
            position: absolute;
            background-color: rgba(230, 83, 60, 0.1);
            color: rgb(230, 83, 60);
            font-size: 13px;
            font-weight: 600;
            bottom: 0;
            width: 100%;
            text-align: center;
            padding: 5px;
            transition: all 0.3s ease;
        }
        .field .delete-btn:hover {
            background-color: rgb(230, 83, 60);
            color: #fff;
        }
        .add-button-block{
            display: flex;
            justify-content: center;
            align-items: center;
            max-height: 194px;
            height: 100%;
            box-shadow: rgba(0, 0, 0, 0.16) 0px 3px 6px, rgba(0, 0, 0, 0.23) 0px 3px 6px;
            cursor: pointer;
        }
        .add-button-block i{
            font-size: 100px;
            color: green;
        }
    </style>
@endpush

@section('content')

    <div class="container-fluid my-4">
        <form action="{{ route('visa-document.store') }}" method="POST" autocomplete="off" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-8">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Visa Document</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{route('dashboard')}}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('visa-document')}}">Visa Document</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page"> Create Visa Document</li>
                                    </ol>
                                </nav>
                            </div>
                            <a href="{{route('visa-document')}}" class="add-new">Visa Document<i class="ms-1 ri-list-ordered-2"></i></a>
                        </div>
                        <div class="card-body custom-form">
                            <div class="row">

                                <div class="col-md-6">
                                    <label for="country" class="form-label custom-label">Client</label>
                                    <select class="form-select custom-input single-select2" id="client_id">
                                        <option value="" disabled selected>Select Client</option>
                                        @foreach ($clients as $client)
                                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="country" class="form-label custom-label">Passenger</label>
                                    <select class="form-select custom-input single-select2" id="passenger_id" name="visa_id">
                                        <option value="" disabled selected>Select Passenger</option>
                                        @foreach ($passengers as $passenger)
                                            <option value="{{ $passenger->id }}">{{ $passenger->name }}</option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="col-md-6">
                                    <label for="name" class="form-label custom-label">Document Name</label>
                                    <input type="text" class="form-control custom-input" name="name" placeholder="Document name">
                                    @if($errors->has('name'))
                                        <div class="error_msg">
                                            {{ $errors->first('name') }}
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
                                            <a href="{{route('visa-document')}}" class="btn leave-button">Leave</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                

                <div class="col-12" id="imagesBlock">
                    <div class="card table-card">
                        <div class="table-header">
                            <div class="table-title">Upload Document Here</div>
                        </div>
                        <div class="custom-form card-body row row-cols-xxl-6 row-cols-lg-5 row-cols-md-4 row-cols-sm-3 row-cols-1 g-4" id="imageBlocksContainer">
                            <div class="col input-field">
                                <label class="field" for="documents">
                                    <img class="d-none" id="documentsPreview" src="{{ asset('images/admin/default.jpg') }}">
                                    <img id="documentsPreviewNo" src="{{ asset('images/admin/default.jpg') }}">
                                    <input type="file" class="d-none" name="documents[]" id="documents" onchange="imageUpload(this)">
                                    <div class="delete-btn d-none" id="documentsDelete" onclick="removeImage('documents')">Remove Image</div>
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
        $('.submit-button').click(function(){
            $(this).css('opacity', '1');
            $(this).find('.spinner-border').removeClass('d-none');
            $(this).attr('disabled', true);
            $(this).closest('form').submit();
        });
    </script>

    {{-- client wise passenger --}}
    <script>
        $(function() {
            $(document).on('change', '#client_id', function() {
                var client_id = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: "{{ route('get-passenger-by-client') }}",
                    data: {
                        id: client_id
                    },
                    dataType: 'JSON',
                    success: function(response) {
                        var option = '';
                        option += '<option value="" disabled selected> Select Passenger </option>';
                        $.each(response, function(key, value) {
                            option += '<option value="' + value.id + '">' + value.name +
                                '</option>';
                        });
                        var passenger_id = $('#passenger_id');
                        passenger_id.empty();
                        passenger_id.append(option);
                    }

                });
            })
        })
    </script>

    {{-- image upload and preview js --}}
    <script>
        function imageUpload( e ) {
            var imgPath = e.value;
            var ext = imgPath.substring( imgPath.lastIndexOf( '.' ) + 1 ).toLowerCase();
            if ( ext == "pdf" || ext == "png" || ext == "jpg" || ext == "jpeg") {
                readURL( e, e.id );
                $( '.' + e.id + 'error' ).hide()
                $( '#' + e.id + 'Delete' ).removeClass( 'd-none' );
            } else {
                $( '.' + e.id + 'error' ).html( 'Select a jpg, jpeg, png or pdf type file.' ).show();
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
                var ext = imageName.split('.').pop().toLowerCase();
                var reader = new FileReader();
                reader.readAsDataURL( input.files[ 0 ] );
                reader.onload = function ( e ) {
                    if(ext == 'pdf'){
                        $( '#' + id + 'Preview' ).removeClass( 'd-none' );
                        $( '#' + id + 'PreviewNo' ).addClass( 'd-none' );
                        $( '#' + id + 'Preview' ).attr( 'src', "{{ asset('images/pdf.png') }}" );
                    }else{
                        $( '#' + id + 'Preview' ).removeClass( 'd-none' );
                        $( '#' + id + 'PreviewNo' ).addClass( 'd-none' );
                        $( '#' + id + 'Preview' ).attr( 'src', e.target.result ).show();
                    }
                    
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
            // $( '#' + id + 'Delete' ).css( 'display', 'none' );
            $( '#' + id + 'Delete' ).addClass( 'd-none' );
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
            newFileInput.onchange = function() { imageUpload(this); };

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
            deleteButton.onclick = function() { removeField(uniqueId); }; // Pass the unique ID to remove the correct field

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
