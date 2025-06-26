@extends($location . '.layouts.app')

@section('title')
    About
@endsection


@section('content')
    <main class="overflow-hidden">
        <!-- home_area -->
        <div class="inner_home" style="background-image: url({{ asset(getSettingsData('133', 'image')) }})">
            <div class="container">
            <h1>{{ getSettingsData('133', 'title') }}</h1>
            </div>
        </div>
        <!-- about_page_wrap -->
        <div class="about_wrap_area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 mt_70">
                        <p>
                            {!! getSettingsData('134', 'description') !!}
                        </p>
                    </div>
                    <div class="col-lg-5 mt_50">
                        <img src="{{ asset(getSettingsData('134', 'image')) }}" alt="" class="w-100" />
                    </div>
                </div>
            </div>
        </div>
        <div class="about_wrap_cont">
            <div class="container">
                <h2>{{ getSettingsData('135', 'title') }}</h2>
                <p>
                    {!! getSettingsData('135', 'description') !!}
                </p>
                <h2>{{ getSettingsData('136', 'title') }}</h2>
                <p>
                    {!! getSettingsData('136', 'description') !!}
                </p>
                <h2>{{ getSettingsData('137', 'title') }}</h2>
                <p>
                    {!! getSettingsData('137', 'description') !!}
                </p>
                <h2>OFFICE:</h2>
                <p>
                    {!! getSettingsData('138', 'description') !!}
                </p>
                <h2>CONTACT:</h2>
                <ul>
                    <li><strong>Name</strong><span>:</span>{{ getSettingsData('138', 'title') }}</li>
                    <li><strong>Email</strong><span>:</span>{{ getSettingsData('138', 'subtitle') }}</li>
                    <li><strong>Phone</strong><span>:</span>{{ getSettingsData('138', 'button_text') }}</li>
                </ul>
            </div>
        </div>
    </main>
@endsection

