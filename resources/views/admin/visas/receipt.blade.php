@extends('admin.app')
@section('title')
    Money Receipt
@endsection

@push('custom-style')
    {{-- Datatable css  --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.semanticui.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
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
            margin-top: 3rem;
        }

        .money_area {
            text-align: center;
        }

        .money_area h2 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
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
            margin-top: 5rem;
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
@endpush

@section('content')
    <main class="overflow-hidden">
        <div class="container-fluid my-4">
            <div class="row">
                <div class="col-12">
                    <div class="card table-card">
                        <div class="card-header table-header">
                            <div class="title-with-breadcrumb">
                                <div class="table-title">Money Receipt</div>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('dashboard') }}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item active" aria-current="page">Money Receipt</li>
                                    </ol>
                                </nav>
                            </div>

                            <a  target="_blank" href="{{ route('visa.money-receipt.print', ['id' => $payment->id]) }}" class="add-new">Print<i
                                    class="ms-1 ri-printer-line"></i></a>
                            <a href="{{ route('visa.show', ['id'=>$visa->id]) }}" class="add-new">Visa Details<i
                                    class="ms-1 ri-list-ordered-2"></i></a>
                        </div>

                        <div class="card-body p-0">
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
    </main>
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
        var listUrl = SITEURL + '/dashboard/visa';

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
                        data: 'invoice_no',
                        name: 'invoice_no',
                        orderable: true
                    },
                    {
                        data: 'sale_date',
                        name: 'sale_date',
                        orderable: true
                    },
                    {
                        data: 'client_id',
                        name: 'client_id',
                        orderable: true
                    },
                    {
                        data: 'sales_by',
                        name: 'sales_by',
                        orderable: true
                    },
                    {
                        data: 'due_date',
                        name: 'due_date',
                        orderable: true
                    },
                    {
                        data: 'agent_id',
                        name: 'agent_id',
                        orderable: true
                    },
                    {
                        data: 'passenger_id',
                        name: 'passenger_id',
                        orderable: true
                    },
                    {
                        data: 'action-btn',
                        orderable: false,
                        render: function(data) {
                            var btn1 = '';
                            btn1 += '<div class="action-btn">';
                            btn1 += '<a href="' + SITEURL + '/dashboard/visa/show/' + data +
                                '" class="btn btn-show"><i class="ri-eye-line"></i></a>';
                            btn1 += '<a href="' + SITEURL + '/dashboard/visa/edit/' + data +
                                '"title="edit" class="btn btn-edit"><i class="ri-edit-line"></i></a>';
                            btn1 += '<a href="' + SITEURL + '/dashboard/visa/delete/' + data +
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
@endpush
