<?php

namespace App\Http\Controllers;

use App\Models\Airlines;
use App\Models\Airport;
use App\Models\Flight;
use Illuminate\Http\Request;
use DataTables;
class FlightController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:flight-list', ['only' => ['index']]);
        $this->middleware('permission:flight-create', ['only' => ['create','store']]);
        $this->middleware('permission:flight-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:flight-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $flights = Flight::get()->all();
            return DataTables::of($flights)
                ->addIndexColumn()
                ->addColumn('airline_id', function($row){
                    return $row->airline->name;
                })
                ->addColumn('from', function($row){
                    return $row->fromAirport->name;
                })
                ->addColumn('to', function($row){
                    return $row->toAirport->name;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.flights.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $airlines = Airlines::get()->all();
        $airports = Airport::get()->all();
        return view('admin.flights.create', [
            'airlines' => $airlines,
            'airports' => $airports,
        
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'airline_id' => 'required',
            'flight_no' => 'required',
            'from' => 'required',
            'to' => 'required',
            'fly_date' => 'required',
            'departure_time' => 'required',
            'arrival_time' => 'required',
        ],[
            'airline_id.required' => 'Please select an airline',
            'flight_no.required' => 'Please enter flight number',
            'from.required' => 'Please enter departure airport',
            'to.required' => 'Please enter arrival airport',
            'fly_date.required' => 'Please enter flight date',
            'departure_time.required' => 'Please enter departure time',
            'arrival_time.required' => 'Please enter arrival time',
        ]);

        $data = $request->all();
        Flight::create($data);

        return redirect()->route('flight')->with('success', 'Flight created successfully');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $flight = Flight::findOrFail($id);
        $airlines = Airlines::get()->all();
        $airports = Airport::get()->all();
        return view('admin.flights.edit', [
            'flight' => $flight,
            'airlines' => $airlines,
            'airports' => $airports,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'airline_id' => 'required',
            'flight_no' => 'required',
            'from' => 'required',
            'to' => 'required',
            'fly_date' => 'required',
            'departure_time' => 'required',
            'arrival_time' => 'required',
        ],[
            'airline_id.required' => 'Please select an airline',
            'flight_no.required' => 'Please enter flight number',
            'from.required' => 'Please enter departure airport',
            'to.required' => 'Please enter arrival airport',
            'fly_date.required' => 'Please enter flight date',
            'departure_time.required' => 'Please enter departure time',
            'arrival_time.required' => 'Please enter arrival time',
        ]);

        $data = $request->all();
        $flight = Flight::findOrFail($id);
        $flight->update($data);

        return redirect()->route('flight')->with('success', 'Flight updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $flight = Flight::findOrFail($id);
        $flight->delete();
        return redirect()->route('flight')->with('success', 'Flight deleted successfully');
    }
}
