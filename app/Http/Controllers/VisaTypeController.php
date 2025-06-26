<?php

namespace App\Http\Controllers;

use App\Models\VisaType;
use Illuminate\Http\Request;
use DataTables;
use DB;
class VisaTypeController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:visa_type-list', ['only' => ['index']]);
        $this->middleware('permission:visa_type-create', ['only' => ['create','store']]);
        $this->middleware('permission:visa_type-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:visa_type-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $visa_type = VisaType::get()->all();
            return DataTables::of($visa_type)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.visa_type.index');
    }

    public function create()
    {
        return view('admin.visa_type.create');
    }

    public function store(Request $request)
    { 
        if($request->ajax()){
            $request->validate([
                'name' => 'required|unique:visa_types',
            ],[
                'name.required' => 'The name field is required.',
                'name.unique' => 'The name has already been taken.',
            ]);
            $data = $request->all();
            VisaType::create($data);
            return response()->json([
                'status' => 200,
                'data' => $data,
                'message' => 'Visa Type Created Successfully'
            ], 200);
        }
    }

    public function edit($id)
    {
        $visa_type = VisaType::find($id);
        return response()->json([
            'status' => 200,
            'data' => $visa_type,
            'is_create' => false,
        ]);
    }

    public function update(Request $request, $id)
    {
        if($request->ajax()){
            $request->validate([
                'name' => 'required|unique:visa_types,name,'.$id,
            ],[
                'name.required' => 'The name field is required.',
                'name.unique' => 'The name has already been taken.',
            ]);
            $data = $request->all();
            $visa_type = VisaType::find($id);
            $visa_type->update($data);
            return response()->json([
                'status' => 200,
                'data' => $data,
                'message' => 'Visa Type Updated Successfully'
            ], 200);
        }
    }

    public function delete($id)
    {
        $visa_type = VisaType::find($id);
        $visa_type->delete();
        return response()->json([
            'status' => 200,
            'message' => 'Visa Type Deleted Successfully'
        ], 200);
    }
}
