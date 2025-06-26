<?php

namespace App\Http\Controllers;

use App\Enums\AirlineType;
use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Client;
use App\Models\ContactBook;
use App\Models\Package;
use App\Models\Passenger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mockery\Generator\StringManipulation\Pass\Pass;

class BookingAjaxCallController extends Controller
{

    public function changeBookingStatus($id)
    {
        $booking = Booking::findOrFail($id);
        if ($booking->status == BookingStatus::BOOKED) {
            return redirect()->route('umrah_booking.list')->with('error', 'Booking already booked.');
        } elseif ($booking->status == BookingStatus::PENDING) {
            $booking->status = BookingStatus::CANCELED;
            $message = 'Booking status changed to booked.';
        } elseif ($booking->status == BookingStatus::CANCELED) {
            $booking->status = BookingStatus::PENDING;
            $message = 'Booking status changed to pending.';
        }

        $booking->save();
        return redirect()->route('umrah_booking.list')->with('success', $message);
    }

    public function getTransportSeatInfo()
    {
        $transportTypeId = $_GET['id'];
        $booking_ids = DB::table('booking_transport_type')->where('transport_type_id', $transportTypeId)->pluck('booking_id');

        foreach ($booking_ids as $booking_id) {
            $booking = Booking::find($booking_id);
            if ($booking->status == BookingStatus::BOOKED) {
                $bookedSeat[] = DB::table('booking_transport_type')->where('booking_id', $booking_id)->where('transport_type_id', $transportTypeId)->pluck('seat_number');
            } else if ($booking->status == BookingStatus::PENDING) {
                $holdSeat[] = DB::table('booking_transport_type')->where('booking_id', $booking_id)->where('transport_type_id', $transportTypeId)->pluck('seat_number');
            }
        }

        return response()->json([
            'bookedSeat' => $bookedSeat ?? [],
            'holdSeat' => $holdSeat ?? [],
        ]);
    }


    


    public function getBillerInfo()
    {
        $id = $_GET['id'];
        $biller = ContactBook::find($id);
        $client = Client::where('contact_book_id', $id)->first();

        if ($client) {
            $biller->client_type_id = $client->client_type_id;
            $biller->trade_license = $client->trade_license;
        } else {
            $biller->client_type_id = 1;
        }
        return response()->json($biller);
    }


    public function passengerInfo()
    {
        $contactBookId = $_GET['id'];
        $passenger = ContactBook::find($contactBookId);

        $passenger_info = Passenger::where('contact_book_id', $passenger->id)->first();
        
        $passenger->type = $passenger_info ? $passenger_info->type : 'adult';
        $passenger->passport_no = $passenger_info ? $passenger_info->passport_no : ' - - ';

        return response()->json($passenger);
    }

    public function getAllServiceByPackage(Request $request)
    {
        $packageId = $request->input('id');
        $package = Package::with([
            'country',
            'departureFrom',
            'departureTo',
            'arrivalFrom',
            'arrivalTo',
            'makkahHotel',
            'makkahRoomType',
            'madinahHotel',
            'madinahRoomType',
            'airlines',
            'transportTypes',
        ])->findOrFail($packageId);

        $package->country_id = optional($package->country)->name;
        $package->dep_from = optional($package->departureFrom)->name;
        $package->dep_to = optional($package->departureTo)->name;
        $package->dep_airline = $package->airlines->where('pivot.airline_type', AirlineType::DEPARTURE)->pluck('name')->implode(', ');

        $package->arri_from = optional($package->arrivalFrom)->name;
        $package->arri_to = optional($package->arrivalTo)->name;
        $package->arri_airline = $package->airlines->where('pivot.airline_type', AirlineType::ARRIVAL)->pluck('name')->implode(', ');

        $package->makkah_hotel_id = optional($package->makkahHotel)->name;
        $package->makkah_room_type_id = optional($package->makkahRoomType)->name;
        $package->madinah_hotel_id = optional($package->madinahHotel)->name;
        $package->madinah_room_type_id = optional($package->madinahRoomType)->name;

        $package->transport = $package->transportTypes->isNotEmpty() ? $package->transportTypes : 'No transport available';

        return response()->json($package);
    }
    
}
