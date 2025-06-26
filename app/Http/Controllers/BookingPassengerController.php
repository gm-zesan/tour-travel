<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Booking;
use App\Models\Client;
use App\Models\ContactBook;
use App\Models\Passenger;
use App\Models\User;
use Illuminate\Http\Request;

class BookingPassengerController extends Controller
{
    public function createPassenger(Request $request)
    {
        if ($request->ajax()) {
            $request->validate([
                'type' => 'required',
            ], [
                'type.required' => 'Type is required',
            ]);

            $data = $request->all();
            if ($data['type'] == 'adult') {
                $this->validate($request, [
                    'email' => 'required | email | unique:contact_books,email',
                    'phone_no' => 'required | unique:contact_books,phone_no',
                    'passport_no' => 'required | unique:passengers,passport_no',
                ], [
                    'email.required' => 'The email field is required.',
                    'email.unique' => 'The email field is already taken.',
                    'email.email' => 'The email field must be a valid email.',
                    'phone_no.required' => 'The phone no field is required.',
                    'phone_no.unique' => 'The phone no field is already taken.',
                    'passport_no.required' => 'The passport no field is required.',
                    'passport_no.unique' => 'The passport no field is already taken.',
                ]);
            } else {
                $this->validate($request, [
                    'email' => 'nullable | email | unique:contact_books,email',
                    'phone_no' => 'nullable | unique:contact_books,phone_no',
                    'passport_no' => 'nullable | unique:passengers,passport_no',
                ], [
                    'email.unique' => 'The email field is already taken.',
                    'email.email' => 'The email field must be a valid email.',
                    'phone_no.unique' => 'The phone no field is already taken.',
                    'passport_no.unique' => 'The passport no field is already taken.',
                ]);
            }

            try {
                $contactBook = ContactBook::create($data);
                $passenger = Passenger::create([
                    'contact_book_id' => $contactBook->id,
                    'passport_no' => $data['passport_no'],
                    'type' => $data['type'],
                    'reference' => $data['reference'],
                ]);
                $passenger->first_name = $contactBook->first_name;
                $passenger->last_name = $contactBook->last_name;
                return response()->json($passenger, 201);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Failed to create passenger.'], 500);
            }

            return response()->json(['error' => 'Bad Request'], 400);
        }
    }

    public function passengerInfoEdit($id)
    {
        $booking = Booking::findOrFail($id);
        $allPerson = ContactBook::all();
        foreach ($allPerson as $person) {
            $types = [];
            $agent = Agent::where('contact_book_id', $person->id)->first();
            $client = Client::where('contact_book_id', $person->id)->first();
            $passenger = Passenger::where('contact_book_id', $person->id)->first();
            $system_user = User::where('contact_book_id', $person->id)->first();
            if ($system_user) {
                $types[] = 'System User';
            }
            if ($agent) {
                $types[] = 'Agent';
            }
            if ($client) {
                $types[] = 'Client';
            }
            if ($passenger) {
                $types[] = 'Passenger';
            }

            $person->type = implode(', ', $types);
        }
        $bookingPassengers = $booking->passengers;

        return view('admin.ummrah-booking.passenger-info-edit', [
            'booking' => $booking,
            'allPerson' => $allPerson,
            'bookingPassengers' => $bookingPassengers,
        ]);
    }

    public function passengerInfoUpdate(Request $request, $id)
    {

        $request->validate([
            'passenger_id' => 'required',
        ], [
            'passenger_id.required' => 'Passenger is required',
        ]);

        $booking = Booking::findOrFail($id);
        $data = $request->all();
        $passengerIds = [];
        foreach ($data['passenger_id'] as $passenger_id) {
            $passenger = Passenger::where('contact_book_id', $passenger_id)->first();

            if (!$passenger) {
                $contactBook = ContactBook::find($passenger_id);
                $passenger = Passenger::create([
                    'contact_book_id' => $contactBook->id,
                ]);
            }

            $passengerIds[] = $passenger->id;
        }
        $booking->passengers()->sync($passengerIds);

        return redirect()->route('umrah_booking.list')->with('success', 'Passenger updated successfully.');
    }
}
