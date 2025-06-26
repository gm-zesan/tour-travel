<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\Place;
use App\Models\Vendor;
use Illuminate\Http\Request;
use DataTables;
use DB;
class FoodController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:food-list', ['only' => ['index']]);
        $this->middleware('permission:food-create', ['only' => ['create','store']]);
        $this->middleware('permission:food-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:food-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            $foods = Food::get()->all();
            return DataTables::of($foods)
                ->addIndexColumn()
                ->addColumn('place_id', function($row) {
                    return $row->place->name;
                })
                ->addColumn('vendor_id', function($row) {
                    return $row->vendor->name;
                })
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.foods.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $places = Place::get()->all();
        $vendors = Vendor::get()->all();
        return view('admin.foods.create',
            [
                'places' => $places,
                'vendors' => $vendors
            ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required | string | max:255 | unique:food',
        ]);

        $data = $request->all();
        Food::create($data);

        return redirect()->route('food')->with('success', 'Food created successfully');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $food = Food::findOrFail($id);
        $places = Place::get()->all();
        $vendors = Vendor::get()->all();
        return view('admin.foods.edit',[
            'food' => $food,
            'places' => $places,
            'vendors' => $vendors
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $food = Food::findOrFail($id);
        $this->validate($request, [
            'name' => 'required | string | max:255 | unique:food,name,'.$food->id,
        ]);

        $data = $request->all();
        $food->update($data);

        return redirect()->route('food')->with('success', 'Food updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $food = Food::findOrFail($id);
        $food->delete();

        return redirect()->route('food')->with('success', 'Food deleted successfully');
    }
}
