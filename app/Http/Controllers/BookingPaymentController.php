<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\BookingPayment;
use App\Models\Company;
use Illuminate\Http\Request;

class BookingPaymentController extends Controller
{
    public function payment($id){
        $booking = Booking::with('payments')->findOrFail($id);
        $totalPaidAmount = (float) $booking->payments->sum('amount');
        $dueAmount = (float) $booking->payable_amount - $totalPaidAmount;
        $payments = BookingPayment::where('booking_id', $id)->get();
        return view('admin.ummrah-booking.payment', [
            'booking' => $booking,
            'total_paid_amount' => $totalPaidAmount,
            'dueAmount' => $dueAmount,
            'payments' => $payments,
        ]);
    }


    public function bookingPaymentStore(Request $request, $id){
        $booking = Booking::findOrFail($id);
        $totalPaidAmount = (float) $booking->payments->sum('amount');
        $dueAmount = (float) $booking->payable_amount - $totalPaidAmount;

        $request->validate([
            'amount' => 'required | numeric | min:1 | max:' . $dueAmount,
            'payment_method' => 'required',
        ]);

        $data = $request->all();
        $data['booking_id'] = $id;
        BookingPayment::create($data);

        $newTotalPaidAmount = $totalPaidAmount + $data['amount'];

        if ($newTotalPaidAmount >= $booking->payable_amount) {
            $booking->payment_status = PaymentStatus::PAID;
        } elseif ($newTotalPaidAmount > 0) {
            $booking->payment_status = PaymentStatus::PARTIAL_PAID;
        } else {
            $booking->payment_status = PaymentStatus::UNPAID;
        }
        if ($newTotalPaidAmount > 0 && $booking->status == BookingStatus::PENDING) {
            $booking->status = BookingStatus::BOOKED;
        }
        $booking->save();

        return redirect()->route('umrah_booking.payment', $booking->id)->with('success', 'Payment successfull.');
    }


    public function bookingPaymentCancel($id){
        $payment = BookingPayment::findOrFail($id);
        $booking = Booking::findOrFail($payment->booking_id);
        $payment->delete();
        $totalPaidAmount = (float) $booking->payments->sum('amount');
        $booking->payment_status = $totalPaidAmount == 0 ? PaymentStatus::UNPAID : PaymentStatus::PARTIAL_PAID;
        if ($totalPaidAmount == 0) {
            $booking->status = BookingStatus::PENDING;
        }
        $booking->save();
        return redirect()->route('umrah_booking.payment', $booking->id)->with('success', 'Payment cancelled.');
    }




    public function paymentReceipt($id, $payment_id){
        $booking = Booking::with('client')->findOrFail($id);
        $payment = BookingPayment::findOrFail($payment_id);
        $payment->amount_in_words = $this->numberToWord($payment->amount);
        $totalPaidAmount = (float) $booking->payments->sum('amount');
        $booking->due = (float) $booking->payable_amount - $totalPaidAmount;
        $company = Company::first();
        return view('admin.ummrah-booking.receipt', [
            'booking' => $booking,
            'payment' => $payment,
            'company' => $company,
        ]);
    }

    public function printBookingPaymentMoneyReceipt($id){
        $payment = BookingPayment::findOrFail($id);
        $booking = Booking::findOrFail($payment->booking_id);
        $payment->amount_in_words = $this->numberToWord($payment->amount);
        $totalPaidAmount = (float) $booking->payments->sum('amount');
        $booking->due = (float) $booking->payable_amount - $totalPaidAmount;
        $company = Company::first();
        return view('admin.ummrah-booking.print-money-receipt', [
            'booking' => $booking,
            'payment' => $payment,
            'company' => $company,
        ]);
    }

    public function numberToWord($num = '')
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

}
