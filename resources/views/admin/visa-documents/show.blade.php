@extends('admin.app')
@section('title')
    Visa Document
@endsection

@push('custom-style')
    <!-- Magnific Popup core CSS file -->
    <link rel="stylesheet" href="{{ asset('vendor/css/magnific-popup.css') }}">

    <style>
        .single-details-wrap:not(:last-child) {
            border-right: 1px solid #ddd;
        }

        .single-details-wrap {
            display: flex;
            flex-direction: column;
            justify-content: center;
            font-size: 15px;
            padding: 10px;
        }

        .single-details-wrap p {
            margin: 0;
        }

        .document-image {
            padding: 10px 10px 0 10px;
            height: 156px;
            object-fit: contain;
        }
        .document-pdf {
            padding: 10px 10px 0 10px;
            height: 156px;
            object-fit: contain;
        }

        a {
            text-decoration: none;
        }

        .document-title {
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            color: #000;
        }


    </style>
@endpush

@section('content')
    <div class="container-fluid my-4">
        <div class="row g-4">
            <div class="col-12">
                <div class="card table-card">
                    <div class="card-header table-header">
                        <div class="title-with-breadcrumb">
                            <div class="table-title">Visa Document</div>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard') }}">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('visa-document') }}">Visa Document</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page"> Edit Visa Document</li>
                                </ol>
                            </nav>
                        </div>
                        <a href="{{ route('visa-document') }}" class="add-new">Visa Document<i class="ms-1 ri-list-ordered-2"></i></a>
                    </div>
                    <div class="card-body custom-form">
                        <div class="row details">
                            <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                <strong>Invoice No </strong>
                                <p>IV - {{ $visaPassenger->visa->invoice_no }}</p>
                            </div>

                            <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                <strong>Client Name </strong>
                                <p>{{ $visaPassenger->visa->client->name }}</p>
                            </div>

                            <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                <strong>Passenger Name </strong>
                                <p>{{ $visaPassenger->visa->passenger->name }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>




            <div class="col-12">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="card table-card">
                            <div class="table-header">
                                <div class="table-title">Visa Documents</div>
                            </div>
                            <div class="custom-form card-body">
                                <div class="row g-4">
                                    @php
                                        $count = 1;
                                    @endphp
                                    @foreach ($visaDocuments as $visaDocument)
                                        @php
                                            $ext = pathinfo($visaDocument->documents, PATHINFO_EXTENSION);
                                        @endphp
                                       
                                        <div class="col-xxl-1 col-lg-2 col-md-3 col-sm-4 col-6">
                                            @if($ext == 'pdf')
                                                <a href="{{ asset($visaDocument->documents) }}" data-popup-type="iframe" class="document-popup card h-100">
                                                    <img src="{{ asset('images/pdf.png') }}"
                                                    class="card-img-top document-pdf"
                                                    alt="{{ $visaDocument->documents }}">
                                                    <div class="card-body">
                                                        @if (isset($name) && $visaDocument->name == $name)
                                                            <h5 class="document-title">{{ $visaDocument->name }} (part
                                                                {{ ++$count }})</h5>
                                                        @else
                                                            <h5 class="document-title">{{ $visaDocument->name }}</h5>
                                                            @php
                                                                $count = 1;
                                                            @endphp
                                                        @endif
                                                    </div>
                                                </a>
                                            @else
                                                <a href="{{ asset($visaDocument->documents) }}" class="document-popup card h-100" data-popup-type="image">
                                                    <img src="{{ asset($visaDocument->documents) }}"
                                                        class="card-img-top document-image"
                                                        alt="{{ $visaDocument->documents }}">
                                                    <div class="card-body">
                                                        @if (isset($name) && $visaDocument->name == $name)
                                                            <h5 class="document-title">{{ $visaDocument->name }} (part
                                                                {{ ++$count }})</h5>
                                                        @else
                                                            <h5 class="document-title">{{ $visaDocument->name }}</h5>
                                                            @php
                                                                $count = 1;
                                                            @endphp
                                                        @endif
                                                    </div>
                                                </a>
                                            @endif
                                        </div>
                                        @php
                                            $name = $visaDocument->name;
                                        @endphp
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>


        </div>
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

    <!-- Magnific Popup core JS file -->
    <script src="{{ asset('vendor/js/magnific-popup.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.document-popup').magnificPopup({
                callbacks: {
                    elementParse: function(item) {
                        var type = $(item.el).data('popup-type');

                        if (type === 'image') {
                            item.type = 'image';
                        } else if (type === 'iframe') {
                            item.type = 'iframe';
                            item.iframe = {
                                patterns: {
                                    pdf: {
                                        index: 'pdf',
                                        src: '%id%'
                                    }
                                },
                                srcAction: 'iframe_src'
                            };
                        }
                    }
                },
                zoom: {
                    enabled: false,
                    duration: 300,
                    opener: function(element) {
                        return element;
                    }
                },
                closeBtnInside: false,
                fixedContentPos: true,
                mainClass: 'mfp-with-zoom mfp-fade',
            });
        });
    </script>

@endpush
