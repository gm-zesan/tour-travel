@extends($location . '.layouts.app')

@section('title')
    Package Filtering
@endsection

@section('content')
    <main class="overflow-hidden">
        <!-- home area -->
        <div class="inner_home" style="background-image: url({{ asset(getSettingsData('139', 'image')) }});">
            <div class="container">
                <h1>{{ getSettingsData('139', 'title') }}</h1>
            </div>
        </div>
        <!-- details_cover_form -->
        <div class="details_cover_form">
            <div class="container">
                <div class="home_content v2 mx-auto text-center">
                    <form action="#" class="select_form" id="search_form">
                        <div class="d-flex align-items-center w-100">
                            <div class="location_icon">
                                <img src="{{ asset($locationURL . '/img/pin.svg') }}" alt="">
                            </div>
                            <div class="input_group w-100">
                                <label for="select">Package Category</label>
                                <select id="select" class="select2" name="category">
                                    <option disabled selected>Select Category</option>
                                    @foreach ($package_categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>                  
                        <div class="d-flex align-items-center w-100">
                            <div class="location_icon">
                                <img src="{{ asset($locationURL . '/img/calendar-days.svg') }}" alt="">
                            </div>
                            <div class="input_group w-100">
                                <label for="select2">Month/Year</label>
                                <select id="select2" class="select2" name="month">
                                    <option disabled selected>Select Month/Year</option>
                                    @foreach ($months as $month => $count)
                                        @php
                                            $monthValue = $monthNames[$month];
                                        @endphp
                                        <option value="{{ $monthValue }}"  {{ request('month') == $monthValue ? 'checked' : '' }}>{{ $month }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <button class="hotel_btn" type="submit">Search</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- room_searchs_area -->
        <div class="room_searchs_area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 mt_50 d-none d-lg-block">
                        <form class="search_filter" id="filter-form">
                            <div class="filter_box">
                                <h3>Package Category</h3>
                                <a href="{{ route('package.filtering') }}" class="check_box_radio">
                                    <p>All</p>
                                    <div class="filter_num">{{ $totalPackages }}</div>
                                </a>
                                @foreach ($package_categories as $category)
                                    <div class="check_box_radio">
                                        <label for="category{{ $category->id }}">
                                            <input type="radio" id="category{{ $category->id }}" name="category" value="{{ $category->id }}" {{ request('category') == $category->id ? 'checked' : '' }}/>  {{ $category->name }}
                                        </label>
                                        <div class="filter_num">{{ $category->packages_count }}</div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="filter_box mt_20">
                                <h3>Month</h3>
                                @foreach($months as $month => $count)
                                    @php
                                        $monthValue = $monthNames[$month];
                                    @endphp
                                    <div class="check_box_radio">
                                        <label for="month{{ $monthValue }}">
                                            <input type="radio" id="month{{ $monthValue }}" name="month" value="{{ $monthValue }}"  {{ request('month') == $monthValue ? 'checked' : '' }}/>  {{ $month }}
                                        </label>
                                        <div class="filter_num">{{ $count }}</div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="filter_box mt_20">
                                <h3>Sort By</h3>
                                <div class="check_box_radio">
                                    <label for="price_asc">
                                        <input type="radio" id="price_asc" name="sort_by" value="price_asc" {{ request('sort_by') == 'price_asc' ? 'selected' : '' }}/>  Price: Low to High
                                    </label>
                                </div>
                                <div class="check_box_radio">
                                    <label for="price_desc">
                                        <input type="radio" id="price_desc" name="sort_by" value="price_desc" {{ request('sort_by') == 'price_desc' ? 'selected' : '' }}/>  Price: High to Low
                                    </label>
                                </div>
                                <div class="check_box_radio">
                                    <label for="date_asc">
                                        <input type="radio" id="date_asc" name="sort_by" value="date_asc" {{ request('sort_by') == 'date_asc' ? 'selected' : '' }}/>  Date: Oldest First
                                    </label>
                                </div>
                                <div class="check_box_radio">
                                    <label for="date_desc">
                                        <input type="radio" id="date_desc" name="sort_by" value="date_desc" {{ request('sort_by') == 'date_desc' ? 'selected' : '' }}/>  Date: Newest First
                                    </label>
                                </div>
                            </div>

                            <div class="filter_box mt_20">
                                <h3>Duration</h3>
                                @foreach ($package_durations as $duration)
                                    <div class="check_box">
                                        <div class="chk_item">
                                            <input type="checkbox" id="check{{ $duration->id }}" name="duration[]" value="{{ $duration->duration }}" {{ in_array($duration->duration, request('duration', [])) ? 'checked' : '' }}>
                                            <label for="check{{ $duration->id }}">
                                                <span class="rectangle"></span>
                                                Up to {{ $duration->duration }} @if($duration->duration > 1) Days @else Day @endif
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-9 mt_50">
                        <div class="internet_area">
                            @include('frontend.hajj-umrah.partial-packages')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')

    {{-- advanced filtering --}}
    <script>
        $(document).ready(function() {
            $('#filter-form input').on('change', function(e) {
                e.preventDefault();
                fetchPackages();
            });

            $('#filter-form-offcanvas input').on('change', function(e) {
                e.preventDefault();
                fetchPackages();
            });

            $('#search_form').on('submit', function(e) {
                e.preventDefault();
                syncFilterFormWithSearchForm();
                fetchPackages();
            });

            function syncFilterFormWithSearchForm() {
                const selectedCategory = $('#search_form select[name="category"]').val();
                const selectedMonth = $('#search_form select[name="month"]').val();
                if (selectedCategory) {
                    $('#filter-form input[name="category"][value="' + selectedCategory + '"]').prop('checked', true).trigger('change');
                }
                if (selectedMonth) {
                    $('#filter-form input[name="month"][value="' + selectedMonth + '"]').prop('checked', true).trigger('change');
                }
            }

            function fetchPackages(page = 1){
                $.ajax({
                    url: "{{ route('packages.advanced.filter') }}",
                    type: "GET",
                    data: $('#filter-form').serialize() + '&' + $('#search_form').serialize() + '&page=' + page,
                    beforeSend: function(){
                        $('.internet_area').html('<div class="d-flex justify-content-center align-items-center" style="height: 100vh;"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
                    },
                    success: function(response) {
                        $('.internet_area').html(response);
                        $('.wrap-pagination').html(response.pagination);
                    },
                    error: function(xhr) {
                        console.error("Error fetching packages:", xhr);
                    }
                });
            }
        });

        // AJAX pagination click handler
        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            var page = $(this).attr('href').split('page=')[1];
            fetchPackages(page);
        });

    </script>
    
@endpush