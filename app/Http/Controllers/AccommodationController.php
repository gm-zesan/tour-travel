<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\City;
use App\Models\Country;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Vendor;
use Illuminate\Http\Request;
use DataTables;
class AccommodationController extends Controller
{

    function __construct(){
        $this->middleware('permission:accommodation-list|accommodation-create|accommodation-edit|accommodation-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:accommodation-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:accommodation-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:accommodation-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            $accommodations = Accommodation::get()->all();
            return DataTables::of($accommodations)
                ->addIndexColumn()
                ->addColumn('country_id', function($row) {
                    return $row->country->name;
                })
                ->addColumn('state', function($row) {
                    return $row->city->state_name;
                })
                ->addColumn('city_id', function($row) {
                    return $row->city->name;
                })
                ->addColumn('room_type_id', function($row) {
                    return $row->room_type->name;
                })
                ->addColumn('hotel_id', function($row) {
                    return $row->room_type->name;
                })
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.accommodations.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::get()->all();
        $states = City::where('state_name', '!=', null)->select('state_name')->distinct()->get();
        $cities = City::get()->all();
        $room_types = RoomType::get()->all();
        $vendors = Vendor::get()->all();
        $hotels = Hotel::get()->all();
        return view('admin.accommodations.create',[
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'room_types' => $room_types,
            'vendors' => $vendors,
            'hotels' => $hotels
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'country_id' => 'required | integer',
            'city_id' => 'required | integer',
            'hotel_id' => 'required',
            'room_type_id' => 'required | integer',
            'cost' => 'required',
            'person_per_room' => 'required | integer',
        ],[
            'country_id.required' => 'Country is required',
            'city_id.required' => 'City is required',
            'hotel_id.required' => 'Hotel is required',
            'room_type_id.required' => 'Room Type is required',
            'cost.required' => 'Cost is required',
            'person_per_room.required' => 'Advance Payment is required',
        ]);

        $data = $request->all();
        Accommodation::create($data);

        return redirect()->route('accommodation')->with('success', 'Accommodation created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $accommodation = Accommodation::findOrFail($id);
        $countries = Country::get()->all();
        $cities = City::get()->all();
        $room_types = RoomType::get()->all();
        $vendors = Vendor::get()->all();
        $hotels = Hotel::get()->all();
        return view('admin.accommodations.edit',[
            'accommodation' => $accommodation,
            'countries' => $countries,
            'cities' => $cities,
            'room_types' => $room_types,
            'vendors' => $vendors,
            'hotels' => $hotels
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $accommodation = Accommodation::findOrFail($id);
        $this->validate($request, [
            'country_id' => 'required | integer',
            'city_id' => 'required | integer',
            'hotel_id' => 'required',
            'room_type_id' => 'required | integer',
            'cost' => 'required',
            'person_per_room' => 'required | integer',
        ],[
            'country_id.required' => 'Country is required',
            'city_id.required' => 'City is required',
            'hotel_id.required' => 'Hotel is required',
            'room_type_id.required' => 'Room Type is required',
            'cost.required' => 'Cost is required',
            'person_per_room.required' => 'Advance Payment is required',
        ]);

        $data = $request->all();
        $accommodation->update($data);

        return redirect()->route('accommodation')->with('success', 'Accommodation updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $accommodation = Accommodation::findOrFail($id);
        $accommodation->delete();

        return redirect()->route('accommodation')->with('success', 'Accommodation deleted successfully');
    }
}
