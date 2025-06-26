<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use App\Models\Place;
use Illuminate\Http\Request;
use DataTables;
use DB;
use Illuminate\Validation\Rule;


class PlaceController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:place-list', ['only' => ['index']]);
        $this->middleware('permission:place-create', ['only' => ['create','store']]);
        $this->middleware('permission:place-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:place-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $places = Place::get()->all();
            return DataTables::of($places)
                ->addIndexColumn()
                ->addColumn('country_id', function($row){
                    return $row->country->name;
                })
                ->addColumn('city_id', function($row){
                    return $row->city->name;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        $countries = Country::get()->all();
        $cities = City::get()->all();
        return view('admin.places.index',[
            'countries' => $countries,
            'cities' => $cities
        
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::get()->all();
        $cities = City::get()->all();
        return view('admin.places.create',[
            'countries' => $countries,
            'cities' => $cities
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string',
            'country_id' => 'required|exists:countries,id',
            'city' => 'nullable|string',
            'city_id' => 'nullable|exists:cities,id',
        ], [
            'name.required' => 'Place name is required',
            'country_id.required' => 'Country is required',
            'country_id.exists' => 'Selected country does not exist',
            'city_id.exists' => 'Selected city does not exist',
        ]);

        $data = $request->all();
        if (isset($data['city']) && !empty($data['city'])) {
            $data['city'] = ucwords(trim($data['city']));
            $city = City::firstOrCreate([
                'name' => $data['city'],
                'country_id' => $data['country_id']
            ]);
            $data['city_id'] = $city->id;
        } else {
            $this->validate($request, [
                'city_id' => 'required|exists:cities,id',
            ]);
        }
        Place::create($data);
        return redirect()->route('place')->with('success', 'Place created successfully');
    }




    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $place = Place::findOrFail($id);
        $countries = Country::get()->all();
        $cities = City::get()->all();
        return view('admin.places.index', [
            'place' => $place,
            'countries' => $countries,
            'cities' => $cities,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $place = Place::findOrFail($id);
        $this->validate($request, [
            'name' => 'required',
            'country_id' => 'required',
            'city_id' => 'required',
        ], [
            'name.required' => 'Place name is required',
            'country_id.required' => 'Country is required',
            'city_id.required' => 'City is required',
        ]);

        $data = $request->all();
        $place->update($data);
        return redirect()->route('place')->with('success', 'Place updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        try {
            $place = Place::findOrFail($id);
            $place->delete();
            return redirect()->route('place')->with('success', 'Place deleted successfully');
        } catch (\Exception $e) {
            return redirect()->route('place')->with('error', $e->getMessage());
        }
    }

    public function getCityByCountry(){
        $country_id = $_GET['id'];
        $cities = City::where('country_id', $country_id)->get();
        return response()->json($cities);
    }
}
