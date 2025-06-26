<?php

namespace App\Http\Controllers;

use App\Models\ClientType;
use Illuminate\Http\Request;
use DataTables;
class ClientTypeController extends Controller
{

    function __construct(){
        $this->middleware('permission:client_type-list|client_type-create|client_type-edit|client_type-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:client_type-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:client_type-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:client_type-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            $clientTypes = ClientType::get()->all();
            return DataTables::of($clientTypes)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.client-types.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.client-types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'name' => 'required',
        ],[
            'name.required' => 'Client type name is required',
        ]);
        $data = $request->all();
        ClientType::create($data);
        return redirect()->route('client_type')->with('success','Client type created successfully');
    }

    /**
     * Show the form for editing the specified resource.
    */
    public function edit($id)
    {
        $clientType = ClientType::findOrFail($id);
        return view('admin.client-types.index',[
            'client_type' => $clientType
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $clientType = ClientType::findOrFail($id);
        $this->validate($request,[
            'name' => 'required',
        ],[
            'name.required' => 'Client type name is required',
        ]);
        $data = $request->all();
        $clientType->update($data);
        return redirect()->route('client_type')->with('success','Client type updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $clientType = ClientType::findOrFail($id);
        $clientType->delete();
        return redirect()->route('client_type')->with('success','Client type deleted successfully');
    }
}
