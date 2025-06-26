<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;
use DataTables;
Use DB;
class RoomTypeController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:room_type-list', ['only' => ['index']]);
        $this->middleware('permission:room_type-create', ['only' => ['create','store']]);
        $this->middleware('permission:room_type-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:room_type-delete', ['only' => ['delete']]);
    }
    public function index(Request $request){
        if ($request->ajax()) {
            $room_type = RoomType::get()->all();
            return DataTables::of($room_type)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.room-types.index');
    }

    public function create(){
        return view('admin.room-types.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required'
        ]);
        $data = $request->all();
        RoomType::create($data);
        return redirect()->route('room_type')->with('success', 'RoomType Created Successfully');
    }

    public function edit($id){
        $room_type = RoomType::find($id);
        return view('admin.room-types.index', [
            'room_type' => $room_type
        ]);
    }

    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required'
        ]);
        $data = $request->all();
        $room_type = RoomType::find($id);
        $room_type->update($data);
        return redirect()->route('room_type')->with('success', 'RoomType Updated Successfully');
    }

    public function delete($id){
        try{
            $room_type = RoomType::findorFail($id);
            $room_type->delete();
            return redirect()->route('room_type')->with('success', 'RoomType Deleted Successfully');
        }catch(\Exception $e){
            return redirect()->route('room_type')->with('error', $e->getMessage());
        }
    }
}
