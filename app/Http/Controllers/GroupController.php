<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use DataTables;
class GroupController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:group-list', ['only' => ['index']]);
        $this->middleware('permission:group-create', ['only' => ['create','store']]);
        $this->middleware('permission:group-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:group-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $groups = Group::get()->all();
            return DataTables::of($groups)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.groups.index');
    }

    public function create()
    {
        return view('admin.groups.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|unique:groups'
        ]);
        $data = $request->all();
        Group::create($data);
        return redirect()->route('group')->with('success', 'Group Created Successfully');
    }

    public function edit($id)
    {
        $group = Group::find($id);
        return view('admin.groups.index', [
            'group' => $group,
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required'
        ]);
        
        $group = Group::find($id);
        $group->name = $request->name;
        $group->save();
        return redirect()->route('group')->with('success', 'Group Updated Successfully');
    }

    public function delete($id)
    {
        $group = Group::find($id);
        $group->delete();
        return redirect()->route('group')->with('success', 'Group Deleted Successfully');
    }
}
