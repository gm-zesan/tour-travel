@extends('admin.app')
@section('title')
    Theme
@endsection



@push('custom-style')
    <!-- Magnific Popup core CSS file -->
    <link rel="stylesheet" href="{{ asset('vendor/css/magnific-popup.css') }}">
    @vite(['resources/scss/admin/theme.scss'])
@endpush



@section('content')
    <div class="container-fluid my-3">
        <div class="row">
            <div class="col-12">
                <div class="card table-card mb-3">
                    <div class="card-header table-header">
                        <div class="title-with-breadcrumb">
                            <div class="table-title">Theme</div>
                            <nav aria-label="breadcrumb"> 
                                <ol class="breadcrumb mb-0"> 
                                    <li class="breadcrumb-item">
                                        <a href="{{route('theme')}}">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Theme</li> 
                                </ol> 
                            </nav>
                        </div>
                        <a href="{{route('theme.create')}}" class="add-new">Create Theme<i class="ms-1 ri-add-line"></i></a>
                    </div>
                </div>
                


                <div id="image-gallery" style="display: none;"></div>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xxl-4 g-4">
                    @if (count($themes) > 0)
                        @foreach ($themes as $theme)
                            <div class="col">
                                <div class="card theme-card mb-3">
                                    {{-- <div class="row g-2"> --}}
                                        <div class="theme-image">
                                            <img src="{{asset($theme->image)}}" class="img-fluid rounded-start" alt="...">
                                        </div>
                                        {{-- <div class="col-md-8"> --}}
                                            <div class="card-body theme-details">
                                                <h5 class="card-title">{{$theme->name}}</h5>
                                                <h6 class="card-title">{{$theme->subtitle}}</h6>
                                                {!!Str::limit($theme->description, 120, '...') !!}
                                                <div class="theme-actions">
                                                    <a href="{{route('theme.edit', ['id' => $theme->id])}}" class="theme-edit-btn">Edit</a>
                                                    <a href="{{route('theme.delete', ['id' => $theme->id])}}" class="theme-delete-btn">Delete</a>
                                                    @if($theme->status == 0)
                                                        <a href="{{route('theme.active', ['id' => $theme->id])}}" class="theme-active-btn">Activate</a>
                                                    @else
                                                        <button  type="button" class="theme-deactive-btn" id="deactivate_{{ $theme->id }}" disabled >Activate</button>
                                                    @endif


                                                    <button class="theme-preview-btn theme-preview" data-theme-id="{{ $theme->id }}">Preview</button>
                                                    {{-- <div id="image-gallery" style="display: none;"></div> --}}
                                                </div>
                                            </div>
                                        {{-- </div> --}}
                                    </div>
                                  {{-- </div> --}}
                            </div>
                        @endforeach
                    @else
                        <P> No data here...</P>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection


@push('custom-scripts')
    {{-- sweet alert --}}
    @if(Session::has('success'))
        <script>
            swal("success", "{{ Session::get('success') }}", "success", {
                timer: 1000,
                button: false,
            });
        </script>
    @endif
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.3.1/semantic.min.js" defer></script>
    <!-- Magnific Popup core JS file -->
    <script src="{{ asset('vendor/js/magnific-popup.js') }}"></script>

    <script>

        $(document).ready(function() {
            $('.theme-preview').on('click', function() {
                $themeId = $(this).data('theme-id');
                var url = SITEURL + '/dashboard/theme_preview/' + $themeId;
                var publicPath = "{{ asset('') }}";
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function (data) {
                        $('#image-gallery').html('');
                        if(data.themePreviews.length > 0){
                            data.themePreviews.forEach(function(item) {
                                $('#image-gallery').append('<a href="' + publicPath + item.image + '" class="image-item"></a>');
                            });
                            $('.image-item').magnificPopup({
                                type: 'image',
                                gallery: {
                                    enabled: true
                                }
                            });
                            $('.image-item:first').magnificPopup('open');
                        }else{
                            alert('No preview image found');
                            return;
                        }
                    }
                });
            });
        });
    </script>

@endpush
