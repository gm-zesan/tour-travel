<?php

namespace App\Http\Controllers;

use App\Models\Airlines;
use App\Models\Airport;
use App\Models\Country;
use Illuminate\Http\Request;
use DataTables;
use DB;
class AirportController extends Controller
{
    function __construct(){
        $this->middleware('permission:airport-list|airport-create|airport-edit|airport-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:airport-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:airport-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:airport-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $airport = Airport::get()->all();
            return DataTables::of($airport)
                ->addIndexColumn()
                ->addColumn('country_id', function($row) {
                    return $row->country->name;
                })
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        $countries = Country::get()->all();
        return view('admin.airports.index',[
            'countries' => $countries,
        ]);
    }
    public function create()
    {
        $airlines = Airlines::get()->all();
        $countries = Country::get()->all();
        return view('admin.airports.create',[
            'airlines' => $airlines,
            'countries' => $countries,
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required | unique:airports',
            'country_id' => 'required',
        ]);
        $data = $request->all();
        Airport::create($data);
        return redirect()->route('airport')->with('success', 'Airport Created Successfully');
    }
    public function edit($id)
    {
        $airport = Airport::find($id);
        $countries = Country::get()->all();
        return view('admin.airports.index', [
            'airport' => $airport,
            'countries' => $countries,
        ]);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'country_id' => 'required',
        ]);
        $airport = Airport::find($id);
        $airport->name = $request->name;
        $airport->country_id = $request->country_id;
        $airport->save();
        return redirect()->route('airport')->with('success', 'Airport Updated Successfully');
    }

    public function delete($id)
    {
        try {
            $airport = Airport::findorFail($id);
            $airport->delete();
            return redirect()->route('airport')->with('success', 'Airport Deleted Successfully');
        } catch (\Exception $e) {
            return redirect()->route('airport')->with('error', $e->getMessage());
        }
    }
}
