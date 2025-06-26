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
            width: 10rem;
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
<body>
    <div id="main-wrapper">
        <div class="content scrollbar" id="fullpage">
            <div class="content-body">
                <div class="row">
                    <div class="col-12">
                        {{-- <div class="card table-card">
                            <div class="card-body p-0">
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" role="tabpanel" id="invoice">
                                        <div class="wrapper-invoice">
                                            <div class="company-info">
                                                <div class="invoice-logo-brand">
                                                    <img src="{{ asset('images/admin/logo.png') }}" alt="" />
                                                </div>
                                                <div class="invoice-information">
                                                    <p><b>Travel ERP</b> </p>
                                                    <p>Banani </p>
                                                    <p><b>Mobile </b> : 01898765487</p>
                                                    <p><b>Email </b>: example@gmail.com</p>
                                                    <p>www.travel-erp.com</p>
                                                    <p>www.facebook.com/travel-erp</p>
                                                </div>
                                            </div>
        
        
                                            <hr>
                                            <div class="invoice-head">
                                                <div class="head client-info">
                                                    <p>Invoice To,</p>
                                                    <p><b>Name </b> : Abdul Karim</p>
                                                </div>
                                                <div class="head client-data">
                                                    <p><b>Invoice Date </b> : 02 Apr, 2024</p>
                                                    <p><b>Invoice No </b> : IV-00000234</p>
                                                    <p><b>Sales Date </b> : 02 Apr, 2024</p>
                                                    <p><b>Sales By </b> : Dev - Saler - 1</p>
                                                </div>
                                            </div>
                                            <!-- invoice body-->
                                            <div class="invoice-body">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>SL</th>
                                                            <th>Service</th>
                                                            <th>Visiting Country</th>
                                                            <th>Visa Type</th>
                                                            <th>Unit Price</th>
                                                            <th>Subtotal</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Invoice(Visa)</td>
                                                            <td>Singapore</td>
                                                            <td>Travel Visa</td>
                                                            <td>Tk. 75.000</td>
                                                            <td>Tk. 75.000</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <div class="flex-table">
                                                    <div class="flex-column"></div>
                                                    <div class="flex-column">
                                                        <table class="table-subtotal">
                                                            <tbody>
                                                                <tr>
                                                                    <td>Subtotal</td>
                                                                    <td>Tk.80.000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>PPN 10%</td>
                                                                    <td>Tk.5.000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Credit</td>
                                                                    <td>Tk.0</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <!-- invoice total  -->
                                                <div class="invoice-total-amount">
                                                    <p>Total : Tk.80.000</p>
                                                </div>
                                            </div>
                                            <!-- invoice footer -->
                                            <div class="invoice-footer">
                                                <p>Thankyou</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        <!-- trabill_top -->
                        <div class="trabill_top">
                            <div class="container">
                                <div class="row align-items-center">
                                    <div class="col-lg-8 col-sm-8">
                                        <img src="{{ asset('images/admin/logo.png') }}" alt="img" class="logo_img">
                                    </div>
                                    <div class="col-lg-4 col-sm-4">
                                        <div class="trabill_qr">
                                            <img src="{{ asset('images/admin/qr.svg') }}" alt="qrcode">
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
                                            <Strong>Mr-{{ $payment->money_receipt_no }}</Strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="list_wrap">
                                            <h2>Date:</h2>
                                            <Strong>{{ $payment->payment_date }}</Strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-7">
                                        <div class="list_wrap">
                                            <h2>Recived with thanks from:</h2>
                                            <Strong>{{ $visa->client->name }}</Strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="list_wrap">
                                            <h2>Contact No:</h2>
                                            <strong>{{ $visa->client->phone }}</strong>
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
                                            <h2>Payment For:</h2>
                                            <strong>Invoice(IV-{{ $visa->invoice_no }})</strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="list_wrap">
                                            <h2>Due Balance:</h2>
                                            <strong style="color: red;">{{ $visa->due }} BDT</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-5">
                                        <div class="list_wrap">
                                            <h2>Paid Via:</h2>
                                            <strong>
                                                @if($payment->payment_method_id == 2)
                                                    {{ $payment->paymentAccount->bank_name }} - {{ $payment->paymentAccount->account_number }}
                                                @elseif ($payment->payment_method_id == 3)
                                                    {{ $payment->paymentAccount->mobile_banking_type }} - {{ $payment->paymentAccount->account_number }}
                                                @else
                                                    {{ $payment->paymentMethod->payment_method }} Payment
                                                @endif
                                            </strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="list_wrap">
                                            <h2>Account Name:</h2>
                                            <strong>{{ $payment->paymentAccount->account_name }}</strong>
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
                                        <h2>Customer Signature</h2>
                                    </div>
                                    <div class="col-lg-3 col-sm-4 col-6 text-end">
                                        <div class="auth_poss">
                                            <img src="{{ asset('images/admin/signature.svg') }}" alt="">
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
