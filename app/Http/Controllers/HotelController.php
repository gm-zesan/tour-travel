<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\HotelImage;
use App\Models\Place;
use App\Models\RoomType;
use Illuminate\Http\Request;
use DataTables;
class HotelController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:hotel-list', ['only' => ['index']]);
        $this->middleware('permission:hotel-create', ['only' => ['create','store']]);
        $this->middleware('permission:hotel-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:hotel-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $hotels = Hotel::get()->all();
            return DataTables::of($hotels)
                ->addIndexColumn()
                ->addColumn('location', function($row) {
                    return $row->location->name;
                })
                ->addColumn('action-btn', function($row) {
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.hotels.index');
    }

    public function create()
    {
        $room_types = RoomType::all();
        $locations = Place::all();
        return view('admin.hotels.create',[
            'room_types' => $room_types,
            'locations' => $locations,
        ]);
    }

    public function store(Request $request)
    {   
        $this->validate($request, [
            'name' => 'required',
            'location_id' => 'required',
        ],[
            'name.required' => 'The name field is required.',
            'location_id.required' => 'The location field is required.',
        ]);
        $data = $request->all();
        if($data['cover_thumbnail_data'] != null){
            $image = $data['thumbnail'];
            $destinationPath = 'upload/hotel/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['thumbnail'] = $imageValue;
        }
        $hotel = Hotel::create($data);

        if(isset($data['room_type_id']) && $data['room_type_id'] != null){
            $hotel->roomTypes()->attach($data['room_type_id']);
        }
        


        if(isset($data['imagefile']) && $data['imagefile'] != null){
            $hotelId = Hotel::latest()->first()->id;
            $images = $data['imagefile'];
            $destinationPath = 'upload/hotel/other-image/';
            foreach($images as $image){
                $imageValue = $destinationPath . rand(10000, 99999) . date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageValue);
                $HotelImage = new HotelImage();
                $HotelImage->hotel_id = $hotelId;
                $HotelImage->image = $imageValue;
                $HotelImage->save();
            }
        }
        return redirect()->route('hotel')->with('success', 'Hotel Created Successfully');
    }

    public function edit($id)
    {
        $hotel = Hotel::with('roomTypes')->findOrFail($id);
        $room_types = RoomType::all();
        $locations = Place::all();

        return view('admin.hotels.edit', [
            'hotel' => $hotel,
            'room_types' => $room_types,
            'locations' => $locations,
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'location_id' => 'required',
        ],[
            'name.required' => 'The name field is required.',
            'location_id.required' => 'The location field is required.',
        ]);
        $data = $request->all();
        
        $oldData = Hotel::findOrFail($id);

        if($data['cover_thumbnail_data'] != null){
            $image = $data['thumbnail'];
            $destinationPath = 'upload/hotel/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['thumbnail'] = $imageValue;
            if(file_exists($oldData->thumbnail)){
                unlink($oldData->thumbnail);
            }
        }

        $oldData->update($data);

        if(isset($data['room_type_id']) && $data['room_type_id'] != null){
            $oldData->roomTypes()->sync($data['room_type_id']);
        }
        
        if(isset($data['imagefile']) && $data['imagefile'] != null){
            $oldImages = $oldData->hotelImages;
            foreach($oldImages as $oldImage){
                $oldImage->delete();
                if(file_exists($oldImage->image)){
                    unlink($oldImage->image);
                }
            }
            $images = $data['imagefile'];
            $destinationPath = 'upload/hotel/other-image/';
            foreach($images as $image){
                $imageValue = $destinationPath . rand(10000, 99999) . date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move($destinationPath, $imageValue);
                $HotelImage = new HotelImage();
                $HotelImage->hotel_id = $id;
                $HotelImage->image = $imageValue;
                $HotelImage->save();
            }
        }


        return redirect()->route('hotel')->with('success', 'Hotel Updated Successfully');
    }

    public function delete($id)
    {
        try {
            $hotel = Hotel::findOrFail($id);
            if (file_exists($hotel->thumbnail)) {
                unlink($hotel->thumbnail);
            }
            $hotelImages = $hotel->hotelImages;
            foreach ($hotelImages as $hotelImage) {
                $hotelImage->delete();
                if (file_exists($hotelImage->image)) {
                    unlink($hotelImage->image);
                }
            }
            $hotel->roomTypes()->detach();
            $hotel->delete();
            return redirect()->route('hotel')->with('success', 'Hotel Deleted Successfully');
        } catch (\Exception $e) {
            return redirect()->route('hotel')->with('error', $e->getMessage());
        }
    }

}
