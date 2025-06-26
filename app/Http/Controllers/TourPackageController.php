<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\TourPackage;
use App\Models\TourPackageCategory;
use App\Models\TourPackageImage;
use Illuminate\Http\Request;
use DataTables;
class TourPackageController extends Controller
{
    
    function __construct()
    {
         $this->middleware('permission:tour-package-list|tour-package-create|tour-package-edit|tour-package-delete', ['only' => ['index','store']]);
         $this->middleware('permission:tour-package-create', ['only' => ['create','store']]);
         $this->middleware('permission:tour-package-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:tour-package-delete', ['only' => ['delete']]);
    }


    public function index(Request $request)
    {
        if($request->id){
            if($request->ajax()){
                $tourPackages = TourPackage::where('tour_package_category_id', $request->id)->get()->all();
                return DataTables::of($tourPackages)
                ->addIndexColumn()
                ->addColumn('tour_package_category', function($row) {
                    return $row->tourPackageCategory->name;
                })
                ->addColumn('action-btn', function($row) {
                    return [
                        'id' => $row->id,
                        'is_show_in_home_page' => $row->is_show_in_home_page,
                    ];
                })
                ->rawColumns(['action-btn'])
                ->make(true);
            }
            return view('admin.tour-packages.index');
            
        }
        else{
            if($request->ajax()){
                $tourPackages = TourPackage::get()->all();
                return DataTables::of($tourPackages)
                ->addIndexColumn()
                ->addColumn('tour_package_category', function($row) {
                    return $row->tourPackageCategory->name;
                })
                ->addColumn('action-btn', function($row) {
                    return [
                        'id' => $row->id,
                        'is_show_in_home_page' => $row->is_show_in_home_page,
                    ];
                })
                ->rawColumns(['action-btn'])
                ->make(true);
            }
            return view('admin.tour-packages.index');
        }
            
            
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = TourPackageCategory::get()->all();
        $countries = Country::get()->all();
        return view('admin.tour-packages.create',[
            'categories' => $categories,
            'countries' => $countries,
        ]);
    }

    /**
     * Store a newly created resource in storage.
    */
    public function store(Request $request)
    {
        $this->validate($request, [
            'tour_package_category_id' => 'required',
            'type' => 'required',
            'title' => 'required | unique:tour_packages',
            'sub_title' => 'required',
            'country' => 'required',
            'location' => 'required',
            'duration_date' => 'required',
            'price' => 'required',
            'description' => 'required',
        ],[
            'tour_package_category_id.required' => 'Tour Package Category is required',
            'type.required' => 'Type is required',
            'title.required' => 'Title is required',
            'title.unique' => 'Title is already exists',
            'sub_title.required' => 'Sub Title is required',
            'country.required' => 'Country is required',
            'location.required' => 'Location is required',
            'duration_date.required' => 'Duration Date is required',
            'price.required' => 'Price is required',
            'description.required' => 'Description is required',
        ]);

        $data = $request->all();


        if($data['cover_thumbnail_data'] != null){
            $image = $data['thumbnail'];
            $destinationPath = 'upload/tour-packages/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['thumbnail'] = $imageValue;
        }
        TourPackage::create($data);


        if(isset($data['imagefile']) && $data['imagefile'] != null){
            $tourPackageId = TourPackage::latest()->first()->id;
            $images = $data['imagefile'];
            $destinationPath = 'upload/tour-packages/';
            foreach($images as $image){
                $imageValue = $destinationPath . rand(10000, 99999) . date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageValue);
                $tourPackageImage = new TourPackageImage();
                $tourPackageImage->tour_package_id = $tourPackageId;
                $tourPackageImage->image = $imageValue;
                $tourPackageImage->save();
            }
        }
        

        
        return redirect()->route('tour-package')->with('message','Tour Package created successfully');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tourPackage = TourPackage::findOrFail($id);
        $categories = TourPackageCategory::get()->all();
        $images = $tourPackage->tourPackageImages;
        $countries = Country::get()->all();


        return view('admin.tour-packages.edit', [
            'tourPackage' => $tourPackage,
            'images' => $images,
            'categories' => $categories,
            'countries' => $countries,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'tour_package_category_id' => 'required',
            'type' => 'required',
            'title' => 'required | unique:tour_packages,title,'.$id,
            'sub_title' => 'required',
            'country' => 'required',
            'location' => 'required',
            'duration_date' => 'required',
            'price' => 'required',
            'description' => 'required',
        ],[
            'tour_package_category_id.required' => 'Tour Package Category is required',
            'type.required' => 'Type is required',
            'title.required' => 'Title is required',
            'title.unique' => 'Title is already exists',
            'sub_title.required' => 'Sub Title is required',
            'country.required' => 'Country is required',
            'location.required' => 'Location is required',
            'duration_date.required' => 'Duration Date is required',
            'price.required' => 'Price is required',
            'description.required' => 'Description is required',
        ]);

        $data = $request->all();


        $oldData = TourPackage::findOrFail($id);

        if($data['cover_thumbnail_data'] != null){
            $image = $data['thumbnail'];
            $destinationPath = 'upload/tour-packages/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['thumbnail'] = $imageValue;
            if(file_exists($oldData->thumbnail)){
                unlink($oldData->thumbnail);
            }
        }

        $oldData->update($data);


        if(isset($data['imagefile']) && $data['imagefile'] != null){
            $oldImages = $oldData->tourPackageImages;
            foreach($oldImages as $oldImage){
                $oldImage->delete();
                if(file_exists($oldImage->image)){
                    unlink($oldImage->image);
                }
            }
            $images = $data['imagefile'];
            $destinationPath = 'upload/tour-packages/';
            foreach($images as $image){
                $imageValue = $destinationPath . rand(10000, 99999) . date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageValue);
                $tourPackageImage = new TourPackageImage();
                $tourPackageImage->tour_package_id = $id;
                $tourPackageImage->image = $imageValue;
                $tourPackageImage->save();
            }
        }

        return redirect()->route('tour-package')->with('message','Tour Package updated successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $tourPackage = TourPackage::findOrFail($id);
        $tourPackage->delete();
        return redirect()->route('tour-package');
    }
}
