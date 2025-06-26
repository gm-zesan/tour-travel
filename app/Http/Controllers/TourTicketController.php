<?php

namespace App\Http\Controllers;

use App\Models\TourTicket;
use Illuminate\Http\Request;
use DataTables;
use DB;
class TourTicketController extends Controller
{
    function __construct(){
        $this->middleware('permission:tour_ticket-list', ['only' => ['index']]);
        $this->middleware('permission:tour_ticket-create', ['only' => ['create','store']]);
        $this->middleware('permission:tour_ticket-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:tour_ticket-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        if($request->ajax()) {
            $tour_tickets = TourTicket::get()->all();
            return DataTables::of($tour_tickets)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.tour-tickets.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tour-tickets.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required | unique:tour_tickets',
            'details' => 'required',
        ]);

        $data = $request->all();
        TourTicket::create($data);

        return redirect()->route('tour_ticket')->with('success', 'Tour Ticket created successfully.');
    }

    
    public function edit($id)
    {
        $tour_ticket = TourTicket::findOrFail($id);
        return view('admin.tour-tickets.edit', [
            'tour_ticket' => $tour_ticket
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required | unique:tour_tickets,name,'.$id.',id',
            'details' => 'required',
        ]);

        $data = $request->all();
        $tour_ticket = TourTicket::findOrFail($id);
        $tour_ticket->update($data);

        return redirect()->route('tour_ticket')->with('success', 'Tour Ticket updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $tour_ticket = TourTicket::findOrFail($id);
        $tour_ticket->delete();

        return redirect()->route('tour_ticket')->with('success', 'Tour Ticket deleted successfully.');
    }
}
