<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Passenger;
use App\Models\Passport;
use Illuminate\Http\Request;
use DataTables;
class PassportController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:passport-list', ['only' => ['index']]);
        $this->middleware('permission:passport-create', ['only' => ['create','store']]);
        $this->middleware('permission:passport-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:passport-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $passports = Passport::get()->all();
            return DataTables::of($passports)
                ->addIndexColumn()
                ->addColumn('passenger_id', function($row){
                    return $row->passenger->name;
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.passports.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $passengers = Passenger::get()->all();
        return view('admin.passports.create', [
            'passengers' => $passengers,
        
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'passenger_id' => 'required',
            'passport_no' => 'required',
            'name' => 'required',
            'email' => 'required | email',
            'phone' => 'required',
            'n_id' => 'required',
            'date_of_birth' => 'required',
            'date_of_issue' => 'required',
            'date_of_expiry' => 'required',
        ],[
            'passenger_id.required' => 'The client field is required.',
            'passport_no.required' => 'The passport no field is required.',
            'name.required' => 'The name field is required.',
            'email.required' => 'The email field is required.',
            'email.email' => 'The email field is not valid.',
            'phone.required' => 'The phone field is required.',
            'n_id.required' => 'The n id field is required.',
            'date_of_birth.required' => 'The date of birth field is required.',
            'date_of_issue.required' => 'The date of issue field is required.',
            'date_of_expiry.required' => 'The date of expiry field is required.',
        
        ]);

        $data = $request->all();
        

        if($data['passport_image_data'] != "") {
            $this->validate(request(), [
                'passport_image' => 'image|mimes:jpeg,png,jpg,svg|max:2048',
            ], [
                'passport_image.image' => 'image is not valid',
                'passport_image.mimes' => 'image type not supported',
                'passport_image.max' => 'image size should be less than 2MB',
            ]);
            $image = $request->file('passport_image');
            $destinationPath = 'upload/client/passport/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['passport_image'] = $imageValue;
        }

        if($data['other_documents_data'] != "") {
            $this->validate($request, [
                'other_documents' => 'mimes:jpeg,png,jpg,svg,pdf,doc,docx|max:2048',
            ], [
                'other_documents.mimes' => 'file type not supported',
                'other_documents.max' => 'file size should be less than 2MB',
            ]);
            $image = $request->file('other_documents');
            $destinationPath = 'upload/client/other_documents/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['other_documents'] = $imageValue;
        }

        Passport::create($data);
        return redirect()->route('passport')->with('success', 'Passport created successfully.');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $passport = Passport::findOrFail($id);
        $passengers = Passenger::get()->all();
        return view('admin.passports.edit', [
            'passport' => $passport,
            'passengers' => $passengers,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $passport = Passport::findOrFail($id);
        $this->validate($request, [
            'passenger_id' => 'required',
            'passport_no' => 'required',
            'name' => 'required',
            'email' => 'required | email',
            'phone' => 'required',
            'n_id' => 'required',
            'date_of_birth' => 'required',
            'date_of_issue' => 'required',
            'date_of_expiry' => 'required',
        ],[
            'passenger_id.required' => 'The client field is required.',
            'passport_no.required' => 'The passport no field is required.',
            'name.required' => 'The name field is required.',
            'email.required' => 'The email field is required.',
            'email.email' => 'The email field is not valid.',
            'phone.required' => 'The phone field is required.',
            'n_id.required' => 'The n id field is required.',
            'date_of_birth.required' => 'The date of birth field is required.',
            'date_of_issue.required' => 'The date of issue field is required.',
            'date_of_expiry.required' => 'The date of expiry field is required.',
        ]);
        $data = $request->all();
        

        if($data['passport_image_data'] != "") {
            $this->validate($request, [
                'passport_image' => 'image|mimes:jpeg,png,jpg,svg|max:2048',
            ], [
                'passport_image.image' => 'image is not valid',
                'passport_image.mimes' => 'image type not supported',
                'passport_image.max' => 'image size should be less than 2MB',
            ]);
            $image = $request->file('passport_image');
            $destinationPath = 'upload/client/passport/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['passport_image'] = $imageValue;
            if(isset($passport->passport_image) && $passport->passport_image != "") {
                if(file_exists($passport->passport_image)) {
                    unlink(public_path($passport->passport_image));
                }
            }
        }

        if($data['other_documents_data'] != "") {
            $this->validate($request, [
                'other_documents' => 'mimes:jpeg,png,jpg,svg,pdf,doc,docx|max:2048',
            ], [
                'other_documents.mimes' => 'file type not supported',
                'other_documents.max' => 'file size should be less than 2MB',
            ]);
            $image = $request->file('other_documents');
            $destinationPath = 'upload/client/other_documents/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['other_documents'] = $imageValue;
            if(isset($passport->other_documents) && $passport->other_documents != "") {
                if(file_exists($passport->other_documents)) {
                    unlink(public_path($passport->other_documents));
                }
            }
        }

        $passport->update($data);
        return redirect()->route('passport')->with('success', 'Passport updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $passport = Passport::findOrFail($id);

        if(isset($passport->image) && $passport->image != "") {
            if(file_exists($passport->image)) {
                unlink(public_path($passport->image));
            }
        }
        if(isset($passport->passport_image) && $passport->passport_image != "") {
            if(file_exists($passport->passport_image)) {
                unlink(public_path($passport->passport_image));
            }
        }

        $passport->delete();
        return redirect()->route('passport')->with('success', 'Passport deleted successfully.');
    }
}
