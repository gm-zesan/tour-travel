<?php

namespace App\Http\Controllers;

use App\Models\TourGroup;
use Illuminate\Http\Request;
use DataTables;
use DB;
class TourGroupController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:tour_group-list', ['only' => ['index']]);
        $this->middleware('permission:tour_group-create', ['only' => ['create','store']]);
        $this->middleware('permission:tour_group-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:tour_group-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        if($request->ajax()) {
            $tour_groups = TourGroup::get()->all();
            return DataTables::of($tour_groups)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.tour-groups.index');
    }

    public function create()
    {
        return view('admin.tour-groups.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'tour_name' => 'required',
            'participant_no' => 'required',
        ]);

        $data = $request->all();
        TourGroup::create($data);

        return redirect()->route('tour_group')->with('success', 'Tour Group created successfully.');
    }

    public function edit($id)
    {
        $tour_group = TourGroup::findOrFail($id);
        return view('admin.tour-groups.index', [
            'tour_group' => $tour_group
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'tour_name' => 'required',
            'participant_no' => 'required',
        ]);

        $data = $request->all();
        $tour_group = TourGroup::findOrFail($id);
        $tour_group->update($data);

        return redirect()->route('tour_group')->with('success', 'Tour Group updated successfully.');
    }

    public function delete($id)
    {
        $tour_group = TourGroup::findOrFail($id);
        $tour_group->delete();

        return redirect()->route('tour_group')->with('success', 'Tour Group deleted successfully.');
    }
}
