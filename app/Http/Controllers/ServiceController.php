<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceCategoryService;
use Illuminate\Http\Request;
use DataTables;
class ServiceController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:service-list|service-create|service-edit|service-delete', ['only' => ['index','store']]);
        $this->middleware('permission:service-create', ['only' => ['create','store']]);
        $this->middleware('permission:service-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:service-delete', ['only' => ['delete']]);
    }


    public function index(Request $request)
    {
        if ($request->ajax()) {
            $services = Service::get();

            return DataTables::of($services)
                ->addIndexColumn()
                ->addColumn('name', function($row) {
                    return $row->name;
                })
                ->addColumn('details', function($row) {
                    return $row->details;
                })
                ->addColumn('status', function($row) {
                    return $row->status;
                })
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.services.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ServiceCategory::get()->all();
        return view('admin.services.create',['categories'=>$categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
        ],[
            'name.required' => 'The name field is required.',
            'category_id.required' => 'The category field is required.',
        ]);
        $data = $request->all();

        if($data['cover_thumbnail_data'] != "") {
            $image = $request->file('thumbnail');
            $destinationPath = 'upload/services/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['thumbnail'] = $imageValue;
        }
        $service = Service::create($data);
        if(isset($data['category_id']) && is_array($data['category_id'])) {
            $service->categories()->sync($data['category_id']);
        }
        return redirect()->route('services')->with('success','Service created successfully.');
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $service = Service::find($id);
        $categories = ServiceCategory::get()->all();
        return view('admin.services.edit',['service'=>$service,'categories'=>$categories]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
        ],[
            'name.required' => 'The name field is required.',
            'category_id.required' => 'The category field is required.',
        ]);
        $data = $request->all();
        $oldData = Service::find($id);
        if($data['cover_thumbnail_data'] != "") {
            $image = $request->file('thumbnail');
            $destinationPath = 'upload/services/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['thumbnail'] = $imageValue;
            if($oldData->thumbnail != ""){
                if(file_exists($oldData->thumbnail)){
                    unlink($oldData->thumbnail);
                }
            }
        } else {
            $data['thumbnail'] = $oldData->thumbnail;
        }
        $oldData->update($data);
        if (isset($data['category_id']) && is_array($data['category_id'])) {
            $oldData->categories()->sync($data['category_id']);
        }
        return redirect()->route('services')->with('success','Service updated successfully.');
    }


    public function delete($id){
        try {
            $service = Service::findorFail($id);
            if ($service->thumbnail != "") {
                if (file_exists($service->thumbnail)) {
                    unlink($service->thumbnail);
                }
            }
            $service->categories()->detach();
            $service->delete();
            return redirect()->route('services')->with('success', 'Service deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('services')->with('error', $e->getMessage());
        }
    }
}
