<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use Illuminate\Http\Request;
use DataTables;
class CityController extends Controller
{

    function __construct(){
        $this->middleware('permission:city-list|city-create|city-edit|city-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:city-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:city-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:city-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            $cities = City::get()->all();
            return DataTables::of($cities)
                ->addIndexColumn()
                ->addColumn('country_id', function($row) {
                    return $row->country->name;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        $countries = Country::get()->all();
        return view('admin.cities.index', [
            'countries' => $countries,
        ]);
    }

    public function create(){
        $countries = Country::get()->all();
        return view('admin.cities.create',[
            'countries' => $countries
        ]);
    }

    public function store(Request $request)
    {
        $this->validate($request,[
            'name' => 'required',
        ],[
            'name.required' => 'City name is required',
        ]);

        $data = $request->all();
        City::create($data);
        return redirect()->route('city')->with('success', 'City created successfully');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $city = City::findOrFail($id);
        $countries = Country::get()->all();
        return view('admin.cities.index', [
            'countries' => $countries,
            'city' => $city,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $city = City::findOrFail($id);
        $this->validate($request,[
            'name' => 'required',
        ],[
            'name.required' => 'City name is required',
        ]);

        $data = $request->all();
        $city->update($data);
        return redirect()->route('city')->with('success', 'City updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $city = City::findOrFail($id);
        $city->delete();
        return redirect()->route('city')->with('success', 'City deleted successfully');
    }
    
}
