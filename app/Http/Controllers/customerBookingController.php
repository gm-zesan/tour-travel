<?php

namespace App\Http\Controllers;

use App\Enums\BookingType;
use App\Models\Booking;
use App\Models\ClientType;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Package;
use App\Models\Theme;
use Illuminate\Http\Request;

class customerBookingController extends Controller
{
    public function create(Request $request){
        $data = $request->all();
        $adult_count = $data['adult_count'];
        $children_count = $data['children_count'];
        $infant_count = $data['infant_count'];
        $id = $data['package_id'];
        if ($data['package_id'] == null) {
            return redirect()->back()->with('error', 'Package ID is required');
        }
        if ($adult_count == 0 && $children_count == 0) {
            if ($infant_count > 0) {
                return redirect()->back()->with('error', 'Only infant is not allowed');
            }
            return redirect()->back()->with('error', 'At least one person is required');
        }
        

        $clientTypes = ClientType::all();
        $package = Package::findorfail($id);
        $package->total_payable = $package->price * ($adult_count + $children_count);
        $total_person_count = $adult_count + $children_count + $infant_count;
        $currency = Currency::first()->country->currency_code;
        $company = Company::first();


        $theme = Theme::where('status', 1)->first();
        $viewPage = 'frontend.' . $theme->slug . '.package-booking';

        if (!view()->exists($viewPage)) {
            return view('frontend.404');
        }else{
            return view($viewPage, ['package' => $package, 'currency' => $currency, 'company' => $company, 'adult_count' => $adult_count, 'children_count' => $children_count, 'infant_count' => $infant_count, 'clientTypes' => $clientTypes, 'total_person_count' => $total_person_count]);
        }
    }


    public function store(Request $request){
        $request->validate([
            'package_id' => 'required',
        ], [
            'package_id.required' => 'Package is required',
        ]);
        $data = $request->all();
        $package = Package::find($data['package_id']);
        $data['payable_amount'] = $package->price * $data['booking_person_count'];

        $bookingController = new BookingController();
        $bookingController->handleClient($request, $data);

        $bookingData = [
            'booking_no' => null,
            'booking_type' => BookingType::PACKAGE,
            'source' => $data['source'] ?? null,
            'agent_id' => $data['agent_id'] ?? null,
            'package_id' => $data['package_id'],
            'client_id' => $data['client_id'],
            'booking_person_count' => $data['booking_person_count'] ?? null,
            'makkah_room_no' => $data['makkah_room_no'] ?? null,
            'madinah_room_no' => $data['madinah_room_no'] ?? null,
            'payable_amount' => $data['payable_amount'] ?? null,
            'created_by' => auth()->user()->id ?? null,
        ];

        $booking = Booking::create($bookingData);
        $booking_no = 'UM-' . date('Ymd') . '-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT);
        $booking->booking_no = $booking_no;
        $booking->save();

        if (isset($data['seat_numbers'])) {
            $transportData = [];
            foreach ($data['seat_numbers'] as $index => $seat_number) {
                $transportData[] = [
                    'transport_type_id' => $data['transport_type_id'][$index],
                    'seat_number' => $seat_number,
                ];
            }
            $booking->transportTypes()->attach($transportData);
        }
        return redirect()->route('home')->with('success', 'Booking created successfully');
    }
}
