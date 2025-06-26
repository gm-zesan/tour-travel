<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\TicketCost;
use App\Models\TourTicket;
use App\Models\Vendor;
use Illuminate\Http\Request;
use DataTables;
use DB;
class TicketCostController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:ticket_cost-list', ['only' => ['index']]);
        $this->middleware('permission:ticket_cost-create', ['only' => ['create','store']]);
        $this->middleware('permission:ticket_cost-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:ticket_cost-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $ticket_costs = TicketCost::with(['from', 'to', 'vendor'])->get();
            return DataTables::of($ticket_costs)
                ->addIndexColumn()
                ->addColumn('vendor_id', function ($row) {
                    return $row->vendor->name;
                })
                ->addColumn('action-btn', function ($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
    
        $places = Place::get()->all();
        $vendors = Vendor::get()->all();
        return view('admin.ticket-costs.index',[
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
        return view('admin.ticket-costs.create',[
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
            'from' => 'required',
            'to' => 'required',
            'particular' => 'required',
            'vendor_id' => 'required',
            'cost' => 'required',
        ]);

        $data = $request->all();
        TicketCost::create($data);

        return redirect()->route('ticket_cost')->with('success', 'Ticket Cost created successfully.');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $ticket_cost = TicketCost::findOrFail($id);
        $places = Place::get()->all();
        $vendors = Vendor::get()->all();
        return view('admin.ticket-costs.edit', [
            'ticket_cost' => $ticket_cost,
            'places' => $places,
            'vendors' => $vendors
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'from' => 'required',
            'to' => 'required',
            'particular' => 'required',
            'vendor_id' => 'required',
            'cost' => 'required',
        ]);

        $data = $request->all();
        $ticket_cost = TicketCost::findOrFail($id);
        $ticket_cost->update($data);

        return redirect()->route('ticket_cost')->with('success', 'Ticket Cost updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
    */
    public function delete($id)
    {
        $ticket_cost = TicketCost::findOrFail($id);
        $ticket_cost->delete();

        return redirect()->route('ticket_cost')->with('success', 'Ticket Cost deleted successfully.');
    }
}
