<!DOCTYPE html>
<html>
<head>
    <title>Booking Invoice</title>
    {{-- <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lobster&display=swap" rel="stylesheet"> --}}
    <style>
            
        html{
            font-size: 62.5%;
        }
        a, button, img{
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
            line-height: 1.2;
            background-color: #fff;
            color: #000;
            font-weight: 400;
            font-size: 1.3rem;

        }
        main{
            position: relative;
            z-index: 1;
            padding: 40px;
        }
        main::before {
            content: '';
            position: absolute;
            width: 58rem;
            height: 20%;
            left: 42%;
            top: 43%;
            transform: translateX(-50%);
            background-image: url(../img/bg.png);
            z-index: -1;
            background-repeat: no-repeat;
            background-size: contain;
            transform: rotate(322deg);
            opacity: 0;
        }
        ol,
        ul {
            list-style: none;
        }
        .logo {
            font-family: "Lobster", sans-serif;
            font-weight: 400;
            font-size: 40px;
            color: #8c4e33;
        }
        .payment_status{
            font-family: "Lobster", sans-serif;
            font-weight: 400;
            font-size: 40px;
        }
        /* invoice_head */
        .invoice_head img{
            width: 25rem;
        }
        .invoice_head{
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .invoice_head ul li{
            text-align: right;
        }
        .cus_font{
            font-size: 1.6rem;
        }
        h1{
            font-size: 3rem;
            text-transform: uppercase;
            text-align: center;
            margin: 1rem 0 2rem;
            font-weight: 700;
        }
        .heading{
            text-transform: uppercase;
        }
        .mt_10{
            margin-top: 2rem;
        }
        table{
            width: 100%;
            border-collapse: collapse;
        }
        tr,
        td,
        th{
            border: 0.1rem dashed #000;
            padding-left: 1rem;
            padding-top: 0.2rem;
            padding-bottom: 0.2rem;
        }
        .trans_tables tr,
        .trans_tables td,
        .trans_tables th{
            border: none;
            padding-left: 0;
            padding-top: 0.2rem;
            padding-bottom: 0.2rem;
        }
        .trans_tables td:not(:last-child){
            border-right: 0.1rem dashed #000;
        }
        .trans_tables td:not(:first-child){
            padding-left: 1rem;
        }
        .text_right{
            text-align: right;
            padding-right: 1rem;
        }
        /* transection_table */
        .transection_table{
            margin-top: 1rem;
        }
        .trans_ection{
            background-color: #ececec;
        }
        /* billed_table */
        
        .billed_table{
            width: 100%;
        }
        .billed_to h2{
            font-size: 1.4rem;
            text-transform: uppercase;
            font-weight: 700;
        }
        .blilled_wrap{
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            column-gap: 2rem;
        }
        .billed-wrap-table {
            width: 100%;
            border: none;
        }
        .billed-wrap-table .no_border {
            border: none;
        }
        .billed-wrap-table td {
            vertical-align: top;
        }
        






        .billed_to ul li{
            list-style: none;
            display: flex;
        }
        .billed_to ul li strong {
            display: inline-block;
            width: 8rem;
            margin-right: 3rem;
            flex-shrink: 0;
        }
        .mt_15{
            margin-top: 2.5rem;
        }
        /* qr_wrap */
        .qr_wrap {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            position: relative;
            margin-top: 2rem;
        }
        .qr_left {
            display: flex;
            align-items: flex-end;
            column-gap: 3rem;
            justify-content: space-between;
            width: 50%;
            padding-right: 3rem;
        }
        .qr_left h3{
            font-size: 1.5rem;
            letter-spacing: .9rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .qr_img{
            width: 13rem;
        }
        .paid_img{
            width: 14rem;
        }
        .qr_left ul li{
            display: flex;
            font-weight: 700;
        }
        .qr_left ul li strong{
            display: inline-block;
            width: 16rem;
        }
        .qr_left ul li span{
            margin-right: 0.7rem;
        }
        .notes_table table tr td{
            height: 6rem;
        }
        .signature_table table tr th{
            height: 4rem;
        }
        .text-center{
            text-align: center;
        }
        .text-right{
            text-align: right;
            padding-right: 1rem;
        }
        .text-left{
            text-align: left;
        }
        .foot{
            padding: 0.7rem 0;
            text-align: center;
            background-color: #ececec;
        }
        .foot p{
            font-weight: 700;
        }
        .container, .container-lg, .container-md, .container-sm, .container-xl, .container-xxl {
            max-width: 100%;
        }
    </style>
</head>
<body>
    <main>
        <div class="invoice_header">
            <div class="container">
                <div class="invoice_head">
                    {{-- <img src="{{ $logoPath }}" alt="" /> --}}
                    <h2 class="logo">Tour & Travel</h2>
                    <ul>
                        <li><strong>{{ $company->name }}</strong></li>
                        <li>
                            <strong>Address: </strong>{{ $company->address }}
                        </li>
                        <li><strong>Mobile:</strong> {{ $company->phone }}</li>
                        <li><strong>E-mail:</strong> {{ $company->email }}</li>
                        <li><strong>Website:</strong> {{ $company->website }}</li>
                    </ul>
                </div>
            </div>
        </div>
        <h1>Invoice</h1>
        <!-- billed_table -->
        <div class="billed_table">
            <div class="container">
                <table class="billed-wrap-table">
                    <tr class="no_border">
                        <td style="width: 50%;" class="no_border">
                            <div class="billed_to">
                                <h2>BILLED TO</h2>
                                <ul>
                                    <li><strong>Name</strong>{{ $client->contactBook->first_name }} {{ $client->contactBook->last_name }}</li>
                                    <li>
                                    <strong>Address</strong>@if($client->contactBook->address) {{ $client->contactBook->address }} @else N/A @endif
                                    </li>
                                    <li><strong>Mobile</strong>{{ $client->contactBook->phone_no }}</li>
                                    <li><strong>Email</strong>{{ $client->contactBook->email }}</li>
                                </ul>
                            </div>
                        </td>
                        <td style="width: 50%;" class="no_border">
                            @if($booking->package)
                                <div class="billed_table">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th colspan="2" class="text-center trans_ection cus_font">PACKAGE INFORMATION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="width: 40%;"><strong>Package Name</strong></td>
                                                <td style="width: 60%;" class="text_right">{{ $bookinginfo->name }} {{ $bookinginfo->start_date }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Duration</strong></td>
                                                <td class="text_right">{{ $bookinginfo->duration }} Days</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Start Date</strong></td>
                                                <td class="text_right">{{ $bookinginfo->start_date }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>End Date</strong></td>
                                                <td class="text_right">{{ $bookinginfo->end_date }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Number Of Passenger(s)</strong></td>
                                                <td class="text_right">{{ $bookinginfo->booking_person_count }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Service(s) Included</strong></td>
                                                <td class="text_right">
                            
                                                    @if($bookinginfo->visa_service == 1)
                                                        VISA,
                                                    @endif
                                                    @if($bookinginfo->ticket_service == 1)
                                                        AIR Ticket, 
                                                    @endif
                                                    @if($bookinginfo->hotel_service == 1)
                                                        Hotel (Macca & Madina),
                                                    @endif
                                                    @if($bookinginfo->transport_service == 1)
                                                        Transport,
                                                    @endif
                                                    @if($bookinginfo->other_service == 1)
                                                        @foreach ($bookinginfo->services as $otherService)
                                                            {{ $otherService->name }}
                                                            @if(!$loop->last)
                                                                ,
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <!-- qr_area -->
        <div class="qr_area">
            <div class="container">
                <div class="qr_wrap">
                    <div class="qr_left">
                        <div>
                            <ul style="font-size:20px">
                                <li><strong>Booking No</strong><span>:</span>{{ $bookinginfo->booking_no }}</li>
                                <li><strong>Invoice Date</strong><span>:</span> <?php echo date('d-m-Y'); ?></li>
                            </ul>
                        </div>
                    <!-- <img src="img/qr.png" alt="" class="qr_img"> -->
                    </div>
                    @php
                        use App\Enums\PaymentStatus;
                    @endphp
                    
                    <div class="qr_paid">
                        @if($bookinginfo->payment_status === PaymentStatus::PAID)
                            {{-- <img style="max-width: 200px; width: 100%" src="{{ $paid }}" alt="Payment Status Paid">    --}}
                            <p class="payment_status" style="color: green">Paid</p>
                        @elseif($bookinginfo->payment_status === PaymentStatus::UNPAID)
                            {{-- <img style="max-width: 200px; width: 100%" src="{{ $unpaid }}" alt="Payment Status Unpaid">    --}}
                            <p class="payment_status" style="color: red">Unpaid</p>
                        @elseif($bookinginfo->payment_status === PaymentStatus::PARTIAL_PAID)
                            {{-- <img style="max-width: 200px; width: 100%" src="{{ $partialPaid }}" alt="Payment Status Partial Paid">    --}}
                            <p class="payment_status" style="color: #8c4e33">Partial Paid</p> 
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- service_area -->
        <div class="service_area mt_15">
            <div class="container">
                <table>
                    <thead>
                    <tr class="trans_ection">
                        <th class="text-center heading cus_font"><strong>Service</strong></th>
                        <th colspan="2" class="text-center heading cus_font"><strong>Description</strong></th>
                        <th class="heading cus_font text-center" style="min-width: 140px"><strong>Amount</strong></th>
                    </tr>
                    </thead>
                    <tbody>
                        @if($bookinginfo->visa_service == 1)
                            <tr>
                                <td class="text-center"><strong>Visa</strong></td>
                                <td colspan="2">{{ $bookinginfo->visa_description }}</td>
                                <td rowspan="{{$totalServices}}" class="text_right"><strong>{{ $bookinginfo->payable_amount }} {{ $currency->country->currency_code }}</strong></td>
                            </tr>
                        @endif
                        @if($bookinginfo->ticket_service == 1)
                            <tr>
                                <td class="text-center"><strong>Air Ticket</strong></td>
                                <td>
                                    <ul>
                                        <li><strong>({{ $bookinginfo->departureFrom->name }}) To ({{ $bookinginfo->departureTo->name }})</strong></li>
                                        <li>{{ $bookinginfo->dep_flight_type }}, {{ $bookinginfo->dep_ticket_type }}</li>
                                        <li>{{ $depAirline }}</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li><strong>({{ $bookinginfo->arrivalFrom->name }}) To ({{ $bookinginfo->arrivalTo->name }})</strong></li>
                                        <li>{{ $bookinginfo->arri_flight_type }}, {{ $bookinginfo->arri_ticket_type }}</li>
                                        <li>{{ $arriAirline }}</li>
                                    </ul>
                                </td>
                                @if($bookinginfo->visa_service == 0)
                                    <td rowspan="{{$totalServices}}" class="text_right"><strong>{{ $bookinginfo->payable_amount }} {{ $currency->country->currency_code }}</strong></td>
                                @endif
        
                            </tr>
                        @endif
                        @if($booking->package && $bookinginfo->hotel_service == 1)
                            <tr>
                                <td class="text-center"><strong>Hotel</strong></td>
                                <td>
                                    <ul>
                                        <li><strong>Makkah – {{ $bookinginfo->makkahHotel->name }}</strong></li>
                                        <li>{{ $bookinginfo->makkahHotel->type }} star</li>
                                        <li>Room Number: {{ $bookinginfo->makkah_room_no }}</li>
                                        <li>{{ $bookinginfo->makkah_person_count }} Bed ({{ $bookinginfo->makkahRoomType->name }})</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li><strong>Madinah – {{ $bookinginfo->madinahHotel->name }}</strong></li>
                                        <li>{{ $bookinginfo->madinahHotel->type }} star</li>
                                        <li>Room Number: {{ $bookinginfo->madinah_room_no }}</li>
                                        <li>{{ $bookinginfo->madinah_person_count }} Bed ({{ $bookinginfo->madinahRoomType->name }})</li>
                                    </ul>
                                </td>
                                @if($bookinginfo->visa_service == 0 && $bookinginfo->ticket_service == 0)
                                    <td rowspan="{{$totalServices}}" class="text_right"><strong>{{ $bookinginfo->payable_amount }} {{ $currency->country->currency_code }}</strong></td>
                                @endif
                            </tr>
                        @elseif($bookinginfo->hotel_service == 1)
                            <tr>
                                <td class="text-center"><strong>Hotel</strong></td>
                                <td colspan="2">
                                    <table class="trans_tables">
                                        <tr>
                                            @foreach ($bookinginfo->hotels as $hotel)
                                                <td>
                                                    <ul>
                                                        <li><strong>{{ $hotel->location->name }} – {{ $hotel->name }}</strong></li>
                                                        <li>{{ $hotel->type }} star</li>
                                                        <li>Room Number: {{ $hotel->pivot->room_no }}</li>
                                                        <li>{{ $hotel->pivot->person_per_room }} Bed 
                                                            {{ $hotel->roomTypes->firstWhere('id', $hotel->pivot->room_type_id)->name ?? 'Unknown Room Type' }}
                                                        </li>
                                                    </ul>
                                                </td>
                                            @endforeach
                                        </tr>
                                    </table>
                                </td>
                                @if($bookinginfo->visa_service == 0 && $bookinginfo->ticket_service == 0 && $bookinginfo->hotel_service == 0)
                                    <td rowspan="{{$totalServices}}" class="text_right"><strong>{{ $bookinginfo->payable_amount }} {{ $currency->country->currency_code }}</strong></td>
                                @endif
                            </tr>
                        @endif
                        @if($bookinginfo->transport_service == 1)
                            <tr>
                                <td class="text-center"><strong>Transport</strong></td>
                                <td colspan="2">
                                    <table class="trans_tables">
                                        <tr>
                                            @foreach ($bookinginfo->transportTypes as $transport)
                                                <td>
                                                    <ul>
                                                        <li><strong>{{ $transport->pivot->transport_title }}</strong></li>
                                                        <li>Transport Type: {{ $transport->name }}</li>
                                                        <li>Transport Number: {{ $transport->number }}</li>
                                                        <li>Seat Number:  {{ $transport->seat_number }}</li>
                                                    </ul>
                                                </td>
                                            @endforeach
                                        </tr>
                                    </table>
                                </td>
                                @if($bookinginfo->visa_service == 0 && $bookinginfo->ticket_service == 0 && $bookinginfo->hotel_service == 0)
                                    <td rowspan="{{$totalServices}}" class="text_right"><strong>{{ $bookinginfo->payable_amount }} {{ $currency->country->currency_code }}</strong></td>
                                @endif
                            </tr>
                        @endif
                        @if($bookinginfo->other_service == 1)
                            @foreach ($bookinginfo->services as $otherService)
                                <tr>
                                    @if ($loop->first)
                                        <td rowspan="{{ $bookinginfo->services->count() }}" class="text-center"><strong>Other</strong></td>
                                    @endif
                                        <td>{{ $otherService->name }}</td>
                                    @if ($loop->first)
                                        <td rowspan="{{ $bookinginfo->services->count() }}"> {!! $bookinginfo->other_service_description !!} </td>
                                    @endif
        
                                    @if($bookinginfo->visa_service == 0 && $bookinginfo->ticket_service == 0 && $bookinginfo->hotel_service == 0 && $bookinginfo->transport_service == 0)
                                        <td rowspan="{{$totalServices}}" class="text_right"><strong>{{ $bookinginfo->payable_amount }} {{ $currency->country->currency_code }}</strong></td>
                                    @endif
                                </tr>
                            @endforeach
                        @endif
                    
                        <tr class="trans_ection">
                            <td colspan="3" class="text_right">
                            <strong>Subtotal</strong>
                            </td>
                            <td class="text_right"><strong>{{ $bookinginfo->payable_amount }} {{ $currency->country->currency_code }}</strong></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text_right">Discount</td>
                            <td class="text_right">00.00 {{ $currency->country->currency_code }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text_right">VAT / TAX</td>
                            <td class="text_right">00.00 {{ $currency->country->currency_code }}</td>
                        </tr>
                        <tr class="trans_ection light">
                            <td colspan="3" class="text_right"><strong>Total</strong></td>
                            <td class="text_right"><strong>{{ $bookinginfo->payable_amount }} {{ $currency->country->currency_code }}</strong></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text_right">Paid</td>
                            <td class="text_right">{{ $totalPaidAmount }} {{ $currency->country->currency_code }}</td>
                        </tr>
                        <?php
                        $balance = $bookinginfo->payable_amount - $totalPaidAmount;
                        ?>
                        <tr>
                            <td colspan="3" class="text_right"><strong>Balance</strong></td>
                            <td class="text_right"><strong>{{ $balance }} {{ $currency->country->currency_code }}</strong></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="trans_ection text-center cus_font" style="text-align: center">
                                <strong>In Words: {{$inwordstotalpayableamount}} Only</strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <!-- transection_table -->
        <div class="transection_table mt_15">
            <div class="container">
                <table>
                    <thead>
                        <tr>
                            <th
                            colspan="3"
                            class="text-center trans_ection cus_font"
                            style="text-transform: uppercase"
                            >
                            <strong>Transection History</strong>
                            </th>
                        </tr>
                    @if($transactions->count() > 0)
                        <tr>
                            <th class="text-center">Date</th>
                            <th class="text-center">Method</th>
                            <th class="text-center">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                            <tr>
                                <td class="text-center">
                                    {{ $transaction->created_at->format('d-F-Y') }}
                                </td>
                                <td class="text-center">
                                    {{ $transaction->payment_method }}
                                </td>
                                <td class="text-right">
                                    {{ $transaction->amount }} {{ $currency->country->currency_code }}
                                </td>
                            </tr>
                        @endforeach
                            <tr>
                                <td colspan="2" class="text_right"><strong>Total Paid</strong></td>
                                <td class="text_right"><strong>{{ $totalPaidAmount }} {{ $currency->country->currency_code }}</strong></td>
                            </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="trans_ection text-center cus_font" style="text-align: center">
                            <strong
                                >In Words: {{ $inwordstotalPaidAmount }}</strong
                            >
                            </td>
                        </tr>
                    </tfoot>
                    @else
                        <tr>
                            <td colspan="3" style="text-align: center;">
                                No Transaction Found
                            </td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>
        <!-- notes_table -->
        <div class="notes_table mt_15">
            <div class="container">
                <table>
                    <thead>
                        <tr>
                            <th class="text-center trans_ection cus_font">NOTES & INSTRUCTIONS:</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- signature_table -->
        <div class="signature_table mt_15">
            <div class="container">
                <table>
                    <thead style="border: none">
                        <tr style="border: none">
                            <th style="border: none"></th>
                            <th style="border: none"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">
                            <strong>Customer’s Signature</strong>
                            </td>
                            <td class="text-center">
                            <strong>Authorized Signature</strong>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- invoice_foot -->
        <div class="invoice_foot mt_15">
            <div class="container">
                <div class="foot">
                    <p>This is a Computer Generated Invoice. No Signature Required.</p>
                    {{-- <p>For Any Quary Please Contact: +88 0541651321351</p> --}}
                </div>
            </div>
        </div>
    
    </main>



</body>
</html>
