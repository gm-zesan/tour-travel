@extends('admin.app')
@section('title')
    Invoice
@endsection

@push('custom-style')
    @vite(['resources/scss/admin/invoice.scss'])
@endpush

@section('content')
    <main class="overflow-hidden p-0">
        <div class="container-fluid my-4">
            <div class="invoice-box">
                <div class="invoice-titlebar">
                    <div>
                        <h2>Invoice</h2>
                        <span>Date: {{ date('d-m-Y') }}</span>
                    </div>
                    <div style="display:flex; align-items:center">
                        <a target="_blank" href="{{ route('booking.invoice.print', ['id' => $bookinginfo->id]) }}" class="print">Print<i
                            class="ms-1 ri-printer-line"></i></a>
                        {{-- download --}}
                        <a target="_blank" href="{{ route('booking.invoice.download', ['id' => $bookinginfo->id]) }}" class="download-btn">Download<i class="ri-download-line"></i></a>
                        {{-- back --}}
                        <a href="{{ route('umrah_booking.list') }}" class="list-btn"><i class="me-1 ri-arrow-left-line"></i>Back</a>
                    </div>
                    <div>
                        Booking No: {{ $bookinginfo->booking_no }}
                    </div>
                </div>


                <div class="invoice_header">
                    <div class="container">
                        <div class="invoice_head">
                            <img src="{{ asset('images/admin/Al-Bayan-Logo.png') }}" alt="" />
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
                        <div class="blilled_wrap">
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
                            @if($booking->package)
                                <div class="billed_table">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th colspan="2" class="text-center trans_ection cus_font">
                                                PACKAGE INFROMATION
                                                </th>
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
                                                        Hotel (Makkah & Madinah),
                                                    @endif
                                                    @if($bookinginfo->transport_service == 1 && $bookinginfo->transportTypes->count() > 0)
                                                        Transport,
                                                    @endif
                                                    @if($bookinginfo->other_service == 1 && $bookinginfo->services->count() > 0)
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
                        </div>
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
                                    <img style="max-width: 200px; width: 100%" src="{{ asset('images/admin/paid.png') }}" alt="Payment Status Paid">   
                                @elseif($bookinginfo->payment_status === PaymentStatus::UNPAID)
                                    <img style="max-width: 200px; width: 100%" src="{{ asset('images/admin/unpaid.png') }}" alt="Payment Status Unpaid">   
                                @elseif($bookinginfo->payment_status === PaymentStatus::PARTIAL_PAID)
                                    <img style="max-width: 200px; width: 100%" src="{{ asset('images/admin/due.png') }}" alt="Payment Status Partial Paid">  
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
                                @elseif($bookinginfo->hotel_service == 1 && $bookinginfo->hotels->count() > 0)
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
                                @if($bookinginfo->transport_service == 1 && $bookinginfo->transportTypes->count() > 0)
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
                                                                <li>Seat Number: {{ $transport->seat_number }}</li>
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
                                @if($bookinginfo->other_service == 1 && $bookinginfo->services->count() > 0)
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
    
@endpush
