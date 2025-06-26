<?php

namespace App\Http\Controllers;

use App\Models\AirTicket;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use DataTables;
class PaymentMethodController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:payment_method-list', ['only' => ['index']]);
        $this->middleware('permission:payment_method-create', ['only' => ['create','store']]);
        $this->middleware('permission:payment_method-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:payment_method-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $paymentMethods = PaymentMethod::get()->all();
            return DataTables::of($paymentMethods)
                ->addIndexColumn()
                ->addColumn('ticket_id', function($row){
                    return $row->ticket->ticket_no;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.payment-methods.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tickets = AirTicket::get()->all();
        return view('admin.payment-methods.create', [
            'tickets' => $tickets,
        
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'ticket_id' => 'required',
            'account' => 'required',
            'net_total' => 'required',
            'paid' => 'required',
            'due' => 'required',
            'discount' => 'required',
            'date' => 'required',
            'money_receipt_no' => 'required',
        ],[
            'ticket_id.required' => 'Please select a ticket',
            'account.required' => 'Please select an account',
            'net_total.required' => 'Please enter net total',
            'paid.required' => 'Please enter paid amount',
            'due.required' => 'Please enter due amount',
            'discount.required' => 'Please enter discount amount',
            'date.required' => 'Please select a date',
            'money_receipt_no.required' => 'Please enter money receipt number',
        
        ]);

        $data = $request->all();
        PaymentMethod::create($data);

        return redirect()->route('payment_method')->with('success', 'Payment method created successfully');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $payment_method = PaymentMethod::findOrFail($id);
        $tickets = AirTicket::get()->all();
        return view('admin.payment-methods.edit', [
            'payment_method' => $payment_method,
            'tickets' => $tickets,
        
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'ticket_id' => 'required',
            'account' => 'required',
            'net_total' => 'required',
            'paid' => 'required',
            'due' => 'required',
            'discount' => 'required',
            'date' => 'required',
            'money_receipt_no' => 'required',
        ],[
            'ticket_id.required' => 'Please select a ticket',
            'account.required' => 'Please select an account',
            'net_total.required' => 'Please enter net total',
            'paid.required' => 'Please enter paid amount',
            'due.required' => 'Please enter due amount',
            'discount.required' => 'Please enter discount amount',
            'date.required' => 'Please select a date',
            'money_receipt_no.required' => 'Please enter money receipt number',
        
        ]);

        $data = $request->all();
        $paymentMethod = PaymentMethod::findOrFail($id);
        $paymentMethod->update($data);

        return redirect()->route('payment_method')->with('success', 'Payment method updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $paymentMethod = PaymentMethod::findOrFail($id);
        $paymentMethod->delete();
        return redirect()->route('payment_method')->with('success', 'Payment method deleted successfully');
    }
}
