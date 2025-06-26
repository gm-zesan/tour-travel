{{-- @if($months->count() > 0) --}}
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
{{-- @endif --}}