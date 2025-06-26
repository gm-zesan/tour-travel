<?php

namespace App\Http\Controllers;

use App\Enums\AirlineType;
use App\Enums\BookingStatus;
use App\Enums\BookingType;
use App\Enums\ClientType as ClientTypes;

use App\Models\Agent;
use App\Models\Airlines;
use App\Models\Airport;
use App\Models\Booking;
use App\Models\Client;
use App\Models\ClientType;
use App\Models\ContactBook;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Hotel;
use App\Models\Package;
use App\Models\Passenger;
use App\Models\Place;
use App\Models\RoomType;
use App\Models\Service;
use App\Models\TransportType;
use App\Models\User;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{

    public function index(Request $request){
        if($request->ajax()){
            $bookings = Booking::where('status', '!=', BookingStatus::CANCELED)->with('package', 'client', 'passengers')->get();
            return DataTables::of($bookings)
                ->addIndexColumn()
                ->addColumn('package_id', function($row){
                    $services = [];
                    if ($row->visa_service) $services[] = 'Visa';
                    if ($row->ticket_service) $services[] = 'Ticket';
                    if ($row->hotel_service) $services[] = 'Hotel';
                    if ($row->transport_service) $services[] = 'Transport';
                    $services = implode(', ', $services);
                    return $row->package ? $row->package->name : $services;
                })
                ->addColumn('client_id', function($row){
                    return $row->client->contactBook->first_name.' '.$row->client->contactBook->last_name.' ('.$row->client->contactBook->phone_no.')';
                })
                ->addColumn('passengers', function($row){
                    $passengers = [];
                    foreach ($row->passengers as $passenger) {
                        $passengers[] = $passenger->contactBook->first_name.' '.$passenger->contactBook->last_name;
                    }
                    return implode(', ', $passengers);
                })
                ->addColumn('payable_amount', function($row){
                    return $row->payable_amount . ' ' . Currency::first()->country->currency_code;
                })
                ->addColumn('action-btn', function($row){
                    return [
                        'id' => $row->id,
                        'booking_type' => $row->booking_type,
                        'custom_type' => BookingType::CUSTOM,
                        'package_type' => BookingType::PACKAGE,
                    ];
                })
                
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.ummrah-booking.index');
    }

    public function cancelationList(Request $request){
        if($request->ajax()){
            $bookings = Booking::where('status', BookingStatus::CANCELED)->with('package', 'client', 'passengers')->get();
            return DataTables::of($bookings)
                ->addIndexColumn()
                ->addColumn('package_id', function($row){
                    $services = [];
                    if ($row->visa_service) $services[] = 'Visa';
                    if ($row->ticket_service) $services[] = 'Ticket';
                    if ($row->hotel_service) $services[] = 'Hotel';
                    if ($row->transport_service) $services[] = 'Transport';
                    $services = implode(', ', $services);
                    return $row->package ? $row->package->name : $services;
                })
                ->addColumn('client_id', function($row){
                    return $row->client->contactBook->first_name.' '.$row->client->contactBook->last_name.' ('.$row->client->contactBook->phone_no.')';
                })
                ->addColumn('passengers', function($row){
                    $passengers = [];
                    foreach ($row->passengers as $passenger) {
                        $passengers[] = $passenger->contactBook->first_name.' '.$passenger->contactBook->last_name;
                    }
                    return implode(', ', $passengers);
                })
                ->addColumn('payable_amount', function ($row) {
                    return $row->payable_amount . ' ' . Currency::first()->country->currency_code;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.ummrah-booking.cancelation-list');
    }
    
    public function create(){
        $packages = Package::all();
        $passengers = Passenger::with('contactBook')->get();
        $agents = Agent::with('contactBook')->get();
        $clients = Client::with('contactBook')->get();
        $clientTypes = ClientType::all();
        $currency = Currency::first()->country->currency_code;
        $allPerson = ContactBook::get()->all();

        foreach($allPerson as $person){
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


        return view('admin.ummrah-booking.booking', [
            'passengers' => $passengers,
            'packages' => $packages,
            'agents' => $agents,
            'clients' => $clients,
            'clientTypes' => $clientTypes,
            'allPerson' => $allPerson,
            'currency' => $currency,
        ]);
    }

    public function customBookingCreate(){
        $packages = Package::all();
        $passengers = Passenger::with('contactBook')->get();
        $agents = Agent::with('contactBook')->get();
        $clients = Client::with('contactBook')->get();
        $clientTypes = ClientType::all();
        $currency = Currency::first()->country->currency_code;
        $allPerson = ContactBook::get()->all();
        $locations = Place::all();


        $services = Service::where('status', '1')->get()->all();
        $countries = Country::get()->all();
        $room_types = RoomType::has('hotels')->get();
        $hotels = Hotel::get()->all();
        $airports = Airport::get()->all();
        $airlines = Airlines::get()->all();
        $places = Place::get()->all();
        $transports = TransportType::get()->all();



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


        return view('admin.ummrah-booking.custom-booking', [
            'passengers' => $passengers,
            'packages' => $packages,
            'agents' => $agents,
            'clients' => $clients,
            'clientTypes' => $clientTypes,
            'allPerson' => $allPerson,
            'currency' => $currency,
            'locations' => $locations,
            
            'services' => $services,
            'countries' => $countries,
            'room_types' => $room_types,
            'hotels' => $hotels,
            'airports' => $airports,
            'airlines' => $airlines,
            'places' => $places,
            'transports' => $transports,
        ]);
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
        $this->handleClient($request, $data);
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
            'created_by' => auth()->user()->id,
        ];

        $booking = Booking::create($bookingData);
        $booking_no = 'UM-'.date('Ymd').'-'.str_pad($booking->id, 4, '0', STR_PAD_LEFT);
        $booking->booking_no = $booking_no;
        $booking->save();

        if(isset($data['seat_numbers'])){
            $transportData = [];
            foreach ($data['seat_numbers'] as $index => $seat_number) {
                $transportData[] = [
                    'transport_type_id' => $data['transport_type_id'][$index],
                    'seat_number' => $seat_number,
                ];
            }
            $booking->transportTypes()->attach($transportData);
        }
        
        return redirect()->route('umrah_booking.payment', $booking->id)->with('success', 'Booking successfull');
    }

    
    public function customBookingStore(Request $request){
        $data = $request->all();
        $services = ['visa_service', 'ticket_service', 'hotel_service', 'transport_service', 'other_service'];
        foreach ($services as $service) {
            $data[$service] = isset($data[$service]) ? 1 : 0;
        }
        $data['booking_type'] = BookingType::CUSTOM;
        $this->handleClient($request, $data);
        $this->calculateCosts($request, $data);
        $data['created_by'] = auth()->user()->id;

        DB::beginTransaction();

        try{
            $booking = Booking::create($data);
            $booking_no = 'CS-' . date('Ymd') . '-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT);
            $booking->booking_no = $booking_no;
            $booking->save();

            if ($data['hotel_service'] && isset($data['hotel_id'])) {
                foreach ($data['hotel_id'] as $index => $hotel_id) {
                    $booking->hotels()->attach($hotel_id, [
                        'location_id' => $data['location_id'][$index] ?? null,
                        'room_type_id' => $data['room_type_id'][$index] ?? null,
                        'room_no' => $data['room_no'][$index] ?? null,
                        'person_per_room' => $data['hotel_person_count'][$index],
                        'hotel_cost' => $data['hotel_cost'][$index],
                        'hotel_person_count' => $data['hotel_person_count'][$index] ?? 1,
                        'hotel_description' => $data['hotel_description'][$index] ?? null,
                    ]);
                }
            }
            if ($data['transport_service'] && isset($data['transport_type_id'])) {
                foreach ($data['transport_type_id'] as $index => $transport_type_id) {
                    $booking->transportTypes()->attach($transport_type_id, [
                        'transport_title' => $data['transport_title'][$index] ?? null,
                        'transport_from' => $data['transport_from'][$index] ?? null,
                        'transport_to' => $data['transport_to'][$index] ?? null,
                        'seat_number' => $data['seat_number'][$index] ?? null,
                        'transport_cost' => $data['transport_cost'][$index],
                        'transport_person_count' => $data['transport_person_count'][$index] ?? 1,
                        'transport_description' => $data['transport_description'][$index] ?? null,
                    ]);
                }
            }
            if ($data['ticket_service'] && isset($data['dep_airline'])) {
                foreach ($data['dep_airline'] as $index => $d_airline) {
                    $booking->airlines()->attach($d_airline, [
                        'airline_type' => AirlineType::DEPARTURE
                    ]);
                }
            }
            if ($data['ticket_service'] && isset($data['arri_airline'])) {
                foreach ($data['arri_airline'] as $index => $a_airline) {
                    $booking->airlines()->attach($a_airline, [
                        'airline_type' => AirlineType::ARRIVAL
                    ]);
                }
            }

            if (isset($data['service_id']) && is_array($data['service_id'])) {
                $booking->services()->attach($data['service_id']);
            }
            

            DB::commit();
            return redirect()->route('umrah_booking.payment', $booking->id)->with('success', 'Booking successfull');
        }catch(\Exception $e){
            DB::rollBack();
            Log::error('Booking creation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Booking creation failed: ' . $e->getMessage());
        }
    }


    public function show($id){
        $booking = Booking::with('package', 'client', 'passengers', 'hotels', 'roomTypes', 'airlines', 'transportTypes')->findOrFail($id);
        return view('admin.ummrah-booking.show', [
            'booking' => $booking,
        ]);
    }

    // private property and methods
    public function handleClient(Request $request, array &$data)
    {
        if (!isset($data['client_id']) || $data['client_id'] == 'reset') {
            $this->validate($request, [
                'client_type_id' => 'required',
                'phone_no' => 'required',
            ], [
                'client_type_id.required' => 'Client type is required',
                'phone_no.required' => 'Phone number is required',
            ]);

            $contactBook = ContactBook::where('email', $data['email'])->first();
            if (!$contactBook) {
                $contactBook = ContactBook::firstOrCreate(
                    ['phone_no' => $data['phone_no']],
                    [
                        'first_name' => $data['first_name'] ?? null,
                        'last_name' => $data['last_name'] ?? null,
                        'email' => $data['email'] ?? null,
                        'gender' => $data['gender'] ?? null,
                        'nid' => $data['nid'] ?? null,
                        'address' => $data['address'] ?? null,
                    ]
                );
            }
            $data['client_id'] = $contactBook->id;
        }

        $client = Client::where('contact_book_id', $data['client_id'])->first();
        if (!$client) {
            $client = Client::create([
                'agent_id' => $data['agent_id'] ?? null,
                'client_type_id' => $data['client_type_id'] ?? ClientTypes::INDIVIDUAL,
                'contact_book_id' => $data['client_id'],
                'source' => $data['source'] ?? null,
                'trade_license' => $data['trade_license'] ?? null,
            ]);
        }
        $data['client_id'] = $client->id;
    }

    private function calculateCosts(Request $request, array &$data){
        if ($data['visa_service']) {
            $this->validate($request, [
                'country_id' => 'required|exists:countries,id',
                'visa_cost' => 'required|numeric',
                'visa_person_count' => 'required|integer',
            ]);
            $data['visa_total_cost'] = $data['visa_cost'] * $data['visa_person_count'];
        }

        if ($data['ticket_service']) {
            $this->validate($request, [
                'dep_from' => 'required|exists:places,id',
                'dep_to' => 'required|exists:places,id',
                'arri_from' => 'required|exists:places,id',
                'arri_to' => 'required|exists:places,id',
                'ticket_cost' => 'required|numeric',
                'ticket_person_count' => 'required|integer',
            ]);
            $data['ticket_total_cost'] = $data['ticket_cost'] * $data['ticket_person_count'];
        }

        if ($data['hotel_service']) {
            $this->validate($request, [
                'hotel_id.*' => 'required|exists:hotels,id',
                'room_type_id.*' => 'required|exists:room_types,id',
                'hotel_cost.*' => 'required|numeric',
                'hotel_person_count.*' => 'required|integer',
            ]);
            $data['hotel_total_cost'] = array_sum(
                array_map(
                    fn($cost, $count) => $cost * $count,
                    $data['hotel_cost'],
                    $data['hotel_person_count']
                )
            );
        }

        if ($data['transport_service']) {
            $this->validate($request, [
                'transport_type_id.*' => 'required|exists:transport_types,id',
                'transport_from.*' => 'required|exists:places,id',
                'transport_to.*' => 'required|exists:places,id',
                'transport_cost.*' => 'required|numeric',
                'transport_person_count.*' => 'required|integer',
            ]);
            $data['transport_total_cost'] = array_sum(
                array_map(
                    fn($cost, $count) => $cost * $count,
                    $data['transport_cost'],
                    $data['transport_person_count']
                )
            );
        }

        if($data['other_service_cost']){
            $this->validate($request, [
                'service_id.*' => 'required|exists:services,id',
                'other_service_cost.*' => 'required|numeric',
            ]);
        }

        $costs = [
            $data['visa_total_cost'] ?? 0,
            $data['ticket_total_cost'] ?? 0,
            $data['hotel_total_cost'] ?? 0,
            $data['transport_total_cost'] ?? 0,
            $data['other_service_cost'] ?? 0,
        ];
        $data['payable_amount'] = array_sum($costs);
    }
}
