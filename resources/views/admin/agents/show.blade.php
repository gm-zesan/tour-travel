@extends('admin.app')
@section('title')
    Details
@endsection

@push('custom-style')
    {{-- Datatable css  --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.semanticui.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    @vite(['resources/scss/admin/visa-detail-view.scss'])
@endpush

@section('content')
    <div class="container-fluid my-4">
        <div class="row">
            <div class="col-12">
                <div class="card table-card">
                    <div class="card-header table-header">
                        <div class="title-with-breadcrumb">
                            <div class="table-title">Agent Detail View</div>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard') }}">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Agent detail view</li>
                                </ol>
                            </nav>
                        </div>

                        <a href="{{ route('agent') }}" class="add-new">Agent List<i class="ms-1 ri-list-ordered-2"></i></a>
                    </div>

                    <div class="card-body p-0">
                        <ul class="nav nav-tabs">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#details"><span class="icon"><i
                                            class="ri-information-line"></i></span>Details</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" aria-current="page" href="#invoice"><span
                                        class="icon"><i class="ri-bill-line"></i></span>Invoice</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#payment"><span class="icon"><i
                                            class="ri-secure-payment-line"></i></span>Payment <span
                                        class="count">5</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#client"><span class="icon"><i
                                            class="ri-hand-coin-line"></i></span>Clients <span class="count">{{ $clients->count() }}</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#log"><span class="icon"><i
                                            class="ri-list-check"></i></span>Activity Log</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#ledger"><span class="icon"><i
                                            class="ri-draft-line"></i></span>Ledger</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" role="tabpanel" id="details">
                                <div class="wrapper-details">
                                    <div class="row details">
                                        <p class="box-title">General Information</p>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Client Name : </strong>
                                            <p>{{ $agent->name }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Email : </strong>
                                            <p>{{ $agent->email }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Phone : </strong>
                                            <p>{{ $agent->phone }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Date of Birth : </strong>
                                            <p>{{ $agent->date_of_birth }}</p>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Address : </strong>
                                            <p>{{ $agent->address }}</p>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>National Id : </strong>
                                            <p>{{ $agent->n_id }}</p>
                                        </div>
                                    </div>
                                    <div class="row details">
                                        <p class="box-title">Other Information</p>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Country : </strong>
                                            <p>{{ $agent->place->country->name }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>City : </strong>
                                            <p>{{ $agent->place->city->name }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Location : </strong>
                                            <p>{{ $agent->place->name }}</p>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Commission Rate : </strong>
                                            <p>{{ $agent->commission_rate }} % </p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Details : </strong>
                                            <p>{{ $agent->details }}</p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="tab-pane fade" role="tabpanel" id="invoice">
                                <div class="wrapper-invoice">
                                    <div class="print-btn">
                                    </div>

                                    <div class="company-info">
                                        <div class="invoice-logo-brand">
                                            <img src="{{ asset(getSettingsData('4', 'image')) }}" alt="" />
                                        </div>
                                        <div class="invoice-information">
                                            <p><b>{{ $company->name }}</b> </p>
                                            <p>{{ $company->address }} </p>
                                            <p><b>Mobile </b> : {{ $company->phone }}</p>
                                            <p><b>Email </b>: {{ $company->email }}</p>
                                            <p>{{ $company->website }}</p>
                                        </div>
                                    </div>


                                    <hr>
                                    <div class="invoice-head">
                                        <div class="head client-info">
                                            <p>Invoice To,</p>
                                            <p><b>Name </b> : {{ $agent->name }}</p>
                                        </div>

                                        <div class="head client-data">
                                            <p><b>Invoice Date </b> : {{ date('d M, Y') }}</p>
                                            <p><b>Invoice No </b> : IV-00001</p>
                                            {{-- <p><b>Sales Date </b> : {{ date('d M, Y', strtotime($agent->sale_date)) }}</p>
                                            <p><b>Sales By </b> : {{ $agent->salesBy->name }}</p> --}}
                                        </div>
                                    </div>
                                    <div class="invoice-body">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Invoice No</th>
                                                    <th>Service</th>
                                                    {{-- <th>Visiting Country</th>
                                                    <th>Visa Type</th>
                                                    <th>Agent</th>
                                                    <th>Subtotal</th> --}}
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>IV-{{ $agent->invoice_no }}</td>
                                                    {{-- <td>{{ $agent->serviceCategory->category_name }}</td> --}}
                                                    {{-- <td>{{ $agent->country->full_name }}</td>
                                                    <td>{{ $agent->visaType->name }}</td>
                                                    <td>{{ $agent->agent->name }}</td>
                                                    <td>Tk. {{ $agent->subtotal }}</td> --}}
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
                                                            <td>Tk.{{ $agent->subtotal }}</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Discount ({{ $agent->discount }}%)</td>
                                                            <td>Tk. {{ $agent->subtotal * ($agent->discount / 100) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Service Charge</td>
                                                            <td>Tk. {{ $agent->service_charge }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>VAT/TAX ({{ $agent->vat_tax }}%)</td>
                                                            <td>Tk. {{ $agent->subtotal * ($agent->vat_tax / 100) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Agent Commission ({{ $agent->agent_commission }}%)</td>
                                                            <td>Tk. {{ $agent->subtotal * ($agent->agent_commission / 100) }}
                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- invoice total  -->
                                        <div class="invoice-total-amount">
                                            <p>Total : Tk. {{ $agent->net_total }}</p>
                                        </div>
                                    </div>
                                    <!-- invoice footer -->
                                    <div class="invoice-footer">
                                        <p>Thankyou</p>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" role="tabpanel" id="payment">
                                <div class="wrapper-payment">
                                    <div class="company-info">
                                        <div class="payment-logo-brand">
                                            <img src="{{ asset(getSettingsData('4', 'image')) }}" alt="" />
                                        </div>
                                        <div class="payment-information">
                                            <p><b>{{ $company->name }}</b> </p>
                                            <p>{{ $company->address }} </p>
                                            <p><b>Mobile </b> : {{ $company->phone }}</p>
                                            <p><b>Email </b>: {{ $company->email }}</p>
                                            <p>{{ $company->website }}</p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="payment-body">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    <th>Agent Name</th>
                                                    <th>Money Receipt No</th>
                                                    <th>Account</th>
                                                    <th>Note</th>
                                                    <th>Payment Date</th>
                                                    <th>Amount</th>
                                                    {{-- <th>Action</th> --}}
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $sum = 0;
                                                @endphp

                                                {{-- @foreach ($agent_payments as $agent_payment)
                                                    <tr>
                                                        <th scope="row">{{ $loop->iteration }}</th>
                                                        <td>{{ $agent->client->name }}</td>
                                                        <td>MR-{{ $agent_payment->money_receipt_no }}</td>
                                                        <td>
                                                            @if ($agent_payment->payment_method_id == 2)
                                                                {{ $agent_payment->paymentAccount->bank_name }} - {{ $agent_payment->paymentAccount->account_number }}
                                                            @elseif ($agent_payment->payment_method_id == 3)
                                                                {{ $agent_payment->paymentAccount->mobile_banking_type }} - {{ $agent_payment->paymentAccount->account_number }}
                                                            @else
                                                                {{ $agent_payment->paymentMethod->payment_method }} Payment
                                                            @endif
                                                        </td>
                                                        <td>{{ $agent_payment->note }}</td>
                                                        <td>{{ $agent_payment->payment_date }}</td>
                                                        <td>Tk. {{ $agent_payment->amount }}</td>
                                                        @php
                                                            $sum = number_format((float)$sum += $agent_payment->amount, 2, '.', '');
                                                        @endphp
                                                    </tr>
                                                @endforeach --}}
                                            </tbody>
                                        </table>
                                        <div class="flex-table">
                                            <div class="flex-column"></div>
                                            <div class="flex-column">
                                                <table class="table-subtotal">
                                                    <tbody>
                                                        <tr>
                                                            <td>Total Amount</td>
                                                            <td>Tk. {{ $agent->net_total }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> Paid Amount</td>
                                                            <td>Tk.{{ $sum }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="payment-total-amount">
                                            <p>Due : Tk. {{ number_format((float) $agent->net_total - $sum, 2, '.', '') }}
                                            </p>
                                        </div>
                                    </div>
                                    <!-- payment footer -->
                                    <div class="payment-footer">
                                        <p>Thankyou</p>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" role="tabpanel" id="client">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Passenger Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>NID</th>
                                            <th>Address</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($clients as $client)
                                            <tr>
                                                <th scope="row">{{ $loop->iteration }}</th>
                                                <td>{{ $client->name }}</td>
                                                <td>{{ $client->email }}</td>
                                                <td>{{ $client->phone }}</td>
                                                <td>{{ $client->nid }}</td>
                                                <td>{{ $client->address }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="tab-pane fade" role="tabpanel" id="log">
                                <div class="wrapper-timeline">
                                    <div class="single-date-timeline row justify-content-between align-items-center">
                                        <div class="col-md-3 col-12">
                                            <h6>16 April, 2024</h6>
                                        </div>
                                        <div class="col-md-8 col-12">
                                            <ul class="list-group">
                                                <li class="list-group-item">An item</li>
                                                <li class="list-group-item">A second item</li>
                                                <li class="list-group-item">A third item</li>
                                                <li class="list-group-item">A fourth item</li>
                                                <li class="list-group-item">And a fifth one</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="single-date-timeline row justify-content-between align-items-center">
                                        <div class="col-md-3">
                                            <h6>16 April, 2024</h6>
                                        </div>
                                        <div class="col-md-8">
                                            <ul class="list-group">
                                                <li class="list-group-item">An item</li>
                                                <li class="list-group-item">A second item</li>
                                                <li class="list-group-item">A third item</li>
                                                <li class="list-group-item">A fourth item</li>
                                                <li class="list-group-item">And a fifth one</li>
                                            </ul>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="tab-pane fade" role="tabpanel" id="ledger">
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
        function printTarget() {
            var divToPrint = document.getElementsByClassName('tab-pane fade show active')[0];
        }
    </script>
@endpush
