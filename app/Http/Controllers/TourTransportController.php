<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\TourTransport;
use App\Models\Vendor;
use Illuminate\Http\Request;
use DataTables;
use DB;
class TourTransportController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:tour_transport-list', ['only' => ['index']]);
        $this->middleware('permission:tour_transport-create', ['only' => ['create','store']]);
        $this->middleware('permission:tour_transport-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:tour_transport-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            $tourTransports = TourTransport::with(['from', 'to', 'vendor'])->get();
            return DataTables::of($tourTransports)
                ->addIndexColumn()
                ->addColumn('vendor_id', function ($row) {
                    return $row->vendor->name;
                })
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        $places = Place::get()->all();
        $vendors = Vendor::get()->all();
        return view('admin.tour-transports.index',[
            'places' => $places,
            'vendors' => $vendors
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $places = Place::get()->all();
        $vendors = Vendor::get()->all();
        return view('admin.tour-transports.create',[
            'places' => $places,
            'vendors' => $vendors
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required | string | max:255 | unique:tour_transports',
        ]);

        $data = $request->all();
        TourTransport::create($data);
        return redirect()->route('tour_transport')->with('success', 'TourTransport created successfully');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tourTransport = TourTransport::findOrFail($id);
        $places = Place::get()->all();
        $vendors = Vendor::get()->all();
        return view('admin.tour-transports.edit',[
            'tour_transport' => $tourTransport,
            'places' => $places,
            'vendors' => $vendors
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $tourTransport = TourTransport::findOrFail($id);
        $this->validate($request, [
            'name' => 'required | string | max:255 | unique:tour_transports,name,'.$tourTransport->id,
        ]);

        $data = $request->all();
        $tourTransport->update($data);
        return redirect()->route('tour_transport')->with('success', 'TourTransport updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $tourTransport = TourTransport::findOrFail($id);
        $tourTransport->delete();
        return redirect()->route('tour_transport')->with('success', 'TourTransport deleted successfully');
    }
}
