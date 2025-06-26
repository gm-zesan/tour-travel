<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorReturn;
use Illuminate\Http\Request;
use DataTables;
class VendorReturnController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:vendor_return-list', ['only' => ['index']]);
        $this->middleware('permission:vendor_return-create', ['only' => ['create','store']]);
        $this->middleware('permission:vendor_return-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:vendor_return-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $vendorReturns = VendorReturn::with('vendor')->get();
            return DataTables::of($vendorReturns)
                ->addIndexColumn()
                ->addColumn('vendor_id', function($row){
                    return $row->vendor->name;
                })
                ->addColumn('return_account', function($row){
                    return $row->user->name;
                })
                ->addColumn('payment_method_id', function($row){
                    return $row->paymentMethod->payment_method;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.vendor-returns.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vendors = Vendor::get()->all();
        $accounts = User::get()->all();
        $payment_methods = PaymentMethod::get()->all();
        return view('admin.vendor-returns.create', [
            'vendors' => $vendors,
            'accounts' => $accounts,
            'payment_methods' => $payment_methods,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'vendor_id' => 'required',
            'return_account' => 'required',
            'payment_method_id' => 'required',
            'return_date' => 'required',
            'return_note' => 'required',
        ],[
            'vendor_id.required' => 'The vendor field is required.',
            'return_account.required' => 'The account field is required.',
            'payment_method_id.required' => 'The payment method field is required.',
            'return_date.required' => 'The date field is required.',
            'return_note.required' => 'The note field is required.',
        ]);

        $data = $request->all();
        VendorReturn::create($data);

        return redirect()->route('vendor_return')->with('success', 'Vendor return created successfully.');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $vendor_return = VendorReturn::findOrFail($id);
        $vendors = Vendor::get()->all();
        $accounts = User::get()->all();
        $payment_methods = PaymentMethod::get()->all();
        return view('admin.vendor-returns.edit', [
            'vendor_return' => $vendor_return,
            'vendors' => $vendors,
            'accounts' => $accounts,
            'payment_methods' => $payment_methods,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $vendor_return = VendorReturn::findOrFail($id);
        $this->validate($request, [
            'vendor_id' => 'required',
            'return_account' => 'required',
            'payment_method_id' => 'required',
            'return_date' => 'required',
            'return_note' => 'required',
        ],[
            'vendor_id.required' => 'The vendor field is required.',
            'return_account.required' => 'The account field is required.',
            'payment_method_id.required' => 'The payment method field is required.',
            'return_date.required' => 'The date field is required.',
            'return_note.required' => 'The note field is required.',
        ]);

        $data = $request->all();
        $vendor_return->update($data);

        return redirect()->route('vendor_return')->with('success', 'Vendor return updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $vendor_return = VendorReturn::findOrFail($id);
        $vendor_return->delete();
        return redirect()->route('vendor_return')->with('success', 'Vendor return deleted successfully.');
    }
}
