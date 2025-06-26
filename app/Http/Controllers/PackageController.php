<?php

namespace App\Http\Controllers;

use App\Enums\AirlineType;
use App\Models\Airlines;
use App\Models\Airport;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Hotel;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\Place;
use App\Models\RoomType;
use App\Models\Service;
use App\Models\TransportType;
use Illuminate\Http\Request;
use DataTables;
class PackageController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $packages = Package::get()->all();
            return DataTables::of($packages)
                ->addIndexColumn()
                ->addColumn('name', function($row) {
                    if($row->start_date){
                        $startDate = \Carbon\Carbon::parse($row->start_date)->format('d F, Y');
                        return $row->name . ' (' . $startDate . ')';
                    }else{
                        return $row->name;
                    }
                })
                ->addColumn('price', function($row) {
                    $currency = Currency::first();
                    return $row->price . ' ' . $currency->country->currency_code;
                })
                ->addColumn('duration', function($row) {
                    $duration = '';
                    if($row->duration){
                        if($row->duration > 1){
                            $duration = $row->duration . ' days';
                        }else{
                            $duration = $row->duration . ' day';
                        }
                    }else{
                        $duration = 'N/A';
                    }
                    return $duration;
                })
                ->addColumn('description', function($row) {
                    return $row->description ?? 'N/A';
                })
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.packages.index');
    }

    public function create()
    {
        $services = Service::where('status', '1')->get()->all();
        $categories = PackageCategory::get()->all();
        $countries = Country::where('name', 'Saudi Arabia')->orWhere('name', 'Bangladesh')->orWhere('name', 'Oman')->get();
        $room_types = RoomType::has('hotels')->get();
        $makkahHotels = Hotel::where('location_id', '1')->get();
        $madinahHotels = Hotel::where('location_id', '2')->get();
        $airports = Airport::get()->all();
        $airlines = Airlines::get()->all();
        $places = Place::get()->all();
        $transports = TransportType::get()->all();
        
        return view('admin.packages.create', [
            'categories' => $categories,
            'services' => $services,
            'countries' => $countries,
            'room_types' => $room_types,
            'makkahHotels' => $makkahHotels,
            'madinahHotels' => $madinahHotels,
            'airports' => $airports,
            'airlines' => $airlines,
            'places' => $places,
            'transports' => $transports,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'passenger_limitation' => 'nullable | integer',
        ], [
            'name.required' => 'The package date and time is required',
            'category_id.required' => 'The package category is required',
            'price.required' => 'The package price is required',
            'price.numeric' => 'The package price must be a number',
            'passenger_limitation.integer' => 'The passenger limitation must be an integer',
        ]);
        
        $packageData = $request->all();

        $packageData['name'] = $request->input('name');
        if(isset($packageData['passenger_type'])){
            $packageData['passenger_type'] = implode(',', $request->input('passenger_type'));
        }
        if(isset($packageData['start_date'])){
            $end_date = date('Y-m-d', strtotime($packageData['start_date'] . ' + ' . $packageData['duration'] . ' days'));
            $packageData['end_date'] = $end_date;
        }

        if($packageData['cover_image_data'] != "") {
            $image = $request->file('image');
            $destinationPath = 'upload/package/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $packageData['image'] = $imageValue;
        }
        $packageData['created_by'] = auth()->user()->id;

        $services = ['visa_service', 'ticket_service', 'hotel_service', 'transport_service', 'other_service'];
        foreach ($services as $service) {
            $packageData[$service] = isset($packageData[$service]) ? 1 : 0;
        }
        $package = Package::create($packageData);

        if(isset($packageData['dep_airline'])){
            foreach ( $packageData['dep_airline'] as $index => $d_airline) {
                $package->airlines()->attach($d_airline, [
                    'airline_type' => AirlineType::DEPARTURE
                ]);
            }
    
            foreach ( $packageData['arri_airline'] as $index => $a_airline) {
                $package->airlines()->attach($a_airline, [
                    'airline_type' => AirlineType::ARRIVAL
                ]);
            }
        }

        

        if(isset($packageData['transport_type_id'])){
            $transportData = [];
            foreach ($packageData['transport_type_id'] as $index => $transportId) {
                $transportData[$transportId] = [
                    'transport_title' => $packageData['transport_title'][$index],
                    'transport_from' => $packageData['transport_from'][$index],
                    'transport_to' => $packageData['transport_to'][$index],
                    'transport_description' => $packageData['transport_description'][$index],
                ];
            }
            $package->transportTypes()->sync($transportData);
        }

        $serviceIds = $request->input('service_id', []);
        $package->services()->attach($serviceIds);


        return redirect()->route('package')->with('success', 'Package has been created successfully');
    }


    public function edit($id)
    {
        $package = Package::with('services')->findOrFail($id);
        $services = Service::get()->all();
        return view('admin.packages.edit', [
            'package' => $package,
            'services' => $services,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'start_date' => 'required|date',
            'duration' => 'required|integer',
        ], [
            'name.required' => 'The package date and time is required',
            'price.required' => 'The package price is required',
            'price.numeric' => 'The package price must be a number',
            'start_date.required' => 'The start date is required',
            'start_date.date' => 'The start date must be a valid date',
            'duration.required' => 'The duration is required',
            'duration.integer' => 'The duration must be an integer',
        ]);
        $packageData = $request->all();

        $package = Package::find($id);

        $end_date = date('Y-m-d', strtotime($packageData['start_date'] . ' + ' . $packageData['duration'] . ' days'));
        $packageData['name'] = $request->input('name');

        $packageData['passenger_type'] = implode(',', $request->input('passenger_type'));
        $packageData['end_date'] = $end_date;

        if($packageData['cover_image_data'] != "") {
            $image = $request->file('image');
            $destinationPath = 'upload/package/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $packageData['image'] = $imageValue;

            if($package->image != ""){
                if(file_exists($package->image)){
                    unlink($package->image);
                }
            }
        }
        $packageData['updated_by'] = auth()->user()->id;

        
        $package->update($packageData);

        $package->services()->sync($request->input('service_id', []));

        $serviceIds = $request->input('service_id', []);
        $package->services()->sync($serviceIds);

        return redirect()->route('package')->with('success', 'Package has been updated successfully');
    }


    public function delete($id)
    {
        try {
            $package = Package::findOrFail($id);
            if ($package->image) {
                if (file_exists($package->image)) {
                    unlink($package->image);
                }
            }
            $package->services()->detach();
            $package->airlines()->detach();
            $package->transportTypes()->detach();

            $package->delete();
            return back()->with('success', 'Package has been deleted successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }



    public function dynamicFiltering(){
        $slug = $_GET['slug'];
        $id = $_GET['id'];
        $idCounter = $_GET['idCounter'];

        if($slug == 'depAirlines'){
            $depAirlines = Airport::find($id)->airline;
        }else if($slug == 'arriAirlines'){
            $arriAirlines = Airport::find($id)->airline;
        }else if($slug == 'makkahHotels'){
            $makkahHotels = Hotel::where('type', $id)->where('location_id', '1')->get();
        }else if($slug == 'makkahHotelRoomtype'){
            $makkahHotelRoomtype = Hotel::find($id)->roomTypes;
        }else if($slug == 'madinahHotels'){
            $madinahHotels = Hotel::where('type', $id)->where('location_id', '2')->get();
        }else if($slug == 'madinahHotelRoomtype'){
            $madinahHotelRoomtype = Hotel::find($id)->roomTypes;
        }else if($slug == 'hotels'. $idCounter){
            $hotels = Hotel::where('location_id', $id)->orderBy('type', 'asc')->get();
            foreach ($hotels as $hotel) {
                $hotel->name = $hotel->name . ' ( ' . $hotel->type . ' Star )';
            }
        }else if($slug == 'hotelRoomTypes'. $idCounter){
            $hotelRoomTypes = Hotel::find($id)->roomTypes;
        }




        return response()->json([
            'depAirlines' => $depAirlines ?? [],
            'arriAirlines' => $arriAirlines ?? [],
            'makkahHotels' => $makkahHotels ?? [],
            'makkahHotelRoomtype' => $makkahHotelRoomtype ?? [],
            'madinahHotels' => $madinahHotels ?? [],
            'madinahHotelRoomtype' => $madinahHotelRoomtype ?? [],
            'hotels' . $idCounter => $hotels ?? [],
            'hotelRoomTypes' . $idCounter => $hotelRoomTypes ?? [],
        ]);
    }



}
