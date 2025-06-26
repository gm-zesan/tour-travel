<!DOCTYPE html>
<html lang="en">
<head>
    <title>Travel ERP </title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />



    @include('admin.includes.favicon')
    @include('admin.includes.styles')
    <style>
        html {
            font-size: 62.5%;
        }

        a,
        button,
        img {
            transition: 0.3s;
        }

        html,
        body,
        div,
        span,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        p,
        a,
        strong,
        i,
        ol,
        ul,
        li,
        form,
        label,
        footer,
        header,
        menu,
        nav,
        section {
            margin: 0;
            padding: 0;
        }

        body {
            line-height: 1.5;
            font-family: 'Open Sans';
            background-color: #fff;
            color: #000;
            font-weight: 400;
            font-size: 1.4rem;
        }

        ol,
        ul {
            list-style: none;
        }

        a:hover {
            text-decoration: none;
        }

        button:focus,
        a:focus,
        input:focus,
        textarea:focus {
            outline: none;
        }

        .content {
            position: absolute;
            background-color: #fff;
            left: 0;
            top: 0;
            width: calc(100% - 0px);
            height: 100%;
            transition: all 0.5s ease;
            overflow: auto;
        }

        /* trabill_top */
        .trabill_top {
            padding-top: 2rem;
        }

        .trabill_qr {
            display: flex;
            align-items: center;
        }

        .logo_img {
            width: 30rem;
        }

        .trabill_qr img {
            width: 10.5rem;
            margin-right: 1.5rem;
        }

        .trabill_qr h2 {
            font-size: 2rem;
            font-weight: 700;
        }

        .qr_content a {
            color: #000;
        }

        .money_section {
            margin-top: 5rem;
        }

        .money_area {
            text-align: center;
        }

        .money_area h2 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5rem;
        }

        .list_wrap strong {
            border-bottom: 0.1rem dotted #000;
            display: inline-flex;
            width: 100%;
            font-size: 1.4rem;
        }

        .list_wrap h2 {
            white-space: nowrap;
            padding-right: 1rem;
            font-size: 1.4rem;
        }

        .list_wrap {
            display: flex;
            align-items: center;
            padding-bottom: 1rem;
        }

        .amount_box {
            display: inline-block;
            border: 0.1rem dotted #000;
            padding: 1rem 2rem;
            font-size: 1.5rem;
            font-weight: 700;
            border-radius: 1rem;
            margin-top: 1rem;
        }

        .signature_area {
            margin-top: 8rem;
            padding-bottom: 1.8rem;
        }

        .signature_area h2 {
            font-size: 1.7rem;
            border-top: 0.1rem solid #000;
            text-align: center;
        }

        .auth_poss {
            position: relative;
        }

        .auth_poss img {
            position: absolute;
            top: -8rem;
            left: 6rem;
            width: 14rem;
        }

        @media print {
            .table thead tr th {
                -webkit-print-color-adjust: exact;
                background-color: #eeeeee !important;
            }

            .copyright {
                display: none;
            }
        }
    </style>

     <!--[if lt IE 9]>
         <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
         <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
         <link rel='stylesheet' href="css/ie/ie8.css">
     <![endif]-->
     

</head>
<body class="scrollbar">
    <div id="main-wrapper">
        <div class="content" id="fullpage" style="overflow-x:hidden">
            <div class="content-body">
                <div class="row">
                    <div class="col-12">

                        <!-- trabill_top -->
                        <div class="trabill_top">
                            <div class="container">
                                <div class="row align-items-center">
                                    <div class="col-lg-7 col-sm-8">
                                        <img src="{{ asset('images/admin/Al-Bayan-Logo.png') }}" alt="img" class="logo_img">
                                    </div>
                                    <div class="col-lg-5 col-sm-4">
                                        <div class="trabill_qr justify-content-end">
                                            {{-- <img src="{{ asset('images/admin/qr.svg') }}" alt="qrcode"> --}}
                                            <div class="qr_content">
                                                <h2>{{ $company->name }}</h2>
                                                <span>{{ $company->address }}</span>
                                                <ul>
                                                    <li><strong>Mobile:</strong> <a
                                                            href="tel:{{ $company->phone }}">{{ $company->phone }}</a>
                                                    </li>
                                                    <li><strong>Email:</strong> <a
                                                            href="mailto:{{ $company->email }}">{{ $company->email }}</a>
                                                    </li>
                                                    <li><a href="#">{{ $company->website }}</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- money_section -->
                        <div class="money_section">
                            <div class="container">
                                <div class="money_area">
                                    <h2>MONEY RECEIPT</h2>
                                </div>
                                <div class="row justify-content-between receipt_list">
                                    <div class="col-lg-3">
                                        <div class="list_wrap">
                                            <h2>Receipt No:</h2>
                                            <Strong>Mr-{{ $payment->id }}</Strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="list_wrap">
                                            <h2>Date:</h2>
                                            <Strong>{{ $payment->created_at->format('d F, Y') }}</Strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-7">
                                        <div class="list_wrap">
                                            <h2>Recived with thanks:</h2>
                                            <Strong>{{ $booking->client->contactBook->first_name }} {{ $booking->client->contactBook->last_name }}</Strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="list_wrap">
                                            <h2>Contact No:</h2>
                                            <strong>{{ $booking->client->contactBook->phone_no }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="list_wrap">
                                            <h2>Amount in word:</h2>
                                            <strong>{{ $payment->amount_in_words }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="list_wrap">
                                            <h2>Booking No:</h2>
                                            <strong>{{ $booking->booking_no }}</strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="list_wrap">
                                            <h2>Due Balance:</h2>
                                            <strong style="color: red;">{{ $booking->due }} BDT</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-5">
                                        <div class="list_wrap">
                                            <h2>Paid Via:</h2>
                                            <strong>
                                                {{ $payment->payment_method }}
                                            </strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <h4 class="amount_box">Amount Of Taka: {{ $payment->amount }} BDT</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- signature_area -->
                        <div class="signature_area">
                            <div class="container">
                                <div class="row justify-content-between">
                                    <div class="col-lg-3 col-sm-4 col-6">
                                        <h2>Client Signature</h2>
                                    </div>
                                    <div class="col-lg-3 col-sm-4 col-6 text-end">
                                        <div class="auth_poss">
                                            {{-- <img src="{{ asset('images/admin/signature.svg') }}" alt=""> --}}
                                            <h2>Authority Signature</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('admin.includes.scripts')

    <script>
        window.onload = function() {
            window.print();
            window.onafterprint = function() {
                window.close();
            }
        }
    </script>

</body>
</html>
