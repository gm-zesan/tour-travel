<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Designation;
use Illuminate\Http\Request;
use DataTables;
class CompanyController extends Controller
{
    function __construct(){
        $this->middleware('permission:company-list|company-create|company-edit|company-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:company-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:company-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:company-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            $companies = Company::get()->all();
            return DataTables::of($companies)
                ->addIndexColumn()
                ->addColumn('designation_id', function($row){
                    return $row->designation->name;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        $designations = Designation::get()->all();
        return view('admin.companies.index',[
            'designations' => $designations
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $designations = Designation::get()->all();
        return view('admin.companies.create',[
            'designations' => $designations
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'name' => 'required',
            'contact_person' => 'required',
            'designation_id' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ],[
            'name.required' => 'Company name is required',
            'contact_person.required' => 'Contact person is required',
            'designation_id.required' => 'Designation is required',
            'email.required' => 'Email is required',
            'phone.required' => 'Phone is required',
            'address.required' => 'Address is required',
        ]);
        $data = $request->all();
        Company::create($data);

        return redirect()->route('company')->with('success','Company created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $company = Company::findOrFail($id);
        $designations = Designation::get()->all();
        return view('admin.companies.edit',[
            'company' => $company,
            'designations' => $designations
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $company = Company::findOrFail($id);
        $this->validate($request,[
            'name' => 'required',
            'contact_person' => 'required',
            'designation_id' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ],[
            'name.required' => 'Company name is required',
            'contact_person.required' => 'Contact person is required',
            'designation_id.required' => 'Designation is required',
            'email.required' => 'Email is required',
            'phone.required' => 'Phone is required',
            'address.required' => 'Address is required',
        ]);
        $data = $request->all();
        $company->update($data);

        return redirect()->route('company')->with('success','Company updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $company = Company::findOrFail($id);
        $company->delete();

        return redirect()->route('company')->with('success','Company deleted successfully');
    }
}
