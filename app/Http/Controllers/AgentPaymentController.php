<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\AgentPayment;
use App\Models\Booking;
use Illuminate\Http\Request;
use DataTables;
class AgentPaymentController extends Controller
{
    function __construct(){
        $this->middleware('permission:agent_payment-list|agent_payment-create|agent_payment-edit|agent_payment-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:agent_payment-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:agent_payment-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:agent_payment-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $agentPayments = AgentPayment::with('agent')->get();
            return DataTables::of($agentPayments)
                ->addIndexColumn()
                ->addColumn('agent_id', function($row){
                    return $row->agent->contactBook->first_name . ' ' . $row->agent->contactBook->last_name;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.agent-payments.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $agents = Agent::with('contactBook')->get();
        $booking_no = Booking::get()->pluck('booking_no');
        return view('admin.agent-payments.create', [
            'agents' => $agents,
            'booking_no' => $booking_no,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'agent_id' => 'required',
            'booking_no' => 'required',
            'payment_method' => 'required',
            'available_balance' => 'required',
            'amount' => 'required',
            'received_amount' => 'required',
            'money_receipt_no' => 'required',
            'note' => 'required',
        ],[
            'agent_id.required' => 'The agent field is required.',
            'booking_no.required' => 'The invoice no field is required.',
            'payment_method.required' => 'The payment method field is required.',
            'available_balance.required' => 'The available balance field is required.',
            'amount.required' => 'The amount field is required.',
            'received_amount.required' => 'The received amount field is required.',
            'money_receipt_no.required' => 'The money receipt no field is required.',
            'note.required' => 'The note field is required.',
        ]);

        $data = $request->all();
        AgentPayment::create($data);

        return redirect()->route('agent_payment')->with('success', 'Agent payment created successfully.');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $agent_payment = AgentPayment::with('agent')->findOrFail($id);
        $agents = Agent::with('contactBook')->get();
        $booking_no = Booking::where('agent_id', $agent_payment->agent_id)->get()->pluck('booking_no');
        return view('admin.agent-payments.edit', [
            'agent_payment' => $agent_payment,
            'agents' => $agents,
            'booking_no' => $booking_no,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $agent_payment = AgentPayment::findOrFail($id);
        $this->validate($request, [
            'agent_id' => 'required',
            'booking_no' => 'required',
            'payment_method' => 'required',
            'available_balance' => 'required',
            'amount' => 'required',
            'received_amount' => 'required',
            'money_receipt_no' => 'required',
            'note' => 'required',
        ],[
            'agent_id.required' => 'The agent field is required.',
            'booking_no.required' => 'The invoice no field is required.',
            'payment_method.required' => 'The payment method field is required.',
            'available_balance.required' => 'The available balance field is required.',
            'amount.required' => 'The amount field is required.',
            'received_amount.required' => 'The received amount field is required.',
            'money_receipt_no.required' => 'The money receipt no field is required.',
            'note.required' => 'The note field is required.',
        ]);

        $data = $request->all();
        $agent_payment->update($data);

        return redirect()->route('agent_payment')->with('success', 'Agent payment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $agent_payment = AgentPayment::findOrFail($id);
        $agent_payment->delete();
        return redirect()->route('agent_payment')->with('success', 'Agent payment deleted successfully.');
    }

    public function getBookingNo(Request $request)
    {
        $agent_id = $request->agent_id;
        $booking_no = Booking::where('agent_id', $agent_id)->get()->pluck('booking_no');
        return response()->json($booking_no);
    }
}
