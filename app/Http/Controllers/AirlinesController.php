<?php

namespace App\Http\Controllers;

use App\Models\Airlines;
use App\Models\Airport;
use Illuminate\Http\Request;
use DataTables;
use DB;
class AirlinesController extends Controller
{

    function __construct(){
        $this->middleware('permission:airlines-list|airlines-create|airlines-edit|airlines-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:airlines-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:airlines-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:airlines-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $airlines = Airlines::get()->all();
            return DataTables::of($airlines)
                ->addIndexColumn()
                ->addColumn('airport_id', function($row) {
                    return $row->airport->name;
                })
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        $airports = Airport::get()->all();
        return view('admin.airlines.index',[
            'airports' => $airports,
        ]);
    }
    public function create()
    {
        $airports = Airport::get()->all();
        return view('admin.airlines.create',[
            'airports' => $airports,
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required | unique:airlines',
        ]);
        $data = $request->all();
        Airlines::create($data);
        return redirect()->route('airlines')->with('success', 'Airlines Created Successfully');
    }
    public function edit($id)
    {
        $airlines = Airlines::find($id);
        $airports = Airport::get()->all();
        return view('admin.airlines.index', [
            'airlines' => $airlines,
            'airports' => $airports,
        ]);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $airlines = Airlines::find($id);
        $airlines->update($request->all());
        return redirect()->route('airlines')->with('success', 'Airlines Updated Successfully');
    }

    public function delete($id)
    {
        try{
            $airlines = Airlines::findorFail($id);
            $airlines->delete();
            return redirect()->route('airlines')->with('success', 'Airlines Deleted Successfully');
        }catch(\Exception $e){
            return redirect()->route('airlines')->with('error', $e->getMessage());
        }
    }
}
