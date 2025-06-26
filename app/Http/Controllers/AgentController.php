<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\City;
use App\Models\Client;
use App\Models\Company;
use App\Models\ContactBook;
use App\Models\Country;
use App\Models\Passenger;
use App\Models\Place;
use Illuminate\Http\Request;
use DataTables;

class AgentController extends Controller
{

    function __construct(){
        $this->middleware('permission:agent-list|agent-create|agent-edit|agent-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:agent-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:agent-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:agent-delete', ['only' => ['delete']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            $agents = Agent::with('contactBook')->get()->all();
            return DataTables::of($agents)
                ->addIndexColumn()
                ->addColumn('commission_rate', function($row){
                    return $row->commission_rate . '%';
                })
                ->addColumn('name', function($row){
                    return $row->contactBook->first_name . ' ' . $row->contactBook->last_name;
                })
                ->addColumn('phone', function($row){
                    return $row->contactBook->phone_no;
                })
                ->addColumn('email', function($row){
                    return $row->contactBook->email;
                })
                ->addColumn('commission_rate', function($row){
                    if($row->commission_rate == null){
                        return 'N/A';
                    }else{
                        return $row->commission_rate . '%';
                    }
                })
                ->addColumn('place_id', function($row){
                    $location = array();
                    $location[] = $row->place->name;
                    $location[] = $row->place->city->country->name;
                    return implode(', ', $location);
                })
                ->addColumn('action-btn', function($row){
                    return $row->id;
                })
                ->rawColumns(['action-btn'])
                ->make(true);
        }
        return view('admin.agents.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $places = Place::get()->all();
        return view('admin.agents.create', [
            'places' => $places,
        
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'place_id' => 'required',
            'email' => 'required | email | unique:contact_books,email',
            'phone_no' => 'required | unique:contact_books,phone_no',
            'nid' => 'required | unique:contact_books,nid',
            'address' => 'required',
        ],[
            'place_id.required' => 'Place Name is required',
            'email.required' => 'Email is required',
            'email.email' => 'Email is not valid',
            'email.unique' => 'Email is already taken',
            'phone_no.required' => 'Phone is required',
            'phone_no.unique' => 'Phone is already taken',
            'nid.required' => 'NID is required',
            'nid.unique' => 'NID is already taken',
            'address.required' => 'Address is required',
        ]);

        $data = $request->all();



        if($data['image_data'] != "") {
            $image = $request->file('image');
            $destinationPath = 'upload/all-user/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['image'] = $imageValue;
        }

        if($data['id_card_front_image_data'] != "") {
            $image = $request->file('id_card_front_image');
            $destinationPath = 'upload/all-user/agent-id-card-front/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['id_card_front_image'] = $imageValue;
        }

        if($data['id_card_back_image_data'] != "") {
            $image = $request->file('id_card_back_image');
            $destinationPath = 'upload/all-user/agent-id-card-back/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['id_card_back_image'] = $imageValue;
        }

        $contactBook = ContactBook::create($data);

        Agent::create([
            'place_id' => $data['place_id'],
            'contact_book_id' => $contactBook->id,
            'commission_rate' => $data['commission_rate'],
            'id_card_front_image' => $data['id_card_front_image'] ?? null,
            'id_card_back_image' => $data['id_card_back_image'] ?? null,
        ]);

        return redirect()->route('agent')->with('success', 'Agent created successfully.');
    }

    public function show($id)
    {
        $agent = Agent::with('contactBook')->findOrFail($id);
        $company = Company::first();
        $clients = $agent->clients;

        return view('admin.agents.show',[
            'agent' => $agent,
            'company' => $company,
            'clients' => $clients,
        ]);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $agent = Agent::with('contactBook')->find($id);
        $countries = Country::get()->all();
        $cities = City::get()->all();
        $places = Place::get()->all();
        return view('admin.agents.edit', [
            'agent' => $agent,
            'countries' => $countries,
            'cities' => $cities,
            'places' => $places,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $agent = Agent::find($id);
        $this->validate($request, [
            'place_id' => 'required',
            'email' => 'required | email | unique:contact_books,email,'.$agent->contact_book_id,
            'phone_no' => 'required | unique:contact_books,phone_no,'.$agent->contact_book_id,
            'nid' => 'required | unique:contact_books,nid,'.$agent->contact_book_id,
            'address' => 'required',
        ],[
            'place_id.required' => 'Place Name is required',
            'email.required' => 'Email is required',
            'email.email' => 'Email is not valid',
            'email.unique' => 'Email is already taken',
            'phone_no.required' => 'Phone is required',
            'phone_no.unique' => 'Phone is already taken',
            'nid.required' => 'NID is required',
            'nid.unique' => 'NID is already taken',
            'address.required' => 'Address is required',
        ]);

        $data = $request->all();

        if($data['image_data'] != "") {
            $image = $request->file('image');
            $destinationPath = 'upload/all-user/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['image'] = $imageValue;
            if($agent->image != null && file_exists($agent->image)){
                unlink(public_path($agent->image));
            }
        }

        if($data['id_card_front_image_data'] != "") {
            $image = $request->file('id_card_front_image');
            $destinationPath = 'upload/all-user/agent-id-card-front/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['id_card_front_image'] = $imageValue;
            if($agent->id_card_front_image != null && file_exists($agent->id_card_front_image)){
                unlink(public_path($agent->id_card_front_image));
            }
        }

        if($data['id_card_back_image_data'] != "") {
            $image = $request->file('id_card_back_image');
            $destinationPath = 'upload/all-user/agent-id-card-back/';
            $imageValue = $destinationPath . date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageValue);
            $data['id_card_back_image'] = $imageValue;
            if($agent->id_card_back_image != null && file_exists($agent->id_card_back_image)){
                unlink(public_path($agent->id_card_back_image));
            }
        }

        $agent->contactBook->update($data);

        $agent->update([
            'place_id' => $data['place_id'],
            'commission_rate' => $data['commission_rate'],
            'id_card_front_image' => $data['id_card_front_image'] ?? null,
            'id_card_back_image' => $data['id_card_back_image'] ?? null,
        ]);


        return redirect()->route('agent')->with('success', 'Agent updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $agent = Agent::find($id);
        if($agent->id_card_front_image != null && file_exists($agent->id_card_front_image)){
            unlink(public_path($agent->id_card_front_image));
        }
        if($agent->id_card_back_image != null && file_exists($agent->id_card_back_image)){
            unlink(public_path($agent->id_card_back_image));
        }
        $agent->delete();
        return redirect()->route('agent')->with('success', 'Agent deleted successfully.');
    }
}
