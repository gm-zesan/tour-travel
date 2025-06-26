<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\User;
use Illuminate\Http\Request;
use DataTables;
class AgencyController extends Controller
{

    function __construct(){
        $this->middleware('permission:agency-list|agency-create|agency-edit|agency-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:agency-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:agency-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:agency-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            $agencies = Agency::get()->all();
            return DataTables::of($agencies)
                ->addIndexColumn()
                ->addColumn('agency_owner_id', function($row){
                    return $row->agencyOwner->name;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        $users = User::get()->all();
        return view('admin.agencies.index',[
            'users' => $users
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::get()->all();
        return view('admin.agencies.create',[
            'users' => $users
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'name' => 'required',
            'details' => 'required',
            'agency_owner_id' => 'required',
        ],[
            'name.required' => 'Agency name is required',
            'details.required' => 'Agency details is required',
            'agency_owner_id.required' => 'Agency owner is required',
        ]);
        $data = $request->all();
        Agency::create($data);

        return redirect()->route('agency')->with('success','Agency created successfully');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $agency = Agency::findOrFail($id);
        $users = User::get()->all();
        return view('admin.agencies.index',[
            'agency' => $agency,
            'users' => $users
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $agency = Agency::findOrFail($id);
        $this->validate($request,[
            'name' => 'required',
            'agency_owner_id' => 'required',
            'details' => 'required',
        ],[
            'name.required' => 'Agency name is required',
            'details.required' => 'Agency details is required',
            'agency_owner_id.required' => 'Agency owner is required',
        ]);
        $data = $request->all();
        $agency->update($data);

        return redirect()->route('agency')->with('success','Agency updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $agency = Agency::findOrFail($id);
        $agency->delete();
        return redirect()->route('agency')->with('success','Agency deleted successfully');
    }
}
