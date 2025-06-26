<div class="sorting_wrap">
    <div>
        <h2>Your recent searches</h2>
        <ul class="nav nav-pills">
            <li class="nav-item">
                <button class="nav-link active" id="pills-list-tab" data-bs-toggle="pill" data-bs-target="#pills-list" aria-controls="pills-list" aria-selected="true"><i class="fas fa-list"></i> List</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="pills-grid-tab" data-bs-toggle="pill" data-bs-target="#pills-grid" aria-controls="pills-grid" aria-selected="false"><i class="fas fa-th-large"></i> Grid</button>
            </li>
        </ul>
    </div>
    <div class="right_sort">
        <!-- offcanvas -->
        <div class="offcanvas offcanvas-start" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">filter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <form class="search_filter" id="filter-form-offcanvas">
                    <div class="filter_box">
                        <h3>Category Types</h3>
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
                                    <input type="radio" id="month{{ $monthValue }}" name="month" value="{{ $monthValue }}"  {{ request('month') == $month ? 'selected' : '' }}/>  {{ $month }}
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
        </div>
        <div class="d-lg-none filter_btn" data-bs-toggle="offcanvas" href="#offcanvasExample">
            filter
        </div>
    </div>
</div>

<div class="tab-content">
    <div class="tab-pane fade show active" id="pills-list" aria-labelledby="pills-list-tab" tabindex="0">
    @foreach ($packages as $package)
        <div class="deluxe_room_items d-flex">
            <div class="deluxe_room_img">
                <img src="{{ $package->image ? asset($package->image) : asset($locationURL . '/img/def_package.jpg') }}" alt="" class="w-100 deluxe_height">
            </div>
            <div class="d-flex align-items-center justify-content-between w-100">
                <div class="deluxe_room_left">
                    <a href="{{ route('package.details',['id'=>$package->id]) }}"><h2>{{ $package->name }}</h2></a>
                    <p>
                        @if($package->passenger_limitation)
                            <i class="fas fa-users"></i>Max {{ $package->passenger_limitation }} Guests - 
                        @endif 
                        @if($package->duration)
                            <i class="fas fa-clock"></i>{{ $package->duration }} {{ ($package->duration > 1) ? 'Days' : 'Day' }}
                        @endif
                    </p>
                    <ul>
                        @if($package->start_date)
                            <li><img src="{{ asset($locationURL . '/img/cur.svg') }}" alt="">Start date - {{ $package->start_date }}</li>
                            <li><img src="{{ asset($locationURL . '/img/cur.svg') }}" alt="">End date - {{ $package->end_date }}</li>
                        @endif
                    </ul>
                </div>
                <div class="deluxe_room_right">
                    <h2>{{ $package->currency }} {{ $package->price }}</h2>
                    <p>{{ $package->services }}</p>
                    <a href="{{ route('package.details',['id'=>$package->id]) }}" class="hotel_btn">View Details</a>
                </div>
            </div>
        </div>
    @endforeach
    </div>

    <div class="tab-pane fade" id="pills-grid" aria-labelledby="pills-grid-tab" tabindex="0">
        <div class="row">
        @foreach ($packages as $package)
            <div class="col-lg-4 col-md-6 mt_30">
                <a href="{{ route('package.details',['id'=>$package->id]) }}" class="room_laats_card">
                    <img src="{{ $package->image ? asset($package->image) : asset($locationURL . '/img/def_package.jpg') }}" alt="" class="w-100">
                    <div class="room_laats_cont">
                        <h3>{{ $package->name }}</h3>
                        <p>{{ $package->services }}</p>
                        <h5>Starting from <strong>{{ $package->currency }} {{ $package->price }}</strong></h5>
                    </div>
                </a>
            </div>
        @endforeach
        </div>
    </div>
</div>

<div class="wrap-pagination">
    {!! $packages->appends(request()->query())->links() !!}
</div>


