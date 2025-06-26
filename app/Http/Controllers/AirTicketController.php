<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Airlines;
use App\Models\AirTicket;
use App\Models\Client;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use DataTables;
use DB;
class AirTicketController extends Controller
{
    function __construct(){
        $this->middleware('permission:air_ticket-list|air_ticket-create|air_ticket-edit|air_ticket-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:air_ticket-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:air_ticket-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:air_ticket-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $airTickets = AirTicket::get()->all();
            return DataTables::of($airTickets)
                ->addIndexColumn()
                ->addColumn('client_id', function($row){
                    return $row->client->name;
                })
                ->addColumn('vendor_id', function($row){
                    return $row->vendor->name;
                })
                ->addColumn('agent_id', function($row){
                    return $row->agent->name;
                })
                ->addColumn('sales_by', function($row){
                    return $row->salesBy->name;
                })
                ->addColumn('airline_id', function($row) {
                    return $row->airline->name;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.air-tickets.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::get()->all();
        $users = User::get()->all();
        $agents = Agent::get()->all();
        $vendors = Vendor::get()->all();
        $airlines = Airlines::get()->all();
        return view('admin.air-tickets.create',[
            'clients' => $clients,
            'users' => $users,
            'agents' => $agents,
            'vendors' => $vendors,
            'airlines' => $airlines,
        
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'client_id' => 'required',
            'sales_by' => 'required',
            'agent_id' => 'required',
            'vendor_id' => 'required',
            'airline_id' => 'required',
            'ticket_no' => 'required',
            'pnr_no' => 'required',
            'invoice_no' => 'required',
            'sales_date' => 'required',
            'due_date' => 'required',
            'gross_fare' => 'required',
            'base_fare' => 'required',
            'commission_in_percentage' => 'required',
            'commission_amount' => 'required',
            'discount' => 'required',
            'bonus' => 'required',
            'vat' => 'required',
            'tax' => 'required',
            'gds' => 'required',
            'issue_date' => 'required',
            'journey_date' => 'required',
            'return_date' => 'required',
            'airticket_class' => 'required',
            'airticket_type' => 'required',
            'client_price' => 'required',
            'profit' => 'required',
        ],[
            'client_id.required' => 'The client field is required.',
            'sales_by.required' => 'The sales by field is required.',
            'agent_id.required' => 'The agent field is required.',
            'vendor_id.required' => 'The vendor field is required.',
            'airline_id.required' => 'The airline field is required.',
            'ticket_no.required' => 'The ticket no field is required.',
            'pnr_no.required' => 'The pnr no field is required.',
            'invoice_no.required' => 'The invoice no field is required.',
            'sales_date.required' => 'The sales date field is required.',
            'due_date.required' => 'The due date field is required.',
            'gross_fare.required' => 'The gross fare field is required.',
            'base_fare.required' => 'The base fare field is required.',
            'commission_in_percentage.required' => 'The commission in percentage field is required.',
            'commission_amount.required' => 'The commission amount field is required.',
            'discount.required' => 'The discount field is required.',
            'bonus.required' => 'The bonus field is required.',
            'vat.required' => 'The vat field is required.',
            'tax.required' => 'The tax field is required.',
            'gds.required' => 'The gds field is required.',
            'issue_date.required' => 'The issue date field is required.',
            'journey_date.required' => 'The journey date field is required.',
            'return_date.required' => 'The return date field is required.',
            'airticket_class.required' => 'The airticket class field is required.',
            'airticket_type.required' => 'The airticket type field is required.',
            'client_price.required' => 'The client price field is required.',
            'profit.required' => 'The profit field is required.',
        ]);

        $data = $request->all();
        AirTicket::create($data);
        return redirect()->route('air_ticket')->with('success', 'Air Ticket created successfully.');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $airTicket = AirTicket::find($id);
        $clients = Client::get()->all();
        $users = User::get()->all();
        $agents = Agent::get()->all();
        $vendors = Vendor::get()->all();
        $airlines = Airlines::get()->all();
        return view('admin.air-tickets.edit',[
            'air_ticket' => $airTicket,
            'clients' => $clients,
            'users' => $users,
            'agents' => $agents,
            'vendors' => $vendors,
            'airlines' => $airlines,
        
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $airTicket = AirTicket::find($id);
        
        $this->validate($request, [
            'client_id' => 'required',
            'sales_by' => 'required',
            'agent_id' => 'required',
            'vendor_id' => 'required',
            'airline_id' => 'required',
            'ticket_no' => 'required',
            'pnr_no' => 'required',
            'invoice_no' => 'required',
            'sales_date' => 'required',
            'due_date' => 'required',
            'gross_fare' => 'required',
            'base_fare' => 'required',
            'commission_in_percentage' => 'required',
            'commission_amount' => 'required',
            'discount' => 'required',
            'bonus' => 'required',
            'vat' => 'required',
            'tax' => 'required',
            'gds' => 'required',
            'issue_date' => 'required',
            'journey_date' => 'required',
            'return_date' => 'required',
            'airticket_class' => 'required',
            'airticket_type' => 'required',
            'client_price' => 'required',
            'profit' => 'required',
        ],[
            'client_id.required' => 'The client field is required.',
            'sales_by.required' => 'The sales by field is required.',
            'agent_id.required' => 'The agent field is required.',
            'vendor_id.required' => 'The vendor field is required.',
            'airline_id.required' => 'The airline field is required.',
            'ticket_no.required' => 'The ticket no field is required.',
            'pnr_no.required' => 'The pnr no field is required.',
            'invoice_no.required' => 'The invoice no field is required.',
            'sales_date.required' => 'The sales date field is required.',
            'due_date.required' => 'The due date field is required.',
            'gross_fare.required' => 'The gross fare field is required.',
            'base_fare.required' => 'The base fare field is required.',
            'commission_in_percentage.required' => 'The commission in percentage field is required.',
            'commission_amount.required' => 'The commission amount field is required.',
            'discount.required' => 'The discount field is required.',
            'bonus.required' => 'The bonus field is required.',
            'vat.required' => 'The vat field is required.',
            'tax.required' => 'The tax field is required.',
            'gds.required' => 'The gds field is required.',
            'issue_date.required' => 'The issue date field is required.',
            'journey_date.required' => 'The journey date field is required.',
            'return_date.required' => 'The return date field is required.',
            'airticket_class.required' => 'The airticket class field is required.',
            'airticket_type.required' => 'The airticket type field is required.',
            'client_price.required' => 'The client price field is required.',
            'profit.required' => 'The profit field is required.',
        ]);
        $data = $request->all();
        $airTicket->update($data);
        return redirect()->route('air_ticket')->with('success', 'Air Ticket updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $airTicket = AirTicket::find($id);
        $airTicket->delete();
        return redirect()->route('air_ticket')->with('success', 'Air Ticket deleted successfully.');
    }
}
