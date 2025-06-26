@extends('admin.app')
@section('title')
    Details - Show
@endsection

@push('custom-style')
    {{-- Datatable css  --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.semanticui.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    @vite(['resources/scss/admin/visa-detail-view.scss'])
    <style>
        .status-wrapper{
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .status-wrapper span{
            color: #c5c5c5;
            font-weight: 500;
            cursor: pointer;
            font-size: 15px;
        }
        .status-wrapper span.current{
            color: #000;
            font-weight: 600;
        }
        .status-wrapper span::after{
            content: '';
            display: block;
            width: 100%;
            height: 2px;
            background: #c5c5c5;
        }
        .status-wrapper span.current::after{
            background: #000;
        }
    </style>

@endpush

@section('content')
    <div class="container-fluid my-4">
        <div class="row">
            <div class="col-12">
                <div class="card table-card">
                    <div class="card-header table-header">
                        <div class="title-with-breadcrumb">
                            <div class="table-title">Visa Detail View</div>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard') }}">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Visa detail view</li>
                                </ol>
                            </nav>
                        </div>

                        <a href="{{ route('visa') }}" class="add-new">Visa List<i class="ms-1 ri-list-ordered-2"></i></a>
                    </div>

                    <div class="card-body p-0">
                        <ul class="nav nav-tabs">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#details"><span class="icon"><i class="ri-information-line"></i></span>Details</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" aria-current="page"
                                    href="#invoice"><span class="icon"><i class="ri-bill-line"></i></span>Invoice</a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#payment"><span class="icon"><i class="ri-secure-payment-line"></i></span>Payment <span class="count">{{ $payment_count }}</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#status"><span class="icon"><i class="ri-code-s-slash-line"></i></span>Status</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#log"><span class="icon"><i class="ri-list-check"></i></span>Activity Log</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" role="tabpanel" id="details">
                                <div class="wrapper-details">
                                    <div class="row details">
                                        <p class="box-title">General Information</p>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Client : </strong>
                                            @foreach ($clients as $client)
                                                @if ($visa->client_id == $client->id)
                                                    <p>{{ $client->name }}</p>
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Sales By : </strong>
                                            @foreach ($users as $user)
                                                @if ($visa->sales_by == $user->id)
                                                    <p>{{ $user->name }}</p>
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Invoice No : </strong>
                                            <p>{{ $visa->invoice_no }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Sale Date : </strong>
                                            <p>{{ $visa->sale_date }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Due Date : </strong>
                                            <p>{{ $visa->due_date }}</p>
                                        </div>
                                    </div>
                                    <div class="row details">
                                        <p class="box-title">Visa Information</p>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Passenger Name : </strong>
                                            @foreach ($passengers as $passenger)
                                                @if ($visa->passenger_id == $passenger->id)
                                                    <p>{{ $passenger->name }}</p>
                                                @endif
                                            @endforeach
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Payment Method : </strong>
                                            @foreach ($payment_methods as $paymentMethod)
                                                @if ($visa->payment_method_id == $paymentMethod->id)
                                                    <p>{{ $paymentMethod->payment_method }}</p>
                                                @endif
                                            @endforeach
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Agent : </strong>
                                            @foreach ($agents as $agent)
                                                @if ($visa->agent_id == $agent->id)
                                                    <p>{{ $agent->name }}</p>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="row details">
                                        <p class="box-title">Billing and Passport Information</p>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Service : </strong>
                                            @foreach ($services as $service)
                                                @if ($visa->service_id == $service->id)
                                                    <p>{{ $service->name }}</p>
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Country : </strong>
                                            @foreach ($countries as $country)
                                                @if ($visa->country_id == $country->id)
                                                    <p>{{ $country->name }}</p>
                                                @endif
                                            @endforeach
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Country : </strong>
                                            @foreach ($visa_types as $visaType)
                                                @if ($visa->visa_type_id == $visaType->id)
                                                    <p>{{ $visaType->name }}</p>
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Cost Price : </strong>
                                            <p>{{ $visa->cost_price }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Profit : </strong>
                                            <p>{{ $visa->profit }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Vendor : </strong>
                                            @foreach ($vendors as $vendor)
                                                @if ($visa->vendor_id == $vendor->id)
                                                    <p>{{ $vendor->name }}</p>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="row details">
                                        <p class="box-title">Others Information</p>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Subtotal : </strong>
                                            <p>{{ $visa->subtotal }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Discount : </strong>
                                            <p>{{ $visa->discount }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Service Charge : </strong>
                                            <p>{{ $visa->service_charge }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>VAT/TAX : </strong>
                                            <p>{{ $visa->vat_tax }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Agent Commission : </strong>
                                            <p>{{ $visa->agent_commission }}</p>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12 single-details-wrap">
                                            <strong>Net Total : </strong>
                                            <p>{{ $visa->net_total }}</p>
                                        </div>
                                        <div class="col-12 single-details-wrap">
                                            <strong>Note : </strong>
                                            <p>{{ $visa->note }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" role="tabpanel" id="invoice">
                                <div class="wrapper-invoice">
                                    <div class="print-btn">
                                        <a target="_blank" href="{{ route('visa.invoice.print', ['id' => $visa->id]) }}">Print<i class="ms-1 ri-printer-line"></i></a>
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
                                            <p><b>Name </b> : {{ $visa->passenger->name }}</p>
                                        </div>

                                        <div class="head client-data">
                                            <p><b>Invoice Date </b> : {{ date('d M, Y') }}</p>
                                            <p><b>Invoice No </b> : IV-{{ $visa->invoice_no }}</p>
                                            <p><b>Sales Date </b> : {{ date('d M, Y', strtotime($visa->sale_date)) }}</p>
                                            <p><b>Sales By </b> : {{ $visa->salesBy->name }}</p>
                                        </div>
                                    </div>
                                    <!-- invoice body-->
                                    <div class="invoice-body">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Invoice No</th>
                                                    <th>Service</th>
                                                    <th>Visiting Country</th>
                                                    <th>Visa Type</th>
                                                    <th>Agent</th>
                                                    <th>Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>IV-{{ $visa->invoice_no }}</td>
                                                    <td>{{ $visa->service->name }}</td>
                                                    <td>{{ $visa->country->full_name }}</td>
                                                    <td>{{ $visa->visaType->name }}</td>
                                                    <td>{{ $visa->agent->name }}</td>
                                                    <td>Tk. {{ $visa->subtotal }}</td>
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
                                                            <td>Tk.{{ $visa->subtotal }}</td>
                                                        </tr>
                                                        
                                                        <tr>
                                                            <td>Discount ({{ $visa->discount }}%)</td>
                                                            <td>Tk. {{ $visa->subtotal * ($visa->discount/100) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Service Charge</td>
                                                            <td>Tk. {{ $visa->service_charge }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>VAT/TAX ({{ $visa->vat_tax }}%)</td>
                                                            <td>Tk. {{ $visa->subtotal * ($visa->vat_tax/100) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Agent Commission ({{ $visa->agent_commission }}%)</td>
                                                            <td>Tk. {{ $visa->subtotal * ($visa->agent_commission/100) }}</td>
                                                        </tr>
                                                        
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- invoice total  -->
                                        <div class="invoice-total-amount">
                                            <p>Total : Tk. {{ $visa->net_total }}</p>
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
                                                    <th>Client Name</th>
                                                    <th>Money Receipt No</th>
                                                    <th>Account</th>
                                                    <th>Note</th>
                                                    <th>Payment Date</th>
                                                    <th>Invoice</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $sum = 0;
                                                @endphp

                                                @if(count($visa_payments) > 0)
                                                    @foreach ($visa_payments as $visa_payment)
                                                        <tr>
                                                            <th scope="row">{{ $loop->iteration }}</th>
                                                            <td>{{ $visa->client->name }}</td>
                                                            <td>MR-{{ $visa_payment->money_receipt_no }}</td>
                                                            <td>
                                                                @if($visa_payment->payment_method_id == 2)
                                                                    {{ $visa_payment->paymentAccount->bank_name }} - {{ $visa_payment->paymentAccount->account_number }}
                                                                @elseif ($visa_payment->payment_method_id == 3)
                                                                    {{ $visa_payment->paymentAccount->mobile_banking_type }} - {{ $visa_payment->paymentAccount->account_number }}
                                                                @else
                                                                    {{ $visa_payment->paymentMethod->payment_method }} Payment
                                                                @endif
                                                            </td>
                                                            <td>{{ $visa_payment->note }}</td>
                                                            <td>{{ $visa_payment->payment_date }}</td>
                                                            <td>
                                                                <a href="{{ route('visa.individual-payment',['id'=>$visa->id,'payment_id'=>$visa_payment->id]) }}">Invoice - <i class="ri-article-line"></i></a>
                                                            </td>
                                                            <td>Tk. {{ $visa_payment->amount }}</td>
                                                            @php
                                                                $sum = number_format((float)$sum += $visa_payment->amount, 2, '.', '');
                                                            @endphp
                                                        </tr>
                                                    @endforeach 
                                                @else
                                                    <tr>
                                                        <td colspan="8" class="text-center"><i style="font-size: 20px;" class="ri-emotion-unhappy-line"></i><br>No Payment Found</td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                        <div class="flex-table">
                                            <div class="flex-column"></div>
                                            <div class="flex-column">
                                                <table class="table-subtotal">
                                                    <tbody>
                                                        <tr>
                                                            <td>Total Amount</td>
                                                            <td>Tk. {{ $visa->net_total }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> Paid Amount</td>
                                                            <td>Tk.{{ $sum }}</td>
                                                        </tr>
                                                        {{-- <tr>
                                                            <td> Due Amount</td>
                                                            <td>Tk. {{ number_format((float)$visa->net_total - $sum, 2, '.', ''); }}</td>
                                                        </tr> --}}
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="payment-total-amount">
                                            <p>Due : Tk. {{ number_format((float)$visa->net_total - $sum, 2, '.', ''); }}</p>
                                        </div>
                                    </div>
                                    <!-- payment footer -->
                                    <div class="payment-footer">
                                        <p>Thankyou</p>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" role="tabpanel" id="status">
                                <div class="wrapper-details card table-card">
                                    <div class="row g-4">
                                        <div class="col-12">
                                            <div class="status-wrapper">
                                                <span class="{{ $visa->status == 'Pending' ? 'current' : '' }}">Pending</span>
                                                <span class="{{ $visa->status == 'Processing' ? 'current' : '' }}">Processing</span>
                                                <span class="{{ $visa->status == 'Approved' ? 'current' : '' }}">Approved</span>
                                                <span class="{{ $visa->status == 'Rejected' ? 'current' : '' }}">Rejected</span>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            @foreach ($visa_statuses as $status => $statuses) 
                                                <div class="details row">
                                                    <p class="box-title">{{ $status }}</p>
                                                    @foreach ($statuses as $visaStatus)
                                                        <div class="col-12 single-details-wrap">
                                                            <strong># </strong>
                                                            <p>{{ $visaStatus->note }}</p>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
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
