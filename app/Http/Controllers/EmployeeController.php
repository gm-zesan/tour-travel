<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Illuminate\Http\Request;
use DataTables;
use DB;
class EmployeeController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:employee-list', ['only' => ['index']]);
        $this->middleware('permission:employee-create', ['only' => ['create','store']]);
        $this->middleware('permission:employee-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:employee-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        if($request->ajax()) {
            $employees = Employee::get()->all();
            return DataTables::of($employees)
                ->addIndexColumn()
                ->addColumn('designation_id', function($row) {
                    return $row->designation['name'];
                })
                ->addColumn('department_id', function($row) {
                    return $row->department['name'];
                })
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.employee.index');
    }

    public function create()
    {
        $designations = Designation::get()->all();
        $departments = Department::get()->all();

        $id = Employee::max('id');
        $id = $id + 1;
        $id = str_pad($id, 4, '0', STR_PAD_RIGHT);




        return view('admin.employee.create',[
            'designations' => $designations,
            'departments' => $departments,
            'id' => $id,
        ]);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'idcard_no' => 'required | unique:employees,idcard_no',
            'name' => 'required',
            'designation_id' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'salary' => 'required',
            'appointment_date' => 'required',
            'joining_date' => 'required',
            'status' => 'required',
        ],[
            'idcard_no.required' => 'The idcard no field is required.',
            'idcard_no.unique' => 'The idcard no has already been taken.',
            'name.required' => 'The name field is required.',
            'designation_id.required' => 'The designation field is required.',
            'phone.required' => 'The phone field is required.',
            'email.required' => 'The email field is required.',
            'salary.required' => 'The salary field is required.',
            'appointment_date.required' => 'The apointment date field is required.',
            'joining_date.required' => 'The joining date field is required.',
            'status.required' => 'The status field is required.',
        ]);

        $data = $request->all();

        Employee::create($data);

        return redirect()->route('employee')->with('success', 'Employee created successfully.');
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $designations = Designation::get()->all();
        $departments = Department::get()->all();

        return view('admin.employee.edit', [
            'employee' => $employee,
            'designations' => $designations,
            'departments' => $departments,
        ]);
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $this->validate($request, [
            'name' => 'required',
            'designation_id' => 'required',
            'phone' => 'required  | unique:employees,phone,'.$employee->id,
            'email' => 'required | unique:employees,email,'.$employee->id,
            'salary' => 'required',
            'appointment_date' => 'required',
            'joining_date' => 'required',
            'status' => 'required',
        ],[
            'name.required' => 'The name field is required.',
            'designation_id.required' => 'The designation field is required.',
            'phone.required' => 'The phone field is required.',
            'email.required' => 'The email field is required.',
            'salary.required' => 'The salary field is required.',
            'appointment_date.required' => 'The apointment date field is required.',
            'joining_date.required' => 'The joining date field is required.',
            'status.required' => 'The status field is required.',
        ]);

        $data = $request->all();

        $employee->update($data);

        return redirect()->route('employee')->with('success', 'Employee updated successfully.');
    }

    public function delete($id)
    {
        $employee = Employee::findOrFail($id);

        $employee->delete();

        return redirect()->route('employee')->with('success', 'Employee deleted successfully.');
    }
}
