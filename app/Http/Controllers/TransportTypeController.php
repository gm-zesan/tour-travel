<?php

namespace App\Http\Controllers;

use App\Models\TransportType;
use Illuminate\Http\Request;
use DataTables;
Use DB;
class TransportTypeController extends Controller
{

    function __construct(){
        $this->middleware('permission:transport_type-list|transport_type-create|transport_type-edit|transport_type-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:transport_type-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:transport_type-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:transport_type-delete', ['only' => ['delete']]);
    }

    public function index(Request $request){
        if ($request->ajax()) {
            $transport_type = TransportType::get()->all();
            return DataTables::of($transport_type)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.transport-types.index');
    }

    public function create(){
        return view('admin.transport-types.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required',
            'extra_seat' => 'required',
        ],[
            'name.required' => 'Name is required',
            'extra_seat.required' => 'Extra Seat is required',
        ]);
        $data = $request->all();
        TransportType::create($data);
        return redirect()->route('transport_type')->with('success', 'Transport Type Created Successfully');
    }

    public function edit($id){
        $transport_type = TransportType::find($id);
        return view('admin.transport-types.index', [
            'transport_type' => $transport_type
        ]);
    }

    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required',
            'extra_seat' => 'required',
        ],[
            'name.required' => 'Name is required',
            'extra_seat.required' => 'Extra Seat is required',
        ]);
        $data = $request->all();
        $transport_type = TransportType::find($id);
        $transport_type->update($data);
        return redirect()->route('transport_type')->with('success', 'transport type Updated Successfully');
    }

    public function delete($id){
        try {
            $transport_type = TransportType::findorFail($id);
            $transport_type->delete();
            return redirect()->route('transport_type')->with('success', 'Transport Type Deleted Successfully');
        } catch (\Exception $e) {
            return redirect()->route('transport_type')->with('error', $e->getMessage());
        }
    }
}
