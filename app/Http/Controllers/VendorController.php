<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Vendor;
use Illuminate\Http\Request;
use DataTables;
class VendorController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:vendor-list', ['only' => ['index']]);
        $this->middleware('permission:vendor-create', ['only' => ['create','store']]);
        $this->middleware('permission:vendor-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:vendor-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $vendors = Vendor::get()->all();
            return DataTables::of($vendors)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.vendors.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $services = Service::get()->all();
        return view('admin.vendors.create', [
            'services' => $services,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate(request(), [
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ],[
            'name.required' => 'Name is required',
            'email.required' => 'Email is required',
            'phone.required' => 'Phone is required',
            'address.required' => 'Address is required',
        ]);
        $data = $request->except('service_id');

        $newVendor = Vendor::create($data);

        $service_ids = $request->service_id;

        $newVendor->services()->attach($service_ids);

        return redirect()->route('vendor')->with('success', 'Vendor created successfully');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $vendor = Vendor::find($id);
        $services = Service::get()->all();
        $vendor_products = $vendor->services()->get()->all();


        return view('admin.vendors.edit', [
            'vendor' => $vendor,
            'services' => $services,
            'vendor_products' => $vendor_products,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->validate(request(), [
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'service_id' => 'required',
        ],[
            'name.required' => 'Name is required',
            'email.required' => 'Email is required',
            'phone.required' => 'Phone is required',
            'address.required' => 'Address is required',
            'service_id.required' => 'Service is required',
        ]);
        $data = $request->except('service_id');
        $updateVendor = Vendor::find($id);
        $updateVendor->update($data);

        $service_ids = $request->service_id;
        $updateVendor->services()->sync($service_ids);
        return redirect()->route('vendor')->with('success', 'Vendor updated successfully');
    }

    /**
     * Remove the specified resource from storage.
    */
    public function delete($id)
    {
        $oldVendor = Vendor::find($id);
        $oldVendor->services()->detach();
        $oldVendor->delete();
        return redirect()->route('vendor')->with('success', 'Vendor deleted successfully');
    }
}
