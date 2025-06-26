<?php

namespace App\Http\Controllers;

use App\Models\TourPackageCategory;
use Illuminate\Http\Request;
use DataTables;
class TourPackageCategoryController extends Controller
{
    
    function __construct()
    {
         $this->middleware('permission:tour-package-category-list|tour-package-category-create|tour-package-category-edit|tour-package-category-delete', ['only' => ['index','store']]);
         $this->middleware('permission:tour-package-category-create', ['only' => ['create','store']]);
         $this->middleware('permission:tour-package-category-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:tour-package-category-delete', ['only' => ['delete']]);
    }


    public function index(Request $request)
    {
        if($request->ajax()){
            $tourPackageCategories = TourPackageCategory::get()->all();

            return DataTables::of($tourPackageCategories)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }

        return view('admin.tour-package-categories.index');

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tour-package-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|unique:tour_package_categories'
        ],[
            'name.required' => 'The category name field is required.',
            'name.unique' => 'The category name has already been taken.',
        ]);

        $data = $request->all();
        TourPackageCategory::create($data);
        return redirect()->route('tour-package-category')->with('success', 'Tour Package Category Created Successfully');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tourPackageCategory = TourPackageCategory::find($id);
        return view('admin.tour-package-categories.edit', [
            'tourPackageCategory' => $tourPackageCategory,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required'
        ],[
            'name.required' => 'The category name field is required.',
        ]);
        $data = $request->all();

        $olddata = TourPackageCategory::find($id);

        $olddata->update($data);
        return redirect()->route('tour-package-category')->with('success', 'Tour Package Category Updated Successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $tourPackageCategory = TourPackageCategory::find($id);
        $tourPackageCategory->delete();
        return redirect()->route('tour-package-category')->with('success', 'Tour Package Category Deleted Successfully');
    }
}
