@extends('admin.app')
@section('title')
    Place
@endsection

@push('custom-style')
    {{-- Datatable css  --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.semanticui.min.css">
@endpush

@section('content')
    {{-- Data Table --}}
    <div class="container-fluid my-4">
        <div class="row">
            <div class="col-8">
                <div class="card table-card">
                    <div class="card-header table-header">
                        <div class="title-with-breadcrumb">
                            <div class="table-title">Place</div>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard') }}">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Place</li>
                                </ol>
                            </nav>
                        </div>
                        <a href="{{ route('place') }}" class="add-new">Place<i class="ms-1 ri-add-line"></i></a>
                    </div>
                    <div class="card-body">
                        <table class="table w-100" id="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">SL NO</th>
                                    <th scope="col">Country</th>
                                    <th scope="col">City</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <form action="{{ isset($place) ? route('place.update', ['id' => $place->id]) : route('place.store') }}"
                    method="POST" autocomplete="off">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="card table-card">
                                <div class="card-header table-header">
                                    <div class="title-with-breadcrumb">
                                        <div class="table-title">Place</div>
                                    </div>
                                    <button type="submit" class="btn add-new">Save
                                        <span class="ms-1 spinner-border spinner-border-sm d-none" role="status">
                                        </span>
                                    </button>
                                </div>
                                <div class="card-body custom-form">

                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="country_id" class="form-label custom-label">Country</label>
                                            <select class="form-select custom-input single-select2" name="country_id" id="country_id">
                                                @if (!isset($place))
                                                    <option disabled selected> -- Select Country --</option>
                                                @endif
                                                @foreach ($countries as $country)
                                                    <option value="{{ $country->id }}"
                                                        @if (isset($place)) {{ $place->country_id == $country->id ? 'selected' : '' }} @endif>
                                                        {{ $country->name }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('country_id'))
                                                <div class="error_msg">
                                                    {{ $errors->first('country_id') }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-12">
                                            <label for="city_id" class="form-label custom-label">City</label>
                                            <div id="cityField">
                                                <select class="form-select custom-input single-select2" name="city_id" id="city_id">
                                                    @if (!isset($place))
                                                        <option disabled selected> -- Select City --</option>
                                                    @endif
                                                    @foreach ($cities as $city)
                                                        <option value="{{ $city->id }}"
                                                            @if (isset($place)) {{ $place->city_id == $city->id ? 'selected' : '' }} @endif>
                                                            {{ $city->name }}</option>
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('city_id'))
                                                    <div class="error_msg">
                                                        {{ $errors->first('city_id') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="name" class="form-label custom-label">Place Name</label>
                                            <input type="text" class="form-control custom-input" name="name"
                                                id="name"
                                                @if (isset($place)) value="{{ $place->name }}"
                                                @else
                                                    placeholder="Place Name" @endif>
                                            @if ($errors->has('name'))
                                                <div class="error_msg">
                                                    {{ $errors->first('name') }}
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
    {{-- Data table --}}
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.3.1/semantic.min.js" defer></script>



    {{-- Datatable Ajax Call --}}
    <script type="text/javascript">
        var listUrl = SITEURL + '/dashboard/place';

        $(document).ready(function() {
            var table = $('#data-table').DataTable({
                processing: true,
                responsive: true,
                serverSide: true,
                fixedHeader: true,
                "pageLength": 20,
                "lengthMenu": [20, 50, 100, 500],
                ajax: {
                    url: listUrl,
                    type: 'GET'
                },
                columns: [{
                        data: 'id',
                        name: 'id',
                        orderable: true
                    },
                    {
                        data: 'country_id',
                        name: 'country_id',
                        orderable: true
                    },
                    {
                        data: 'city_id',
                        name: 'city_id',
                        orderable: true
                    },
                    {
                        data: 'name',
                        name: 'name',
                        orderable: true
                    },
                    {
                        data: 'action-btn',
                        orderable: false,
                        render: function(data) {
                            if(data == 1 || data == 2){
                                return '--';
                            }
                            var btn1 = '';
                            btn1 += '<div class="action-btn">';
                            btn1 += '<a href="' + SITEURL + '/dashboard/place/edit/' + data +
                                '"title="edit" class="btn btn-edit"><i class="ri-edit-line"></i></a>';
                            btn1 += '<a href="' + SITEURL + '/dashboard/place/delete/' + data +
                                '" title="delete" class="btn btn-delete"><i class="ri-delete-bin-2-line"></i></a>';
                            btn1 += '</div>';
                            return btn1;
                        }
                    }
                ],
                order: [
                    [0, 'asc']
                ]
            });
        });
    </script>


    <script>
        $(document).on('change', '#country_id', function() {
            var country_id = $(this).val();
            $.ajax({
                type: 'GET',
                url: "{{ route('get-city-by-country') }}",
                data: {
                    id: country_id
                },
                dataType: 'JSON',
                success: function(response) {
                    var cityField = $('#cityField');
                    if(response.length > 0){
                        var citySelect = $('#city_id');
                        var options = '';
                        options += '<option value="" disabled selected> -- Select City -- </option>';
                        options += '<option value="manual" data-action="insert-manually"> Insert Maually </option>';
                        $.each(response, function(key, value) {
                            options += '<option value="' + value.id + '">' + value.name +
                                '</option>';
                        });
                        var selectHtml = `
                            <select class="form-select custom-input single-select2" name="city_id" id="city_id">
                                ${options}
                            </select>
                            @if ($errors->has('city_id'))
                                <div class="error_msg">
                                    {{ $errors->first('city_id') }}
                                </div>
                            @endif
                        `;
                        cityField.empty();
                        cityField.append(selectHtml);
                        $('#cityField .single-select2').select2();

                        // Attach event handler for select change
                        $('#city_id').change(function() {
                            var selectedValue = $(this).val();
                            if (selectedValue === 'manual') {
                                showManualCityInput();
                            }
                        });
                    }else{
                        cityField.empty();

                        var cityInput = `
                            <input type="text" class="form-control custom-input" name="city" id="city" placeholder="Enter City Name">
                            @if ($errors->has('city'))
                                <div class="error_msg">
                                    {{ $errors->first('city') }}
                                </div>
                            @endif
                        `;
                        cityField.append(cityInput);
                    }

                }

            });
        })
    </script>

    <script>
        function showManualCityInput(){
            var cityField = $('#cityField');
            cityField.empty();

            var cityInput = `
                <input type="text" class="form-control custom-input" name="city" id="city" placeholder="Enter City Name">
                @if ($errors->has('city'))
                    <div class="error_msg">
                        {{ $errors->first('city') }}
                    </div>
                @endif
            `;
            cityField.append(cityInput);
        }
    </script>
@endpush
