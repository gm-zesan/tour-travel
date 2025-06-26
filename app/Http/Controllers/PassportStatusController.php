<?php

namespace App\Http\Controllers;

use App\Models\PassportStatus;
use Illuminate\Http\Request;
use DataTables;
use DB;
class PassportStatusController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:passport_status-list', ['only' => ['index']]);
        $this->middleware('permission:passport_status-create', ['only' => ['create','store']]);
        $this->middleware('permission:passport_status-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:passport_status-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            $passportStatuses = PassportStatus::get()->all();
            return DataTables::of($passportStatuses)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.passport-status.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.passport-status.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'name' => 'required',
        ],[
            'name.required' => 'Passport status name is required',
        ]);
        $data = $request->all();
        PassportStatus::create($data);

        return redirect()->route('passport_status')->with('success','Passport status created successfully');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $passport_status = PassportStatus::findOrFail($id);
        return view('admin.passport-status.index',[
            'passport_status' => $passport_status
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $passportStatus = PassportStatus::findOrFail($id);
        $this->validate($request,[
            'name' => 'required',
        ],[
            'name.required' => 'Passport status name is required',
        ]);
        $data = $request->all();
        $passportStatus->update($data);

        return redirect()->route('passport_status')->with('success','Passport status updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $passportStatus = PassportStatus::findOrFail($id);
        $passportStatus->delete();
        return redirect()->route('passport_status')->with('success','Passport status deleted successfully');
    }
}
