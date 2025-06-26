<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use DataTables;
Use DB;
class DepartmentController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:department-list', ['only' => ['index']]);
        $this->middleware('permission:department-create', ['only' => ['create','store']]);
        $this->middleware('permission:department-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:department-delete', ['only' => ['delete']]);
    }
    public function index(Request $request){
        if ($request->ajax()) {
            $departments = Department::get()->all();
            return DataTables::of($departments)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.departments.index');
    }

    public function create(){
        return view('admin.departments.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required'
        ]);
        $data = $request->all();
        Department::create($data);
        return redirect()->route('department')->with('success', 'Department Created Successfully');
    }

    public function edit($id){
        $department = Department::find($id);
        return view('admin.departments.index', [
            'department' => $department
        ]);
    }

    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required'
        ]);
        $data = $request->all();
        $department = Department::find($id);
        $department->update($data);
        return redirect()->route('department')->with('success', 'Department Updated Successfully');
    }

    public function delete($id){
        $department = Department::find($id);
        $department->delete();
        return redirect()->route('department')->with('success', 'Department Deleted Successfully');
    }
}
