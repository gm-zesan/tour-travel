<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\VendorPayment;
use Illuminate\Http\Request;
use DataTables;
class VendorPaymentController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:vendor_payment-list', ['only' => ['index']]);
        $this->middleware('permission:vendor_payment-create', ['only' => ['create','store']]);
        $this->middleware('permission:vendor_payment-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:vendor_payment-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $vendorPayments = VendorPayment::get()->all();
            return DataTables::of($vendorPayments)
                ->addIndexColumn()
                ->addColumn('vendor_id', function($row){
                    return $row->vendor->name;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.vendor-payments.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vendors = Vendor::get()->all();
        return view('admin.vendor-payments.create', [
            'vendors' => $vendors,
        
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'vendor_id' => 'required',
            'present_balance' => 'required',
            'payment_method' => 'required',
            'account' => 'required',
            'available_balance' => 'required',
            'amount' => 'required',
            'total_amount' => 'required',
            'date' => 'required',
            'note' => 'required',
        ],[
            'vendor_id.required' => 'Vendor Name is required',
            'present_balance.required' => 'Present Balance is required',
            'payment_method.required' => 'Payment Method is required',
            'account.required' => 'Account is required',
            'available_balance.required' => 'Available Balance is required',
            'amount.required' => 'Amount is required',
            'total_amount.required' => 'Total Amount is required',
            'date.required' => 'Date is required',
            'note.required' => 'Note is required',
        ]);

        $data = $request->all();
        VendorPayment::create($data);
        return redirect()->route('vendor_payment')->with('success', 'Vendor Payment created successfully.');

    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $vendorPayment = VendorPayment::find($id);
        $vendors = Vendor::get()->all();
        return view('admin.vendor-payments.edit', [
            'vendor_payment' => $vendorPayment,
            'vendors' => $vendors,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $vendorPayment = VendorPayment::find($id);
        $this->validate($request, [
            'vendor_id' => 'required',
            'present_balance' => 'required',
            'payment_method' => 'required',
            'account' => 'required',
            'available_balance' => 'required',
            'amount' => 'required',
            'total_amount' => 'required',
            'date' => 'required',
            'note' => 'required',
        ],[
            'vendor_id.required' => 'Vendor Name is required',
            'present_balance.required' => 'Present Balance is required',
            'payment_method.required' => 'Payment Method is required',
            'account.required' => 'Account is required',
            'available_balance.required' => 'Available Balance is required',
            'amount.required' => 'Amount is required',
            'total_amount.required' => 'Total Amount is required',
            'date.required' => 'Date is required',
            'note.required' => 'Note is required',
        ]);

        $data = $request->all();
        $vendorPayment->update($data);
        return redirect()->route('vendor_payment')->with('success', 'Vendor Payment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $vendorPayment = VendorPayment::find($id);
        $vendorPayment->delete();
        return redirect()->route('vendor_payment')->with('success', 'Vendor Payment deleted successfully.');
    }
}
