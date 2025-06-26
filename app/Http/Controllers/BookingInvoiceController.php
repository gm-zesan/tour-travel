<?php

namespace App\Http\Controllers;

use App\Enums\AirlineType;
use App\Enums\BookingType;
use App\Models\Booking;
use App\Models\Company;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingInvoiceController extends Controller
{
    public function invoice($id)
    {
        $booking = Booking::findOrFail($id);
        $bookinginfo = $this->getBookingInfo($booking);

        $totalPaidAmount = (float) $booking->payments->sum('amount');
        $booking->due = (float) $booking->payable_amount - $totalPaidAmount;
        $company = Company::first();
        $currency = Currency::first();
        $transactions = $booking->payments;


        $depAirline = $bookinginfo->airlines->where('pivot.airline_type', AirlineType::DEPARTURE)->pluck('name')->implode('/ ');
        $arriAirline = $bookinginfo->airlines->where('pivot.airline_type', AirlineType::ARRIVAL)->pluck('name')->implode('/ ');

        $inwordstotalPaidAmount = $this->numberToWord($totalPaidAmount);
        $inwordstotalpayableamount = $this->numberToWord($booking->payable_amount);

        $totalServices = $this->dynamicServiceCount($bookinginfo, $booking);
        $this->transportSeatNumber($bookinginfo->transportTypes, $booking);

        $client = $booking->client->with('contactBook')->first();
        return view('admin.ummrah-booking.invoice', [
            'booking' => $booking,
            'bookinginfo' => $bookinginfo,
            'company' => $company,
            'transactions' => $transactions,
            'client' => $client,
            'totalPaidAmount' => $totalPaidAmount,
            'currency' => $currency,
            'depAirline' => $depAirline,
            'arriAirline' => $arriAirline,
            'inwordstotalPaidAmount' => $inwordstotalPaidAmount,
            'inwordstotalpayableamount' => $inwordstotalpayableamount,
            'totalServices' => $totalServices,
        ]);
    }

    public function printBookingInvoice($id)
    {
        $booking = Booking::findOrFail($id);
        $bookinginfo = $this->getBookingInfo($booking);

        $totalPaidAmount = (float) $booking->payments->sum('amount');
        $booking->due = (float) $booking->payable_amount - $totalPaidAmount;
        $company = Company::first();
        $currency = Currency::first();
        $depAirline = $bookinginfo->airlines->where('pivot.airline_type', AirlineType::DEPARTURE)->pluck('name')->implode('/ ');
        $arriAirline = $bookinginfo->airlines->where('pivot.airline_type', AirlineType::ARRIVAL)->pluck('name')->implode('/ ');

        $inwordstotalPaidAmount = $this->numberToWord($totalPaidAmount);
        $inwordstotalpayableamount = $this->numberToWord($booking->payable_amount);
        $totalServices = $this->dynamicServiceCount($bookinginfo, $booking);
        $this->transportSeatNumber($bookinginfo->transportTypes, $booking);
        $client = $booking->client->with('contactBook')->first();

        return view('admin.ummrah-booking.print-invoice', [
            'booking' => $booking,
            'bookinginfo' => $bookinginfo,
            'company' => $company,
            'transactions' => $booking->payments,
            'client' => $client,
            'totalPaidAmount' => $totalPaidAmount,
            'currency' => $currency,
            'depAirline' => $depAirline,
            'arriAirline' => $arriAirline,
            'inwordstotalPaidAmount' => $inwordstotalPaidAmount,
            'inwordstotalpayableamount' => $inwordstotalpayableamount,
            'totalServices' => $totalServices,
        ]);
    }

    public function downloadBookingInvoice($id)
    {
        $booking = Booking::findOrFail($id);
        $bookinginfo = $this->getBookingInfo($booking);
        $totalPaidAmount = (float) $booking->payments->sum('amount');
        $booking->due = (float) $booking->payable_amount - $totalPaidAmount;
        $company = Company::first();
        $currency = Currency::first();
        $depAirline = $bookinginfo->airlines->where('pivot.airline_type', 'depurture')->pluck('name')->implode('/ ');
        $arriAirline = $bookinginfo->airlines->where('pivot.airline_type', 'arrival')->pluck('name')->implode('/ ');

        $inwordstotalPaidAmount = $this->numberToWord($totalPaidAmount);

        $inwordstotalpayableamount = $this->numberToWord($booking->payable_amount);

        $totalServices = $this->dynamicServiceCount($bookinginfo, $booking);
        $this->transportSeatNumber($bookinginfo->transportTypes, $booking);

        $client = $booking->client->with('contactBook')->first();
        $logoPath = url('images/admin/Al-Bayan-Logo.png');
        $paid = url('images/admin/paid.png');
        $unpaid = url('images/admin/unpaid.png');
        $partialPaid = url('images/admin/due.png');

        $data = [
            'booking' => $booking,
            'bookinginfo' => $bookinginfo,
            'company' => $company,
            'transactions' => $booking->payments,
            'client' => $client,
            'totalPaidAmount' => $totalPaidAmount,
            'currency' => $currency,
            'depAirline' => $depAirline,
            'arriAirline' => $arriAirline,
            'inwordstotalPaidAmount' => $inwordstotalPaidAmount,
            'inwordstotalpayableamount' => $inwordstotalpayableamount,
            'totalServices' => $totalServices,
            'logoPath' => $logoPath,
            'paid' => $paid,
            'unpaid' => $unpaid,
            'partialPaid' => $partialPaid,
        ];


        $pdf = PDF::loadView('admin.ummrah-booking.download', $data);
        return $pdf->download('invoice.pdf');

        // return view('admin.ummrah-booking.download', $data);
    }


    private function getBookingInfo($booking): object
    {
        if ($booking->booking_type == BookingType::PACKAGE->value) {
            $bookinginfo = $booking->package;
            $bookinginfo->package_id = $booking->package->id;
            $bookinginfo->id = $booking->id;
            $bookinginfo->booking_no = $booking->booking_no;
            $bookinginfo->booking_type = $booking->booking_type;
            $bookinginfo->booking_person_count = $booking->booking_person_count;
            $bookinginfo->payable_amount = $booking->payable_amount;
            $bookinginfo->makkah_room_no = $booking->makkah_room_no;
            $bookinginfo->madinah_room_no = $booking->madinah_room_no;
            $bookinginfo->payment_status = $booking->payment_status;
        } else {
            $bookinginfo = $booking;
        }

        return $bookinginfo;
    }

    private function numberToWord($num = ''): string
    {
        $num    = (string) ((int) $num);

        if ((int) ($num) && ctype_digit($num)) {
            $words  = array();

            $num    = str_replace(array(',', ' '), '', trim($num));

            $list1  = array(
                '',
                'one',
                'two',
                'three',
                'four',
                'five',
                'six',
                'seven',
                'eight',
                'nine',
                'ten',
                'eleven',
                'twelve',
                'thirteen',
                'fourteen',
                'fifteen',
                'sixteen',
                'seventeen',
                'eighteen',
                'nineteen'
            );

            $list2  = array(
                '',
                'ten',
                'twenty',
                'thirty',
                'forty',
                'fifty',
                'sixty',
                'seventy',
                'eighty',
                'ninety',
                'hundred'
            );

            $list3  = array(
                '',
                'thousand',
                'million',
                'billion',
                'trillion',
                'quadrillion',
                'quintillion',
                'sextillion',
                'septillion',
                'octillion',
                'nonillion',
                'decillion',
                'undecillion',
                'duodecillion',
                'tredecillion',
                'quattuordecillion',
                'quindecillion',
                'sexdecillion',
                'septendecillion',
                'octodecillion',
                'novemdecillion',
                'vigintillion'
            );

            $num_length = strlen($num);
            $levels = (int) (($num_length + 2) / 3);
            $max_length = $levels * 3;
            $num    = substr('00' . $num, -$max_length);
            $num_levels = str_split($num, 3);

            foreach ($num_levels as $num_part) {
                $levels--;
                $hundreds   = (int) ($num_part / 100);
                $hundreds   = ($hundreds ? ' ' . $list1[$hundreds] . ' Hundred' . ($hundreds == 1 ? '' : 's') . ' ' : '');
                $tens       = (int) ($num_part % 100);
                $singles    = '';

                if ($tens < 20) {
                    $tens = ($tens ? ' ' . $list1[$tens] . ' ' : '');
                } else {
                    $tens = (int) ($tens / 10);
                    $tens = ' ' . $list2[$tens] . ' ';
                    $singles = (int) ($num_part % 10);
                    $singles = ' ' . $list1[$singles] . ' ';
                }
                $words[] = $hundreds . $tens . $singles . (($levels && (int) ($num_part)) ? ' ' . $list3[$levels] . ' ' : '');
            }
            $commas = count($words);
            if ($commas > 1) {
                $commas = $commas - 1;
            }

            $words  = implode(', ', $words);

            $words  = trim(str_replace(' ,', ',', ucwords($words)), ', ');
            if ($commas) {
                $words  = str_replace(',', ' and', $words);
            }

            return $words;
        } else if (! ((int) $num)) {
            return 'Zero';
        }
        return '';
    }

    private function dynamicServiceCount($bookinginfo = null, $booking = null) : int
    {
        $totalServices = 0;
        $dynamicServiceFields = [
            'visa_service' => $bookinginfo->visa_service,
            'ticket_service' => $bookinginfo->ticket_service,
            'hotel_service' => ($booking->booking_type == BookingType::PACKAGE->value) ? $bookinginfo->hotel_service : $booking->hotel_service == 1 && $booking->hotels->count() > 0,
            'transport_service' => $bookinginfo->transport_service && $bookinginfo->transportTypes->count() > 0,
            'other_service' => $bookinginfo->other_service && $bookinginfo->services->count() > 0,
        ];
        foreach ($dynamicServiceFields as $field => $condition) {
            if ($condition) {
                if ($field === 'other_service') {
                    $totalServices += $bookinginfo->services->count();
                } else {
                    $totalServices++;
                }
            }
        }

        return $totalServices;
    }

    private function transportSeatNumber($transportTypes = null, $booking = null): void
    {
        foreach ($transportTypes as $transport) {
            $seat = DB::table('booking_transport_type')
            ->where('booking_id', $booking->id)
                ->where('transport_type_id', $transport->id)
                ->first();
            $transport->seat_number = $seat ? $seat->seat_number : '--';
        }
    }

}
