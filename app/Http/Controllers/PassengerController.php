<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\AirTicket;
use App\Models\Client;
use App\Models\ContactBook;
use App\Models\Passenger;
use App\Models\User;
use Illuminate\Http\Request;
use DataTables;
class PassengerController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:passenger-list', ['only' => ['index']]);
        $this->middleware('permission:passenger-create', ['only' => ['create','store']]);
        $this->middleware('permission:passenger-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:passenger-delete', ['only' => ['delete']]);
    }   
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $passengers = Passenger::get()->all();
            return DataTables::of($passengers)
                ->addIndexColumn()
                ->addColumn('name', function($row){
                    return $row->contactBook->first_name . ' ' . $row->contactBook->last_name;
                })
                ->addColumn('phone', function($row){
                    return $row->contactBook->phone_no;
                })
                ->addColumn('email', function($row){
                    return $row->contactBook->email;
                })
                ->addColumn('reference', function($row){
                    $reference = ContactBook::where('id', $row->reference)->first();
                    $reference_type = '';

                    if($reference){
                        $agent = Agent::where('contact_book_id', $reference->id)->first();
                        $client = Client::where('contact_book_id', $reference->id)->first();
                        $passenger = Passenger::where('contact_book_id', $reference->id)->first();
                        $system_user = User::where('contact_book_id', $reference->id)->first();
                        if($agent){
                            $reference_type = 'Agent';
                        }elseif($client){
                            $reference_type = 'Client';
                        }elseif($passenger){
                            $reference_type = 'Passenger';
                        }elseif($system_user){
                            $reference_type = 'System User';
                        }
                        return $reference->first_name . ' ' . $reference->last_name . ' (' . $reference_type . ')';
                    }else{
                        return 'N/A';
                    }
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.passengers.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $allPerson = ContactBook::get()->all();

        foreach ($allPerson as $person) {
            $types = [];
            $agent = Agent::where('contact_book_id', $person->id)->first();
            $client = Client::where('contact_book_id', $person->id)->first();
            $passenger = Passenger::where('contact_book_id', $person->id)->first();
            $system_user = User::where('contact_book_id', $person->id)->first();
            if ($system_user) {
                $types[] = 'System User';
            }
            if ($agent) {
                $types[] = 'Agent';
            }
            if ($client) {
                $types[] = 'Client';
            }
            if ($passenger) {
                $types[] = 'Passenger';
            }

            $person->type = implode(', ', $types);
        }
        
        return view('admin.passengers.create', [
            'allPerson' => $allPerson,
        ]);
    }

    /**
     * Store a newly created resource in storage.
    */
    public function store(Request $request)
    {
        $this->validate($request, [
            'type' => 'required',
        ],[
            'type.required' => 'The type field is required.',
        ]);
        $data = $request->all();

        if($data['type'] == 'adult'){
            $this->validate($request, [
                'email' => 'required | email | unique:contact_books,email',
                'phone_no' => 'required | unique:contact_books,phone_no',
                'passport_no' => 'required | unique:passengers,passport_no',
            ],[
                'email.required' => 'The email field is required.',
                'email.unique' => 'The email field is already taken.',
                'email.email' => 'The email field must be a valid email.',
                'phone_no.required' => 'The phone no field is required.',
                'phone_no.unique' => 'The phone no field is already taken.',
                'passport_no.required' => 'The passport no field is required.',
                'passport_no.unique' => 'The passport no field is already taken.',
            ]);
        }else{
            $this->validate($request, [
                'email' => 'nullable | email | unique:contact_books,email',
                'phone_no' => 'nullable | unique:contact_books,phone_no',
                'passport_no' => 'nullable | unique:passengers,passport_no',
            ],[
                'email.unique' => 'The email field is already taken.',
                'email.email' => 'The email field must be a valid email.',
                'phone_no.unique' => 'The phone no field is already taken.',
                'passport_no.unique' => 'The passport no field is already taken.',
            ]);
        }



        if($data['image_data'] != "") {
            $image = $request->file('image');
            $destinationPath = 'upload/all-user/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['image'] = $imageValue;
        }

        if($data['nid_front_image_data'] != "") {
            $image = $request->file('nid_front_image');
            $destinationPath = 'upload/all-user/passenger-nid-front/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['nid_front_image'] = $imageValue;
        }

        if($data['nid_back_image_data'] != "") {
            $image = $request->file('nid_back_image');
            $destinationPath = 'upload/all-user/passenger-nid-back/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['nid_back_image'] = $imageValue;
        }

        $contactBook = ContactBook::create($data);

        Passenger::create([
            'contact_book_id' => $contactBook->id,
            'passport_no' => $data['passport_no'],
            'type' => $data['type'],
            'reference' => $data['reference'],
            'nid_front_image' => $data['nid_front_image'] ?? null,
            'nid_back_image' => $data['nid_back_image'] ?? null,
        ]);


        return redirect()->route('passenger')->with('success', 'Passenger created successfully.');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $passenger = Passenger::with('contactBook')->findOrFail($id);
        $allPerson = ContactBook::get()->all();
        foreach ($allPerson as $person) {
            $types = [];
            $agent = Agent::where('contact_book_id', $person->id)->first();
            $client = Client::where('contact_book_id', $person->id)->first();
            $pass = Passenger::where('contact_book_id', $person->id)->first();
            $system_user = User::where('contact_book_id', $person->id)->first();
            if ($system_user) {
                $types[] = 'System User';
            }
            if ($agent) {
                $types[] = 'Agent';
            }
            if ($client) {
                $types[] = 'Client';
            }
            if ($pass) {
                $types[] = 'Passenger';
            }
            $person->type = implode(', ', $types);
        }


        return view('admin.passengers.edit', [
            'passenger' => $passenger,
            'allPerson' => $allPerson,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $passenger = Passenger::findOrFail($id);
        $this->validate($request, [
            'type' => 'required',
        ],[
            'type.required' => 'The type field is required.',
        ]);
        $data = $request->all();

        if($data['type'] == 'adult'){
            $this->validate($request, [
                'email' => 'required | email | unique:contact_books,email,'.$passenger->contact_book_id,
                'phone_no' => 'required | unique:contact_books,phone_no,'.$passenger->contact_book_id,
                'passport_no' => 'required | unique:passengers,passport_no,'.$passenger->id,
            ],[
                'email.required' => 'The email field is required.',
                'email.unique' => 'The email field is already taken.',
                'email.email' => 'The email field must be a valid email.',
                'phone_no.required' => 'The phone no field is required.',
                'phone_no.unique' => 'The phone no field is already taken.',
                'passport_no.required' => 'The passport no field is required.',
                'passport_no.unique' => 'The passport no field is already taken.',
            ]);
        }else{
            $this->validate($request, [
                'email' => 'nullable | email | unique:contact_books,email,'.$passenger->contact_book_id,
                'phone_no' => 'nullable | unique:contact_books,phone_no,'.$passenger->contact_book_id,
                'passport_no' => 'nullable | unique:passengers,passport_no,'.$passenger->id,
            ],[
                'email.unique' => 'The email field is already taken.',
                'email.email' => 'The email field must be a valid email.',
                'phone_no.unique' => 'The phone no field is already taken.',
                'passport_no.unique' => 'The passport no field is already taken.',
            ]);
        }

        if($data['image_data'] != "") {
            $image = $request->file('image');
            $destinationPath = 'upload/all-user/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['image'] = $imageValue;
            if(isset($passenger->image) && $passenger->image != "") {
                if(file_exists($passenger->image)) {
                    unlink(public_path($passenger->image));
                }
            }
        }

        if($data['nid_front_image_data'] != "") {
            $image = $request->file('nid_front_image');
            $destinationPath = 'upload/all-user/passenger-nid-back/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['nid_front_image'] = $imageValue;
            if($passenger->nid_front_image != null && file_exists($passenger->nid_front_image)){
                unlink(public_path($passenger->nid_front_image));
            }
        }

        if($data['nid_back_image_data'] != "") {
            $image = $request->file('nid_back_image');
            $destinationPath = 'upload/all-user/passenger-nid-back/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['nid_back_image'] = $imageValue;
            if($passenger->nid_back_image != null && file_exists($passenger->nid_back_image)){
                unlink(public_path($passenger->nid_back_image));
            }
        }

        $passenger->contactBook->update($data);

        $passenger->update([
            'passport_no' => $data['passport_no'],
            'type' => $data['type'],
            'reference' => $data['reference'],
            'nid_front_image' => $data['nid_front_image'] ?? null,
            'nid_back_image' => $data['nid_back_image'] ?? null,
        ]);


        return redirect()->route('passenger')->with('success', 'Passenger updated successfully.');
    }


    public function delete($id)
    {
        $passenger = Passenger::findOrFail($id);
        if($passenger->nid_front_image != null && file_exists($passenger->nid_front_image)){
            unlink(public_path($passenger->nid_front_image));
        }
        if($passenger->nid_back_image != null && file_exists($passenger->nid_back_image)){
            unlink(public_path($passenger->nid_back_image));
        }
        $passenger->delete();
        return redirect()->route('passenger')->with('success', 'Passenger deleted successfully.');
    }
}
