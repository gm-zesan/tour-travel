<?php

namespace App\Http\Controllers;

use App\Models\Designation;
use Illuminate\Http\Request;
use DataTables;
Use DB;
class DesignationController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:designation-list', ['only' => ['index']]);
        $this->middleware('permission:designation-create', ['only' => ['create','store']]);
        $this->middleware('permission:designation-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:designation-delete', ['only' => ['delete']]);
    }
    public function index(Request $request){
        if ($request->ajax()) {
            $designation = Designation::get()->all();
            return DataTables::of($designation)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.designation.index');
    }

    public function create(){
        return view('admin.designation.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required'
        ]);
        $data = $request->all();
        Designation::create($data);
        return redirect()->route('designation')->with('success', 'Designation Created Successfully');
    }

    public function edit($id){
        $designation = Designation::find($id);
        return view('admin.designation.index', [
            'designation' => $designation
        ]);
    }

    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required'
        ]);
        $data = $request->all();
        $designation = Designation::find($id);
        $designation->update($data);
        return redirect()->route('designation')->with('success', 'Designation Updated Successfully');
    }

    public function delete($id){
        $transport_type = Designation::find($id);
        $transport_type->delete();
        return redirect()->route('designation')->with('success', 'Designation Deleted Successfully');
    }
}
