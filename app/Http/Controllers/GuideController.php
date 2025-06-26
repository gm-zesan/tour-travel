<?php

namespace App\Http\Controllers;

use App\Models\Guide;
use Illuminate\Http\Request;
use DataTables;
use DB;
class GuideController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:guide-list', ['only' => ['index']]);
        $this->middleware('permission:guide-create', ['only' => ['create','store']]);
        $this->middleware('permission:guide-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:guide-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            $guides = Guide::get()->all();
            return DataTables::of($guides)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.guides.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.guides.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required | string | max:255 | unique:guides',
        ]);

        $data = $request->all();
        $guide = Guide::create($data);
        return redirect()->route('guide')->with('success', 'Guide created successfully');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $guide = Guide::findOrFail($id);
        return view('admin.guides.index',[
            'guide' => $guide
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $guide = Guide::findOrFail($id);
        $this->validate($request, [
            'name' => 'required | string | max:255 | unique:guides,name,'.$guide->id,
        ]);

        $data = $request->all();
        $guide->update($data);
        return redirect()->route('guide')->with('success', 'Guide updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $guide = Guide::findOrFail($id);
        $guide->delete();
        return redirect()->route('guide')->with('success', 'Guide deleted successfully');
    }
}
