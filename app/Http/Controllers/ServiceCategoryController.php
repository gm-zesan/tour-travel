<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use DataTables;
Use DB;
class ServiceCategoryController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:service-category-list|service-category-create|service-category-edit|service-category-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:service-category-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:service-category-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:service-category-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $service_category = ServiceCategory::get()->all();
            return DataTables::of($service_category)
                ->addIndexColumn()
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.service-category.index');
    }

    public function create()
    {
        return view('admin.service-category.index');
    }
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required',
            'category_prefix' => 'required',
        ]);
        $data = $request->all();
        ServiceCategory::create($data);
        return redirect()->route('service-category')->with('success', 'service-category Created Successfully');
    }

    public function edit($id)
    {
        $service_category = ServiceCategory::find($id);
        return view('admin.service-category.index', [
            'service_category' => $service_category
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required',
            'category_prefix' => 'required',
        ]);
        $data = $request->all();
        $service_category = ServiceCategory::find($id);
        $service_category->update($data);
        return redirect()->route('service-category')->with('success', 'service-category Updated Successfully');
    }

    public function delete($id)
    {
        try {
            $service_category = ServiceCategory::findorFail($id);
            $service_category->delete();
            return redirect()->route('service-category')->with('success', 'service-category Deleted Successfully');
        } catch (\Exception $e) {
            return redirect()->route('service-category')->with('error', $e->getMessage());
        }
    
    }
}
